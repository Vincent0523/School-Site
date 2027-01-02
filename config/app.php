<?php

return [

    'name' => env('APP_NAME', 'Drobo SHS'),

    'env' => env('APP_ENV', 'production'),

    'debug' => (bool) env('APP_DEBUG', false),

    'url' => env('APP_URL', 'http://localhost'),

    'timezone' => 'Africa/Accra',

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | School Details — Drobo Senior High School
    |--------------------------------------------------------------------------
    */

        'school' => [
        'name' => 'Drobo Senior High School',
        'short_name' => 'Drobo SHS',
        'motto' => 'Discendo et Laborando Vivimus',
        'motto_en' => 'Learning and Working',
        'founded' => 'January 21, 1966',
        'type' => 'Mixed (Boys and Girls)',
        'address' => 'P.O. Box 31, Drobo, Bono Region',
        'district' => 'Jaman South District',
        'region' => 'Bono Region',
        'phone' => '0531222845',
        'email' => 'droboshs@ges.gov.gh',
        'headmaster' => 'Mr. Asiedu Boakui',
        'asst_academics' => 'Mr. Arthur',
        'asst_admin' => 'Mr. Alhasan',
        'hours' => '7:30 AM – 2:30 PM',
        'logo' => 'images/logo.png',
        'students_total' => 2400,
        'students_male' => 1500,
        'students_female' => 900,
        'staff_teaching' => 150,
        'staff_non_teaching' => 55,
        'pioneer_students' => 70,   // placeholder — change if known
        'pioneer_teachers' => 5,    // placeholder — change if known
        'programmes' => [
            'General Arts',
            'General Science',
            'Business',
            'Visual Arts',
            'Home Economics',
            'Fashion',
        ],
        'history' => 'Drobo Senior High School was established on January 21, 1966, in Drobo, Jaman South District of the Bono Region. Since its founding, the school has grown into a mixed second-cycle institution committed to academic excellence, discipline and practical skills development under the motto "Discendo et Laborando Vivimus" (Learning and working).',
        'vision' => 'To be the leading senior high school in the Bono Region, producing well-rounded graduates who excel academically and contribute meaningfully to society.',
        'mission' => 'To deliver quality secondary education that builds knowledge, character and practical skills, preparing students for the WASSCE and life beyond.',
        'achievements' => [
            'NSMQ Regional Success: Won the National Science and Maths Quiz (NSMQ) Brong Ahafo regional competition in 2017.',
            'National Stage Appearances: Competed in the NSMQ national preliminaries (including 2020 against Sunyani SHS and Sacred Heart SHS).',
            'Bono Regional Contests: Recorded strong regional contest wins, including finishing ahead of regional peers in a Bono NSMQ contest (27 points).',
            'University Placement: Around 58% university acceptance, with strong regional recognition.',
        ],
        'admission_requirements' => [
    'BECE Result',
    'Placement Form',
    'Completed JHS education',
],
    ],

];