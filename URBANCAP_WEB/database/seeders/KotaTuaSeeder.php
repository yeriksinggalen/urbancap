<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Area;
use App\Models\CctvCamera;
use App\Models\CrowdLog;
use App\Models\Destination;
use App\Models\TransportHub;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KotaTuaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. RBAC Users
        User::updateOrCreate(
            ['email' => 'admin@urbancap.jakarta.go.id'],
            [
                'name' => 'Super Admin Dinas Pariwisata',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'assigned_area_slug' => null,
                'is_active' => true,
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator.kotatua@urbancap.jakarta.go.id'],
            [
                'name' => 'Operator CCTV Kota Tua',
                'password' => Hash::make('password'),
                'role' => User::ROLE_OPERATOR_CCTV,
                'assigned_area_slug' => 'kota-tua',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'mitra.kotatua@urbancap.jakarta.go.id'],
            [
                'name' => 'Mitra Pengelola Museum & Hotel',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CONTRIBUTOR_MITRA,
                'assigned_area_slug' => 'kota-tua',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'wisatawan@example.com'],
            [
                'name' => 'Wisatawan Jakarta',
                'password' => Hash::make('password'),
                'role' => User::ROLE_WISATAWAN,
                'assigned_area_slug' => null,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemangku.kebijakan@urbancap.jakarta.go.id'],
            [
                'name' => 'Pemangku Kebijakan DKI Jakarta',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PEMANGKU_KEBIJAKAN,
                'assigned_area_slug' => null,
                'is_active' => true,
            ]
        );

        // 2. Pilot Area: Kawasan Kota Tua
        $kotaTua = Area::updateOrCreate(
            ['slug' => 'kota-tua'],
            [
                'name' => 'Kawasan Kota Tua Jakarta',
                'description' => 'Kawasan cagar budaya Batavia dengan pusat museum, ruang publik ramah pejalan kaki, dan integrasi transportasi KRL serta TransJakarta.',
                'hero_image_path' => '/images/areas/kota-tua-hero.jpg',
                'latitude' => -6.1352000,
                'longitude' => 106.8133000,
                'is_pilot' => true,
            ]
        );

        // 3. Destinations & Accessibility Profiles
        $fatahillah = Destination::updateOrCreate(
            ['slug' => 'museum-sejarah-jakarta'],
            [
                'area_id' => $kotaTua->id,
                'name' => 'Museum Sejarah Jakarta (Museum Fatahillah)',
                'category' => 'museum',
                'description' => 'Bangunan bersejarah bekas Balai Kota Batavia yang menyimpan koleksi sejarah perjalanan kota Jakarta.',
                'address' => 'Jl. Taman Fatahillah No.1, Pinangsia, Tamansari, Jakarta Barat',
                'latitude' => -6.1352160,
                'longitude' => 106.8133010,
                'opening_hours' => '09:00 - 15:00 WIB (Selasa - Minggu)',
                'ticket_info' => 'Dewasa Rp10.000, Mahasiswa Rp5.000, Pelajar Rp2.000',
                'is_featured' => true,
                'is_verified' => true,
                'image_path' => '/images/destinations/museum-sejarah-jakarta.jpg',
            ]
        );

        $fatahillah->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $fatahillah->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => true,
                'tactile_paving' => true,
                'elevator_access' => false,
                'audio_guide' => false,
                'braille_info' => false,
                'accessibility_notes' => 'Lantai dasar ramah kursi roda melalui ramp pintu samping; lantai 2 menggunakan tangga kayu bersejarah.',
            ]
        );

        $museumBi = Destination::updateOrCreate(
            ['slug' => 'museum-bank-indonesia'],
            [
                'area_id' => $kotaTua->id,
                'name' => 'Museum Bank Indonesia',
                'category' => 'museum',
                'description' => 'Museum modern dengan tata pamer multimedia mengenai sejarah perbankan dan moneter Indonesia.',
                'address' => 'Jl. Pintu Besar Utara No.3, Pinangsia, Tamansari, Jakarta Barat',
                'latitude' => -6.1371170,
                'longitude' => 106.8130310,
                'opening_hours' => '08:00 - 15:30 WIB (Selasa - Minggu)',
                'ticket_info' => 'Umum Rp5.000',
                'is_featured' => true,
                'is_verified' => true,
                'image_path' => '/images/destinations/museum-bank-indonesia.jpg',
            ]
        );

        $museumBi->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $museumBi->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => true,
                'tactile_paving' => true,
                'elevator_access' => true,
                'audio_guide' => true,
                'braille_info' => true,
                'accessibility_notes' => 'Tersedia lift antar lantai, kursi roda pinjam gratis di resepsionis, dan panduan visual/audio ramah semua pengunjung.',
            ]
        );

        $kaliBesar = Destination::updateOrCreate(
            ['slug' => 'kawasan-kali-besar'],
            [
                'area_id' => $kotaTua->id,
                'name' => 'Kawasan Wisata Kali Besar',
                'category' => 'ruang_publik',
                'description' => 'Area pedestrian tepi kanal bersejarah dengan jembatan ikonik dan ruang terbuka untuk wisata sore.',
                'address' => 'Jl. Kali Besar Barat, Roa Malaka, Tambora, Jakarta Barat',
                'latitude' => -6.1342900,
                'longitude' => 106.8115400,
                'opening_hours' => '24 Jam',
                'ticket_info' => 'Gratis',
                'is_featured' => false,
                'is_verified' => true,
                'image_path' => '/images/destinations/kawasan-kali-besar.jpg',
            ]
        );

        $kaliBesar->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $kaliBesar->id],
            [
                'wheelchair_ramp' => true,
                'accessible_toilet' => false,
                'tactile_paving' => true,
                'elevator_access' => false,
                'audio_guide' => false,
                'braille_info' => false,
                'accessibility_notes' => 'Pedestrian datar dengan jalur pemandu tunanetra (guiding block) di sepanjang tepi kanal.',
            ]
        );

        // 4. Transport Hubs
        $stasiunKota = TransportHub::updateOrCreate(
            ['name' => 'Stasiun Jakarta Kota'],
            [
                'area_id' => $kotaTua->id,
                'mode_type' => 'krl',
                'corridor_or_line' => 'KRL Commuter Line (Bogor & Tanjung Priok)',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Tersedia ramp, jalur pemandu tunanetra, dan petugas pendamping pengunjung di pintu masuk.',
                'latitude' => -6.1376450,
                'longitude' => 106.8146200,
                'image_path' => '/images/transport/krl-jakarta-kota.jpg',
                'address' => 'Jl. Lada, Pinangsia, Tamansari, Jakarta Barat 11110',
                'operating_hours' => '05:00 – 23:00 WIB',
            ]
        );

        $halteTjKota = TransportHub::updateOrCreate(
            ['name' => 'Halte TransJakarta Kota'],
            [
                'area_id' => $kotaTua->id,
                'mode_type' => 'transjakarta',
                'corridor_or_line' => 'Koridor 1 (Blok M - Kota) & Koridor 12 (Pluit - Tanjung Priok)',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Halte lantai rata (level boarding) terhubung langsung ke zona pedestrian Kota Tua.',
                'latitude' => -6.1369200,
                'longitude' => 106.8141500,
                'image_path' => '/images/transport/halte-transjakarta.jpg',
                'address' => 'Jl. Pintu Besar Utara, Pinangsia, Tamansari, Jakarta Barat',
                'operating_hours' => '05:00 – 22:00 WIB',
            ]
        );

        $jaklingkoKota = TransportHub::updateOrCreate(
            ['name' => 'Titik JakLingko Stasiun Kota'],
            [
                'area_id' => $kotaTua->id,
                'mode_type' => 'jaklingko',
                'corridor_or_line' => 'Mikrotrans JAK.10 & JAK.13',
                'is_wheelchair_accessible' => false,
                'accessibility_notes' => 'Angkutan mikrotrans reguler; direkomendasikan TransJakarta atau KRL untuk pengguna kursi roda.',
                'latitude' => -6.1381000,
                'longitude' => 106.8149000,
                'image_path' => null,
                'address' => 'Area Stasiun Jakarta Kota, Jakarta Barat',
                'operating_hours' => '05:30 – 21:30 WIB',
            ]
        );

        $fatahillah->transportHubs()->syncWithoutDetaching([
            $stasiunKota->id => ['distance_meters' => 300, 'estimated_minutes' => 4, 'route_notes' => 'Keluar pintu utara Stasiun Kota melalui terowongan pedestrian.'],
            $halteTjKota->id => ['distance_meters' => 250, 'estimated_minutes' => 3, 'route_notes' => 'Jalan lurus ke arah Taman Fatahillah.'],
        ]);

        $museumBi->transportHubs()->syncWithoutDetaching([
            $stasiunKota->id => ['distance_meters' => 180, 'estimated_minutes' => 2, 'route_notes' => 'Tepat di seberang pintu barat Stasiun Jakarta Kota.'],
            $halteTjKota->id => ['distance_meters' => 120, 'estimated_minutes' => 2, 'route_notes' => 'Akses langsung dari Halte TransJakarta Kota.'],
            $jaklingkoKota->id => ['distance_meters' => 220, 'estimated_minutes' => 3, 'route_notes' => 'Turun di Jl. Pintu Besar Utara.'],
        ]);

        $kaliBesar->transportHubs()->syncWithoutDetaching([
            $stasiunKota->id => ['distance_meters' => 480, 'estimated_minutes' => 6, 'route_notes' => 'Melalui Taman Fatahillah ke arah barat menuju Jl. Kali Besar Timur.'],
        ]);

        // 5. CCTV Cameras (JakCCTV integration) & Decision-Support Logs
        $camFatahillah = CctvCamera::updateOrCreate(
            ['jakcctv_code' => 'JAKCCTV-KT-001'],
            [
                'area_id' => $kotaTua->id,
                'destination_id' => $fatahillah->id,
                'name' => 'CCTV Plaza Taman Fatahillah',
                'stream_type' => 'embed',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502535_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C07_CCTV-01/embed.html',
                'portal_url' => 'https://jakcctv.jakarta.go.id/publik',
                'current_crowd_level' => 'padat',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Area Plaza Fatahillah ramai pada sore hari. Pengunjung disarankan datang sebelum pukul 11.00 WIB atau menggunakan KRL ke Stasiun Jakarta Kota.',
                'is_active' => true,
                'latitude' => -6.1351000,
                'longitude' => 106.8132000,
                'last_verified_at' => now(),
            ]
        );

        $camPintuBesar = CctvCamera::updateOrCreate(
            ['jakcctv_code' => 'JAKCCTV-KT-002'],
            [
                'area_id' => $kotaTua->id,
                'destination_id' => $museumBi->id,
                'name' => 'CCTV Simpang Jl. Pintu Besar Utara - Stasiun Kota',
                'stream_type' => 'embed',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502540_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C02_CCTV-01/embed.html',
                'portal_url' => 'https://jakcctv.jakarta.go.id/publik',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'padat',
                'decision_recommendation' => 'Lalu lintas kendaraan pribadi padat di jam pulang kerja (16.30-19.00 WIB). Gunakan TransJakarta Koridor 1 atau KRL untuk menghindari kemacetan.',
                'is_active' => true,
                'latitude' => -6.1373000,
                'longitude' => 106.8139000,
                'last_verified_at' => now(),
            ]
        );

        // CCTV at Stasiun Jakarta Kota (transport hub camera)
        // NOTE: Stream URLs 502538 & 502542 return HTTP 404 — cameras kept in DB but deactivated
        $camStasiunKota = CctvCamera::updateOrCreate(
            ['jakcctv_code' => 'JAKCCTV-KT-003'],
            [
                'area_id' => $kotaTua->id,
                'destination_id' => null,
                'transport_hub_id' => $stasiunKota->id,
                'name' => 'CCTV Stasiun Jakarta Kota — Pintu Keluar Utara',
                'stream_type' => 'embed',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502538_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C04_CCTV-01/embed.html',
                'portal_url' => 'https://jakcctv.jakarta.go.id/publik',
                'current_crowd_level' => 'sedang',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Arus penumpang KRL stabil. Jalur pedestrian menuju Taman Fatahillah cukup lengang.',
                'is_active' => false,  // HTTP 404 — stream not available
                'latitude' => -6.1376000,
                'longitude' => 106.8145000,
                'last_verified_at' => now(),
            ]
        );

        // CCTV at Halte TransJakarta Kota
        $camHalteTj = CctvCamera::updateOrCreate(
            ['jakcctv_code' => 'JAKCCTV-KT-004'],
            [
                'area_id' => $kotaTua->id,
                'destination_id' => null,
                'transport_hub_id' => $halteTjKota->id,
                'name' => 'CCTV Halte TransJakarta Kota — Platform',
                'stream_type' => 'embed',
                'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502542_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C08_CCTV-01/embed.html',
                'portal_url' => 'https://jakcctv.jakarta.go.id/publik',
                'current_crowd_level' => 'sepi',
                'current_traffic_status' => 'lancar',
                'decision_recommendation' => 'Platform halte tidak terlalu ramai. Waktu tunggu bus perkiraan 5–8 menit.',
                'is_active' => false,  // HTTP 404 — stream not available
                'latitude' => -6.1369000,
                'longitude' => 106.8141000,
                'last_verified_at' => now(),
            ]
        );

        CrowdLog::create([
            'cctv_camera_id' => $camFatahillah->id,
            'verified_by' => $operator->id,
            'crowd_level' => 'padat',
            'traffic_status' => 'lancar',
            'estimated_density' => 78,
            'notes' => 'Kepadatan pengunjung meningkat di sekitar halaman Museum Fatahillah.',
            'decision_recommendation' => 'Arahkan pengunjung ke jalur pedestrian Museum Bank Indonesia yang lebih lengang.',
            'recorded_at' => now()->subMinutes(15),
        ]);

        CrowdLog::create([
            'cctv_camera_id' => $camPintuBesar->id,
            'verified_by' => $operator->id,
            'crowd_level' => 'sedang',
            'traffic_status' => 'padat',
            'estimated_density' => 62,
            'notes' => 'Antrean kendaraan di depan pintu timur Stasiun Jakarta Kota.',
            'decision_recommendation' => 'Rekomendasikan TransJakarta Koridor 1 dan akses terowongan bawah tanah Stasiun Kota.',
            'recorded_at' => now()->subMinutes(10),
        ]);

        // 6. Accommodations + OTA Deeplinks (No API, Deeplink only)
        $mercure = Accommodation::updateOrCreate(
            ['slug' => 'mercure-jakarta-batavia'],
            [
                'area_id' => $kotaTua->id,
                'name' => 'Mercure Jakarta Batavia',
                'type' => 'hotel',
                'star_rating' => 4,
                'address' => 'Jl. Kali Besar Barat No.44-46, Roa Malaka, Tambora, Jakarta Barat',
                'price_range_label' => 'Rp750.000 - Rp1.300.000 / malam',
                'image_path' => '/images/accommodations/mercure-jakarta-batavia.jpg',
                'is_wheelchair_accessible' => true,
                'accessibility_notes' => 'Tersedia kamar aksesibel kursi roda, lift, dan akses ramp lobi.',
                'latitude' => -6.1338000,
                'longitude' => 106.8109000,
            ]
        );

        $mercure->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Mercure+Jakarta+Batavia', 'rating_score' => 8.5]
        );
        $mercure->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Mercure+Jakarta+Batavia', 'rating_score' => 8.6]
        );
        $mercure->otaLinks()->updateOrCreate(
            ['platform_name' => 'TripAdvisor'],
            ['deeplink_url' => 'https://www.tripadvisor.com/Search?q=Mercure+Jakarta+Batavia', 'rating_score' => 4.5]
        );

        $bobopod = Accommodation::updateOrCreate(
            ['slug' => 'bobopod-kota-tua'],
            [
                'area_id' => $kotaTua->id,
                'name' => 'Bobopod Kota Tua, Jakarta',
                'type' => 'hostel',
                'star_rating' => 3,
                'address' => 'Jl. Taman Fatahillah No.3, Pinangsia, Tamansari, Jakarta Barat',
                'price_range_label' => 'Rp180.000 - Rp320.000 / malam',
                'image_path' => '/images/accommodations/bobopod-kota-tua.jpg',
                'is_wheelchair_accessible' => false,
                'accessibility_notes' => 'Akomodasi kapsul dekat Taman Fatahillah; akses tangga ke beberapa pod.',
                'latitude' => -6.1355000,
                'longitude' => 106.8126000,
            ]
        );

        $bobopod->otaLinks()->updateOrCreate(
            ['platform_name' => 'Traveloka'],
            ['deeplink_url' => 'https://www.traveloka.com/en-id/hotel/search?spec=Bobopod+Kota+Tua', 'rating_score' => 8.4]
        );
        $bobopod->otaLinks()->updateOrCreate(
            ['platform_name' => 'Agoda'],
            ['deeplink_url' => 'https://www.agoda.com/search?city=8691&q=Bobopod+Kota+Tua', 'rating_score' => 8.3]
        );
    }
}
