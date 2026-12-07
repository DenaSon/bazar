<?php

namespace App\Providers;

use Laravel\Horizon\HorizonServiceProvider;

class QueueInfrastructureServiceProvider extends HorizonServiceProvider
{
    protected function registerRoutes(): void
    {
        // Worker and supervisor commands only. No dashboard or operational API.
    }
}
