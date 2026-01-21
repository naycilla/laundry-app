<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'username' => 'admin',
            'password' => '$2y$10$WtyBW2kHTjpPZLXqS0vqhub8IwAZAK5iBUT0jnsTuNT/yq6welDCy', //123
            'nama' => 'Muhammad Admin',
            'alamat' => 'Jalan Aminah Syukur No. 82 Sungai Pinang Luar Samarinda Kota',
            'nohp' => '01234567890',
            'level' => 'admin'
        ]);
    }
}
