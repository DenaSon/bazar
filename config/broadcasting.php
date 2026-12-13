<?php

return [
    'default' => env('BROADCAST_CONNECTION', 'null'),
    'connections' => [
        // Override Laravel's merged framework default for the removed service.
        'reverb' => null,
        'log' => ['driver' => 'log'],
        'null' => ['driver' => 'null'],
    ],
];
