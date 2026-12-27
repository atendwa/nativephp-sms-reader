<?php

declare(strict_types=1);

namespace Atendwa\SmsReader;

use Illuminate\Support\ServiceProvider;
use Override;

class SmsReaderServiceProvider extends ServiceProvider
{
    #[Override]
    public function register(): void
    {
        $this->app->singleton('sms-reader', fn (): SmsReader => new SmsReader);
    }
}
