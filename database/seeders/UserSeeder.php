<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            ['name'=>'Admin Test','email'=>'admin@test.com','phone'=>'2500000001','role'=>'admin'],
            ['name'=>'Agent Test','email'=>'agent@test.com','phone'=>'2500000002','role'=>'agent'],
            ['name'=>'Manager Test','email'=>'manager@test.com','phone'=>'2500000003','role'=>'manager'],
            ['name'=>'Micro Test','email'=>'micro@test.com','phone'=>'2500000004','role'=>'microfiance'],
            ['name'=>'Benef Test','email'=>'ben@test.com','phone'=>'2500000005','role'=>'beneficiaire'],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                ['name'=>$u['name'],'phone'=>$u['phone'],'password'=>Hash::make('password')]
            );
            $user->assignRole($u['role']);
        }
    }
}
