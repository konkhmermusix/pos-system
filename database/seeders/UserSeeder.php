<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Import User Model
use Illuminate\Support\Facades\Hash; // សម្រាប់ Encode លេខសម្ងាត់
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // លុបទិន្នន័យចាស់ក្នុង table users ចោលសិន (Optional)
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // បង្កើតគណនី Admin
        User::create([
            'role_id'  => 1, // 1 គឺជា Admin (យោងតាម RoleSeeder)
            'name'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('123456'), // លេខសម្ងាត់គឺ 123456
        ]);

        // បង្កើតគណនី Cashier (សម្រាប់តេស្ត)
        User::create([
            'role_id'  => 2, // 2 គឺជា Cashier
            'name'     => 'Sok San',
            'email'    => 'cashier@gmail.com',
            'password' => Hash::make('123456'),
        ]);
    }
}
