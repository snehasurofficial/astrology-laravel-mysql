<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductGrade;

class ProductGradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = ['A', 'B', 'C'];
        foreach ($grades as $grade) {
            ProductGrade::firstOrCreate(['name' => $grade]);
        }
    }
}
