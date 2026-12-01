<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Super Admin', 'password' => Hash::make('password'), 'role' => 'super_admin',
        ]);
        User::updateOrCreate(['email' => 'resepsionis@example.com'], [
            'name' => 'Resepsionis', 'password' => Hash::make('password'), 'role' => 'receptionist',
        ]);

        Event::updateOrCreate(['slug' => 'lobi-kantor'], [
            'name' => 'Lobi Kantor', 'type' => 'office', 'ask_host' => true, 'require_nda' => true,
            'require_selfie' => true, 'require_signature' => true, 'auto_print_badge' => true,
            'nda_text' => "1. Tamu wajib mengenakan badge selama berada di gedung.\n2. Dilarang mengambil foto/video di area terbatas.\n3. Informasi yang diperoleh selama kunjungan bersifat rahasia.\n4. Tamu wajib check-out di resepsionis sebelum meninggalkan gedung.",
        ]);

        Event::updateOrCreate(['slug' => 'pernikahan-sinta-budi'], [
            'name' => 'Pernikahan Sinta & Budi', 'type' => 'event', 'show_wishes' => true,
            'starts_at' => now()->addDays(14), 'location' => 'Gedung Serbaguna',
        ]);
    }
}
