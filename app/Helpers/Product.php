<?php

use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\AddressBook;
use App\Models\Service;

use App\Models\Settings;

if (!function_exists('createSlug')) {
    function createSlug($name, $model)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;

        $count = 1;
        while ($model::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }
}
