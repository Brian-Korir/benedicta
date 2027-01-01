<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SchoolStructureSeeder::class,
            DemoLearnerSeeder::class,
            FinanceSeeder::class,
            FinanceTransactionSeeder::class,
            TeacherPortalSeeder::class,
            AuthSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
