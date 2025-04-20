<?php

declare(strict_types=1);

use Pest\Laravel\PendingRequest;

/**
 * Add Laravel-specific custom expectations and plugins
 */
expect()->extend('toBeRedirectedTo', function (string $uri) {
    return $this->hasHeader('Location', url($uri));
});

/**
 * Register custom Laravel setup and teardown operations
 */
beforeEach(function () {
    // Laravel-specific setup
    $this->withoutExceptionHandling();
    $this->withoutMiddleware();
});
