<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Filesystem\Filesystem;
class ImageService
{
    protected $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function process($file)
    {
        $image = $this->manager->read($file->getRealPath());

        return [
            'thumb' => $this->resize($image, 300, 300),
            'medium' => $this->resize($image, 600, 400),
            'large' => $this->resize($image, 960, 600),
        ];
    }

    private function resize($image, $width, $height)
    {
        $clone = clone $image;

        return $clone
            ->resize($width, $height)
            ->toWebp(80);
    }
}
