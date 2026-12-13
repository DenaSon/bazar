<?php

use App\Providers\AppServiceProvider;
use App\Providers\QueueInfrastructureServiceProvider;
use Laravel\Fortify\FortifyServiceProvider;
use Laravel\Reverb\ApplicationManagerServiceProvider;
use Laravel\Reverb\ReverbServiceProvider;
use Laravel\Sanctum\SanctumServiceProvider;
use Laravel\Scout\ScoutServiceProvider;
use Laravel\Sentinel\SentinelServiceProvider;
use Spatie\Activitylog\ActivitylogServiceProvider;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;
use Spatie\Permission\PermissionServiceProvider;
use Spatie\Sitemap\SitemapServiceProvider;
use Spatie\Translatable\TranslatableServiceProvider;

return [
    AppServiceProvider::class,
    PermissionServiceProvider::class,
    ActivitylogServiceProvider::class,
    MediaLibraryServiceProvider::class,
    SitemapServiceProvider::class,
    TranslatableServiceProvider::class,
    ScoutServiceProvider::class,
    FortifyServiceProvider::class,
    SanctumServiceProvider::class,
    SentinelServiceProvider::class,
    QueueInfrastructureServiceProvider::class,
    ApplicationManagerServiceProvider::class,
    ReverbServiceProvider::class,
];
