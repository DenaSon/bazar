<?php

use App\Providers\AppServiceProvider;
use Laravel\Fortify\FortifyServiceProvider;
use Laravel\Sanctum\SanctumServiceProvider;
use Laravel\Scout\ScoutServiceProvider;
use Spatie\Activitylog\ActivitylogServiceProvider;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;
use Spatie\Permission\PermissionServiceProvider;
use Spatie\Sitemap\SitemapServiceProvider;

return [
    AppServiceProvider::class,
    PermissionServiceProvider::class,
    ActivitylogServiceProvider::class,
    MediaLibraryServiceProvider::class,
    SitemapServiceProvider::class,
    ScoutServiceProvider::class,
    FortifyServiceProvider::class,
    SanctumServiceProvider::class,
];
