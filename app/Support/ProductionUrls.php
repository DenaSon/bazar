<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;

final class ProductionUrls
{
    public static function configure(): void
    {
        if (! app()->isProduction()) {
            return;
        }

        // Do not derive the public origin from untrusted forwarding headers.
        $origin = config('app.url');
        $assetOrigin = config('app.asset_url');

        URL::forceHttps();

        if (is_string($origin) && str_starts_with($origin, 'https://')) {
            URL::useOrigin($origin);
        }

        URL::useAssetOrigin(
            is_string($assetOrigin) && str_starts_with($assetOrigin, 'https://')
                ? $assetOrigin
                : null,
        );
    }
}
