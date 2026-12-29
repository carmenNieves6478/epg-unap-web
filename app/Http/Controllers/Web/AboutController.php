<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('About', [
            'hero' => config('about.hero'),
            'presentation' => config('about.presentation'),
            'missionVision' => config('about.mission_vision'),
            'authorities' => config('about.authorities'),
            'directory' => config('about.directory'),
            'agreements' => config('about.agreements'),
        ]);
    }
}
