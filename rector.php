<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php83\Rector\ClassMethod\AddOverrideAttributeToOverriddenMethodsRector;

$sourceDir = is_dir(__DIR__ . '/app') ? 'app' : (is_dir(__DIR__ . '/src') ? 'src' : null);

$candidatePaths = [];
if ($sourceDir !== null)
{
    $candidatePaths[] = __DIR__ . '/' . $sourceDir;
}
$candidatePaths = array_merge($candidatePaths, [
    __DIR__ . '/bootstrap',
    __DIR__ . '/config',
    __DIR__ . '/database',
    __DIR__ . '/packages',
    __DIR__ . '/resources',
    __DIR__ . '/routes',
    __DIR__ . '/scripts',
    __DIR__ . '/tests',
]);

$existingPaths = array_filter($candidatePaths, 'is_dir');

return RectorConfig::configure()
    ->withPaths($existingPaths)
    ->withSkip([
    __DIR__ . '/vendor',
    __DIR__ . '/storage',
    __DIR__ . '/bootstrap/cache',
    ])
    ->withPreparedSets(
        deadCode: true, // enable this...
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
        earlyReturn: true,
        strictBooleans: true,
    )
    ->withPhpSets();
    // Parallel processing
    ->withParallel(240);
    ->withMemoryLimit('2G')
    // Important: do not use the same rule twice
    // ->with(AddOverrideAttributeToOverriddenMethodsRector::class)

;
