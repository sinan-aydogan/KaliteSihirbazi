<?php

namespace App\Support\Media;

use Illuminate\Support\Facades\URL;
use Spatie\MediaLibrary\Support\UrlGenerator\DefaultUrlGenerator;

/**
 * Files on the private disk get a signed link that works only for signed-in
 * users. Controllers hand links out after their own permission checks, so a
 * file cannot be reached by guessing its number. The link is the same all
 * day (browser cache) and ends with the next day.
 */
class PrivateUrlGenerator extends DefaultUrlGenerator
{
    public const DISK = 'private_media';

    public function getUrl(): string
    {
        $disk = $this->conversion ? $this->media->conversions_disk : $this->media->disk;
        if ($disk !== self::DISK) {
            return parent::getUrl();
        }

        return url(URL::temporarySignedRoute('media-file.show', now()->addDay()->endOfDay(), array_filter([
            'media' => $this->media->getKey(),
            'name' => $this->media->file_name,
            'conversion' => $this->conversion?->getName(),
        ]), absolute: false));
    }
}
