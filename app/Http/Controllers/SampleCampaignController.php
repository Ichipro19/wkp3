<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class SampleCampaignController extends Controller
{
    public function submit(Request $request)
    {
        $rules = [
            'data.Meishi' => ['required', 'array:design_kbn,meishi_kbn,design_template_id,design_text,company,busho,yakushoku,name,kana,yubin,todofuken,jusho,tatemonomei,tel1,fax,mail,url'],
            'data.SampleClaimant' => ['required', 'array:company,busho,yakushoku,name,kana,yubin,todofuken,jusho,tatemonomei,tel1,fax,mail,kojin,toiawase'],
            'data.Meishi.design_kbn' => ['nullable', Rule::in(['0', '1', '2', '3', '4'])],
            'data.Meishi.meishi_kbn' => ['nullable', Rule::in(['0', '1', '2', '3'])],
            'data.Meishi.design_template_id' => ['nullable', 'string', 'max:5'],
            'data.Meishi.design_text' => ['nullable', 'string', 'max:10000'],
            'data.Meishi.url' => ['nullable', 'url', 'max:100'],
            'data.SampleClaimant.name' => ['required', 'string', 'max:50'],
            'data.SampleClaimant.kana' => ['required', 'string', 'max:50'],
            'data.SampleClaimant.tel1' => ['required', 'regex:/^0\d{1,4}-?\d{1,4}-?\d{4}$/'],
            'data.SampleClaimant.mail' => ['required', 'email', 'max:100'],
            'data.SampleClaimant.kojin' => ['accepted'],
            'data.SampleClaimant.toiawase' => ['nullable', 'string', 'max:10000'],
            'design_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,pdf', 'max:5120'],
            'logo_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,pdf', 'max:5120'],
        ];
        foreach (['Meishi', 'SampleClaimant'] as $group) {
            foreach (['company', 'busho', 'yakushoku', 'name', 'kana', 'tatemonomei'] as $field) {
                $rules["data.$group.$field"] ??= ['nullable', 'string', 'max:50'];
            }
            $rules["data.$group.yubin"] = ['nullable', 'regex:/^[0-9-]{7,8}$/'];
            $rules["data.$group.todofuken"] = ['nullable', 'string', 'max:10'];
            $rules["data.$group.jusho"] = ['nullable', 'string', 'max:100'];
            $rules["data.$group.tel1"] ??= ['nullable', 'regex:/^0\d{1,4}-?\d{1,4}-?\d{4}$/'];
            $rules["data.$group.fax"] = ['nullable', 'regex:/^0\d{1,4}-?\d{1,4}-?\d{4}$/'];
            $rules["data.$group.mail"] ??= ['nullable', 'email', 'max:100'];
        }
        $validated = $request->validate($rules);
        $old = $request->session()->get('sample_campaign.files', []);
        $files = $old;
        $created = [];
        try {
            foreach (['design_file', 'logo_file'] as $key) {
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $path = $file->store('sample-campaign', 'local');
                    if ($path === false) {
                        throw new \RuntimeException('File storage failed');
                    }
                    $created[] = $path;
                    $files[$key] = ['path' => $path, 'filename' => mb_substr(basename(str_replace('\\', '/', $file->getClientOriginalName())), 0, 100)];
                }
            }
        } catch (Throwable $e) {
            Storage::disk('local')->delete($created);
            throw $e;
        }
        foreach ($old as $key => $file) {
            if (isset($files[$key]) && $files[$key]['path'] !== $file['path']) {
                Storage::disk('local')->delete($file['path']);
            }
        }
        $request->session()->put('sample_campaign', ['data' => $validated['data'], 'files' => $files, 'token' => (string) Str::uuid()]);

        return redirect()->route('lp.confirm');
    }

    public function confirm(Request $request)
    {
        $campaign = $request->session()->get('sample_campaign');
        if (! $campaign) {
            return redirect()->route('page.show', ['page' => 'lp']);
        }

        $details = $this->details($campaign);

        return view('lp.confirm', compact('campaign', 'details'));
    }

    public function preview(Request $request, string $token, string $key)
    {
        $campaign = $request->session()->get('sample_campaign');
        abort_unless(is_array($campaign) && isset($campaign['token']) && is_string($campaign['token'])
            && hash_equals($campaign['token'], $token) && in_array($key, ['design_file', 'logo_file'], true), 404);
        $path = $campaign['files'][$key]['path'] ?? null;
        abort_unless(is_string($path) && preg_match('~^sample-campaign/[a-zA-Z0-9]+\.(jpg|jpeg|png|gif)$~i', $path), 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);
        $contents = $disk->get($path);
        abort_unless(is_string($contents), 404);
        $image = @getimagesizefromstring($contents);
        abort_unless($image && in_array($image['mime'] ?? '', ['image/jpeg', 'image/png', 'image/gif'], true), 404);

        return response($contents, 200, [
            'Content-Type' => $image['mime'],
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function back(Request $request)
    {
        return redirect()->route('page.show', ['page' => 'lp'])->withInput(['data' => $request->session()->get('sample_campaign.data', [])]);
    }

    public function complete(Request $request)
    {
        $campaign = $request->session()->get('sample_campaign');
        if (! $campaign || ! hash_equals($campaign['token'], (string) $request->input('token'))) {
            return redirect()->route('page.show', ['page' => 'lp']);
        }
        $recipient = config('sample_campaign.recipient');
        if (! is_string($recipient) || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['submission' => '通知先が設定されていないため、受付できません。']);
        }
        $key = 'sample-campaign:'.$campaign['token'];
        if (! Cache::add($key, 'processing', now()->addDay())) {
            return response('この申込は既に処理されています。', 409);
        }
        try {
            $id = DB::transaction(function () use ($campaign) {
                $meishi = $campaign['data']['Meishi'];
                foreach (['design_file' => 'design_image_id', 'logo_file' => 'logo_image_id'] as $key => $column) {
                    if (isset($campaign['files'][$key])) {
                        $file = $campaign['files'][$key];
                        if (! Storage::disk('local')->exists($file['path'])) {
                            throw new \RuntimeException('Uploaded file missing');
                        }
                        $meishi[$column] = DB::table('images')->insertGetId(['category' => $key === 'design_file' ? 'meishi' : 'logo', 'filename' => $file['filename'], 'dir' => $file['path'], 'created' => now(), 'modified' => now()]);
                    }
                }
                $meishiId = DB::table('meishi')->insertGetId($meishi + ['created' => now(), 'modified' => now()]);
                $claimant = $campaign['data']['SampleClaimant'];
                unset($claimant['kojin']);
                return DB::table('sample_claimants')->insertGetId($claimant + ['meishi_id' => $meishiId, 'created' => now(), 'modified' => now()]);
            });
        } catch (Throwable $e) {
            Cache::forget($key);
            report($e);
            return back()->withErrors(['submission' => '登録に失敗しました。再度お試しください。']);
        }
        $request->session()->forget('sample_campaign');
        $request->session()->put('sample_campaign_complete', $id);
        $request->session()->forget('sample_campaign_mail_failed');

        $meishi = $campaign['data']['Meishi'];
        $sample = $campaign['data']['SampleClaimant'];
        $choices = config('sample_campaign.choices.design_kbn', []);
        $design = $choices[(string) ($meishi['design_kbn'] ?? '')] ?? '';

        $designFilename = $campaign['files']['design_file']['filename'] ?? '';
        $logoFilename = $campaign['files']['logo_file']['filename'] ?? '';
        $designTemplateId = $meishi['design_template_id'] ?? '';
        $designText = $meishi['design_text'] ?? '';

        $body = view('emails.lp_meishi', [
            'sample_id' => $id,
            'meishi' => $meishi,
            'sample' => $sample,
            'design' => $design,
            'design_filename' => $designFilename,
            'logo_filename' => $logoFilename,
            'design_template_id' => $designTemplateId,
            'design_text' => $designText,
        ])->render();

        $mailSubject = '名刺サンプルのお申込みありがとうございます';
        $mailFromAddress = config('order.from_address', config('mail.from.address'));
        $mailFromName = config('order.from_name', config('mail.from.name'));

        $failed = false;
        try {
            Mail::raw($body, function ($message) use ($recipient, $campaign, $mailSubject, $mailFromAddress, $mailFromName) {
                $message->from($mailFromAddress, $mailFromName)
                    ->to($recipient)
                    ->subject($mailSubject);
                foreach ($campaign['files'] as $file) {
                    $contents = Storage::disk('local')->get($file['path']);
                    if (! is_string($contents)) {
                        throw new \RuntimeException('Uploaded file could not be read');
                    }
                    $message->attachData($contents, $file['filename']);
                }
            });
        } catch (Throwable $e) {
            report($e);
            $failed = true;
        }
        try {
            Mail::raw($body, function ($message) use ($campaign, $mailSubject, $mailFromAddress, $mailFromName) {
                $message->from($mailFromAddress, $mailFromName)
                    ->to($campaign['data']['SampleClaimant']['mail'])
                    ->subject($mailSubject);
            });
        } catch (Throwable $e) {
            report($e);
            $failed = true;
        }
        if ($failed) {
            $request->session()->put('sample_campaign_mail_failed', true);
        }

        return redirect()->route('lp.thanks');
    }

    private function details(array $campaign): array
    {
        $details = [];
        foreach (['Meishi' => '名刺内容', 'SampleClaimant' => '申込者情報'] as $group => $title) {
            foreach ($campaign['data'][$group] as $name => $value) {
                $label = config("sample_campaign.labels.$name");
                $choices = config("sample_campaign.choices.$name", []);
                $details[$title][$label] = $choices[(string) $value] ?? $value ?? '';
            }
        }
        foreach ($campaign['files'] as $name => $file) {
            $details['添付ファイル'][config("sample_campaign.file_labels.$name")] = $file['filename'];
        }

        return $details;
    }

    public function thanks(Request $request)
    {
        $id = $request->session()->get('sample_campaign_complete');
        if (! $id) {
            return redirect()->route('page.show', ['page' => 'lp']);
        }

        return view('lp.thanks', compact('id'));
    }
}
