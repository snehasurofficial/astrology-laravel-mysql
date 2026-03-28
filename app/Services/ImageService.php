<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Re-read from path each time to avoid mutated state between sizes.
     */
    public function process(string $realPath): array
    {
        return [
            'thumb'  => $this->resize($realPath, 300, 300),
            'medium' => $this->resize($realPath, 600, 600),
            'large'  => $this->resize($realPath, 800, 800),
        ];
    }

    /**
     * Returns processed WebP bytes as a string.
     */
    public function resize(string $realPath, int $width, int $height, int $quality = 82): string
    {
        return (string) $this->manager
            ->read($realPath)
            ->cover($width, $height)   // cover = crop to exact ratio, no stretching
            ->toWebp($quality);
    }
}
