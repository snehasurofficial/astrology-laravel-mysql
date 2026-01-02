<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['name' => 'Hindi', 'code' => 'hi', 'is_active' => true, 'sort_order' => 1],
            ['name' => 'English', 'code' => 'en', 'is_active' => true, 'sort_order' => 2],
            ['name' => 'Bengali', 'code' => 'bn', 'is_active' => true, 'sort_order' => 3],
            ['name' => 'Telugu', 'code' => 'te', 'is_active' => true, 'sort_order' => 4],
            ['name' => 'Marathi', 'code' => 'mr', 'is_active' => true, 'sort_order' => 5],
            ['name' => 'Tamil', 'code' => 'ta', 'is_active' => true, 'sort_order' => 6],
            ['name' => 'Gujarati', 'code' => 'gu', 'is_active' => true, 'sort_order' => 7],
            ['name' => 'Kannada', 'code' => 'kn', 'is_active' => true, 'sort_order' => 8],
            ['name' => 'Malayalam', 'code' => 'ml', 'is_active' => true, 'sort_order' => 9],
            ['name' => 'Punjabi', 'code' => 'pa', 'is_active' => true, 'sort_order' => 10],
            ['name' => 'Urdu', 'code' => 'ur', 'is_active' => true, 'sort_order' => 11],
            ['name' => 'Odia', 'code' => 'or', 'is_active' => true, 'sort_order' => 12],
        ];

        foreach ($languages as $language) {
            DB::table('languages')->updateOrInsert(
                ['code' => $language['code']],
                array_merge($language, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
