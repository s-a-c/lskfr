<?php

declare(strict_types=1);

return [
    'profile' => true,
    'parallel' => [
        'processes' => 4,
    ],
    'coverage' => [
        'enabled' => true,
        'min' => 80.0,
        'showOnlySummary' => true,
    ],
    'bail' => true,
    'retry' => 3,
];
