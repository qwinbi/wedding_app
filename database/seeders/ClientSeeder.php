<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create([
            'nama' => 'Syarifatul Azkiya Alganjari',
            'nomor_telepon' => '+6281234567890',
            'lokasi' => 'Jakarta Selatan',
            'paket_vendor' => 'Premium Wedding Package',
            'email' => 'azkiya@email.com',
            'catatan' => 'Client contoh dengan nama Syarifatul Azkiya Alganjari',
        ]);

        Client::factory(10)->create();
    }
}