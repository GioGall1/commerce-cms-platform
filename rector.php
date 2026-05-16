<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use Rector\Config\RectorConfig;
use Rector\Doctrine\Set\DoctrineSetList;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Symfony\Set\SensiolabsSetList;
use Rector\Symfony\Set\SymfonySetList;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->paths([
        __DIR__ . '/config',
        __DIR__ . '/public',
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ]);
    $rectorConfig->parallel(seconds: 360);
    $rectorConfig->importNames();
    $rectorConfig->importShortClasses(false);
    $rectorConfig->symfonyContainerXml(__DIR__ . '/var/cache/dev/App_KernelDevDebugContainer.xml');

    $rectorConfig->skip([
        'ClassPropertyAssignToConstructorPromotionRector',
        'VarConstantCommentRector',
        'ReadOnlyPropertyRector',
        'ChangeOrIfReturnToEarlyReturnRector',
        'UnSpreadOperatorRector',
        'CatchExceptionNameMatchingTypeRector',
        'SplitDoubleAssignRector',
        'FinalizePublicClassConstantRector',
        'FlipTypeControlToUseExclusiveTypeRector',
        'PrivatizeLocalGetterToPropertyRector',
        'AddDefaultValueForUndefinedVariableRector',
    ]);
    $rectorConfig->sets([
        LevelSetList::UP_TO_PHP_81,
        SymfonySetList::SYMFONY_62,
        SymfonySetList::SYMFONY_CODE_QUALITY,
        SymfonySetList::SYMFONY_CONSTRUCTOR_INJECTION,
        SymfonySetList::ANNOTATIONS_TO_ATTRIBUTES,
        DoctrineSetList::ANNOTATIONS_TO_ATTRIBUTES,
        DoctrineSetList::GEDMO_ANNOTATIONS_TO_ATTRIBUTES,
        SensiolabsSetList::FRAMEWORK_EXTRA_61,

    ]);
};
