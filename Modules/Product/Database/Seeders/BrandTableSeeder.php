<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Brand;

class BrandTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $brands = [
            ['key' => 'E_PURA', 'name' => 'E-pura'],
            ['key' => 'GATORLYTE', 'name' => 'Gatorlyte'],
            ['key' => 'VARIOS', 'name' => 'Varios'],
            ['key' => 'PEPSI', 'name' => 'Pepsi'],
            ['key' => 'GATORADE', 'name' => 'Gatorade'],
            ['key' => 'SQUIRT', 'name' => 'Squirt'],
            ['key' => '7UP', 'name' => '7UP'],
            ['key' => 'NCBS', 'name' => 'NCBS'],
            ['key' => 'JARRITOS', 'name' => 'Jarritos'],
            ['key' => 'OTRO', 'name' => 'Otro']
        ];

        foreach ($brands as $brand) {
            Brand::create([
                'key' => $brand['key'],
                'name' => $brand['name']
            ]);
        }
    }
}
