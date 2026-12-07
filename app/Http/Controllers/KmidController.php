<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KmidController extends Controller
{
    public function index()
    {
        $hasKmidSchema = Schema::hasTable('home_about_contents');

        return view('kmid', [
            'about' => $hasKmidSchema ? DB::table('home_about_contents')->where('section', 'about')->where('is_published', true)->first() : null,
            'impacts' => $hasKmidSchema ? DB::table('impacts')->orderBy('sort_order')->get() : collect(),
            'activities' => $hasKmidSchema ? DB::table('activities')->where('is_published', true)->latest('event_date')->limit(3)->get() : collect(),
            'news' => $hasKmidSchema ? DB::table('news')->where('is_published', true)->latest('published_at')->limit(3)->get() : collect(),
        ]);
    }
}
