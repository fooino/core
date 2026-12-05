<?php

namespace Fooino\Core\Tests;

use Fooino\Core\Providers\CoreServiceProvider;

abstract class TestCase extends \Orchestra\Testbench\TestCase
{
    /**
     * Register the package providers for the test application
     */
    protected function getPackageProviders(mixed $app): array
    {
        return [
            CoreServiceProvider::class,
        ];
    }
}
