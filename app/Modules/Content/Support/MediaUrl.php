<?php

namespace App\Modules\Content\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    /**
     * Turns a stored image value into a URL for the browser.
     *  - "https://..." stays as it is
     *  - "/assets/img/x.png" (a file inside /public) becomes a full URL of this site
     *  - "showcase/x.png" (uploaded in the admin) becomes /storage/showcase/x.png
     */
    public static function for(?string $path, string $disk = 'public'): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return url($path);
        }

        return Storage::disk($disk)->url($path);
    }
}
