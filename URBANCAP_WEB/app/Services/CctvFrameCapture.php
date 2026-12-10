<?php

namespace App\Services;

use App\Models\CctvCamera;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class CctvFrameCapture
{
    public function supports(CctvCamera $camera): bool
    {
        return $this->source($camera) !== null;
    }

    /** @return array{image: string, label: string, log_source: string} */
    public function capture(CctvCamera $camera): array
    {
        $source = $this->source($camera);
        if ($source === null) {
            throw new RuntimeException('Format sumber kamera belum didukung untuk pengambilan gambar otomatis.');
        }

        if ($source['video']) {
            $image = $this->fromHls($source['url']);
        } else {
            try {
                $image = $this->fromSnapshot($source['url']);
            } catch (RuntimeException $exception) {
                if (! isset($source['fallback_url'])) {
                    throw $exception;
                }

                $image = '';
            }
        }

        if (! $this->isUsableImage($image) && isset($source['fallback_url'])) {
            $image = $this->fromHls($source['fallback_url']);
        }

        if (! $this->isUsableImage($image)) {
            throw new RuntimeException('Sumber kamera tidak mengembalikan gambar JPG, PNG, atau WebP yang dapat digunakan.');
        }

        return [
            'image' => $image,
            'label' => $source['label'],
            'log_source' => $source['video'] ? 'ai_stream' : 'ai_snapshot',
        ];
    }

    /** @return array{url: string, label: string, video: bool, fallback_url?: string}|null */
    private function source(CctvCamera $camera): ?array
    {
        $url = (string) $camera->stream_url;
        $parts = parse_url($url);
        if (! is_array($parts) || ! isset($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        $scheme = $parts['scheme'] ?? '';
        $path = $parts['path'] ?? '';
        $host = strtolower($parts['host']);
        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);
        if ($camera->stream_type === 'snapshot'
            && $host === 'dki-jkt.balitower.co.id'
            && $port === 7028
            && $scheme === 'https'
            && preg_match('~^/[a-zA-Z0-9_.-]+/preview\.jpg$~', $path)) {
            return ['url' => $url, 'label' => 'Snapshot JakCCTV', 'video' => false];
        }

        if ($camera->stream_type === 'hls'
            && $host === 'jakcctv.jakarta.go.id'
            && $scheme === 'https'
            && $port === 443
            && preg_match('~^/[a-zA-Z0-9_.-]+/index(?:\.fmp4)?\.m3u8$~', $path)) {
            return ['url' => $url, 'label' => 'JakCCTV HLS', 'video' => true];
        }

        if ($camera->stream_type !== 'embed' || $scheme !== 'https' || ! preg_match('~^(/[a-zA-Z0-9_.-]+)/embed\.html$~', $path, $matches)) {
            return null;
        }

        $streamPath = $matches[1];

        return match (true) {
            $host === 'dki-jkt.balitower.co.id' && $port === 7028 => [
                'url' => 'https://dki-jkt.balitower.co.id:7028'.$streamPath.'/preview.jpg',
                'label' => 'JakCCTV snapshot',
                'video' => false,
                'fallback_url' => 'https://dki-jkt.balitower.co.id:7028'.$streamPath.'/index.m3u8',
            ],
            $host === 'jakcctv.jakarta.go.id' && $port === 443 => [
                'url' => 'https://jakcctv.jakarta.go.id'.$streamPath.'/index.fmp4.m3u8',
                'label' => 'JakCCTV HLS',
                'video' => true,
            ],
            default => null,
        };
    }

    private function fromSnapshot(string $url): string
    {
        $response = Http::withHeaders(['Cache-Control' => 'no-cache'])
            ->withoutRedirecting()
            ->connectTimeout(5)
            ->timeout(12)
            ->get($url);

        if (! $response->successful()) {
            throw new RuntimeException("Snapshot tidak tersedia (HTTP {$response->status()}).");
        }

        return $response->body();
    }

    private function fromHls(string $url): string
    {
        $result = Process::timeout(18)->run([
            (string) config('services.gemini.cctv_ffmpeg', 'ffmpeg'),
            '-nostdin', '-hide_banner', '-loglevel', 'error',
            '-extension_picky', '0',
            '-protocol_whitelist', 'https,tls,tcp,crypto',
            '-rw_timeout', '8000000',
            '-i', $url,
            '-map', '0:v:0', '-frames:v', '1',
            '-vf', "scale='min(960,iw)':-2",
            '-f', 'image2pipe', '-c:v', 'mjpeg', '-q:v', '4', '-threads', '1', 'pipe:1',
        ]);

        if (! $result->successful() || $result->output() === '') {
            throw new RuntimeException('Frame HLS tidak tersedia. Periksa tayangan sumber dan instalasi FFmpeg.');
        }

        return $result->output();
    }

    private function isUsableImage(string $image): bool
    {
        return strlen($image) <= 5 * 1024 * 1024
            && in_array(
                (@getimagesizefromstring($image))['mime'] ?? null,
                ['image/jpeg', 'image/png', 'image/webp'],
                true,
            );
    }
}
