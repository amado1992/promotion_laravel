<?php

namespace Modules\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Inventory\Models\PhysicalStatu;

class PhysicalStatuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $physical_status = [
            ['key' => 'GOOD_STATE', 'name' => 'Buen estado'],
            ['key' => 'NEW_O', 'name' => 'Nuevo'],
            ['key' => 'NEW_A', 'name' => 'Nueva'],
            ['key' => 'REGULAR_STATE', 'name' => 'Regular estado'],
            ['key' => 'COMPLETE', 'name' => 'Completo'],
            ['key' => 'INCOMPLETE', 'name' => 'Incompleto'],
            ['key' => 'USED_ABUSED_A', 'name' => 'Usada y maltratada'],
            ['key' => 'USED_ABUSED_O', 'name' => 'Usado y maltratado'],
            ['key' => 'BATTERED_BROKEN_A', 'name' => 'Maltratada y rota'],
            ['key' => 'BATTERED_BROKEN_O', 'name' => 'Maltratado y roto'],
            ['key' => 'ABUSED_A', 'name' => 'Maltratada'],
            ['key' => 'ABUSED_O', 'name' => 'Maltratado'],
            ['key' => 'DAMAGED_A', 'name' => 'Dañada'],
            ['key' => 'DAMAGED_O', 'name' => 'Dañado'],
            ['key' => 'OTRO', 'name' => 'Otro']
        ];

        foreach ($physical_status as $row) {
            PhysicalStatu::create([
                'key' => $row['key'],
                'name' => $row['name']
            ]);
        }
    }
}
