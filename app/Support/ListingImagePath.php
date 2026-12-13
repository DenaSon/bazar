<?php

namespace App\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator;

class ListingImagePath extends DefaultPathGenerator
{
    protected function getBasePath(Media $media): string
    {
        $key = $media->getCustomProperty('storage_key');

        if (! is_string($key) || ! Str::isUuid($key)) {
            throw new InvalidArgumentException('Invalid listing image storage key.');
        }

        return $key;
    }
}
