<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Merch;
use App\Models\Team;
use App\Models\User;
use App\Models\Sandbox;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PreviewSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@ifest15.test'],
            [
                'name' => 'Admin IFEST',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
            ]
        );
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $participant = User::firstOrCreate(
            ['email' => 'peserta@ifest15.test'],
            [
                'name' => 'Peserta Demo',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
            ]
        );

        Sandbox::firstOrCreate(
            ['user_id' => $participant->id],
            [
                'institution' => 'SMA Contoh Yogyakarta',
                'grade' => 11,
                'phone' => '081234567890',
                'gender' => 'pria',
                'birth_date' => '2009-03-14',
                'status' => 'verified',
                'presence' => 'present',
            ]
        );

        $wdcTeam = Team::firstOrCreate(
            ['user_id' => $participant->id, 'competition' => 'wdc'],
            [
                'name' => 'Tim Web Demo',
                'institution' => 'Universitas Atma Jaya Yogyakarta',
                'address' => 'Jl. Babarsari No. 43, Yogyakarta',
                'link_proj' => 'https://github.com/example/ifest-wdc-demo',
                'link_deploy' => 'https://example.com',
                'status' => 'pending',
            ]
        );
        if ($wdcTeam->members()->count() === 0) {
            $wdcTeam->members()->createMany([
                ['name' => 'Peserta Demo', 'phone' => '081234567890', 'gender' => 'pria', 'birth_date' => '2005-03-14'],
                ['name' => 'Anggota Kedua', 'phone' => '081298765432', 'gender' => 'perempuan', 'birth_date' => '2005-07-21'],
            ]);
        }

        $ctfTeam = Team::firstOrCreate(
            ['user_id' => $participant->id, 'competition' => 'ctf'],
            [
                'name' => 'Tim CTF Demo',
                'institution' => 'SMA Kolese De Britto',
                'address' => 'Jl. Laksda Adisucipto, Yogyakarta',
                'teacher_name' => 'Budi Santoso',
                'teacher_phone' => '081355556666',
                'status' => 'verified',
            ]
        );
        if ($ctfTeam->members()->count() === 0) {
            $ctfTeam->members()->create([
                'name' => 'Peserta Demo',
                'phone' => '081234567890',
                'gender' => 'pria',
                'birth_date' => '2008-02-10',
            ]);
            $ctfTeam->members()->createMany([
                ['name' => 'Anggota Demo 1', 'phone' => '081234567891', 'gender' => 'pria', 'birth_date' => '2009-03-10'],
                ['name' => 'Anggota Demo 2', 'phone' => '081234567892', 'gender' => 'perempuan', 'birth_date' => '2009-04-10'],
            ]);
        }

        if (Announcement::count() === 0) {
            Announcement::insert([
                ['type' => 'wdc', 'content' => '<p>Selamat datang peserta WDC! Technical meeting akan dilaksanakan sesuai jadwal.</p>', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'ctf', 'content' => '<p>Pengumuman CTF: pastikan seluruh berkas PDF diunggah sebelum penutupan.</p>', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'sandbox', 'content' => '<p>Sandbox dibuka! Silakan cek link grup pada dashboard.</p>', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Merch::count() === 0) {
            $sampleSrc = public_path('assets/merch_rect.jpg');
            if (file_exists($sampleSrc)) {
                Storage::disk('public')->put('merch/demo_merch.jpg', file_get_contents($sampleSrc));
            }
            Merch::create([
                'name' => 'Kaos Official IFEST',
                'description' => 'T-shirt katun combed 24s edisi terbatas IFEST.',
                'price' => 95000,
                'image' => 'merch/demo_merch.jpg',
                'link' => 'https://example.com/merch',
            ]);
        }
    }
}
