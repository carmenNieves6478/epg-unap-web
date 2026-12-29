<?php

return [
    'hero' => [
        'eyebrow' => 'Programa de Educación Continua · PEC EPG',
        'title' => 'Educación Continua',
        'subtitle' => 'Unidad especializada que impulsa la formación en investigación científica, herramientas digitales modernas y análisis de datos para la comunidad académica y el público en general.',
        'image' => '/images/academic-offer/educacion-continua.webp',
        'stats' => [
            ['value' => '100 %', 'label' => 'Certificación digital EPG'],
            ['value' => 'Desde S/ 70', 'label' => 'Tarifa preferencial UNA Puno'],
            ['value' => '0171', 'label' => 'Código Banco de la Nación'],
        ],
    ],

    'overview' => [
        'eyebrow' => 'Propuesta formativa',
        'title' => 'Formación aplicada a la investigación',
        'description' => 'Diseñamos e implementamos cursos de especialización y talleres orientados a fortalecer competencias analíticas y tecnológicas con certificación de la Escuela de Posgrado.',
        'pillars' => [
            [
                'id' => 'pec-research',
                'label' => 'Metodología y datos',
                'title' => 'Formación integral en investigación',
                'description' => 'Capacitación en herramientas digitales y análisis de datos para estudiantes, docentes y profesionales.',
                'image' => '/images/continuing-education/formacion-investigacion.webp',
                'image_position' => 'center',
                'tone' => 'maroon',
                'href' => null,
            ],
            [
                'id' => 'pec-digital',
                'label' => 'Stata · Python · IA',
                'title' => 'Herramientas digitales modernas',
                'description' => 'Python, Stata, machine learning, análisis cuantitativo e inteligencia artificial aplicada a la ciencia.',
                'image' => '/images/continuing-education/herramientas-digitales.webp',
                'image_position' => 'center',
                'tone' => 'accent',
                'href' => null,
            ],
            [
                'id' => 'pec-impact',
                'label' => 'Publicación e impacto',
                'title' => 'Aporte a la producción científica',
                'description' => 'Fortalecimiento de competencias analíticas para elevar la calidad de la investigación en la región.',
                'image' => '/images/continuing-education/produccion-cientifica.webp',
                'image_position' => 'center',
                'tone' => 'blue',
                'href' => null,
            ],
        ],
        'audience_title' => '¿A quiénes está dirigido el PEC?',
        'audience' => [
            [
                'id' => 'students',
                'title' => 'Estudiantes EPG',
                'description' => 'Maestrandos y doctorandos que potencian su tesis e investigación.',
            ],
            [
                'id' => 'teachers',
                'title' => 'Docentes UNA Puno',
                'description' => 'Actualización continua en metodologías y herramientas digitales.',
            ],
            [
                'id' => 'researchers',
                'title' => 'Investigadores RENACYT',
                'description' => 'Especialización en análisis cuantitativo, Stata, Python e IA.',
            ],
            [
                'id' => 'public',
                'title' => 'Público en general',
                'description' => 'Egresados y profesionales interesados en certificación digital EPG.',
            ],
        ],
    ],

    'platform' => [
        'eyebrow' => 'Plataforma Virtual PEC',
        'title' => 'Explora cursos, eventos y certificados',
        'description' => 'Accede directamente a la Plataforma de Cursos & Eventos de la Escuela de Posgrado para consultar convocatorias abiertas, inscribirte y verificar o descargar tus certificados digitales.',
        'cta_label' => 'Ir a la Plataforma PEC',
        'cta_href' => 'https://curso.epg-unap.edu.pe/cursos/',
        'modules' => [
            [
                'id' => 'cursos',
                'title' => 'Cursos',
                'description' => 'Especialización en software científico, datos e IA.',
            ],
            [
                'id' => 'diplomados',
                'title' => 'Diplomados',
                'description' => 'Programas modulares de actualización profesional.',
            ],
            [
                'id' => 'workshops',
                'title' => 'Workshops',
                'description' => 'Talleres prácticos intensivos con casos reales.',
            ],
            [
                'id' => 'conferencias',
                'title' => 'Conferencias',
                'description' => 'Ponencias magistrales con especialistas invitados.',
            ],
            [
                'id' => 'webinars',
                'title' => 'Webinars',
                'description' => 'Sesiones virtuales abiertas a la comunidad académica.',
            ],
            [
                'id' => 'certificados',
                'title' => 'Buscar Certificados',
                'description' => 'Verificación y descarga 100 % digital de constancias.',
            ],
        ],
    ],

    'investment' => [
        'eyebrow' => 'Costos e inscripción',
        'title' => 'Tarifas y Formas de Pago',
        'description' => 'Los costos incluyen inscripción, derecho de enseñanza y certificación digital con respaldo de la Escuela de Posgrado de la UNA Puno.',
        'fees' => [
            ['category' => 'Estudiantes de la EPG UNA Puno', 'amount' => 'S/ 70.00', 'note' => 'Tarifa preferencial'],
            ['category' => 'Docentes de la UNA Puno', 'amount' => 'S/ 70.00', 'note' => 'Tarifa preferencial'],
            ['category' => 'Egresados de la Escuela de Posgrado', 'amount' => 'S/ 100.00', 'note' => 'Comunidad egresada'],
            ['category' => 'Público en general', 'amount' => 'S/ 120.00', 'note' => 'Externos y profesionales'],
        ],
        'fee_footnote' => 'El pago en ventanilla del Banco de la Nación incluye una comisión adicional de S/ 1.00.',
        'payment_channels' => [
            [
                'step' => '01',
                'title' => 'Banco de la Nación',
                'highlight' => 'Código de pago: 0171',
                'details' => [
                    'Acércate a ventanilla del Banco de la Nación e indica el código 0171.',
                    'Comisión adicional de ventanilla: S/ 1.00.',
                ],
            ],
            [
                'step' => '02',
                'title' => 'Pago presencial en Caja EPG',
                'highlight' => 'Horario: 8:00 a.m. – 5:00 p.m.',
                'details' => [
                    'Escuela de Posgrado — Segundo piso.',
                    'Ciudad Universitaria, Av. Floral Nº 1455, Puno.',
                ],
            ],
            [
                'step' => '03',
                'title' => 'Registro en Plataforma Virtual',
                'highlight' => 'Certificación 100 % digital',
                'details' => [
                    'Una vez realizado el pago, registra tu comprobante e inscripción en la plataforma virtual de cursos PEC.',
                ],
                'cta_label' => 'Ir a la Plataforma de Cursos PEC',
                'cta_href' => 'https://curso.epg-unap.edu.pe/cursos/',
            ],
        ],
    ],

    'courses' => [
        'eyebrow' => 'Convocatorias vigentes',
        'title' => 'Cursos y Especializaciones',
        'description' => 'Consulta las ediciones abiertas y accede al catálogo actualizado directamente en la plataforma del Programa de Educación Continua.',
        'platform_url' => 'https://curso.epg-unap.edu.pe/cursos/',
        'items' => [
            [
                'id' => 'stata-2027',
                'title' => 'Programación en Stata para la investigación científica',
                'category' => 'Análisis de Datos',
                'excerpt' => 'Curso de especialización en análisis de datos e inteligencia artificial, 8 sesiones virtuales con certificación digital.',
                'image' => '/images/news/especializacion-stata.webp',
                'image_alt' => 'Afiche del curso Programación en Stata para la investigación científica.',
                'detail' => '8 sesiones virtuales · Certificación digital',
            ],
        ],
    ],

    'contact' => [
        'eyebrow' => 'Atención al participante',
        'title' => '¿Tienes consultas sobre los cursos PEC?',
        'academic' => [
            'title' => 'Coordinación Académica',
            'phone' => '+51 929 838 643',
            'email' => 'pec@unap.edu.pe',
        ],
        'support' => [
            'title' => 'Soporte Técnico',
            'email' => 'soporte@unap.edu.pe',
            'platform_url' => 'https://curso.epg-unap.edu.pe/cursos/',
            'platform_label' => 'curso.epg-unap.edu.pe/cursos',
            'platform_services' => [
                'Cursos',
                'Diplomados',
                'Workshops',
                'Conferencias',
                'Webinars',
                'Buscar Certificados',
            ],
        ],
    ],
];
