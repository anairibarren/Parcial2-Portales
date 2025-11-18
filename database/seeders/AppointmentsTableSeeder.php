<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Service;

class AppointmentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'cliente')->first();
        $service = Service::first();

        Appointment::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'scheduled_at' => now()->addDays(2),
            'points' => 10,
            'status' => 'pending',
        ]);
    }
}