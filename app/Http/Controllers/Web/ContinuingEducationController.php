<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ContinuingEducationController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('ContinuingEducation', [
            'hero' => config('continuing_education.hero'),
            'overview' => config('continuing_education.overview'),
            'platform' => config('continuing_education.platform'),
            'investment' => config('continuing_education.investment'),
            'contact' => config('continuing_education.contact'),
        ]);
    }
}
