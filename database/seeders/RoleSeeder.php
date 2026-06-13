<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // បន្ថែមនេះ

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // បិទ Foreign Key Check
        Schema::disableForeignKeyConstraints();

        // លុបទិន្នន័យចាស់
        DB::table('roles')->truncate();

        // បើក Foreign Key Check វិញ
        Schema::enableForeignKeyConstraints();

        // បញ្ចូលទិន្នន័យថ្មី
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Admin'],
            ['id' => 2, 'name' => 'Cashier']
        ]);
    }
}
