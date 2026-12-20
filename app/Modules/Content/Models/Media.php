<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Models\User;
use App\Modules\Content\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Throwable;

/** A file in the media library (images used on the site). */
class Media extends Model
{
    use Auditable;

    protected $table = 'media';

    protected $fillable = ['name', 'path', 'disk', 'alt', 'mime_type', 'size', 'uploaded_by'];

    protected static function booted(): void
    {
        static::saving(function (Media $media) {
            if (blank($media->disk)) {
                $media->disk = 'public';
            }

            if (blank($media->name) && filled($media->path)) {
                $media->name = pathinfo($media->path, PATHINFO_BASENAME);
            }

            // Read type and size from the stored file whenever the file changes.
            if ($media->isDirty('path') && filled($media->path)) {
                try {
                    $media->mime_type = Storage::disk($media->disk)->mimeType($media->path) ?: null;
                    $media->size = Storage::disk($media->disk)->size($media->path);
                } catch (Throwable) {
                    // File info is only nice to have.
                }
            }

            if ($media->uploaded_by === null && auth()->check()) {
                $media->uploaded_by = auth()->id();
            }
        });
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => MediaUrl::for($this->path, $this->disk ?: 'public'));
    }
}
