<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\ClassMethod\LocallyCalledStaticMethodToNonStaticRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;
use Rector\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withSkip([
        __DIR__ . '/tests/TestApplication',
        // Public API and BC for extenders: a patch release must not change signatures.
        RemoveUnusedPublicMethodParameterRector::class,
        // Public API and BC for extenders: a narrower return type breaks subclasses that override the method.
        NarrowObjectReturnTypeRector::class,
        // Public API and BC for extenders: readonly classes change inheritance and mutation rules, not for a patch release.
        ReadOnlyClassRector::class,
        // Public API and BC for extenders: turning a public static method into an instance method breaks every caller.
        LocallyCalledStaticMethodToNonStaticRector::class,
    ])
    ->withPhpSets()
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        earlyReturn: true,
    );
