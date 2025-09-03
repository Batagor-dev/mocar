<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Provinsi;
use App\Models\Kota;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class ImportWilayah extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:wilayah:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import data wilayah Indonesia dari API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Mulai import wilayah dari API...');

        // 1. Ambil data provinsi dari API
        $response = Http::get('https://wilayah.id/api/provinces.json');
        $provinces = $response->json(); // pastikan API mereturn array

        foreach ($provinces['data'] as $prov) {
            $province = Provinsi::updateOrCreate(
                ['code' => $prov['code']],
                ['name' => $prov['name']]
            );

            // 2. Ambil data kabupaten/kota untuk provinsi ini
            $responseRegency = Http::get("https://wilayah.id/api/regencies/{$prov['code']}.json");
            $regencies = $responseRegency->json();

            foreach ($regencies['data'] as $reg) {
                $regency = Kota::updateOrCreate(
                    ['code' => $reg['code']],
                    [
                        'name' => $reg['name'],
                        'provinsi_id' => $province->id
                    ]
                );

                // 3. Ambil kecamatan per kabupaten/kota
                $responseDistrict = Http::get("https://wilayah.id/api/districts/{$reg['code']}.json");
                $districts = $responseDistrict->json();

                foreach ($districts['data'] as $dist) {
                    $district = Kecamatan::updateOrCreate(
                        ['code' => $dist['code']],
                        [
                            'name' => $dist['name'],
                            'kota_id' => $regency->id
                        ]
                    );

                    // 4. Ambil desa/kelurahan per kecamatan
                    $responseVillage = Http::get("https://wilayah.id/api/villages/{$dist['code']}.json");
                    $villages = $responseVillage->json();

                    // Chunk 500 per batch
                    foreach ($villages['data'] as $vill) {
                        Kelurahan::updateOrCreate(
                            ['code' => $vill['code']],
                            [
                                'name' => $vill['name'],
                                'kecamatan_id' => $district->id
                            ]
                        );
                    }
                }
            }
        }

        $this->info('Selesai import wilayah.');
    }
}
