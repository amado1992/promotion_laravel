<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Category;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $categories = [
            ['key' => 'BANDERA', 'name' => 'Bandera'],
            ['key' => 'ELECTRICO', 'name' => 'Eléctrico'],
            ['key' => 'CARPA', 'name' => 'Carpa'],
            ['key' => 'HIELERA', 'name' => 'Hielera'],
            ['key' => 'STAND', 'name' => 'Stand'],
            ['key' => 'INFLABLE', 'name' => 'Inflable'],
            ['key' => 'UNIFORME', 'name' => 'Uniforme'],
            ['key' => 'PROMOCIONAL', 'name' => 'Promocional'],
            ['key' => 'OTRO', 'name' => 'Otro']
        ];

        foreach ($categories as $category) {
            Category::create([
                'key' => $category['key'],
                'name' => $category['name']
            ]);
        }
    }
}
