<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $organizations = [
            ['name' => 'Edelgive'],
            ['name' => 'EngenderHealth'],
            ['name' => 'FPAI'],
            ['name' => 'FRHSI'],
            ['name' => 'Population Council Institute'],
            ['name' => 'ICRW'],
            ['name' => 'MTV'],
            ['name' => 'IPAS'],
            ['name' => 'Others'],
           
        ];

        DB::table('organizations')->insert($organizations);
    }
}
