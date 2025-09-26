<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\UnitMeasurement;

class UnitMeasurementTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $unit_measurements = [
            ['key_sat' => 'E48', 'description' => 'Unidad de servicio', 'symbol' => 'Uds'],
            ['key_sat' => 'H87', 'description' => 'Pieza', 'symbol' => 'PZ'],
            ['key_sat' => 'XRO', 'description' => 'Rollo', 'symbol' => 'ROLL'],
            ['key_sat' => 'LTR', 'description' => 'Litro', 'symbol' => 'L'],
            ['key_sat' => 'GRM', 'description' => 'Gramo', 'symbol' => 'g'],
            ['key_sat' => 'CMT', 'description' => 'Centímetro', 'symbol' => 'cm'],
            ['key_sat' => 'KGM', 'description' => 'Kilogramo', 'symbol' => 'kg'],
            ['key_sat' => 'KT', 'description' => 'KIT', 'symbol' => 'KIT'],
            ['key_sat' => 'D63', 'description' => 'Libro', 'symbol' => 'LIB'],
            ['key_sat' => 'LEF', 'description' => 'Hoja', 'symbol' => 'HOJA'],
            ['key_sat' => 'XBX', 'description' => 'Caja', 'symbol' => 'CAJA'],
            ['key_sat' => 'X4G', 'description' => 'Caja de cartón', 'symbol' => 'CAJA']
        ];

        foreach ($unit_measurements as $unt_measurement) {
            UnitMeasurement::create([
                'key_sat' => $unt_measurement['key_sat'],
                'description' => $unt_measurement['description'],
                'symbol' => $unt_measurement['symbol']
            ]);
        }
    }
}
