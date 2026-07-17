<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeviceGateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('devicegate')->truncate();
        
        $data = [
            ['id' => 24, 'name' => 'Reader Face', 'number' => 1, 'flagstatus' => 1, 'type' => 50, 'sn' => 'AYTL17165119', 'ip' => '192.168.110.130', 'nodeid' => 3, 'description' => 'Face', 'groupid' => 0, 'stat' => 0, 'Lift1' => 0, 'Lift2' => 0, 'Lift3' => 0, 'Lift4' => 0, 'locationid' => 0],
            ['id' => 25, 'name' => 'Angle', 'number' => 1, 'flagstatus' => 1, 'type' => 50, 'sn' => 'ZXQI12008201', 'ip' => '192.168.100.224', 'nodeid' => 1, 'description' => 'LOBBY UTAMA', 'groupid' => 0, 'stat' => 0, 'Lift1' => 0, 'Lift2' => 0, 'Lift3' => 0, 'Lift4' => 0, 'locationid' => 0],
        ];

        DB::table('devicegate')->insert($data);
    }
}
