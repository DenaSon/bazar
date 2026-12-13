<?php

namespace App\Http\Controllers;

use App\Actions\Listings\ListingImages;
use App\Models\Listing;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListingImageController
{
    public function __invoke(Listing $listing, int $media, ListingImages $images): StreamedResponse
    {
        Gate::authorize('view', $listing);
        $record = $images->query($listing)->findOrFail($media);
        abort_unless(isset(ListingImages::MIME_EXTENSIONS[$record->mime_type]), 404);
        $disk = Storage::disk(ListingImages::DISK);
        $path = $record->getPathRelativeToRoot();
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, $record->file_name, [
            'Content-Type' => $record->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }
}
