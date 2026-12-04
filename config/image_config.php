<?php
return [
    'upload_dir' => 'img/uploads/',
    'allowed_types' => ['jpg', 'jpeg', 'png', 'gif'],
    'max_size' => 5120, // 5MB
    'quality' => 80,
    'sizes' => [
        'thumbnail' => [
            'width' => 300,
            'height' => 200,
            'crop' => true
        ],
        'medium' => [
            'width' => 800,
            'height' => 600,
            'crop' => false
        ],
        'large' => [
            'width' => 1200,
            'height' => 800,
            'crop' => false
        ]
    ]
];
