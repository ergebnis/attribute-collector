<?php

declare(strict_types=1);

/**
 * Copyright (c) 2025-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/attribute-collector
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // ReflectionConstant is used from PHP 8.5 on only, where it is provided by PHP itself.
    ->ignoreErrorsOnPackage(
        'symfony/polyfill-php84',
        [
            ComposerDependencyAnalyser\Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    );
