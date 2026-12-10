<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Area;
use App\Models\CctvCamera;
use App\Models\CrowdLog;
use App\Models\Destination;
use App\Models\TransportHub;
use Illuminate\Database\Seeder;

class JakartaDestinationsCctvSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Additional Jakarta Tourism Areas
        $monasArea = Area::updateOrCreate(
            ['slug' => 'monas-thamrin'],
            [
                'name' => 'Kawasan Monas & MH Thamrin',
                'description' => 'Pusat ikon nasional Monumen Nasional, Medan Merdeka, dan koridor protokol MH Thamrin - Bundaran HI.',
                'is_pilot' => false,
                'latitude' => -6.1753920,
                'longitude' => 106.8271530,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        $senayanArea = Area::updateOrCreate(
            ['slug' => 'senayan-gbk'],
            [
                'name' => 'Kawasan Senayan & GBK',
                'description' => 'Kompleks olahraga, taman kota Hutan Kota GBK, dan ruang publik utama Jakarta Selatan/Pusat.',
                'is_pilot' => false,
                'latitude' => -6.2186000,
                'longitude' => 106.8026000,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        $blokMArea = Area::updateOrCreate(
            ['slug' => 'blok-m-literasi'],
            [
                'name' => 'Kawasan Blok M & Taman Literasi',
                'description' => 'Ruang publik kreatif berorientasi transit (TOD) dengan akses langsung MRT Blok M BCA.',
                'is_pilot' => false,
                'latitude' => -6.2442000,
                'longitude' => 106.7986000,
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
            ]
        );

        // 2. Destinations
        $monas = Destination::updateOrCreate(
            ['slug' => 'monumen-nasional-monas'],
            [
                'area_id' => $monasArea->id,
                'name' => 'Monumen Nasional (Monas)',
                'category' => 'ruang_publik',
                'description' => 'Ikon wisata nasional di jantung Medan Merdeka dengan taman luas, museum sejarah, dan pelataran puncak.',
                'address' => 'Gambir, Kecamatan Gambir, Jakarta Pusat',
                'latitude' => -6.1753920,
                'longitude' => 106.8271530,
                'opening_hours' => '06:00 - 16:00 WIB (Selasa - Minggu)',
                'ticket_info' => 'Taman Gratis | Tugu Rp15.000',
                'is_featured' => true,
                'is_verified' => true,
                'image_path' => '/images/destinations/kawasan-kali-besar.jpg',
            ]
        );
        $monas->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $monas->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => true,
                'tactile_paving' => true,
                'elevator_access' => true,
                'audio_guide' => false,
                'braille_info' => false,
                'accessibility_notes' => 'Jalur pedestrian datar di seluruh taman Medan Merdeka dan lift menuju cawan/puncak Monas.',
            ]
        );

        $bundaranHi = Destination::updateOrCreate(
            ['slug' => 'bundaran-hi-thamrin'],
            [
                'area_id' => $monasArea->id,
                'name' => 'Bundaran HI & Anjungan Halte',
                'category' => 'ruang_publik',
                'description' => 'Landmark pusat kota Jakarta dengan anjungan pandang ikonik, jalur pedestrian lebar, dan akses MRT/TransJakarta.',
                'address' => 'Jl. MH. Thamrin, Menteng, Jakarta Pusat',
                'latitude' => -6.1950000,
                'longitude' => 106.8230000,
                'opening_hours' => '24 Jam',
                'ticket_info' => 'Gratis',
                'is_featured' => true,
                'is_verified' => true,
                'image_path' => '/images/destinations/museum-bank-indonesia.jpg',
            ]
        );
        $bundaranHi->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $bundaranHi->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => true,
                'tactile_paving' => true,
                'elevator_access' => true,
                'audio_guide' => false,
                'braille_info' => false,
                'accessibility_notes' => 'Trotoar lebar ramah stroller dan kursi roda, terhubung lift MRT & Halte TransJakarta Bundaran HI.',
            ]
        );

        $gbk = Destination::updateOrCreate(
            ['slug' => 'hutan-kota-gbk-senayan'],
            [
                'area_id' => $senayanArea->id,
                'name' => 'Hutan Kota & Kawasan GBK Senayan',
                'category' => 'ruang_publik',
                'description' => 'Ruang terbuka hijau dan kawasan olahraga terpadu di pusat kota dengan jalur jogging dan taman keluarga.',
                'address' => 'Jl. Pintu Satu Senayan, Tanah Abang, Jakarta Pusat',
                'latitude' => -6.2186000,
                'longitude' => 106.8026000,
                'opening_hours' => '06:00 - 21:00 WIB',
                'ticket_info' => 'Gratis',
                'is_featured' => false,
                'is_verified' => true,
                'image_path' => '/images/destinations/kawasan-kali-besar.jpg',
            ]
        );
        $gbk->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $gbk->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => true,
                'tactile_paving' => true,
                'elevator_access' => false,
                'audio_guide' => false,
                'braille_info' => false,
                'accessibility_notes' => 'Jalur landai dan ramah keluarga di sepanjang Ring Road Stadion Utama & Hutan Kota.',
            ]
        );

        $tamanLiterasi = Destination::updateOrCreate(
            ['slug' => 'taman-literasi-blok-m'],
            [
                'area_id' => $blokMArea->id,
                'name' => 'Taman Literasi Martha Christina Tiahahu',
                'category' => 'ruang_publik',
                'description' => 'Taman kota modern dengan perpustakaan publik, amphitheater, dan akses langsung Stasiun MRT Blok M.',
                'address' => 'Jl. Sisingamangaraja, Melawai, Kebayoran Baru, Jakarta Selatan',
                'latitude' => -6.2442000,
                'longitude' => 106.7986000,
                'opening_hours' => '07:00 - 22:00 WIB',
                'ticket_info' => 'Gratis',
                'is_featured' => false,
                'is_verified' => true,
                'image_path' => '/images/destinations/museum-sejarah-jakarta.jpg',
            ]
        );
        $tamanLiterasi->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $tamanLiterasi->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => true,
                'tactile_paving' => true,
                'elevator_access' => true,
                'audio_guide' => false,
                'braille_info' => false,
                'accessibility_notes' => 'Ramp melingkar landai ke lantai 2 perpustakaan dan jalur taktil terhubung langsung ke MRT.',
            ]
        );

        // 2b. Transport Hubs for Monas / Thamrin / Senayan / Blok M
        $halteMonas = TransportHub::updateOrCreate(
            ['name' => 'Halte TransJakarta Monas'],
            [
                'area_id' => $monasArea->id,
                'mode_type' => 'transjakarta',
                'corridor_or_line' => 'Koridor 1 (Blok M - Kota) & Koridor 2 (Pulogadung - Monas)',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Halte lantai rata (level boarding) dengan ramp landai menuju Pintu Barat Monas.',
                'latitude' => -6.1763000,
                'longitude' => 106.8229000,
                'image_path' => '/images/transport/halte-transjakarta.jpg',
                'address' => 'Jl. Medan Merdeka Barat, Gambir, Jakarta Pusat',
                'operating_hours' => '05:00 – 23:00 WIB',
            ]
        );

        $mrtBundaranHi = TransportHub::updateOrCreate(
            ['name' => 'Stasiun MRT Bundaran HI'],
            [
                'area_id' => $monasArea->id,
                'mode_type' => 'mrt',
                'corridor_or_line' => 'MRT Jakarta Jalur Utara–Selatan (Lebak Bulus – Bundaran HI)',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Tersedia lift akses dari trotoar MH Thamrin ke concourse & peron, guiding block, dan gate lebar.',
                'latitude' => -6.1930000,
                'longitude' => 106.8230000,
                'image_path' => '/images/transport/mrt-bundaran-hi.jpg',
                'address' => 'Jl. MH. Thamrin, Gondangdia, Menteng, Jakarta Pusat',
                'operating_hours' => '05:00 – 24:00 WIB',
            ]
        );

        $mrtBlokM = TransportHub::updateOrCreate(
            ['name' => 'Stasiun MRT Blok M BCA'],
            [
                'area_id' => $blokMArea->id,
                'mode_type' => 'mrt',
                'corridor_or_line' => 'MRT Jakarta Jalur Utara–Selatan (Terhubung Taman Literasi)',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Terhubung langsung via jembatan & lift ke Taman Literasi Martha Christina Tiahahu.',
                'latitude' => -6.2444000,
                'longitude' => 106.7981000,
                'image_path' => '/images/transport/mrt-jakarta.jpg',
                'address' => 'Jl. Panglima Polim, Melawai, Kebayoran Baru, Jakarta Selatan',
                'operating_hours' => '05:00 – 24:00 WIB',
            ]
        );

        // 3. Real Single-Camera JakCCTV Streams across Jakarta
        $cameras = [
            [
                'jakcctv_code' => 'JAKCCTV-TH-C07',
                'area_id' => $monasArea->id,
                'destination_id' => $monas->id,
                'transport_hub_id' => $halteMonas->id,
                'name' => 'Simpang Jl. MH. Thamrin C07 (Dekat Monas & Halte)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502491_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C07_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Arus kendaraan menuju Patung Kuda dan Pintu Barat Monas terpantau lancar. Akses nyaman melalui Halte TransJakarta Monas.',
                'latitude' => -6.1818000,
                'longitude' => 106.8230000,
                'density' => 45,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-TH-C01',
                'area_id' => $monasArea->id,
                'destination_id' => $monas->id,
                'name' => 'Jl. MH. Thamrin C01 (Sarinah - Monas)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501844_JKP_DISHUB_JL.-MH.-THAMRIN-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Koridor Thamrin cukup padat di jam sibuk. Gunakan TransJakarta Koridor 1 atau berjalan kaki di trotoar lebar.',
                'latitude' => -6.1865000,
                'longitude' => 106.8232000,
                'density' => 68,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-TH-C09',
                'area_id' => $monasArea->id,
                'destination_id' => $bundaranHi->id,
                'transport_hub_id' => $mrtBundaranHi->id,
                'name' => 'Simpang Jl. MH. Thamrin C09 (Bundaran HI & MRT)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502493_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C09_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Area sekitar Bundaran HI ramai pengunjung sore hari. Disarankan menggunakan MRT Jakarta turun di Stasiun Bundaran HI.',
                'latitude' => -6.1948000,
                'longitude' => 106.8230000,
                'density' => 74,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-UOB-C01',
                'area_id' => $monasArea->id,
                'destination_id' => $bundaranHi->id,
                'name' => 'UOB Plaza C01 (Jl. MH. Thamrin Selatan)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/504866_JKP_POLRI_UOB-PLAZA-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Lalu lintas arah Dukuh Atas lancar; akses mudah menuju Stasiun KRL Sudirman & MRT Dukuh Atas.',
                'latitude' => -6.1995000,
                'longitude' => 106.8230000,
                'density' => 52,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-TN-C02',
                'area_id' => $monasArea->id,
                'destination_id' => $monas->id,
                'name' => 'Pasar Tanah Abang C02 (Arah Monas Barat)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501493_JKP_SATPOLPP_PASAR-TANAH-ABANG-C02_CCTV-02/embed.html',
                'current_crowd_level' => 'sangat_padat',
                'current_traffic_status' => 'macet',
                'decision_recommendation' => 'Kepadatan tinggi di koridor Tanah Abang. Hindari kendaraan pribadi dan gunakan KRL Stasiun Tanah Abang.',
                'latitude' => -6.1885000,
                'longitude' => 106.8130000,
                'density' => 88,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-SEN-018',
                'area_id' => $senayanArea->id,
                'destination_id' => $gbk->id,
                'name' => 'Senayan 018 (Kawasan GBK)',
                'stream_url' => 'https://jakcctv.jakarta.go.id/Senayan-018-705979_2/embed.html?proto=hls',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Kawasan GBK Senayan kondusif untuk wisata keluarga dan olahraga. Tersedia akses MRT Istora Mandiri & Senayan.',
                'latitude' => -6.2245000,
                'longitude' => 106.8015000,
                'density' => 48,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-SEN-001',
                'area_id' => $senayanArea->id,
                'destination_id' => $gbk->id,
                'name' => 'Senayan 001 (Jl. Gerbang Pemuda - GBK)',
                'stream_url' => 'https://jakcctv.jakarta.go.id/Senayan-001-705084_2/embed.html?proto=hls',
                'current_crowd_level' => 'sepi',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Arus lalu lintas sekitar Gerbang Pemuda lancar dan nyaman untuk kunjungan.',
                'latitude' => -6.2145000,
                'longitude' => 106.7985000,
                'density' => 30,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-LIT-C01',
                'area_id' => $blokMArea->id,
                'destination_id' => $tamanLiterasi->id,
                'transport_hub_id' => $mrtBlokM->id,
                'name' => 'Taman Literasi & MRT Blok M C01',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501478_JKS_SATPOLPP_TAMAN-LITERASI-C01_CCTV-01/embed.html',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Pengunjung Taman Literasi terpantau nyaman. Sangat direkomendasikan naik MRT turun langsung di Stasiun Blok M BCA.',
                'latitude' => -6.2440000,
                'longitude' => 106.7985000,
                'density' => 50,
            ],
            [
                'jakcctv_code' => 'JAKCCTV-GTS-007',
                'area_id' => $senayanArea->id,
                'destination_id' => $gbk->id,
                'name' => 'JPO Jl. Gatot Subroto 7 (Arah Senayan)',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502045_JKP_POLDA_JPO-JL.-GATOT-SUBROTO-7_CCTV-01/embed.html',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Koridor Gatot Subroto padat kendaraan pada jam kerja. Gunakan TransJakarta Koridor 9.',
                'latitude' => -6.2225000,
                'longitude' => 106.8142000,
                'density' => 70,
            ],
        ];

        foreach ($cameras as $item) {
            $density = $item['density'];
            unset($item['density']);

            $cam = CctvCamera::updateOrCreate(
                ['jakcctv_code' => $item['jakcctv_code']],
                array_merge($item, [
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
                    'notes' => 'Inisialisasi pemantauan titik CCTV JakCCTV.',
                    'decision_recommendation' => $cam->decision_recommendation,
                    'recorded_at' => now(),
                ]);
            }
        }

        // 4. Accommodations for all Jakarta areas
        // --- Monas & MH Thamrin ---
        $grandHyatt = Accommodation::updateOrCreate(
            ['slug' => 'grand-hyatt-jakarta'],
            [
                'area_id' => $monasArea->id,
                'name' => 'Grand Hyatt Jakarta',
                'type' => 'hotel',
                'star_rating' => 5,
                'address' => 'Jl. MH. Thamrin Kav. 28-30, Menteng, Jakarta Pusat',
                'price_range_label' => 'Rp2.500.000 - Rp7.000.000 / malam',
                'image_path' => '/images/accommodations/mercure-jakarta-batavia.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Kamar aksesibel penuh, lift lebar, ramp lobi, dan concierge ramah semua tamu.',
                'latitude' => -6.1951000,
                'longitude' => 106.8220000,
            ]
        );
        $grandHyatt->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Grand+Hyatt+Jakarta', 'rating_score' => 9.1]
        );
        $grandHyatt->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Grand+Hyatt+Jakarta', 'rating_score' => 9.2]
        );
        $grandHyatt->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Grand+Hyatt+Jakarta', 'rating_score' => 4.7]
        );

        $pullman = Accommodation::updateOrCreate(
            ['slug' => 'pullman-jakarta-thamrin'],
            [
                'area_id' => $monasArea->id,
                'name' => 'Pullman Jakarta Indonesia',
                'type' => 'hotel',
                'star_rating' => 5,
                'address' => 'Jl. MH. Thamrin Kav. 59, Menteng, Jakarta Pusat',
                'price_range_label' => 'Rp1.800.000 - Rp5.500.000 / malam',
                'image_path' => '/images/accommodations/bobopod-kota-tua.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Fasilitas lengkap untuk tamu dengan kebutuhan khusus, termasuk kolam renang dengan ram akses.',
                'latitude' => -6.1920000,
                'longitude' => 106.8230000,
            ]
        );
        $pullman->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Pullman+Jakarta+Indonesia', 'rating_score' => 8.9]
        );
        $pullman->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Pullman+Jakarta+Indonesia', 'rating_score' => 8.8]
        );
        $pullman->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Pullman+Jakarta+Indonesia', 'rating_score' => 4.5]
        );

        $ibisThamrin = Accommodation::updateOrCreate(
            ['slug' => 'ibis-jakarta-senen'],
            [
                'area_id' => $monasArea->id,
                'name' => 'ibis Jakarta Senen',
                'type' => 'hotel',
                'star_rating' => 3,
                'address' => 'Jl. Taman Sari Senen No.3, Senen, Jakarta Pusat',
                'price_range_label' => 'Rp450.000 - Rp800.000 / malam',
                'image_path' => '/images/accommodations/mercure-jakarta-batavia.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Tersedia kamar aksesibel dan lift. Lokasi dekat Stasiun KRL Senen.',
                'latitude' => -6.1760000,
                'longitude' => 106.8440000,
            ]
        );
        $ibisThamrin->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=ibis+Jakarta+Senen', 'rating_score' => 8.1]
        );
        $ibisThamrin->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=ibis+Jakarta+Senen', 'rating_score' => 8.2]
        );

        // --- Senayan & GBK ---
        $ritzcarlton = Accommodation::updateOrCreate(
            ['slug' => 'ritz-carlton-pacific-place'],
            [
                'area_id' => $senayanArea->id,
                'name' => 'The Ritz-Carlton Jakarta Pacific Place',
                'type' => 'hotel',
                'star_rating' => 5,
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Senayan, Jakarta Selatan',
                'price_range_label' => 'Rp3.500.000 - Rp12.000.000 / malam',
                'image_path' => '/images/accommodations/mercure-jakarta-batavia.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Fasilitas mewah lengkap untuk semua tamu, terhubung langsung ke Pacific Place Mall.',
                'latitude' => -6.2208000,
                'longitude' => 106.8089000,
            ]
        );
        $ritzcarlton->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Ritz-Carlton+Jakarta+Pacific+Place', 'rating_score' => 9.4]
        );
        $ritzcarlton->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Ritz-Carlton+Jakarta+Pacific+Place', 'rating_score' => 9.5]
        );
        $ritzcarlton->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Ritz-Carlton+Jakarta+Pacific+Place', 'rating_score' => 4.8]
        );

        $fairmont = Accommodation::updateOrCreate(
            ['slug' => 'fairmont-jakarta'],
            [
                'area_id' => $senayanArea->id,
                'name' => 'Fairmont Jakarta',
                'type' => 'hotel',
                'star_rating' => 5,
                'address' => 'Jl. Asia Afrika No.8, Gelora, Tanah Abang, Jakarta Pusat',
                'price_range_label' => 'Rp2.800.000 - Rp9.000.000 / malam',
                'image_path' => '/images/accommodations/bobopod-kota-tua.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Dekat GBK & Senayan, akses mudah dengan TransJakarta Koridor 9.',
                'latitude' => -6.2171000,
                'longitude' => 106.8023000,
            ]
        );
        $fairmont->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Fairmont+Jakarta', 'rating_score' => 9.2]
        );
        $fairmont->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Fairmont+Jakarta', 'rating_score' => 9.1]
        );
        $fairmont->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Fairmont+Jakarta', 'rating_score' => 4.7]
        );

        // --- Blok M & Taman Literasi ---
        $alila = Accommodation::updateOrCreate(
            ['slug' => 'alila-scbd-jakarta'],
            [
                'area_id' => $blokMArea->id,
                'name' => 'Alila SCBD Jakarta',
                'type' => 'hotel',
                'star_rating' => 5,
                'address' => 'Jl. Jend. Sudirman, SCBD, Kebayoran Baru, Jakarta Selatan',
                'price_range_label' => 'Rp2.200.000 - Rp8.500.000 / malam',
                'image_path' => '/images/accommodations/mercure-jakarta-batavia.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Desain kontemporer dengan akses mudah ke MRT Blok M dan Taman Literasi.',
                'latitude' => -6.2283000,
                'longitude' => 106.8089000,
            ]
        );
        $alila->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Alila+SCBD+Jakarta', 'rating_score' => 9.0]
        );
        $alila->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Alila+SCBD+Jakarta', 'rating_score' => 9.1]
        );
        $alila->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Alila+SCBD+Jakarta', 'rating_score' => 4.6]
        );

        $holidayInnBlokM = Accommodation::updateOrCreate(
            ['slug' => 'holiday-inn-express-blok-m'],
            [
                'area_id' => $blokMArea->id,
                'name' => 'Holiday Inn Express Jakarta Blok M',
                'type' => 'hotel',
                'star_rating' => 3,
                'address' => 'Jl. Bulungan, Kramat Pela, Kebayoran Baru, Jakarta Selatan',
                'price_range_label' => 'Rp700.000 - Rp1.400.000 / malam',
                'image_path' => '/images/accommodations/bobopod-kota-tua.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Hotel bisnis modern, 5 menit jalan kaki ke Stasiun MRT Blok M BCA.',
                'latitude' => -6.2460000,
                'longitude' => 106.7980000,
            ]
        );
        $holidayInnBlokM->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Holiday+Inn+Express+Jakarta+Blok+M', 'rating_score' => 8.4]
        );
        $holidayInnBlokM->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Holiday+Inn+Express+Jakarta+Blok+M', 'rating_score' => 8.3]
        );
        $holidayInnBlokM->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Holiday+Inn+Express+Jakarta+Blok+M', 'rating_score' => 4.3]
        );
    }
}
