<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'plan_name' => 'Free Trial',
                'plan_hour' => 3,
                'plan_amount' => 0.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => null,
                'plan_validity' => 3,
                'extra_hour_charges' => 0.00,
                'plan_description' => '3 hours for 3 days',
                'status' => 1,
            ],
            [
                'plan_name' => '5 Hours',
                'plan_hour' => 5,
                'plan_amount' => 50.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 50.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 11.00,
                'plan_description' => '5 hours per month <span>@ USD 10/hour</span>',
                'status' => 1,
            ],
            [
                'plan_name' => '10 Hours',
                'plan_hour' => 10,
                'plan_amount' => 90.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 90.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 10.00,
                'plan_description' => '10 hours per month <span>@ USD 9/hour</span>',
                'status' => 1,
            ],
            [
                'plan_name' => '20 Hours',
                'plan_hour' => 20,
                'plan_amount' => 160.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 160.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 9.00,
                'plan_description' => '20 hours per month <span>@ USD 8/hour</span>',
                'status' => 1,
            ],
            [
                'plan_name' => '40 Hours',
                'plan_hour' => 40,
                'plan_amount' => 280.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 280.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 8.00,
                'plan_description' => '40 hours per month <span>@ USD 7/hour</span>',
                'status' => 1,
            ],
            [
                'plan_name' => '60 Hours',
                'plan_hour' => 60,
                'plan_amount' => 360.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 360.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 7.00,
                'plan_description' => '60 hours per month <span>@ USD 6/hour</span>',
                'status' => 1,
            ],
            [
                'plan_name' => 'Half-Time Dedicated Assistant (Full)',
                'plan_hour' => 176,
                'plan_amount' => 800.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 800.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 5.00,
                'plan_description' => '8 hours a day for 5 days a week. Any business hour...',
                'status' => 1,
            ],
            [
                'plan_name' => 'Pay & Go',
                'plan_hour' => 0,
                'plan_amount' => 0.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => null,
                'plan_validity' => 30,
                'extra_hour_charges' => 0.00,
                'plan_description' => 'Pay & Go',
                'status' => 1,
            ],
            [
                'plan_name' => 'Half-Time Dedicated Assistant (Part)',
                'plan_hour' => 88,
                'plan_amount' => 500.00,
                'plan_discount' => 0.00,
                'plan_sale_price' => 500.00,
                'plan_validity' => 30,
                'extra_hour_charges' => 6.00,
                'plan_description' => '4 hours a day for 5 days a week. Any business hours.',
                'status' => 1,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::firstOrCreate(
                ['plan_name' => $plan['plan_name']], // unique check
                $plan
            );
        }
    }
}
