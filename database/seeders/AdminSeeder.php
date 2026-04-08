<?php

namespace Database\Seeders;

use App\Models\Register;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Register::create([
        'fullname'=>'Azharali',
        'username'=>'Azharali07',
        'email'=>'admin@gmail.com',
        'identity'=>'male',
        'role'=>'admin',
        'password'=>Hash::make('admin123'),
        ]);
    }
}
