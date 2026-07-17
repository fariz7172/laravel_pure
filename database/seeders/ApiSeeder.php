<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('api')->truncate(); // Optional: clears table before seeding
        
        $data = [
            ['id' => 1, 'name' => 'http://localhost:8000/api/soyal/book/v1/1/adduser', 'desc' => 'URL ADD USER SOYAL MECHINE'],
            ['id' => 2, 'name' => 'http://localhost:787/sztimmy/registerface', 'desc' => 'ADD USER RESGISTER TASOFT'],
            ['id' => 3, 'name' => 'http://localhost:787/sztimmy/useraccess', 'desc' => 'User Access Tasoft'],
            ['id' => 4, 'name' => 'http://localhost:787/sztimmy/getuserlist', 'desc' => 'Get User List Tasoft'],
            ['id' => 5, 'name' => 'http://127.0.0.1:8000/api/soyal/book/v1/1/deleteuser', 'desc' => 'Delete User Soyal Mechine'],
            ['id' => 6, 'name' => 'http://localhost:787/sztimmy/deleteface', 'desc' => 'Delete User Tasoft'],
            ['id' => 7, 'name' => 'http://localhost:8080/api/members', 'desc' => 'Sync Member Dreampos'],
            ['id' => 8, 'name' => 'http://localhost:8080/api/view-members', 'desc' => 'Get Data Member Dreampos'],
            ['id' => 9, 'name' => 'http://localhost:787/sztimmy/opengate', 'desc' => 'Opengate'],
            ['id' => 10, 'name' => 'http://localhost:787/sztimmy/cleanlogs', 'desc' => 'CleanLog'],
            ['id' => 11, 'name' => 'http://localhost:787/sztimmy/gettime', 'desc' => 'Gettime'],
            ['id' => 12, 'name' => 'http://localhost:787/sztimmy/settime', 'desc' => 'SetTime'],
            ['id' => 13, 'name' => 'http://localhost:787/sztimmy/reboot', 'desc' => 'reboot'],
            ['id' => 14, 'name' => 'http://localhost:787/sztimmy/dayzone', 'desc' => 'dayzone'],
            ['id' => 15, 'name' => 'http://localhost:787/sztimmy/weekzone', 'desc' => 'weekzone'],
            ['id' => 16, 'name' => 'http://localhost:787/sztimmy/userWeekzone', 'desc' => 'userweekzone'],
            ['id' => 17, 'name' => 'http://localhost:787/sztimmy/enabledevice', 'desc' => 'EnableDevice'],
            ['id' => 18, 'name' => 'http://localhost:787/sztimmy/disabledevice', 'desc' => 'DisableDevice'],
            ['id' => 19, 'name' => 'https://deelucc.sch.id/api/v1/soyal/webhook-logs', 'desc' => 'LogBatam'],
            ['id' => 20, 'name' => 'https://deelucc.sch.id/api/v1/soyal/registrations', 'desc' => 'userBatam'],
        ];

        DB::table('api')->insert($data);
    }
}
