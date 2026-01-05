<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'Face Reading',
            'Palm Reading',
            'Gems Stone Guidance',
            'Tarot Reading',
            'Numerology',
            'Vastu Shastra',
            'Horoscope Reading',
            'Kundli Matching',
            'Career Counseling',
            'Love & Relationship',
            'Vedic Astrology',
            'Palmistry',
            'Prashna Kundali',
            'Muhurat',
            'Lal Kitab',
            'KP Astrology',
            'Nadi Astrology',
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'name' => $skill,
                'slug' => Str::slug($skill),
                'status' => true,
            ]);
        }
    }
}
