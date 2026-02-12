<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RattiCarat;

class RattiCaratSeeder extends Seeder
{
    public function run(): void
    {
        RattiCarat::updateOrCreate(
            ['id' => 1],
            [
                'ratti' => 1, // 1 ratti
                'carat' => 0.91, // 1 ratti = 0.2 carat (example value)
                'amount' => 1000 // default price per ratti (example value)
            ]
        );
    }
}
