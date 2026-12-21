<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Kalkulator BMI, kebutuhan kalori, dan taksiran persalinan. Hitungan di browser. */
class HealthCalculatorController extends Controller
{
    public const TABS = [
        'bmi' => ['label' => 'Indeks Massa Tubuh', 'short' => 'BMI', 'icon' => 'person-arms-up'],
        'kalori' => ['label' => 'Kebutuhan Kalori', 'short' => 'Kalori', 'icon' => 'fire'],
        'kehamilan' => ['label' => 'Taksiran Persalinan', 'short' => 'HPL', 'icon' => 'calendar-heart'],
    ];

    public function __invoke(): View
    {
        return view('pages.kalkulator.index', [
            'hospital' => config('hospital'),
            'tabs' => self::TABS,
        ]);
    }
}
