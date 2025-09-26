<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Common\Database\Seeders\CommonDatabaseSeeder;
use Modules\Configuration\Database\Seeders\ConfigurationDatabaseSeeder;
use Modules\Inventory\Database\Seeders\InventoryDatabaseSeeder;
use Modules\Inventory\Database\Seeders\PhysicalStatuTableSeeder;
use Modules\Product\Database\Seeders\BrandTableSeeder;
use Modules\Product\Database\Seeders\CategoryTableSeeder;
use Modules\Product\Database\Seeders\ProductDatabaseSeeder;
use Modules\User\Database\Seeders\UserDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if ($this->command->confirm('Do you wish to fresh migration before seeding, it will clear all old data ?')) {
            // Call the php artisan migrate:refresh
            $this->command->call('migrate:fresh');
            $this->command->warn("Data cleared, starting from blank database.");
        }

        $this->call(CommonDatabaseSeeder::class);
        $this->call(ConfigurationDatabaseSeeder::class);
        $this->call(UserDatabaseSeeder::class);
        $this->call(BrandTableSeeder::class);
        $this->call(CategoryTableSeeder::class);
        $this->call(PhysicalStatuTableSeeder::class);
        $this->call(InventoryDatabaseSeeder::class);
        //$this->call(ProductDatabaseSeeder::class);
    }
}
