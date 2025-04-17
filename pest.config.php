<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Pest Configuration
|--------------------------------------------------------------------------
|
| This configuration file enhances Pest testing framework with comprehensive
| settings for maximum test coverage and strict assertions.
|
*/

use Pest\Plugin;
use Pest\Plugins\Coverage;

return [
    /*
    |--------------------------------------------------------------------------
    | Coverage Configuration
    |--------------------------------------------------------------------------
    |
    | Configure coverage settings to ensure comprehensive test coverage.
    | Enforce minimum coverage thresholds and generate detailed reports.
    |
    */
    'coverage' => [
        // Enforce minimum coverage thresholds
        'min' => 100,

        // Generate HTML coverage report
        'html' => true,

        // Generate Clover XML report
        'clover' => true,

        // Path for coverage reports
        'output' => [
            'html' => 'coverage/html',
            'clover' => 'coverage/clover.xml',
        ],

        // Enforce coverage on all files
        'enforce_on_files' => [
            'src/**/*.php',
            'tests/**/*.php',
            '**/*.php',
        ],

        // Exclude certain paths from coverage
        'exclude' => [
            'vendor',
            'node_modules',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Test Configuration
    |--------------------------------------------------------------------------
    |
    | Configure test execution settings for optimal testing experience.
    |
    */
    'test' => [
        // Enforce strict assertions
        'strict' => true,

        // Enable parallel testing
        'parallel' => [
            'enabled' => true,
            'processes' => 4,
        ],

        // Configure retry settings for flaky tests
        'retry' => [
            'times' => 2,
            'sleep' => 1000,
        ],

        // Enable profiling for performance analysis
        'profile' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Provider Configuration
    |--------------------------------------------------------------------------
    |
    | Configure settings for test data providers to ensure comprehensive
    | test cases with varied input data.
    |
    */
    'datasets' => [
        // Enable strict type checking for datasets
        'strict_types' => true,

        // Cache datasets for performance
        'cache' => true,

        // Maximum dataset size
        'max_size' => 100,
    ],

    /*
    |--------------------------------------------------------------------------
    | Assertion Configuration
    |--------------------------------------------------------------------------
    |
    | Configure assertion behavior for strict testing.
    |
    */
    'assertions' => [
        // Enable strict assertion mode
        'strict' => true,

        // Configure custom assertion messages
        'custom_messages' => true,

        // Enable detailed failure messages
        'verbose_failures' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugin Configuration
    |--------------------------------------------------------------------------
    |
    | Configure Pest plugins for enhanced testing capabilities.
    |
    */
    'plugins' => [
        // Enable coverage plugin
        Coverage::class,

        // Add any additional plugins here
    ],
];
