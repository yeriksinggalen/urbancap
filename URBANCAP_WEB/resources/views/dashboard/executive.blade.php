@extends('layouts.app')

@section('title', 'Command Center Pemangku Kebijakan — Jakarta Smart Tourism & SDGs')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>.leaflet-container { z-index: 10; font-family: inherit; }</style>
@endpush

@section('content')
@php $hasFreshCameraData = $summary['fresh_cameras'] > 0; @endphp
<div class="mx-auto w-full max-w-7xl px-4 pt-5 sm:px-6 lg:px-8" id="ringkasan">
    <section class="grid overflow-hidden rounded-3xl bg-slate-950 text-white shadow-lg sm:grid-cols-5">
        <div class="relative min-h-[190px] sm:col-span-2 sm:min-h-[230px]">
            <img src="{{ asset('images/areas/kota-tua-hero.jpg') }}" alt="Suasana kawasan Kota Tua Jakarta"
                 class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
        </div>
        <div class="flex flex-col justify-center gap-5 p-6 sm:col-span-3 sm:p-8 lg:p-10">
            <div>
                <p class="text-xs font-semibold tracking-wide text-sky-300">Dasbor pemangku kebijakan</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Pemantauan Kota Jakarta</h1>
                <p class="mt-2 text-sm text-slate-300">Selamat datang, {{ $user->name }}.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="#pantauan-cctv"
                   class="inline-flex items-center rounded-xl bg-sky-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600 hc-accent">
                    Lihat CCTV
                </a>
                <a href="#peta-pemantauan" class="px-2 py-2.5 text-sm font-semibold text-slate-300 transition hover:text-white">Peta pemantauan</a>
                <a href="{{ route('portal.index') }}" class="px-2 py-2.5 text-sm font-semibold text-slate-300 transition hover:text-white">Portal publik</a>
            </div>
        </div>
    </section>
</div>

