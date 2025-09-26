<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Product;

class ProductDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $products = [
            ['name' => '', 'description' => '', 'material_description' => '', 'category' => null],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
