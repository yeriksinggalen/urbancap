<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\CctvCamera;
use App\Models\CrowdLog;
use Illuminate\Database\Seeder;

class JakCctvNonTourismSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tag existing tourism-area CCTVs with 'Kawasan Pariwisata'
        CctvCamera::whereNull('region_category')
            ->whereIn('jakcctv_code', [
                'JAKCCTV-KT-001', 'JAKCCTV-KT-002',
                'JAKCCTV-TH-C07', 'JAKCCTV-TH-C01', 'JAKCCTV-TH-C09',
                'JAKCCTV-UOB-C01', 'JAKCCTV-TN-C02',
                'JAKCCTV-SEN-018', 'JAKCCTV-SEN-001',
                'JAKCCTV-LIT-C01', 'JAKCCTV-GTS-007',
            ])
            ->update(['region_category' => 'Kawasan Pariwisata']);

        // 2. Non-Tourism Areas / Koridor Kota DKI Jakarta
        $gatotArea = Area::updateOrCreate(
            ['slug' => 'koridor-gatot-subroto-semanggi'],
            [
                'name' => 'Koridor Gatot Subroto & Semanggi',
                'description' => 'Koridor arteri utama penghubung Jakarta Pusat dan Jakarta Selatan (JPO Gatot Subroto, Flyover Ladokgi, Semanggi).',
                'is_pilot' => false,
                'area_type' => 'non_tourism',
                'latitude' => -6.2240000,
                'longitude' => 106.8165000,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        $jakbarArea = Area::updateOrCreate(
            ['slug' => 'koridor-sparman-grogol-jakbar'],
            [
                'name' => 'Koridor S. Parman & Grogol (Jakarta Barat)',
                'description' => 'Koridor arteri Jakarta Barat meliputi Simpang Letjen S. Parman dan Simpang Jl. Nurdin Raya Grogol.',
                'is_pilot' => false,
                'area_type' => 'non_tourism',
                'latitude' => -6.1695000,
                'longitude' => 106.7915000,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        $jakpusArea = Area::updateOrCreate(
            ['slug' => 'koridor-cideng-benhil-jakpus'],
            [
                'name' => 'Koridor Cideng, Benhil & Mas Mansyur (Jakarta Pusat)',
                'description' => 'Koridor bisnis & pemukiman padat Jakarta Pusat (Cideng Timur, Jati Baru, KH. Mas Mansyur, Bendungan Hilir, Kebon Melati).',
                'is_pilot' => false,
                'area_type' => 'non_tourism',
                'latitude' => -6.2010000,
                'longitude' => 106.8140000,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        $jakselArea = Area::updateOrCreate(
            ['slug' => 'koridor-manggarai-palmerah-jaksel'],
            [
                'name' => 'Koridor Manggarai & Palmerah (Jakarta Selatan)',
                'description' => 'Simpul mobilitas komuter & arteri di Manggarai Utara serta Jl. Tentara Pelajar Palmerah.',
                'is_pilot' => false,
                'area_type' => 'non_tourism',
                'latitude' => -6.2095000,
                'longitude' => 106.8495000,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        // 3. 14 Verified HTTP-200 Non-Tourism Cameras from https://jakcctv.jakarta.go.id/publik
        $nonTourismCameras = [
            // Koridor Gatot Subroto & Semanggi
            [
                'jakcctv_code' => 'JAKCCTV-GTS-C11',
                'area_id' => $gatotArea->id,
                'region_category' => 'Koridor Gatot Subroto & Semanggi',
                'name' => 'Jl. Jend. Gatot Subroto C11 (Koridor Bisnis)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502507_JKP_SATPOL-PP_JL.-JEND.-GATOT-SUBROTO-C11_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Koridor Gatot Subroto C11 padat pada jam berangkat & pulang kerja. Prioritaskan TransJakarta Koridor 9.',
                'latitude' => -6.2285000,
                'longitude' => 106.8195000,
                'density' => 72,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-GTS-C13',
                'area_id' => $gatotArea->id,
                'region_category' => 'Koridor Gatot Subroto & Semanggi',
                'name' => 'Jl. Jend. Gatot Subroto C13 (Polda)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503300_JKP_POLDA_JL.-JEND.-GATOT-SUBROTO-C13_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Lalu lintas arteri Gatot Subroto terpantau padat lancar; waspadai antrean di akses pintu tol dalam kota.',
                'latitude' => -6.2215000,
                'longitude' => 106.8110000,
                'density' => 64,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-GTS-C14',
                'area_id' => $gatotArea->id,
                'region_category' => 'Koridor Gatot Subroto & Semanggi',
                'name' => 'Jl. Jend. Gatot Subroto C14 (Semanggi)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503303_JKP_POLDA_JL.-JEND.-GATOT-SUBROTO-C14_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'macet',
                'decision_recommendation' => 'Simpul Semanggi mengalami perlambatan arus menuju Sudirman. Disarankan pengalihan via koridor alternatif atau MRT.',
                'latitude' => -6.2202000,
                'longitude' => 106.8135000,
                'density' => 84,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-LDG-C01',
                'area_id' => $gatotArea->id,
                'region_category' => 'Koridor Gatot Subroto & Semanggi',
                'name' => 'Flyover Ladokgi C01 (Bendungan Hilir - Semanggi)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503536_JKP_DBM_FLYOVER-LADOKGI-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Arus kendaraan di sekitar Flyover Ladokgi lancar dan kondusif.',
                'latitude' => -6.2165000,
                'longitude' => 106.8095000,
                'density' => 45,
            ],

            // Koridor S. Parman & Grogol (Jakarta Barat)
            [
                'jakcctv_code' => 'JAKCCTV-JKB-SP08',
                'area_id' => $jakbarArea->id,
                'region_category' => 'Jakarta Barat (S. Parman & Grogol)',
                'name' => 'Simpang Jl. Letjen. S. Parman C08 (Jakarta Barat)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502645_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C08_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Volume kendaraan arah Slipi–Grogol meningkat; optimalkan lajur TransJakarta Koridor 9.',
                'latitude' => -6.1835000,
                'longitude' => 106.7960000,
                'density' => 70,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKB-SP01',
                'area_id' => $jakbarArea->id,
                'region_category' => 'Jakarta Barat (S. Parman & Grogol)',
                'name' => 'Jl. Letjen. S. Parman C01 (Grogol - Dishub)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501862_JKB_DISHUB_JL.-LETJEN.-S.-PARMAN-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Simpang Grogol terpantau lancar; akses halte TransJakarta Grogol berjalan normal.',
                'latitude' => -6.1678000,
                'longitude' => 106.7902000,
                'density' => 52,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKB-NR01',
                'area_id' => $jakbarArea->id,
                'region_category' => 'Jakarta Barat (S. Parman & Grogol)',
                'name' => 'Simpang Jl. Nurdin Raya C01 (Grogol)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501968-Simpang-Jl-Nurdin-Raya-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'sepi',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Lalu lintas lokal sekitar Jl. Nurdin Raya lancar dan aman.',
                'latitude' => -6.1632000,
                'longitude' => 106.7875000,
                'density' => 32,
            ],

            // Koridor Cideng, Benhil & Mas Mansyur (Jakarta Pusat)
            [
                'jakcctv_code' => 'JAKCCTV-JKP-CD02',
                'area_id' => $jakpusArea->id,
                'region_category' => 'Jakarta Pusat (Cideng, Benhil & Mas Mansyur)',
                'name' => 'JPO Jl. Cideng Timur C02',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503343_JKP_DBM_JPO-JL.-CIDENG-TIMUR-C02_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Arus lalu lintas Jl. Cideng Timur terpantau lancar.',
                'latitude' => -6.1768000,
                'longitude' => 106.8112000,
                'density' => 46,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKP-JB02',
                'area_id' => $jakpusArea->id,
                'region_category' => 'Jakarta Pusat (Cideng, Benhil & Mas Mansyur)',
                'name' => 'Jl. Jati Baru Raya C02 (Tanah Abang)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503675_JKP_BAKESBANGPOL_JL.-JATI-BARU-RAYA-C02_CCTV-01/embed.html',
                'current_crowd_level' => 'sangat_padat',
                'current_traffic_status' => 'macet',
                'decision_recommendation' => 'Kepadatan tinggi aktivitas pasar & angkutan di Jl. Jati Baru Raya. Siagakan petugas Dishub/Satpol PP untuk kelancaran pedestrian.',
                'latitude' => -6.1852000,
                'longitude' => 106.8124000,
                'density' => 89,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKP-MM02',
                'area_id' => $jakpusArea->id,
                'region_category' => 'Jakarta Pusat (Cideng, Benhil & Mas Mansyur)',
                'name' => 'Jl. KH. Mas Mansyur C02 (Karet - Tanah Abang)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502041_JKP_POLDA_JL.-KH.-MAS-MANSYUR-C02_CCTV-02/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Koridor Jl. KH. Mas Mansyur padat pada jam sibuk perkantoran.',
                'latitude' => -6.2035000,
                'longitude' => 106.8148000,
                'density' => 73,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKP-BH03',
                'area_id' => $jakpusArea->id,
                'region_category' => 'Jakarta Pusat (Cideng, Benhil & Mas Mansyur)',
                'name' => 'Bendungan Hilir 003 (Jakarta Pusat)',
                'stream_url' => 'https://jakcctv.jakarta.go.id/Bendungan-Hilir-003-700014_1/embed.html?proto=hls',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Kawasan Bendungan Hilir terpantau kondusif dan terkendali.',
                'latitude' => -6.2122000,
                'longitude' => 106.8128000,
                'density' => 48,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKP-KM10',
                'area_id' => $jakpusArea->id,
                'region_category' => 'Jakarta Pusat (Cideng, Benhil & Mas Mansyur)',
                'name' => 'Kebon Melati 010 (Tanah Abang)',
                'stream_url' => 'https://jakcctv.jakarta.go.id/Kebon-Melati-010-700332_2/embed.html?proto=hls',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Lingkungan Kebon Melati aman dan arus kendaraan normal.',
                'latitude' => -6.1945000,
                'longitude' => 106.8165000,
                'density' => 51,
            ],

            // Koridor Manggarai & Palmerah (Jakarta Selatan)
            [
                'jakcctv_code' => 'JAKCCTV-JKS-TP04',
                'area_id' => $jakselArea->id,
                'region_category' => 'Jakarta Selatan (Manggarai & Palmerah)',
                'name' => 'Jl. Tentara Pelajar C04 (Palmerah)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503301_JKP_POLDA_JL.-TENTARA-PELAJAR-C04_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Akses menuju Stasiun KRL Palmerah dan Senayan terpantau lancar.',
                'latitude' => -6.2082000,
                'longitude' => 106.7975000,
                'density' => 54,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-JKS-MG01',
                'area_id' => $jakselArea->id,
                'region_category' => 'Jakarta Selatan (Manggarai & Palmerah)',
                'name' => 'Jl. Manggarai Utara 2 C01 (Simpul Stasiun Manggarai)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501594_JKS_DISGULKARMAT_JL.-MANGGARAI-UTARA-2-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Simpul komuter Stasiun Manggarai padat pada jam sibuk; jaga kelancaran akses keluar-masuk penumpang KRL.',
                'latitude' => -6.2099000,
                'longitude' => 106.8502000,
                'density' => 76,
            ],
        ];

        foreach ($nonTourismCameras as $item) {
            $density = $item['density'];
            unset($item['density']);

            $cam = CctvCamera::updateOrCreate(
                ['jakcctv_code' => $item['jakcctv_code']],
                array_merge($item, [
                    'destination_id' => null,
                    'transport_hub_id' => null,
                    'stream_type' => 'embed',
                    'portal_url' => 'https://jakcctv.jakarta.go.id/publik',
                    'is_active' => true,
                    'last_verified_at' => now(),
                ])
            );

            if ($cam->crowdLogs()->count() === 0) {
                CrowdLog::create([
                    'cctv_camera_id' => $cam->id,
                    'crowd_level' => $cam->current_crowd_level,
                    'traffic_status' => $cam->current_traffic_status,
                    'estimated_density' => $density,
                    'notes' => 'Inisialisasi titik CCTV JakCCTV non-pariwisata.',
                    'decision_recommendation' => $cam->decision_recommendation,
                    'recorded_at' => now(),
                ]);
            }
        }
    }
}