<div class="mx-auto max-w-7xl space-y-7 px-4 py-7 sm:px-6 lg:px-8 lg:py-9">

    {{-- Ringkasan utama --}}
    <section class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4" aria-label="Ringkasan kota">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs hc-surface">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">CCTV aktif</p>
            <p id="kpi-total-cameras" class="text-3xl font-black text-slate-900 mt-1">{{ $summary['total_cameras'] }}</p>
            <p id="kpi-analysis-coverage" class="mt-1 text-xs font-medium text-slate-500">{{ $summary['fresh_cameras'] }} dari {{ $summary['total_cameras'] }} kamera memiliki data terbaru ({{ $summary['analysis_freshness_minutes'] }} menit)</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs hc-surface">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Peringatan kritis</p>
            <p id="kpi-critical" class="text-3xl font-black text-rose-700 mt-1">{{ $hasFreshCameraData ? $summary['critical_alerts'] : '—' }}</p>
            <p id="kpi-alert-note" class="mt-1 text-xs font-medium text-slate-500">
                @if($hasFreshCameraData)
                    <span id="kpi-warning">{{ $summary['warning_alerts'] }}</span> perlu perhatian
                @else
                    Belum ada analisis terbaru
                @endif
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs hc-surface">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Kepadatan rata-rata</p>
            <p id="kpi-density" class="text-3xl font-black text-amber-600 mt-1">{{ $summary['avg_density'] === null ? '—' : $summary['avg_density'].'%' }}</p>
            <p id="kpi-density-note" class="mt-1 text-xs font-medium text-slate-500">{{ $summary['density_samples'] === 0 ? 'Belum ada data kepadatan' : 'Data dari '.$summary['density_samples'].' kamera · '.$summary['analysis_freshness_minutes'].' menit terakhir' }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs hc-surface">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Ekosistem wisata</p>
            <p class="text-3xl font-black text-indigo-700 mt-1">{{ $summary['total_destinations'] }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500">Destinasi · {{ $summary['total_hubs'] }} transit · {{ $summary['total_accommodations'] }} hotel</p>
        </div>
    </section>

    {{-- BMKG weather context for visitor planning and city operations --}}
    <section id="cuaca-destinasi" aria-labelledby="cuaca-destinasi-heading" class="scroll-mt-32 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs xl:scroll-mt-24 hc-surface">
        <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-200 px-5 py-4 sm:px-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-sky-700">BMKG</p>
                <h2 id="cuaca-destinasi-heading" class="mt-1 text-lg font-extrabold text-slate-900 sm:text-xl">Prakiraan cuaca kawasan wisata</h2>
                <p class="mt-1 text-sm text-slate-600">Kondisi beberapa jam ke depan untuk empat klaster destinasi utama.</p>
            </div>
            <a href="https://www.bmkg.go.id/cuaca/prakiraan-cuaca/31" target="_blank" rel="noopener noreferrer"
               class="text-sm font-semibold text-sky-800 underline decoration-sky-300 underline-offset-4 hover:text-sky-950">Buka prakiraan BMKG</a>
        </div>

        @if($weatherData['warnings']['available'])
            @if(count($weatherData['warnings']['items']) > 0)
                <div class="border-b border-rose-200 bg-rose-50 px-5 py-4 sm:px-6">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <p class="font-bold text-rose-950">Peringatan dini cuaca aktif · DKI Jakarta</p>
                        <p class="text-xs text-rose-900">Umpan BMKG diperbarui {{ $weatherData['warnings']['updated_at'] }}</p>
                    </div>
                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                        @foreach($weatherData['warnings']['items'] as $warning)
                        <a href="{{ $warning['link'] }}" target="_blank" rel="noopener noreferrer" class="block rounded-xl border border-rose-200 bg-white/90 p-3 transition hover:border-rose-400">
                            <p class="text-sm font-bold text-slate-900">{{ $warning['title'] }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $warning['description'] }}</p>
                            <p class="mt-2 text-[11px] font-semibold text-rose-900">Diterbitkan {{ $warning['published_at'] }}</p>
                        </a>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="border-b border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-700 sm:px-6">
                    Tidak ada peringatan dini aktif untuk DKI Jakarta pada umpan BMKG terbaru.
                    <span class="text-xs text-slate-500">Diperbarui {{ $weatherData['warnings']['updated_at'] }}</span>
                </p>
            @endif
        @else
            <p class="border-b border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-600 sm:px-6">Umpan peringatan BMKG belum dapat dimuat.</p>
        @endif

        <div class="grid gap-3 p-4 sm:grid-cols-2 sm:p-5 xl:grid-cols-4">
            @foreach($weatherData['areas'] as $weatherArea)
            @php
                $weatherRecommendation = match ($weatherArea['recommendation']) {
                    'severe' => 'Tinjau peringatan aktif dan siapkan alternatif kegiatan dalam ruang.',
                    'rain' => 'Sarankan pengunjung membawa pelindung hujan dan cek akses perjalanan.',
                    'hot' => 'Sediakan informasi hidrasi dan perlindungan dari panas untuk pengunjung.',
                    default => 'Pantau pembaruan sebelum kegiatan luar ruang dimulai.',
                };
            @endphp
            <article class="min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="truncate font-bold text-slate-900">{{ $weatherArea['name'] }}</h3>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $weatherArea['locality'] }}</p>
                    </div>
                    @if($weatherArea['stale'])
                    <span class="shrink-0 rounded-full bg-amber-100 px-2 py-1 text-[10px] font-bold text-amber-900">Data tersimpan</span>
                    @endif
                </div>
                @if($weatherArea['available'] && $weatherArea['forecast'])
                <div class="mt-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $weatherArea['forecast']['condition'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">Prakiraan {{ $weatherArea['forecast']['time'] }} WIB</p>
                    </div>
                    <p class="shrink-0 text-3xl font-black tracking-tight text-slate-900">{{ $weatherArea['forecast']['temperature'] ?? '—' }}<span class="text-base font-semibold">°C</span></p>
                </div>
                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 border-t border-slate-200 pt-3 text-xs text-slate-600">
                    <span>Kelembapan {{ $weatherArea['forecast']['humidity'] ?? '—' }}%</span>
                    <span>Angin {{ $weatherArea['forecast']['wind_speed'] ?? '—' }} km/jam</span>
                </div>
                <p class="mt-3 min-h-10 border-l-2 border-sky-500 pl-3 text-xs leading-relaxed text-slate-700">{{ $weatherRecommendation }}</p>
                @else
                <p class="mt-4 rounded-lg bg-white px-3 py-4 text-sm text-slate-600">Prakiraan sementara belum tersedia.</p>
                @endif
            </article>
            @endforeach
        </div>

        <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 border-t border-slate-200 px-5 py-3 text-[11px] leading-relaxed text-slate-500 sm:px-6">
            <p>Sumber: BMKG. Prakiraan mewakili kelurahan terdekat dan dapat berubah.</p>
            <p>Prakiraan diproduksi: {{ data_get(collect($weatherData['areas'])->first(fn ($item) => filled($item['analysis_at'] ?? null)), 'analysis_at', '—') }}</p>
        </div>
    </section>

    {{-- 2. ALL JAKARTA CCTV WALL + LIVE PLAYER --}}
    <section id="pantauan-cctv" aria-labelledby="pantauan-cctv-heading" class="scroll-mt-32 space-y-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 xl:scroll-mt-24 hc-surface">
        <h2 id="pantauan-cctv-heading" class="text-xl font-extrabold text-slate-900 sm:text-2xl">{{ $cameras->count() }} tayangan CCTV Jakarta</h2>

        {{-- CCTV filters --}}
        <div class="grid gap-3 rounded-xl bg-slate-50 p-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto]">
            <label for="cctv-area-filter" class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-700">
                Kawasan
                <select id="cctv-area-filter" onchange="filterCctvCards(this)"
                        class="w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="">Semua kawasan</option>
                    @foreach($areas->filter(fn ($area) => $cameras->contains('area_id', $area->id)) as $a)
                    <option value="{{ $a->slug }}">{{ $a->name }}</option>
                    @endforeach
                </select>
            </label>
            <label for="cctv-region-filter" class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-700">
                Koridor
                @php $regionCategories = $cameras->pluck('region_category')->unique()->filter()->sort()->values(); @endphp
                <select id="cctv-region-filter" onchange="filterCctvCards(this)"
                        class="w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="">Semua koridor</option>
                    @foreach($regionCategories as $rc)
                    <option value="{{ $rc }}">{{ $rc }}</option>
                    @endforeach
                </select>
            </label>
            <label for="cctv-wall-page-size" class="grid gap-1.5 text-xs font-semibold text-slate-700">
                Kamera per halaman
                <select id="cctv-wall-page-size" onchange="renderExecutiveCctvWall(1)"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="4">4</option>
                    <option value="8" selected>8</option>
                    <option value="12">12</option>
                    <option value="16">16</option>
                </select>
            </label>
        </div>
        {{-- Active CCTV Player Panel --}}
        @php $firstCam = $cameras->first(); @endphp
        <div id="exec-cctv-player" @class(['hidden' => !$firstCam])>
            <div class="grid overflow-hidden rounded-2xl border border-slate-800 bg-slate-950 text-white lg:grid-cols-5">
                <div class="aspect-video min-w-0 bg-black lg:col-span-3">
                    <iframe id="exec-cctv-iframe"
                            src="{{ $firstCam?->stream_url ?: 'about:blank' }}"
                            class="block h-full w-full border-0"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer"
                            title="{{ $firstCam ? 'Tayangan '.$firstCam->name : 'Tayangan CCTV' }}"></iframe>
                </div>
                <div class="flex min-w-0 flex-col justify-center gap-4 p-4 sm:p-5 lg:col-span-2">
                    <div>
                        <h3 id="exec-cam-name" class="text-base font-bold leading-snug sm:text-lg">{{ $firstCam?->name }}</h3>
                        <p id="exec-cam-area" class="mt-1 text-sm text-slate-400">{{ $firstCam?->region_category ?? $firstCam?->area?->name }}</p>
                    </div>
                    <dl class="grid grid-cols-2 gap-3 border-y border-slate-700 py-3 text-xs">
                        <div>
                            <dt class="text-slate-400">Keramaian</dt>
                            <dd id="exec-cam-crowd" class="mt-1 font-semibold text-slate-100">{{ ucfirst(str_replace('_', ' ', $firstCam?->current_crowd_level ?? 'belum dianalisis')) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400">Lalu lintas</dt>
                            <dd id="exec-cam-traffic" class="mt-1 font-semibold text-slate-100">{{ ucfirst(str_replace('_', ' ', $firstCam?->current_traffic_status ?? 'belum dianalisis')) }}</dd>
                        </div>
                    </dl>
                    <p id="exec-cam-rec" class="text-xs leading-relaxed text-slate-300" @if(!$firstCam?->decision_recommendation) hidden @endif>{{ $firstCam?->decision_recommendation }}</p>
                    <a id="exec-cam-external" href="{{ $firstCam?->stream_url }}" target="_blank" rel="noopener noreferrer"
                       class="self-start rounded-lg bg-sky-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-sky-600 hc-accent {{ !$firstCam?->stream_url ? 'hidden' : '' }}">
                        Buka tayangan
                    </a>
                </div>
            </div>
        </div>

        <div id="exec-cctv-grid" class="grid scroll-mt-24 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"></div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4">
            <p id="cctv-wall-page-label" role="status" class="text-xs font-semibold text-slate-600"></p>
            <div class="flex items-center gap-2">
                <button id="cctv-wall-prev" type="button" onclick="changeExecutiveCctvWallPage(-1)"
                        class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 disabled:opacity-40">Sebelumnya</button>
                <button id="cctv-wall-next" type="button" onclick="changeExecutiveCctvWallPage(1)"
                        class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 disabled:opacity-40">Berikutnya</button>
            </div>
        </div>
    </section>

    {{-- 3. REALTIME SECURITY & TRAFFIC ALERTS + LIVE CCTV MAP --}}
    <section id="peta-pemantauan" class="grid scroll-mt-32 items-start gap-6 lg:grid-cols-12 xl:scroll-mt-24">
        {{-- Left: Integrated Spatial Map (CCTV + Jakarta Satu Layers + Destinations + Transit) --}}
        <div class="lg:col-span-7 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
            <div class="p-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Peta pemantauan</h2>
                </div>
                <div class="flex flex-wrap gap-1.5 text-xs" role="group" aria-label="Filter peta">
                    @foreach(['all' => 'Semua', 'alerts' => 'Perlu perhatian', 'transit' => 'Transit'] as $mode => $label)
                    <button type="button" onclick="filterExecMap('{{ $mode }}')" data-exec-map-mode="{{ $mode }}" aria-pressed="{{ $mode === 'all' ? 'true' : 'false' }}"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:border-sky-600 aria-pressed:border-sky-800 aria-pressed:bg-sky-800 aria-pressed:text-white">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            <div id="executive-map" class="z-0 flex h-72 w-full items-center justify-center bg-slate-100 sm:h-96" aria-label="Peta pemantauan Jakarta">
                <p id="exec-map-fallback" class="p-4 text-center text-sm text-slate-600">Peta belum tersedia. Tayangan CCTV tetap dapat dibuka.</p>
            </div>
            <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span> Kritis</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Waspada</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Normal</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span> Belum dianalisis</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Wisata</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span> Transit</span>
                </div>
            </div>
        </div>

        {{-- Right: Real-time Security & Traffic Alert Feed --}}
        <div class="lg:col-span-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 p-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Peringatan kota</h2>
                    <p id="alert-sync-status" role="status" class="text-xs text-slate-600">Status tersimpan dari CCTV</p>
                </div>
                <button type="button" id="exec-refresh-alerts" onclick="refreshExecutiveAlerts()"
                        class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:border-sky-400 text-xs font-bold text-slate-700 transition">
                    Perbarui
                </button>
            </div>
            <div id="executive-alerts-list" class="max-h-96 divide-y divide-slate-100 overflow-y-auto"></div>
            <p id="executive-alerts-empty" class="p-6 text-center text-sm leading-relaxed text-slate-600" @if($alerts->isNotEmpty()) hidden @endif>
                @if($summary['total_cameras'] === 0)
                    Belum ada kamera aktif.
                @elseif($summary['fresh_cameras'] === 0)
                    Belum ada analisis CCTV dalam {{ $summary['analysis_freshness_minutes'] }} menit terakhir. Peringatan baru ditampilkan setelah kondisi kamera diperbarui.
                @else
                    Tidak ada peringatan dari kamera dengan data terbaru.
                @endif
            </p>
            <template id="executive-alert-template">
                <article class="space-y-2 bg-white p-4 hc-surface">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <p data-alert-severity class="font-bold"></p>
                        <p data-alert-density class="font-semibold text-slate-700"></p>
                    </div>
                    <h3 data-alert-name class="text-sm font-bold text-slate-900"></h3>
                    <p data-alert-area class="text-xs text-slate-600"></p>
                    <p data-alert-observed class="text-xs text-slate-600" hidden></p>
                    <p data-alert-recommendation class="text-xs leading-relaxed text-slate-700"></p>
                    <button type="button" class="text-xs font-semibold text-sky-700 hover:underline">Lihat CCTV</button>
                </article>
            </template>
        </div>
    </section>

    {{-- 4. JAKARTA SATU SPATIAL DATA INTEGRATION --}}
    <section id="data-spasial" class="scroll-mt-32 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs xl:scroll-mt-24 hc-surface">
        <div class="flex flex-col justify-between gap-4 bg-slate-50 p-5 sm:flex-row sm:items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-sky-700">Data spasial</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Jakarta Satu</h2>
                <p class="text-xs text-slate-600 mt-1">Peta tata ruang dan informasi kawasan Jakarta.</p>
            </div>
            <a href="{{ $jakartaSatuUrl }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex self-start rounded-lg bg-sky-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-800 sm:self-auto hc-accent">Buka Jakarta Satu</a>
        </div>
        <details class="border-t border-slate-200">
            <summary class="cursor-pointer px-5 py-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Ringkasan kawasan</summary>
            <div class="grid gap-4 px-5 pb-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach($areas as $a)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-900">{{ $a->name }}</span>
                        @if($a->is_pilot)
                        <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800">Pilot</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500">{{ $a->destinations_count }} destinasi · {{ $a->cctv_cameras_count }} CCTV · {{ $a->transport_hubs_count }} transit · {{ $a->accommodations_count }} hotel</p>
                </div>
                @endforeach
            </div>
        </details>
    </section>

    {{-- 5. DECISION SUPPORT: TOURISM & OVERALL URBAN DEVELOPMENT (SDGs) --}}
    <section id="indikator-sdgs" class="grid scroll-mt-32 items-start gap-6 lg:grid-cols-12 xl:scroll-mt-24">
        {{-- Left: SDGs Matrix --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4 hc-surface">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Pembangunan berkelanjutan</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Indikator SDGs</h2>
            </div>
            <div class="space-y-3">
                @foreach($sdgPillars as $pillar)
                <details class="rounded-xl border border-slate-200 bg-slate-50/70">
                    <summary class="cursor-pointer list-none space-y-2 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="rounded-lg bg-slate-900 px-2.5 py-1 text-xs font-black text-white">{{ $pillar['sdg'] }}</span>
                                <h3 class="text-sm font-extrabold text-slate-900">{{ $pillar['title'] }}</h3>
                            </div>
                            <span class="text-sm font-black text-emerald-700">{{ $pillar['score'] }}/100</span>
                        </div>
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-emerald-600" style="width: {{ min(100, $pillar['score']) }}%"></div>
                        </div>
                        <p class="text-[11px] font-semibold text-slate-500">{{ $pillar['metrics'] }}</p>
                        <p class="text-[11px] font-semibold text-sky-700">Lihat rekomendasi</p>
                    </summary>
                    <p class="mx-4 mb-4 border-l-2 border-sky-500 pl-3 text-xs leading-relaxed text-slate-700">
                        <strong>Rekomendasi Kebijakan:</strong> {{ $pillar['policy_action'] }}
                    </p>
                </details>
                @endforeach
            </div>
        </div>

        {{-- Right: AI Policy Decision Advisor --}}
        <div id="konsultasi-kebijakan" class="scroll-mt-32 space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-5 xl:scroll-mt-24 hc-surface">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Konsultasi kebijakan</h2>
                <p class="text-xs text-slate-500 mt-1">Pilih topik atau tulis pertanyaan.</p>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <button type="button" onclick="setAdvisorPrompt('Bagaimana strategi pemerataan wisatawan dari Kota Tua ke Monas, Senayan, dan Blok M sesuai SDG 8 & SDG 11?')"
                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-100 text-slate-700 text-[11px] font-semibold transition">
                    Pariwisata
                </button>
                <button type="button" onclick="setAdvisorPrompt('Titik mana yang membutuhkan prioritas pengamanan dan rekayasa lalu lintas saat ini berdasarkan CCTV?')"
                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 text-slate-700 text-[11px] font-semibold transition">
                    Keamanan & lalin
                </button>
                <button type="button" onclick="setAdvisorPrompt('Apa prioritas pembangunan infrastruktur inklusif dan rendah emisi (SDG 11 & SDG 13) berikutnya?')"
                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-100 text-slate-700 text-[11px] font-semibold transition">
                    Infrastruktur & iklim
                </button>
            </div>

            <form id="policy-advisor-form" class="space-y-3">
                @csrf
                <select id="advisor-focus" aria-label="Fokus analisis" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-700">
                    <option value="all">Fokus: Pariwisata + Pembangunan SDGs Menyeluruh</option>
                    <option value="tourism">Fokus: Pembangunan Pariwisata Berkelanjutan</option>
                    <option value="sdgs">Fokus: Pencapaian Target SDGs DKI Jakarta</option>
                    <option value="security_traffic">Fokus: Keamanan & Rekayasa Lalu Lintas</option>
                </select>
                <textarea id="advisor-question" aria-label="Pertanyaan kebijakan" rows="3" required maxlength="600"
                          placeholder="Tulis pertanyaan kebijakan Anda di sini..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500"></textarea>
                <button type="submit" id="advisor-submit-btn"
                        class="w-full py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold transition">
                    Analisis & Berikan Rekomendasi Kebijakan
                </button>
            </form>

            <div id="advisor-output" role="status" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line"></div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
@php
    $execCamerasJson = $cameras->map(fn ($c) => [
        'id' => $c->id,
        'name' => $c->name,
        'area' => $c->area?->name ?? 'DKI Jakarta',
        'area_slug' => $c->area?->slug ?? '',
        'region' => $c->region_category ?? 'DKI Jakarta',
        'stream_url' => $c->stream_url,
        ...$cameraStatuses[$c->id],
        'lat' => (float) $c->latitude,
        'lng' => (float) $c->longitude,
    ])->values();

    $execDestinationsJson = $destinations->map(fn ($d) => [
        'name' => $d->name,
        'area' => $d->area?->name ?? '',
        'lat' => (float) $d->latitude,
        'lng' => (float) $d->longitude,
    ])->values();

    $execHubsJson = $transportHubs->map(fn ($h) => [
        'name' => $h->name,
        'mode' => strtoupper($h->mode_type),
        'lat' => (float) $h->latitude,
        'lng' => (float) $h->longitude,
    ])->values();
@endphp
<script>
const EXEC_CAMERAS = {{ \Illuminate\Support\Js::from($execCamerasJson) }};
const EXEC_DESTINATIONS = {{ \Illuminate\Support\Js::from($execDestinationsJson) }};
const EXEC_HUBS = {{ \Illuminate\Support\Js::from($execHubsJson) }};

let execMap, cctvLayer, destLayer, hubLayer;
let execAlerts = {{ \Illuminate\Support\Js::from($alerts->values()) }};
let execAlertSummary = {{ \Illuminate\Support\Js::from($summary) }};
let execMapMode = 'all';
let execActiveCameraId = EXEC_CAMERAS[0]?.id ?? null;
let execCctvWallPage = 1;

document.addEventListener('DOMContentLoaded', () => {
    renderExecutiveCctvWall(1);
    renderExecutiveAlerts();
    setInterval(refreshExecutiveAlerts, 30000);
    if (typeof L === 'undefined') return;

    document.getElementById('exec-map-fallback').remove();
    execMap = L.map('executive-map').setView([-6.185, 106.815], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap • JakCCTV & Jakarta Satu Integration',
        maxZoom: 19,
    }).addTo(execMap);

    cctvLayer = L.layerGroup().addTo(execMap);
    destLayer = L.layerGroup().addTo(execMap);
    hubLayer = L.layerGroup().addTo(execMap);

    renderExecMap(execMapMode);
    const cameraLocations = EXEC_CAMERAS.filter(camera => camera.lat && camera.lng).map(camera => [camera.lat, camera.lng]);
    if (cameraLocations.length > 0) {
        execMap.fitBounds(cameraLocations, { padding: [25, 25], maxZoom: 14 });
    }
});

function displayCameraStatus(status) {
    if (!status || status === 'belum_dianalisis') return 'Belum dianalisis';
    return status.charAt(0).toUpperCase() + status.slice(1).replaceAll('_', ' ');
}

function cameraMapPopup(camera) {
    const popup = document.createElement('div');
    const title = document.createElement('strong');
    title.textContent = camera.name;
    const area = document.createElement('p');
    area.textContent = camera.region || camera.area;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'rounded bg-sky-800 px-2.5 py-1 font-semibold text-white';
    button.textContent = 'Lihat CCTV';
    button.addEventListener('click', () => openCameraPlayer(camera.id));
    popup.append(title, area, button);
    return popup;
}

function locationMapPopup(name, detail) {
    const popup = document.createElement('div');
    const title = document.createElement('strong');
    title.textContent = name;
    const note = document.createElement('p');
    note.textContent = detail;
    popup.append(title, note);
    return popup;
}

function renderExecMap(mode) {
    if (!execMap) return;
    cctvLayer.clearLayers();
    destLayer.clearLayers();
    hubLayer.clearLayers();

    const alertSeverity = new Map(execAlerts.map(alert => [alert.camera_id, alert.severity]));
    EXEC_CAMERAS.forEach(c => {
        if (!c.lat || !c.lng) return;
        const isCritical = alertSeverity.get(c.id) === 'critical';
        const isWarn = alertSeverity.get(c.id) === 'warning';
        if (mode === 'alerts' && !isCritical && !isWarn) return;
        if (mode === 'transit') return;

        const color = isCritical ? '#e11d48' : isWarn ? '#f59e0b' : c.has_status ? '#10b981' : '#64748b';
        const marker = L.circleMarker([c.lat, c.lng], {
            radius: isCritical ? 10 : 8,
            fillColor: color,
            color: '#ffffff',
            weight: 2,
            fillOpacity: 0.92,
        });
        marker.bindPopup(cameraMapPopup(c), { maxWidth: 240 });
        marker.addTo(cctvLayer);
    });

    if (mode === 'all') {
        EXEC_DESTINATIONS.forEach(d => {
            if (!d.lat || !d.lng) return;
            L.circleMarker([d.lat, d.lng], {
                radius: 6,
                fillColor: '#4f46e5',
                color: '#ffffff',
                weight: 1.5,
                fillOpacity: 0.85,
            }).bindPopup(locationMapPopup(d.name, d.area)).addTo(destLayer);
        });
    }

    if (mode === 'all' || mode === 'transit') {
        EXEC_HUBS.forEach(h => {
            if (!h.lat || !h.lng) return;
            L.circleMarker([h.lat, h.lng], {
                radius: 6,
                fillColor: '#0d9488',
                color: '#ffffff',
                weight: 1.5,
                fillOpacity: 0.9,
            }).bindPopup(locationMapPopup(h.name, h.mode)).addTo(hubLayer);
        });
    }
}

function filterExecMap(mode) {
    execMapMode = mode;
    document.querySelectorAll('[data-exec-map-mode]').forEach(button => {
        button.setAttribute('aria-pressed', String(button.dataset.execMapMode === mode));
    });
    renderExecMap(mode);
}

function setExecutiveCamera(cam) {
    const player = document.getElementById('exec-cctv-player');
    const frame = document.getElementById('exec-cctv-iframe');
    execActiveCameraId = cam?.id ?? null;
    player.classList.toggle('hidden', !cam);
    const streamUrl = cam?.stream_url || 'about:blank';
    if (frame.getAttribute('src') !== streamUrl) frame.src = streamUrl;
    if (!cam) return;

    frame.title = `Tayangan ${cam.name}`;
    document.getElementById('exec-cam-name').textContent = cam.name;
    document.getElementById('exec-cam-area').textContent = cam.region || cam.area;
    document.getElementById('exec-cam-crowd').textContent = displayCameraStatus(cam.crowd);
    document.getElementById('exec-cam-traffic').textContent = displayCameraStatus(cam.traffic);
    const recommendation = document.getElementById('exec-cam-rec');
    recommendation.textContent = cam.rec || '';
    recommendation.hidden = !cam.rec;
    const externalLink = document.getElementById('exec-cam-external');
    externalLink.href = streamUrl;
    externalLink.classList.toggle('hidden', !cam.stream_url);
}

function updateExecutiveCameraButtons() {
    document.querySelectorAll('[data-exec-camera-id]').forEach(button => {
        const selected = Number(button.dataset.execCameraId) === execActiveCameraId;
        button.setAttribute('aria-pressed', String(selected));
        button.textContent = selected ? 'Kamera terpilih' : 'Pilih kamera';
    });
}

function openCameraPlayer(cameraId) {
    const cam = EXEC_CAMERAS.find(camera => camera.id === Number(cameraId));
    if (!cam) return;

    setExecutiveCamera(cam);
    const areaFilter = document.getElementById('cctv-area-filter');
    const regionFilter = document.getElementById('cctv-region-filter');
    if ((areaFilter.value && areaFilter.value !== cam.area_slug) || (regionFilter.value && regionFilter.value !== cam.region)) {
        if (areaFilter.value !== cam.area_slug) areaFilter.value = '';
        if (regionFilter.value !== cam.region) regionFilter.value = '';
        renderExecutiveCctvWall(1);
    } else {
        updateExecutiveCameraButtons();
    }

    if (execMap && cam.lat && cam.lng) {
        execMap.setView([cam.lat, cam.lng], 15);
    }
    document.getElementById('pantauan-cctv').scrollIntoView({ block: 'start' });
}

function filteredExecutiveCameras() {
    const areaSlug = document.getElementById('cctv-area-filter').value;
    const region = document.getElementById('cctv-region-filter').value;
    return EXEC_CAMERAS.filter(camera => (!areaSlug || camera.area_slug === areaSlug)
        && (!region || camera.region === region));
}

function renderExecutiveCctvWall(page = execCctvWallPage) {
    const grid = document.getElementById('exec-cctv-grid');
    const pageSize = Number(document.getElementById('cctv-wall-page-size').value);
    const cameras = filteredExecutiveCameras();
    const pageCount = Math.max(1, Math.ceil(cameras.length / pageSize));
    execCctvWallPage = Math.min(Math.max(1, page), pageCount);
    const start = (execCctvWallPage - 1) * pageSize;
    const visibleCameras = cameras.slice(start, start + pageSize);

    grid.replaceChildren();
    if (visibleCameras.length === 0) {
        const empty = document.createElement('p');
        empty.className = 'col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-600';
        empty.textContent = 'Tidak ada kamera pada filter ini.';
        grid.append(empty);
    }

    visibleCameras.forEach(cam => {
        const card = document.createElement('article');
        card.className = 'flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hc-surface';

        const frameWrap = document.createElement('div');
        frameWrap.className = 'aspect-video bg-black';
        const frame = document.createElement('iframe');
        frame.src = cam.stream_url || 'about:blank';
        frame.title = `Tayangan ${cam.name}`;
        frame.className = 'block h-full w-full border-0';
        frame.loading = 'lazy';
        frame.allowFullscreen = true;
        frame.referrerPolicy = 'no-referrer';
        frameWrap.append(frame);

        const details = document.createElement('div');
        details.className = 'flex flex-1 flex-col gap-2 p-3';
        const name = document.createElement('h3');
        name.className = 'line-clamp-2 min-h-10 text-sm font-bold leading-5 text-slate-900';
        name.textContent = cam.name;
        name.title = cam.name;
        const location = document.createElement('p');
        location.className = 'truncate text-xs text-slate-600';
        location.textContent = cam.area || 'DKI Jakarta';

        const actions = document.createElement('div');
        actions.className = 'mt-auto flex flex-wrap items-center gap-2 pt-1';
        const openButton = document.createElement('button');
        openButton.type = 'button';
        openButton.dataset.execCameraId = cam.id;
        openButton.className = 'flex-1 whitespace-nowrap rounded-lg bg-slate-100 px-2.5 py-2 text-xs font-semibold text-slate-800 transition hover:bg-sky-100 aria-pressed:bg-sky-800 aria-pressed:text-white';
        openButton.addEventListener('click', () => openCameraPlayer(cam.id));
        actions.append(openButton);
        if (cam.stream_url) {
            const fullscreenLink = document.createElement('a');
            fullscreenLink.href = cam.stream_url;
            fullscreenLink.target = '_blank';
            fullscreenLink.rel = 'noopener noreferrer';
            fullscreenLink.className = 'rounded-lg px-2.5 py-2 text-xs font-semibold text-sky-800 hover:underline';
            fullscreenLink.textContent = 'Layar penuh';
            fullscreenLink.addEventListener('click', (event) => {
                if (!document.fullscreenEnabled || !frameWrap.requestFullscreen) return;
                event.preventDefault();
                frameWrap.requestFullscreen().catch(() => window.open(cam.stream_url, '_blank', 'noopener,noreferrer'));
            });
            actions.append(fullscreenLink);
        }

        details.append(name, location, actions);
        card.append(frameWrap, details);
        grid.append(card);
    });

    updateExecutiveCameraButtons();
    const range = cameras.length > 0 ? `${start + 1}–${start + visibleCameras.length} dari ` : '';
    document.getElementById('cctv-wall-page-label').textContent = `${range}${cameras.length} kamera`;
    document.getElementById('cctv-wall-prev').disabled = execCctvWallPage <= 1;
    document.getElementById('cctv-wall-next').disabled = execCctvWallPage >= pageCount;
}

function changeExecutiveCctvWallPage(direction) {
    renderExecutiveCctvWall(execCctvWallPage + direction);
    document.getElementById('exec-cctv-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function filterCctvCards() {
    const cameras = filteredExecutiveCameras();
    if (!cameras.some(camera => camera.id === execActiveCameraId)) {
        setExecutiveCamera(cameras[0] ?? null);
    }
    renderExecutiveCctvWall(1);
}

function renderExecutiveAlerts() {
    const list = document.getElementById('executive-alerts-list');
    const template = document.getElementById('executive-alert-template');
    renderExecutiveAlertAvailability();
    const rows = execAlerts.map(alert => {
        const row = template.content.cloneNode(true);
        const critical = alert.severity === 'critical';
        const severity = row.querySelector('[data-alert-severity]');
        severity.textContent = critical ? 'Kritis' : 'Waspada';
        severity.classList.add(critical ? 'text-rose-700' : 'text-amber-800');
        row.querySelector('[data-alert-density]').textContent = alert.density === null ? '' : `${alert.density}%`;
        row.querySelector('[data-alert-name]').textContent = alert.name;
        row.querySelector('[data-alert-area]').textContent = alert.area;
        const observedAt = row.querySelector('[data-alert-observed]');
        observedAt.textContent = alert.last_verified ? `Dicatat ${alert.last_verified}` : '';
        observedAt.hidden = !alert.last_verified;
        const recommendation = row.querySelector('[data-alert-recommendation]');
        recommendation.textContent = alert.recommendation || '';
        recommendation.hidden = !alert.recommendation;
        row.querySelector('button').addEventListener('click', () => openCameraPlayer(alert.camera_id));
        return row;
    });
    list.replaceChildren(...rows);
}

function renderExecutiveAlertAvailability() {
    const empty = document.getElementById('executive-alerts-empty');
    empty.hidden = execAlerts.length > 0;
    if (execAlertSummary.total_cameras === 0) {
        empty.textContent = 'Belum ada kamera aktif.';
    } else if (execAlertSummary.fresh_cameras === 0) {
        empty.textContent = `Belum ada analisis CCTV dalam ${execAlertSummary.analysis_freshness_minutes} menit terakhir. Peringatan baru ditampilkan setelah kondisi kamera diperbarui.`;
    } else {
        empty.textContent = 'Tidak ada peringatan dari kamera dengan data terbaru.';
    }
}

async function refreshExecutiveAlerts() {
    const button = document.getElementById('exec-refresh-alerts');
    if (button.disabled) return;
    button.disabled = true;
    const statusEl = document.getElementById('alert-sync-status');
    try {
        const res = await fetch('{{ route('executive.alerts') }}', {
            cache: 'no-store',
            headers: { 'Accept': 'application/json' },
        });
        if (res.status === 401 || res.status === 403) {
            statusEl.textContent = 'Akses pembaruan berakhir. Masuk kembali untuk melanjutkan.';
            return;
        }
        if (!res.ok) throw new Error('Pembaruan peringatan gagal');

        const data = await res.json();
        execAlertSummary = data.summary;
        document.getElementById('kpi-total-cameras').textContent = data.summary.total_cameras;
        document.getElementById('kpi-analysis-coverage').textContent = `${data.summary.fresh_cameras} dari ${data.summary.total_cameras} kamera memiliki data terbaru (${data.summary.analysis_freshness_minutes} menit)`;
        const hasFreshCameraData = data.summary.fresh_cameras > 0;
        document.getElementById('kpi-critical').textContent = hasFreshCameraData ? data.summary.critical_alerts : '—';
        document.getElementById('kpi-alert-note').textContent = hasFreshCameraData
            ? `${data.summary.warning_alerts} perlu perhatian`
            : 'Belum ada analisis terbaru';
        document.getElementById('kpi-density').textContent = data.summary.avg_density === null ? '—' : data.summary.avg_density + '%';
        document.getElementById('kpi-density-note').textContent = data.summary.density_samples === 0
            ? 'Belum ada data kepadatan'
            : `Data dari ${data.summary.density_samples} kamera · ${data.summary.analysis_freshness_minutes} menit terakhir`;

        const alertsChanged = JSON.stringify(data.alerts) !== JSON.stringify(execAlerts);
        if (alertsChanged) {
            execAlerts = data.alerts;
            renderExecutiveAlerts();
        } else {
            renderExecutiveAlertAvailability();
        }

        const statuses = new Map(data.camera_statuses.map(status => [status.id, status]));
        let cameraStatusChanged = false;
        EXEC_CAMERAS.forEach(camera => {
            const status = statuses.get(camera.id);
            if (!status || !Object.keys(status).some(key => status[key] !== camera[key])) return;

            Object.assign(camera, status);
            cameraStatusChanged = true;
            if (camera.id === execActiveCameraId) setExecutiveCamera(camera);
        });
        if (alertsChanged || cameraStatusChanged) {
            renderExecMap(execMapMode);
        }
        statusEl.textContent = 'Disinkronkan pukul ' + data.updated_at;
    } catch (e) {
        statusEl.textContent = 'Gagal memperbarui. Data terakhir masih ditampilkan.';
    } finally {
        button.disabled = false;
    }
}

function setAdvisorPrompt(text) {
    const question = document.getElementById('advisor-question');
    question.value = text;
    question.focus();
}

document.getElementById('policy-advisor-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('advisor-submit-btn');
    const out = document.getElementById('advisor-output');
    const question = document.getElementById('advisor-question').value.trim();
    const focus = document.getElementById('advisor-focus').value;
    if (!question) return;

    btn.disabled = true;
    btn.textContent = 'Menganalisis data & target SDGs...';
    out.classList.remove('hidden');
    out.textContent = 'Memproses rekomendasi kebijakan...';

    try {
        const res = await fetch('{{ route('executive.advisor') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            },
            body: JSON.stringify({ question, focus }),
        });
        const data = await res.json();
        if (!res.ok) {
            out.textContent = data.message || 'Analisis belum dapat diproses.';
            return;
        }
        out.textContent = (data.reply || 'Tidak ada respons.') + (data.source ? `\n\nSumber: ${data.source} · ${data.generated_at}` : '');
    } catch (err) {
        out.textContent = 'Gagal menghubungi layanan analisis kebijakan.';
    } finally {
        btn.disabled = false;
        btn.textContent = 'Analisis & Berikan Rekomendasi Kebijakan';
    }
});
</script>
@endpush
