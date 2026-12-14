<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\HomepageService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(HomepageService $homepage): View
    {
        return view('pages.home.index', [
            'hospital' => config('hospital'),
            'doctors' => $homepage->featuredDoctors(),
            'news' => $homepage->latestNews(),
        ]);
    }
}
