<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\Set\PHPUnitSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/examples',
        __DIR__ . '/lib',
        __DIR__ . '/test',
    ])
    ->withSets([
        PHPUnitSetList::COMPOSER_BASED,
    ])
    // uncomment to reach your current PHP version
    ->withPhpSets()
    ->withComposerBased(twig: true)
    ->withTypeCoverageLevel(0)
    ->withDeadCodeLevel(0)
    ->withCodeQualityLevel(0);
