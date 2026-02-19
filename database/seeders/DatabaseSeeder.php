<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);
        // Create default user ONLY if not exists
            $user = User::firstOrCreate([
                'first_name'  => 'Super',
                'middle_name' => null,
                'last_name'   => 'Admin',
                'user_name'   => 'superadmin',
                'user_code'   => 'U001',
                'status'      => 'Y',

                'mobile_no'   => '9999999999',
                'email'       => 'admin@admin.com',
                'password'    => bcrypt('123456'),

                'created_by'  => null,
                'last_modified_by' => null,
            ]);
        // Assign the "Super Admin" role to the created user
        $user->assignRole('Super Admin');
        // Run additional seeders
        $this->call([
            CountrySeeder::class,
            MailTemplateSeeder::class,
            PlanSeeder::class,
            LanguageSeeder::class,
            SkillSeeder::class,
            PaymentGatewaySeeder::class,
            StatesTableSeeder::class,
            CitiesTableOneSeeder::class,
            CitiesTableTwoSeeder::class,
            CitiesTableThreeSeeder::class,
            CitiesTableFourSeeder::class,
            CitiesTableFiveSeeder::class,
            CouponSeeder::class,
        ]);

    }
}
