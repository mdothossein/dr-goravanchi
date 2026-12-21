<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Page;
use App\Models\Section;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $placeholders = 0;
        foreach (array_keys(Section::AREAS) as $area) {
            $placeholders += Section::forArea($area)->sum(fn (Section $s) => $s->placeholderCount());
        }

        return view('admin.dashboard', [
            'pages' => Page::query()->count(),
            'publishedPages' => Page::query()->published()->count(),
            'articles' => Article::query()->count(),
            'drafts' => Article::query()->where('status', Article::STATUS_DRAFT)->count(),
            'placeholders' => $placeholders,
        ]);
    }
}
