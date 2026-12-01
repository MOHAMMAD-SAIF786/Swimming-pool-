<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'phone' => '+91 98765 43210',
            'phone_alternate' => '+91 91234 56789',
            'email' => 'info@swimmingpool.com',
            'address' => 'Ranchi, Jharkhand, India',
            'whatsapp' => '+919876543210',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'youtube' => 'https://youtube.com',
        ]);
    }
}
