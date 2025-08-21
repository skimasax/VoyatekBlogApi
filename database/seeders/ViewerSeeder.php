<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ViewerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::factory()->create([
            'name' => 'Viewer',
            'email' => 'viewer@vyg.com',
            'password' => Hash::make(1234566),
            'email_verified_at' => Carbon::now()
        ]);
    }
}
