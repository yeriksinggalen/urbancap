<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\CctvCamera;
use Illuminate\Database\Seeder;

class JakCctvPublicSeeder extends Seeder
{
    /** @var array<int, array{name: string, feed: string, stream_url: string}> */
    private const PUBLIC_CAMERAS = [
        ['name' => 'JKP POLDA JPO JL. GATOT SUBROTO 7', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502045_JKP_POLDA_JPO-JL.-GATOT-SUBROTO-7_CCTV-01/embed.html'],
        ['name' => 'JKP POLDA JPO JL. GATOT SUBROTO 7', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502045_JKP_POLDA_JPO-JL.-GATOT-SUBROTO-7_CCTV-02/embed.html'],
        ['name' => 'JKP POLDA JL. GERBANG PEMUDA C02', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502155_JKP_POLDA_JL.-GERBANG-PEMUDA-C02_CCTV-01/embed.html'],
        ['name' => 'JKP POLDA JL. GERBANG PEMUDA C02', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502155_JKP_POLDA_JL.-GERBANG-PEMUDA-C02_CCTV-02/embed.html'],
        ['name' => 'JKP POLDA JL. GERBANG PEMUDA C03', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502160_JKP_POLDA_JL.-GERBANG-PEMUDA-C03_CCTV-01/embed.html'],
        ['name' => 'JKP POLDA JL. GERBANG PEMUDA C03', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502160_JKP_POLDA_JL.-GERBANG-PEMUDA-C03_CCTV-02/embed.html'],
        ['name' => 'JKP SATPOL PP JL. GERBANG PEMUDA C04', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502506_JKP_SATPOL-PP_JL.-GERBANG-PEMUDA-C04_CCTV-01/embed.html'],
        ['name' => 'JKP SATPOL PP JL. GERBANG PEMUDA C04', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502506_JKP_SATPOL-PP_JL.-GERBANG-PEMUDA-C04_CCTV-02/embed.html'],
        ['name' => 'JKP SATPOL PP JL. JEND. GATOT SUBROTO C11', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502507_JKP_SATPOL-PP_JL.-JEND.-GATOT-SUBROTO-C11_CCTV-01/embed.html'],
        ['name' => 'JKP SATPOL PP JL. JEND. GATOT SUBROTO C11', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502507_JKP_SATPOL-PP_JL.-JEND.-GATOT-SUBROTO-C11_CCTV-02/embed.html'],
        ['name' => 'JKB SATPOL PP SIMPANG JL. LETJEN. S. PARMAN C07', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502535_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C07_CCTV-01/embed.html'],
        ['name' => 'JKB SATPOL PP SIMPANG JL. LETJEN. S. PARMAN C07', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502535_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C07_CCTV-02/embed.html'],
        ['name' => 'JKB SATPOL PP SIMPANG JL. LETJEN. S. PARMAN C08', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502645_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C08_CCTV-01/embed.html'],
        ['name' => 'JKB SATPOL PP SIMPANG JL. LETJEN. S. PARMAN C08', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502645_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C08_CCTV-02/embed.html'],
        ['name' => 'JKP POLDA JL. JEND. GATOT SUBROTO C13', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503300_JKP_POLDA_JL.-JEND.-GATOT-SUBROTO-C13_CCTV-01/embed.html'],
        ['name' => 'JKP POLDA JL. JEND. GATOT SUBROTO C13', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503300_JKP_POLDA_JL.-JEND.-GATOT-SUBROTO-C13_CCTV-02/embed.html'],
        ['name' => 'JKP POLDA JL. TENTARA PELAJAR C04', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503301_JKP_POLDA_JL.-TENTARA-PELAJAR-C04_CCTV-01/embed.html'],
        ['name' => 'JKP POLDA JL. TENTARA PELAJAR C04', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503301_JKP_POLDA_JL.-TENTARA-PELAJAR-C04_CCTV-02/embed.html'],
        ['name' => 'JKP POLDA JL. JEND. GATOT SUBROTO C14', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503303_JKP_POLDA_JL.-JEND.-GATOT-SUBROTO-C14_CCTV-01/embed.html'],
        ['name' => 'JKP POLDA JL. JEND. GATOT SUBROTO C14', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503303_JKP_POLDA_JL.-JEND.-GATOT-SUBROTO-C14_CCTV-02/embed.html'],
        ['name' => 'JKP DBM FLYOVER LADOKGI C01', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503536_JKP_DBM_FLYOVER-LADOKGI-C01_CCTV-01/embed.html'],
        ['name' => 'JKP DBM FLYOVER LADOKGI C01', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503536_JKP_DBM_FLYOVER-LADOKGI-C01_CCTV-02/embed.html'],
        ['name' => 'JKP SATPOL PP SIMPANG JL. MH. THAMRIN C07', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502491_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C07_CCTV-01/embed.html'],
        ['name' => 'JKP SATPOL PP SIMPANG JL. MH. THAMRIN C07', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502491_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C07_CCTV-02/embed.html'],
        ['name' => 'JKP SATPOL PP SIMPANG JL. MH. THAMRIN C08', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502492_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C08_CCTV-01/embed.html'],
        ['name' => 'JKP SATPOL PP SIMPANG JL. MH. THAMRIN C08', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502492_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C08_CCTV-02/embed.html'],
        ['name' => 'JKP DISHUB JL. MH. THAMRIN C01', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501844_JKP_DISHUB_JL.-MH.-THAMRIN-C01_CCTV-01/embed.html'],
        ['name' => 'JKP DISHUB JL. MH. THAMRIN C01', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501844_JKP_DISHUB_JL.-MH.-THAMRIN-C01_CCTV-02/embed.html'],
        ['name' => 'JKP SATPOLPP JL. MH. THAMRIN C02', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501941_JKP_SATPOLPP_JL.-MH.-THAMRIN-C02_CCTV-01/embed.html'],
        ['name' => 'JKP SATPOLPP JL. MH. THAMRIN C02', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501941_JKP_SATPOLPP_JL.-MH.-THAMRIN-C02_CCTV-02/embed.html'],
        ['name' => 'JKP SATPOL PP SIMPANG JL. MH. THAMRIN C09', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502493_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C09_CCTV-01/embed.html'],
        ['name' => 'JKP SATPOL PP SIMPANG JL. MH. THAMRIN C09', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502493_JKP_SATPOL-PP_SIMPANG-JL.-MH.-THAMRIN-C09_CCTV-02/embed.html'],
        ['name' => 'JKP POLRI UOB PLAZA C01', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/504866_JKP_POLRI_UOB-PLAZA-C01_CCTV-01/embed.html'],
        ['name' => 'JKP POLRI UOB PLAZA C01', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/504866_JKP_POLRI_UOB-PLAZA-C01_CCTV-02/embed.html'],
        ['name' => 'JKP POLRI UOB PLAZA C01', 'feed' => 'CCTV-03', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/504866_JKP_POLRI_UOB-PLAZA-C01_CCTV-03/embed.html'],
        ['name' => 'Taman Literasi-C01', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501478_JKS_SATPOLPP_TAMAN-LITERASI-C01_CCTV-01/embed.html'],
        ['name' => 'Simpang Jl. Panglima Polim-C01', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501493_JKP_SATPOLPP_PASAR-TANAH-ABANG-C02_CCTV-02/embed.html'],
        ['name' => 'Jl. Sultan Agung-C03', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501594_JKS_DISGULKARMAT_JL.-MANGGARAI-UTARA-2-C01_CCTV-01/embed.html'],
        ['name' => 'Simpang Jl. Sultan Agung-C01', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501862_JKB_DISHUB_JL.-LETJEN.-S.-PARMAN-C01_CCTV-01/embed.html'],
        ['name' => 'Simpang Jl. Sultan Agung-C01', 'feed' => 'CCTV-03', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501862_JKB_DISHUB_JL.-LETJEN.-S.-PARMAN-C01_CCTV-03/embed.html'],
        ['name' => 'Simpang Jl. Sultan Agung-C02', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502041_JKP_POLDA_JL.-KH.-MAS-MANSYUR-C02_CCTV-02/embed.html'],
        ['name' => 'Pasar Tanah Abang-C02', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502540_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C02_CCTV-01/embed.html'],
        ['name' => 'Pasar Tanah Abang-C02', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/502540_JKB_SATPOL-PP_SIMPANG-JL.-LETJEN.-S.-PARMAN-C02_CCTV-02/embed.html'],
        ['name' => 'Jl. KH. Mas Mansyur-C02', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503343_JKP_DBM_JPO-JL.-CIDENG-TIMUR-C02_CCTV-01/embed.html'],
        ['name' => 'Jl. KH. Mas Mansyur-C02', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503343_JKP_DBM_JPO-JL.-CIDENG-TIMUR-C02_CCTV-02/embed.html'],
        ['name' => 'Jl. Jati Baru Raya-C02', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/503675_JKP_BAKESBANGPOL_JL.-JATI-BARU-RAYA-C02_CCTV-01/embed.html'],
        ['name' => 'Simpang Jl Nurdin Raya C01', 'feed' => 'CCTV-01', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501968-Simpang-Jl-Nurdin-Raya-C01_CCTV-01/embed.html'],
        ['name' => 'Simpang Jl Nurdin Raya C01', 'feed' => 'CCTV-02', 'stream_url' => 'https://dki-jkt.balitower.co.id:7028/501968-Simpang-Jl-Nurdin-Raya-C01_CCTV-02/embed.html'],
        ['name' => 'Senayan 018', 'feed' => 'CCTV-2', 'stream_url' => 'https://jakcctv.jakarta.go.id/Senayan-018-705979_2/embed.html?proto=hls'],
        ['name' => 'Senayan 001', 'feed' => 'CCTV-2', 'stream_url' => 'https://jakcctv.jakarta.go.id/Senayan-001-705084_2/embed.html?proto=hls'],
        ['name' => 'Bendungan Hilir 003', 'feed' => 'CCTV-1', 'stream_url' => 'https://jakcctv.jakarta.go.id/Bendungan-Hilir-003-700014_1/embed.html?proto=hls'],
        ['name' => 'Kebon Melati 010', 'feed' => 'CCTV-2', 'stream_url' => 'https://jakcctv.jakarta.go.id/Kebon-Melati-010-700332_2/embed.html?proto=hls'],
    ];

    public function run(): void
    {
        $areas = Area::query()->get()->keyBy('slug');
        $areaSlugs = [
            'gatot' => 'koridor-gatot-subroto-semanggi',
            'jakbar' => 'koridor-sparman-grogol-jakbar',
            'jakpus' => 'koridor-cideng-benhil-jakpus',
            'jaksel' => 'koridor-manggarai-palmerah-jaksel',
            'thamrin' => 'monas-thamrin',
            'senayan' => 'senayan-gbk',
            'blok_m' => 'blok-m-literasi',
        ];

        $publicCameraIds = [];

        foreach (self::PUBLIC_CAMERAS as $camera) {
            $areaSlug = $this->areaSlugFor($camera['name'], $areaSlugs);
            $area = $areas->get($areaSlug);
            if (! $area) {
                continue;
            }

            $site = basename(dirname(parse_url($camera['stream_url'], PHP_URL_PATH) ?: ''));
            $code = 'JAKCCTV-PUB-'.strtoupper(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $site), '-'));

            $record = CctvCamera::query()
                ->where('stream_url', $camera['stream_url'])
                ->orderByRaw('CASE WHEN jakcctv_code = ? THEN 0 ELSE 1 END', [$code])
                ->orderBy('id')
                ->first() ?? new CctvCamera(['stream_url' => $camera['stream_url']]);

            if ($record->area_id !== $area->id) {
                $record->fill(['latitude' => $area->latitude, 'longitude' => $area->longitude]);
            }

            // Legacy demo rows can share an embed URL with a real public camera.
            if ($record->jakcctv_code !== $code) {
                $record->fill([
                    'current_crowd_level' => 'belum_dianalisis',
                    'current_traffic_status' => 'belum_dianalisis',
                    'decision_recommendation' => 'Tayangan tersedia dari JakCCTV. Status keramaian dan lalu lintas belum dianalisis.',
                ]);
            }

            if ($record->current_crowd_level === 'belum_dianalisis' && $record->current_traffic_status === 'belum_dianalisis') {
                $record->last_verified_at = null;
            }

            $record->fill([
                'area_id' => $area->id,
                'region_category' => $area->name,
                'name' => $camera['name'].' — '.$camera['feed'],
                'jakcctv_code' => $code,
                'stream_type' => 'embed',
                'portal_url' => 'https://jakcctv.jakarta.go.id/publik',
                'is_active' => true,
            ])->save();
            $publicCameraIds[] = $record->id;
        }

        if ($publicCameraIds !== []) {
            CctvCamera::query()->whereNotIn('id', $publicCameraIds)->update(['is_active' => false]);
        }
    }

    /** @param array<string, string> $areaSlugs */
    private function areaSlugFor(string $name, array $areaSlugs): string
    {
        $normalizedName = strtolower($name);

        return match (true) {
            str_contains($normalizedName, 'gerbang pemuda'), str_contains($normalizedName, 'senayan') => $areaSlugs['senayan'],
            str_contains($normalizedName, 'taman literasi'), str_contains($normalizedName, 'panglima polim') => $areaSlugs['blok_m'],
            str_contains($normalizedName, 'sultan agung'), str_contains($normalizedName, 'tentara pelajar') => $areaSlugs['jaksel'],
            str_contains($normalizedName, 'nurdin raya'), str_contains($normalizedName, 's. parman') => $areaSlugs['jakbar'],
            str_contains($normalizedName, 'gatot subroto'), str_contains($normalizedName, 'jpo jl. gatot'), str_contains($normalizedName, 'flyover ladokgi') => $areaSlugs['gatot'],
            str_contains($normalizedName, 'thamrin'), str_contains($normalizedName, 'uob plaza') => $areaSlugs['thamrin'],
            default => $areaSlugs['jakpus'],
        };
    }
}
