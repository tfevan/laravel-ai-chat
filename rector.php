<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withSkip([
        __DIR__.'/app/Http/Controllers/Controller.php',
        __DIR__.'/app/Models/User.php',
        __DIR__.'/app/Providers/AppServiceProvider.php',
        __DIR__.'/database/factories/UserFactory.php',
        __DIR__.'/database/seeders/DatabaseSeeder.php',
        __DIR__.'/database/migrations/0001_01_01_*',
        __DIR__.'/routes/web.php',
        __DIR__.'/routes/console.php',
        __DIR__.'/tests/Feature/ExampleTest.php',
        __DIR__.'/tests/Unit/ExampleTest.php',
        __DIR__.'/tests/TestCase.php',
        __DIR__.'/tests/Pest.php',
    ])
    ->withPhpSets(php83: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
    );
