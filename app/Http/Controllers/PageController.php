<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shohin;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.index');
    }

    public function show($page)
    {
        if ($page === 'order') {
            $shohin = Shohin::where('active', 1)
                ->whereIn('category_id', [1, 2, 3])
                ->orderBy('id')
                ->get()
                ->groupBy('category_id');

            return view('pages.order', compact('shohin'));
        }

        if (view()->exists("pages.{$page}")) {
            return view("pages.{$page}");
        }
        abort(404);
    }
}
