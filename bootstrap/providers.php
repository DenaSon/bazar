<?php

use App\Providers\AppServiceProvider;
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
];
