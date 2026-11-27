<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Deswita',
                'lastname' => 'Faradila',
                'email'=> 'deswita.faraedila@gmail.com',
                'age' => 20,
                'position_id' => 1
            ],
            [
                'firstname' => 'Syenia',
                'lastname' => 'Azahrama',
                'email'=> 'syenia.azahrama@gmail.com',
                'age' => 18,
                'position_id' => 2
            ],
            [
                'firstname' => 'Winda',
                'lastname' => 'Puspa',
                'email'=> 'winda.puspa@gmail.com',
                'age' => 19,
                'position_id' => 3
            ],
        ]);
    }
}
