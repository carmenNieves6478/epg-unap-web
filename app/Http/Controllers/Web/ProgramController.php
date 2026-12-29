<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ProgramController extends Controller
{
    public function masters(): Response
    {
        return Inertia::render('Programs/MastersIndex', [
            'admission' => config('programs.admission'),
            'hero' => config('programs.masters.hero'),
            'programs' => config('programs.masters.items'),
        ]);
    }

    public function doctorates(): Response
    {
        return Inertia::render('Programs/DoctoratesIndex', [
            'admission' => config('programs.admission'),
            'hero' => config('programs.doctorates.hero'),
            'programs' => config('programs.doctorates.items'),
        ]);
    }
}
