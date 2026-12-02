<?php

declare(strict_types=1);

return [
    'date_format' => 'd-m-Y',
    'upload_path' => env('UPLOAD_PATH', 'uploads'),
    'max_upload_kb' => 2048,
    'recovery_days' => 90,
];
