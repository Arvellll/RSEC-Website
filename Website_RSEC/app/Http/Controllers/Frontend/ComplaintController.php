<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.pengaduan.index', [
            'hospital' => config('hospital'),
        ]);
    }
}
