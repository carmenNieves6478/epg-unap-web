<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Home', [
            'institution' => [
                'name' => 'Escuela de Posgrado',
                'university' => 'Universidad Nacional del Altiplano - Puno',
            ],
            'whyChooseUs' => config('home.why_choose_us'),
            'academicOffer' => config('home.academic_offer'),
            'newsAndEvents' => config('home.news_and_events'),
            'testimonials' => config('home.testimonials'),
        ]);
    }
}
