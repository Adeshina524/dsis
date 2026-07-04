<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Answer scale label sets
    |--------------------------------------------------------------------------
    | Each subscale references one of these. The survey Blade view uses the
    | correct labels per section while the scoring service always works with
    | raw 1–5 integers regardless of which label set was shown.
    */

    'scales' => [
        'frequency' => [
            1 => 'Never',
            2 => 'Almost Never',
            3 => 'Sometimes',
            4 => 'Fairly Often',
            5 => 'Very Often',
        ],
        'intensity' => [
            1 => 'Not at all',
            2 => 'Rarely',
            3 => 'Sometimes',
            4 => 'Often',
            5 => 'Most of the time',
        ],
        'severity' => [
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Very High',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Subscales
    |--------------------------------------------------------------------------
    | reverse: true  → high response = bad for wellbeing → score = 6 - raw
    | reverse: false → high response = good for wellbeing → score = raw
    */

    'subscales' => [

        'psychological' => [
            'label' => 'Psychological Wellbeing',
            'description' => 'The following questions ask about your feelings and experiences over the past month.',
            'scale' => 'frequency',
            'items' => [
                [
                    'key' => 'ps01',
                    'text' => 'How often have you been upset because of something that happened unexpectedly?',
                    'reverse' => true,
                ],
                [
                    'key' => 'ps02',
                    'text' => 'How often have you felt unable to control the important things in your life?',
                    'reverse' => true,
                ],
                [
                    'key' => 'ps03',
                    'text' => 'How often have you felt nervous and stressed?',
                    'reverse' => true,
                ],
                [
                    'key' => 'ps04',
                    'text' => 'How often have you felt confident about your ability to handle your personal problems?',
                    'reverse' => false,
                ],
                [
                    'key' => 'ps05',
                    'text' => 'How often have you felt that things were going your way?',
                    'reverse' => false,
                ],
                [
                    'key' => 'ps06',
                    'text' => 'How often have you found that you could not cope with all the things you had to do?',
                    'reverse' => true,
                ],
                [
                    'key' => 'ps07',
                    'text' => 'How often have you been able to control irritations in your life?',
                    'reverse' => false,
                ],
                [
                    'key' => 'ps08',
                    'text' => 'How often have you felt that you were on top of things?',
                    'reverse' => false,
                ],
                [
                    'key' => 'ps09',
                    'text' => 'How often have you been angered because of things that happened outside of your control?',
                    'reverse' => true,
                ],
                [
                    'key' => 'ps10',
                    'text' => 'How often do you feel overwhelmed?',
                    'reverse' => true,
                ],
            ],
        ],

        'agitation' => [
            'label' => 'Stress & Agitation',
            'description' => 'Please indicate how much each statement applied to you over the past week.',
            'scale' => 'intensity',
            'items' => [
                [
                    'key' => 'ag01',
                    'text' => 'I find it hard to wind down after activities.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ag02',
                    'text' => 'I tend to over-react to situations.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ag03',
                    'text' => 'I feel that I am using a lot of nervous energy.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ag04',
                    'text' => 'I find myself becoming impatient when delayed (e.g. traffic, queues).',
                    'reverse' => true,
                ],
                [
                    'key' => 'ag05',
                    'text' => 'I feel agitated.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ag06',
                    'text' => 'I find it difficult to relax.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ag07',
                    'text' => 'I find it difficult to tolerate interruptions or disturbances.',
                    'reverse' => true,
                ],
            ],
        ],

        'academic' => [
            'label' => 'Academic Stressors',
            'description' => 'Rate how much each of the following currently affects your academic wellbeing.',
            'scale' => 'severity',
            'items' => [
                [
                    'key' => 'ac01',
                    'text' => 'Volume of schoolwork and assignments.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ac02',
                    'text' => 'Difficulty level of exams and tests.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ac03',
                    'text' => 'Fear of failure or poor academic grades.',
                    'reverse' => true,
                ],
                [
                    'key' => 'ac04',
                    'text' => 'Poor internet or connectivity for accessing online learning resources.',
                    'reverse' => true,
                ],
            ],
        ],

        'financial' => [
            'label' => 'Financial Wellbeing',
            'description' => 'Rate how much each of the following currently affects your financial wellbeing.',
            'scale' => 'severity',
            'items' => [
                [
                    'key' => 'fi01',
                    'text' => 'Financial constraints affecting your ability to participate fully in academic activities.',
                    'reverse' => true,
                ],
            ],
        ],

        'physical' => [
            'label' => 'Physical Wellbeing',
            'description' => 'Rate how much each of the following currently affects your physical wellbeing.',
            'scale' => 'severity',
            'items' => [
                [
                    'key' => 'ph01',
                    'text' => 'Lack of time for rest, recreation, or personal activities due to academic demands.',
                    'reverse' => true,
                ],
            ],
        ],

        'social' => [
            'label' => 'Social & Future Wellbeing',
            'description' => 'Rate how much each of the following currently affects your social and personal outlook.',
            'scale' => 'severity',
            'items' => [
                [
                    'key' => 'so01',
                    'text' => 'Uncertainty about future employment prospects after graduation.',
                    'reverse' => true,
                ],
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Subscale weights for composite score
    |--------------------------------------------------------------------------
    | Note: psychological and agitation are both psychological constructs.
    | They are scored separately then averaged together into one
    | psychological_score before the composite is calculated.
    | Weights below apply to the five final subscale scores.
    */

    'weights' => [
        'psychological' => 0.30,  // PSS-10 + agitation combined carry more weight
        'academic'      => 0.25,
        'financial'     => 0.20,
        'physical'      => 0.15,
        'social'        => 0.10,
    ],

];