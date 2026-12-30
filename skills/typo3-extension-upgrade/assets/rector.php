<?php

/**
 * Rector configuration for TYPO3 v12/v13 extension upgrade
 *
 * Usage:
 *   ./vendor/bin/rector process --dry-run  # Preview changes
 *   ./vendor/bin/rector process            # Apply changes
 */

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\StaticCall\RemoveParentCallWithoutParentRector;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use Ssch\TYPO3Rector\Notifications\Christmas2026;
use Ssch\TYPO3Rector\Set\Typo3LevelSetList;
use Ssch\TYPO3Rector\Set\Typo3SetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/Classes',
        __DIR__ . '/Configuration',
        __DIR__ . '/Tests',
    ])
    ->withPHPStanConfigs([
        __DIR__ . '/phpstan.neon',
    ])
    ->withImportNames(removeUnusedImports: true)

    // PHP migrations up to the lowest PHP version that the extension supports.
    // Not LevelSetList::UP_TO_PHP_*: these sets are empty from Rector 2.9.7 on.
    ->withPhpSets(php82: true)

    ->withSets([
        // TYPO3 v12 migrations only
        // IMPORTANT: Don't use UP_TO_TYPO3_13 if extension supports both ^12.4 || ^13.4
        // v13 rules introduce v13-only APIs that break v12 compatibility:
        // - $GLOBALS['TYPO3_REQUEST']->getAttribute('frontend.user')
        // - $GLOBALS['TYPO3_REQUEST']->getAttribute('frontend.page.information')
        Typo3LevelSetList::UP_TO_TYPO3_12,

        // TYPO3 code quality and general improvements
        Typo3SetList::CODE_QUALITY,
        Typo3SetList::GENERAL,
    ])
    ->withSkip([
        __DIR__ . '/ext_emconf.php',
        __DIR__ . '/.Build',
        __DIR__ . '/vendor',

        // Not a migration: prints a donation notice and ends the run with exit code 1
        // (ssch/typo3-rector 2.16.0 and 3.19.0)
        Christmas2026::class,

        // Skip constructor promotion - keep explicit property declarations for clarity
        ClassPropertyAssignToConstructorPromotionRector::class,

        // Skip removing parent calls - may be needed for TYPO3 hooks
        RemoveParentCallWithoutParentRector::class,
    ]);
