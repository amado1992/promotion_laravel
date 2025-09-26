<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\BranchOffice;

class BranchOfficeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $branch_offices = [
            [
                'name' => 'Promospc',
                'serial' => 'C',
                'email' => 'promospc@gmail.com',
                'phone' => '5611757944',
                'whatsapp' => '5611757944',
                'cologne_id' => '78234',
                'location_id' => '364',
                'municipality_id' => '1698',
                'state_country_id' => '15',
                'country_id' => '1',
                'postal_code_id' => '14881'
            ], [
                'name' => 'GDL',
                'serial' => 'GDL',
                'email' => 'gdl@gmail.com',
                'phone' => '5611757944',
                'whatsapp' => '5611757944',
                'cologne_id' => '78234',
                'location_id' => '364',
                'municipality_id' => '1698',
                'state_country_id' => '15',
                'country_id' => '1',
                'postal_code_id' => '14881'
            ], [
                'name' => 'LEON E IRAPUATO ',
                'serial' => 'E',
                'email' => 'leon@gmail.com',
                'phone' => '5611757944',
                'whatsapp' => '5611757944',
                'cologne_id' => '78234',
                'location_id' => '364',
                'municipality_id' => '1698',
                'state_country_id' => '15',
                'country_id' => '1',
                'postal_code_id' => '14881'
            ], [
                'name' => 'MORELIA',
                'serial' => 'M',
                'email' => 'morelia@gmail.com',
                'phone' => '5611757944',
                'whatsapp' => '5611757944',
                'cologne_id' => '78234',
                'location_id' => '364',
                'municipality_id' => '1698',
                'state_country_id' => '15',
                'country_id' => '1',
                'postal_code_id' => '14881'
            ], [
                'name' => 'PTO. VALLARTA',
                'serial' => 'P',
                'email' => 'vallarta@gmail.com',
                'phone' => '5611757944',
                'whatsapp' => '5611757944',
                'cologne_id' => '78234',
                'location_id' => '364',
                'municipality_id' => '1698',
                'state_country_id' => '15',
                'country_id' => '1',
                'postal_code_id' => '14881'
            ]];

        foreach ($branch_offices as $branch) {
            BranchOffice::create([
                'name' => $branch['name'],
                'serial' => $branch['serial'],
                'email' => $branch['email'],
                'phone' => $branch['phone'],
                'whatsapp' => $branch['whatsapp'],
                'cologne_id' => $branch['cologne_id'],
                'location_id' => $branch['location_id'],
                'municipality_id' => $branch['municipality_id'],
                'state_country_id' => $branch['state_country_id'],
                'country_id' => $branch['country_id'],
                'postal_code_id' => $branch['postal_code_id']
            ]);
        }
    }
}
