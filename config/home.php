<?php

return [
    'academic_offer' => [
        'eyebrow' => 'Encuentra tu siguiente paso',
        'title' => 'Una formación para cada meta',
        'description' => 'Profundiza en tu especialidad, impulsa tu investigación o amplía tus habilidades. Conoce las opciones de formación de la Escuela de Posgrado UNA Puno.',
        'categories' => [
            [
                'id' => 'masters',
                'title' => 'Maestrías',
                'label' => 'Especialización profesional',
                'description' => 'Profundiza tus conocimientos y desarrolla nuevas perspectivas en tu especialidad.',
                'image' => '/images/academic-offer/maestrias.webp',
                'image_position' => 'center',
                'tone' => 'primary',
                'href' => null,
            ],
            [
                'id' => 'doctorates',
                'title' => 'Doctorados',
                'label' => 'Investigación y conocimiento',
                'description' => 'Da continuidad a tu formación académica y aporta al conocimiento desde la investigación.',
                'image' => '/images/academic-offer/doctorados.webp',
                'image_position' => 'center',
                'tone' => 'accent',
                'href' => null,
            ],
            [
                'id' => 'continuing-education',
                'title' => 'Educación Continua',
                'label' => 'Aprendizaje permanente',
                'description' => 'Actualiza tus competencias y fortalece tu desarrollo profesional con nuevas herramientas.',
                'image' => '/images/academic-offer/educacion-continua.webp',
                'image_position' => '50% 40%',
                'tone' => 'secondary',
                'href' => null,
            ],
            [
                'id' => 'languages',
                'title' => 'Idiomas',
                'label' => 'Comunicación y cultura',
                'description' => 'Amplía tus posibilidades académicas y profesionales aprendiendo un nuevo idioma.',
                'image' => '/images/academic-offer/idiomas.webp',
                'image_position' => '70% center',
                'tone' => 'highlight',
                'href' => null,
            ],
        ],
    ],
    'why_choose_us' => [
        'eyebrow' => 'Crece con nosotros',
        'title' => '¿Por qué estudiar en la EPG UNA Puno?',
        'description' => 'Da el siguiente paso en tu formación en una comunidad que conecta el conocimiento, la investigación y el desarrollo de nuestra región.',
        'reasons' => [
            [
                'id' => 'trajectory',
                'title' => 'Trayectoria que acompaña tu futuro',
                'description' => 'Una experiencia académica construida en la Universidad Nacional del Altiplano, al servicio de la formación de profesionales.',
            ],
            [
                'id' => 'research',
                'title' => 'Conocimiento que se convierte en investigación',
                'description' => 'Profundiza en tu especialidad y desarrolla propuestas que respondan a los desafíos de tu entorno.',
            ],
            [
                'id' => 'community',
                'title' => 'Compromiso con nuestra región',
                'description' => 'Forma parte de una comunidad de profesionales que contribuye al desarrollo científico y tecnológico del sur del Perú.',
            ],
        ],
        'numbers_title' => 'Nuestros números hablan',
        'numbers_description' => 'Una trayectoria que seguimos construyendo juntos.',
        'statistics' => [
            ['id' => 'experience', 'value' => '+44', 'label' => 'Años de experiencia'],
            ['id' => 'graduates', 'value' => '+25 000', 'label' => 'Egresados'],
            ['id' => 'programs', 'value' => '35+', 'label' => 'Programas activos'],
            ['id' => 'teachers', 'value' => '+800', 'label' => 'Docentes'],
        ],
    ],
];
