<?php

declare(strict_types=1);

namespace Atendwa\SmsReader\Tests;

use Atendwa\SmsReader\SmsReaderServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Override;

class TestCase extends Orchestra
{
    #[Override]
    protected function getPackageProviders($app): array
    {
        return [SmsReaderServiceProvider::class];
    }
}
