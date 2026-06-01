<?php

return [
    /*
     * Job Matching Configuration
     */
    'match_score_threshold' => env('MATCH_SCORE_THRESHOLD', 70),
    
    'matching' => [
        'field_of_study_weight' => env('FIELD_OF_STUDY_WEIGHT', 50),
        'education_level_weight' => env('EDUCATION_LEVEL_WEIGHT', 20),
        'skills_weight' => env('SKILLS_WEIGHT', 30),
    ],

    /*
     * File Upload Configuration
     */
    'uploads' => [
        'documents' => [
            'max_size' => 5120, // 5MB in KB
            'allowed_types' => ['pdf', 'doc', 'docx'],
        ],
        'profiles' => [
            'max_size' => 2048, // 2MB in KB
            'allowed_types' => ['jpg', 'jpeg', 'png', 'gif'],
        ],
    ],

    /*
     * Email Notification Configuration
     */
    'notifications' => [
        'enabled' => true,
        'send_on_threshold' => env('MATCH_SCORE_THRESHOLD', 70),
    ],
];
