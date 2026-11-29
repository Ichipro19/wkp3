<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Message;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class SampleCampaignTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return ['data' => ['Meishi' => ['design_kbn' => '2'], 'SampleClaimant' => [
            'name' => '山田', 'kana' => 'ヤマダ', 'tel1' => '03-1234-5678',
            'mail' => 'customer@example.com', 'kojin' => '1',
        ]]];
    }

    public function test_validation_rejects_missing_consent_and_untrusted_columns(): void
    {
        $data = $this->payload();
        $data['data']['SampleClaimant']['kojin'] = '0';
        $data['data']['Meishi']['design_image_id'] = 1;
        $this->post(route('lp.submit'), $data)->assertSessionHasErrors(['data.SampleClaimant.kojin', 'data.Meishi']);
        $this->assertDatabaseCount('meishi', 0);
    }

    public function test_confirmation_and_transactional_completion(): void
    {
        Mail::fake();
        config(['sample_campaign.recipient' => 'office@example.com']);
        $this->post(route('lp.submit'), $this->payload())->assertRedirect(route('lp.confirm'));
        $campaign = session('sample_campaign');
        $this->get(route('lp.confirm'))->assertOk();
        $this->post(route('lp.complete'), ['token' => $campaign['token']])->assertRedirect(route('lp.thanks'));
        $this->assertDatabaseCount('meishi', 1);
        $this->assertDatabaseHas('sample_claimants', ['meishi_id' => DB::table('meishi')->value('id'), 'name' => '山田']);
        $this->withSession(['sample_campaign' => $campaign])->post(route('lp.complete'), ['token' => $campaign['token']])->assertStatus(409);
        $this->assertDatabaseCount('sample_claimants', 1);
    }

    public function test_missing_notification_recipient_prevents_persistence(): void
    {
        config(['sample_campaign.recipient' => null]);
        $this->post(route('lp.submit'), $this->payload());
        $token = session('sample_campaign.token');
        $this->from(route('lp.confirm'))->post(route('lp.complete'), ['token' => $token])->assertSessionHasErrors('submission');
        $this->assertDatabaseCount('meishi', 0);
    }

    public function test_uploads_are_private_and_missing_files_roll_back(): void
    {
        Storage::fake('local');
        config(['sample_campaign.recipient' => 'office@example.com']);
        $payload = $this->payload();
        $payload['design_file'] = UploadedFile::fake()->createWithContent('design.pdf', "%PDF-1.4\n%%EOF");
        $this->post(route('lp.submit'), $payload)->assertRedirect(route('lp.confirm'));
        $campaign = session('sample_campaign');
        Storage::disk('local')->assertExists($campaign['files']['design_file']['path']);
        Storage::disk('local')->delete($campaign['files']['design_file']['path']);
        $this->from(route('lp.confirm'))->post(route('lp.complete'), ['token' => $campaign['token']])->assertSessionHasErrors('submission');
        $this->assertDatabaseCount('images', 0);
        $this->assertDatabaseCount('meishi', 0);
        $this->assertDatabaseCount('sample_claimants', 0);
    }

    public function test_preview_only_serves_current_session_images(): void
    {
        Storage::fake('local');
        $payload = $this->payload();
        $payload['design_file'] = UploadedFile::fake()->image('design.png');
        $payload['logo_file'] = UploadedFile::fake()->createWithContent('logo.pdf', "%PDF-1.4\n%%EOF");
        $this->post(route('lp.submit'), $payload)->assertRedirect(route('lp.confirm'));
        $campaign = session('sample_campaign');
        $url = route('lp.preview', ['token' => $campaign['token'], 'key' => 'design_file']);
        $response = $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertSame(Storage::disk('local')->get($campaign['files']['design_file']['path']), $response->getContent());
        $this->get(route('lp.preview', ['token' => $campaign['token'], 'key' => 'logo_file']))->assertNotFound();
        $this->get(route('lp.preview', ['token' => $campaign['token'], 'key' => 'other']))->assertNotFound();
        $this->get(route('lp.preview', ['token' => 'other', 'key' => 'design_file']))->assertNotFound();
        $this->get('/lp/preview/'.$campaign['token'].'/..%2Fsecret')->assertNotFound();
        $this->flushSession()->get($url)->assertNotFound();
        $this->withSession(['sample_campaign' => ['token' => 'other', 'files' => []]])->get($url)->assertNotFound();
        $this->withSession(['sample_campaign' => $campaign]);
        Storage::disk('local')->put($campaign['files']['design_file']['path'], "%PDF-1.4\n%%EOF");
        $this->get($url)->assertNotFound();
        Storage::disk('local')->delete($campaign['files']['design_file']['path']);
        $this->get($url)->assertNotFound();
    }

    public function test_emails_include_details_and_only_office_receives_attachments(): void
    {
        Storage::fake('local');
        config(['sample_campaign.recipient' => 'office@example.com']);
        $sent = [];
        Mail::shouldReceive('raw')->twice()->andReturnUsing(function ($body, $callback) use (&$sent) {
            $message = new Message(new Email());
            $callback($message);
            $sent[] = [$body, $message->getSymfonyMessage()];
        });
        $payload = $this->payload();
        $payload['data']['Meishi']['company'] = '株式会社テスト';
        $payload['design_file'] = UploadedFile::fake()->createWithContent('design.pdf', "%PDF-1.4\n%%EOF");
        $payload['logo_file'] = UploadedFile::fake()->createWithContent('logo.pdf', "%PDF-1.4\n%%EOF");
        $this->post(route('lp.submit'), $payload)->assertRedirect(route('lp.confirm'));
        $campaign = session('sample_campaign');
        $this->get(route('lp.confirm'))->assertSee('名刺内容')->assertSee('お任せデザインにする')->assertSee('株式会社テスト')->assertSee('ロゴ');
        $this->post(route('lp.complete'), ['token' => $campaign['token']])->assertRedirect(route('lp.thanks'));
        foreach ($sent as [$body, $message]) {
            $this->assertStringContainsString('【名刺デザイン】', $body);
            $this->assertStringContainsString('お任せデザインにする', $body);
            $this->assertStringContainsString('株式会社テスト', $body);
            $this->assertStringContainsString('山田', $body);
            $this->assertStringContainsString('logo.pdf', $body);
        }
        $this->assertSame('office@example.com', $sent[0][1]->getTo()[0]->getAddress());
        $this->assertSame('名刺サンプルのお申込みありがとうございます', $sent[0][1]->getSubject());
        $this->assertSame('customer@example.com', $sent[1][1]->getTo()[0]->getAddress());
        $this->assertSame('名刺サンプルのお申込みありがとうございます', $sent[1][1]->getSubject());
        $attachments = $sent[0][1]->getAttachments();
        $this->assertCount(2, $attachments);
        $this->assertSame('design.pdf', $attachments[0]->getFilename());
        $this->assertSame("%PDF-1.4\n%%EOF", $attachments[0]->getBody());
        $this->assertSame('logo.pdf', $attachments[1]->getFilename());
        $this->assertCount(0, $sent[1][1]->getAttachments());
    }

    public function test_mail_failure_does_not_repeat_registration_and_still_attempts_customer_mail(): void
    {
        config(['sample_campaign.recipient' => 'office@example.com']);
        $attempts = 0;
        Mail::shouldReceive('raw')->twice()->andReturnUsing(function () use (&$attempts) {
            if (++$attempts === 1) {
                throw new \RuntimeException('mail failed');
            }
        });
        $this->post(route('lp.submit'), $this->payload());
        $campaign = session('sample_campaign');
        $this->post(route('lp.complete'), ['token' => $campaign['token']])->assertRedirect(route('lp.thanks'));
        $this->get(route('lp.thanks'))->assertSee('再申込せず');
        $this->get(route('lp.thanks'))->assertSee('再申込せず');
        $this->withSession(['sample_campaign' => $campaign])->post(route('lp.complete'), ['token' => $campaign['token']])->assertStatus(409);
        $this->assertDatabaseCount('sample_claimants', 1);
    }
}
