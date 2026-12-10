@extends('layouts.app')

@section('title', 'Jakarta Smart Tourism City — Kawasan Kota Tua')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    .leaflet-container { z-index: 10; font-family: inherit; }
</style>
@endpush

@section('content')
@php
    $crowdBadge = fn (string $level) => match ($level) {
        'sepi' => 'bg-emerald-500',
        'sedang' => 'bg-sky-500',
        'padat' => 'bg-amber-500',
        'sangat_padat' => 'bg-rose-600',
        default => 'bg-slate-500',
    };
    $trafficDot = fn (string $status) => match ($status) {
        'lancar' => 'bg-emerald-400',
        'padat' => 'bg-amber-400',
        'macet' => 'bg-rose-500',
        default => 'bg-slate-400',
    };
    $primaryCamera = $cameras->first();
    $heroImage = $area?->hero_image_path ?? '/images/areas/kota-tua-hero.jpg';
@endphp

{{-- ============================================================
     HERO — Full bleed image dengan overlay gradien + live status
     ============================================================ --}}
<section class="relative min-h-[78vh] flex items-end overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0 z-0">
        <img src="{{ $heroImage }}"
             alt="Kawasan Kota Tua Jakarta"
             class="w-full h-full object-cover object-center"
             loading="eager">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/20"></div>
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 pt-24">
        <div class="grid lg:grid-cols-12 gap-6 items-end">
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur border border-white/20 text-xs font-semibold text-white uppercase tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ __('portal.live_monitoring_badge') }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-sky-600/80 backdrop-blur border border-sky-400/30 text-xs font-semibold text-white uppercase">
                        {{ __('portal.pilot_badge') }}
                    </span>
                </div>

                <h1 id="hero-heading" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight drop-shadow-lg">
                    Kawasan<br><span class="text-amber-400">Kota Tua</span> Jakarta
                </h1>
                <p class="text-slate-200 text-lg leading-relaxed max-w-xl">
                    {{ __('portal.hero_desc') }}
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="#cctv"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-400 text-slate-950 font-bold text-sm hover:bg-amber-300 transition shadow-lg hc-accent">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.882v6.236a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        {{ __('portal.cta_cctv') }}
                    </a>
                    <a href="{{ route('portal.index', array_merge(request()->query(), ['accessible' => $accessibleOnly ? 0 : 1])) }}#fasilitas-inklusif"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-sm transition shadow-lg {{ $accessibleOnly ? 'bg-emerald-500 text-white' : 'bg-white/15 backdrop-blur border border-white/30 text-white hover:bg-white/25' }}">
                        {{ $accessibleOnly ? __('portal.cta_filter_active') : __('portal.cta_filter_easy') }}
                    </a>
                </div>
            </div>

            @if($primaryCamera)
            <div class="lg:col-span-5">
                <div class="bg-slate-950/75 backdrop-blur border border-white/15 rounded-2xl p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-300">{{ __('portal.area_status_title') }}</span>
                        <span class="flex items-center gap-1.5 text-xs text-emerald-400 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>Live
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                            <p class="text-xs text-slate-400 mb-1">{{ __('portal.crowd_label') }}</p>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full {{ $crowdBadge($primaryCamera->current_crowd_level) }}"></span>
                                <span class="font-bold text-white capitalize">{{ str_replace('_', ' ', $primaryCamera->current_crowd_level) }}</span>
                            </div>
                        </div>
                        <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                            <p class="text-xs text-slate-400 mb-1">{{ __('portal.traffic_label') }}</p>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full {{ $trafficDot($primaryCamera->current_traffic_status) }}"></span>
                                <span class="font-bold text-white capitalize">{{ $primaryCamera->current_traffic_status }}</span>
                            </div>
                        </div>
                    </div>
                    @if($primaryCamera->decision_recommendation)
                    <div class="rounded-xl bg-amber-400/10 border border-amber-400/20 p-3">
                        <p class="text-xs text-amber-300 font-semibold mb-1">{{ __('portal.recommendation_label') }}</p>
                        <p class="text-sm text-amber-100 leading-relaxed">{{ $primaryCamera->decision_recommendation }}</p>
                    </div>
                    @endif
                    <div class="flex flex-wrap gap-2">
                        @foreach($cameras->take(3) as $i => $cam)
                        <button type="button" onclick="selectCamera({{ $cam->id }})" id="hero-cam-btn-{{ $cam->id }}"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $i === 0 ? 'bg-sky-600 text-white' : 'bg-white/10 text-slate-300 hover:bg-white/20' }}">
                            {{ __('portal.camera_label') }} {{ $i + 1 }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Quick Stats Bar --}}
<div class="bg-white border-b border-slate-200 shadow-xs hc-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-slate-100">
            <div class="py-4 px-6 text-center">
                <p class="text-2xl font-extrabold text-sky-700">{{ $destinations->count() }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.stat_destinations') }}</p>
            </div>
            <div class="py-4 px-6 text-center">
                <p class="text-2xl font-extrabold text-sky-700">{{ $cameras->count() }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.stat_cameras') }}</p>
            </div>
            <div class="py-4 px-6 text-center">
                <p class="text-2xl font-extrabold text-sky-700">{{ $transportHubs->count() }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.stat_transport') }}</p>
            </div>
            <div class="py-4 px-6 text-center">
                <p class="text-2xl font-extrabold text-sky-700">{{ $accommodations->count() }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('portal.stat_accommodations') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-20">

    {{-- Weather guidance for visitor trip planning --}}
    <section id="cuaca-wisata" aria-labelledby="cuaca-wisata-heading" class="scroll-mt-32 space-y-5 xl:scroll-mt-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-sky-700">{{ $locale === 'en' ? 'Plan your visit' : 'Rencana kunjungan' }}</span>
                <h2 id="cuaca-wisata-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $locale === 'en' ? 'Weather at tourism areas' : 'Prakiraan cuaca kawasan wisata' }}
                </h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    {{ $locale === 'en' ? 'A practical forecast for the next few hours, based on the nearest BMKG village forecast.' : 'Ringkasan cuaca beberapa jam ke depan berdasarkan prakiraan BMKG di kelurahan terdekat.' }}
                </p>
            </div>
            <a href="https://www.bmkg.go.id/cuaca/prakiraan-cuaca/31" target="_blank" rel="noopener noreferrer"
               class="text-sm font-semibold text-sky-800 underline decoration-sky-300 underline-offset-4 hover:text-sky-950">
                {{ $locale === 'en' ? 'Open BMKG forecast' : 'Buka prakiraan BMKG' }}
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
            @if($weatherData['warnings']['available'])
                @if(count($weatherData['warnings']['items']) > 0)
                    <div class="border-b border-amber-200 bg-amber-50 px-5 py-4 sm:px-6">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <p class="font-bold text-amber-950">{{ $locale === 'en' ? 'Active BMKG weather warning for Jakarta' : 'Peringatan cuaca BMKG aktif untuk Jakarta' }}</p>
                            <p class="text-xs text-amber-900">{{ $weatherData['warnings']['updated_at'] }}</p>
                        </div>
                        <div class="mt-3 grid gap-3 md:grid-cols-2">
                            @foreach($weatherData['warnings']['items'] as $warning)
                            <a href="{{ $warning['link'] }}" target="_blank" rel="noopener noreferrer" class="block rounded-xl border border-amber-200 bg-white/80 p-3 transition hover:border-amber-400">
                                <p class="text-sm font-bold text-slate-900">{{ $warning['title'] }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $warning['description'] }}</p>
                                <p class="mt-2 text-[11px] font-semibold text-amber-900">{{ $locale === 'en' ? 'Published' : 'Diterbitkan' }} {{ $warning['published_at'] }}</p>
                            </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="border-b border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-700 sm:px-6">
                        {{ $locale === 'en' ? 'No active BMKG nowcast warning for Jakarta in the latest feed.' : 'Tidak ada peringatan dini aktif untuk Jakarta pada umpan BMKG terbaru.' }}
                        <span class="text-xs text-slate-500">{{ $weatherData['warnings']['updated_at'] }}</span>
                    </p>
                @endif
            @else
                <p class="border-b border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-600 sm:px-6">
                    {{ $locale === 'en' ? 'The latest BMKG warning feed is temporarily unavailable.' : 'Umpan peringatan BMKG belum dapat dimuat.' }}
                </p>
            @endif

            <div class="grid gap-3 p-4 sm:grid-cols-2 sm:p-5 xl:grid-cols-4">
                @foreach($weatherData['areas'] as $weatherArea)
                @php
                    $weatherRecommendation = match ($weatherArea['recommendation']) {
                        'severe' => $locale === 'en' ? 'Check active warnings and consider moving outdoor plans indoors.' : 'Periksa peringatan aktif dan pertimbangkan aktivitas dalam ruang.',
                        'rain' => $locale === 'en' ? 'Bring an umbrella or rain jacket and allow extra travel time.' : 'Bawa payung atau jas hujan dan siapkan waktu perjalanan tambahan.',
                        'hot' => $locale === 'en' ? 'Bring drinking water and sun protection.' : 'Bawa air minum dan perlindungan dari panas.',
                        default => $locale === 'en' ? 'Check the forecast again before leaving.' : 'Periksa kembali prakiraan sebelum berangkat.',
                    };
                @endphp
                <article class="min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="truncate font-bold text-slate-900">{{ $weatherArea['name'] }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $weatherArea['locality'] }}</p>
                        </div>
                        @if($weatherArea['stale'])
                        <span class="shrink-0 rounded-full bg-amber-100 px-2 py-1 text-[10px] font-bold text-amber-900">{{ $locale === 'en' ? 'Cached' : 'Tersimpan' }}</span>
                        @endif
                    </div>

                    @if($weatherArea['available'] && $weatherArea['forecast'])
                    <div class="mt-4 flex items-end justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $locale === 'en' ? $weatherArea['forecast']['condition_en'] : $weatherArea['forecast']['condition'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $locale === 'en' ? 'Forecast' : 'Prakiraan' }} {{ $weatherArea['forecast']['time'] }} WIB</p>
                        </div>
                        <p class="shrink-0 text-3xl font-black tracking-tight text-slate-900">{{ $weatherArea['forecast']['temperature'] ?? '—' }}<span class="text-base font-semibold">°C</span></p>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 border-t border-slate-200 pt-3 text-xs text-slate-600">
                        <span>{{ $locale === 'en' ? 'Humidity' : 'Kelembapan' }} {{ $weatherArea['forecast']['humidity'] ?? '—' }}%</span>
                        <span>{{ $locale === 'en' ? 'Wind' : 'Angin' }} {{ $weatherArea['forecast']['wind_speed'] ?? '—' }} km/jam</span>
                    </div>
                    <p class="mt-3 min-h-10 border-l-2 border-sky-500 pl-3 text-xs leading-relaxed text-slate-700">{{ $weatherRecommendation }}</p>
                    @if(count($weatherArea['upcoming']) > 1)
                    <div class="mt-3 flex flex-wrap gap-1.5" aria-label="{{ $locale === 'en' ? 'Upcoming forecast times' : 'Waktu prakiraan berikutnya' }}">
                        @foreach(array_slice($weatherArea['upcoming'], 1, 3) as $slot)
                        <span class="rounded-md bg-white px-2 py-1 text-[10px] font-medium text-slate-600">{{ $slot['time'] }} · {{ $locale === 'en' ? $slot['condition_en'] : $slot['condition'] }}</span>
                        @endforeach
                    </div>
                    @endif
                    @else
                    <p class="mt-4 rounded-lg bg-white px-3 py-4 text-sm text-slate-600">{{ $locale === 'en' ? 'Forecast is temporarily unavailable.' : 'Prakiraan sementara belum tersedia.' }}</p>
                    @endif
                </article>
                @endforeach
            </div>

            <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 border-t border-slate-200 px-5 py-3 text-[11px] leading-relaxed text-slate-500 sm:px-6">
                <p>{{ $locale === 'en' ? 'Source: BMKG. Area forecasts represent nearby villages and may change.' : 'Sumber: BMKG. Prakiraan mewakili kelurahan terdekat dan dapat berubah.' }}</p>
                <p>{{ $locale === 'en' ? 'Forecast produced' : 'Prakiraan diproduksi' }}: {{ data_get(collect($weatherData['areas'])->first(fn ($item) => filled($item['analysis_at'] ?? null)), 'analysis_at', '—') }}</p>
            </div>
        </div>
    </section>

    {{-- ============================================================
         1. MONITORING CCTV REALTIME & PETA SPASIAL (Seimbang 2 Kolom)
         ============================================================ --}}
    <section id="cctv" aria-labelledby="cctv-heading" class="scroll-mt-32 xl:scroll-mt-24">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-sky-600">{{ __('portal.cctv_eyebrow') }}</span>
                <h2 id="cctv-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('portal.cctv_title') }}</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ __('portal.cctv_subtitle') }}</p>
            </div>
            <a href="https://jakcctv.jakarta.go.id/publik" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-700 hc-surface">
                {{ __('portal.open_jakcctv') }}
            </a>
        </div>

        <div class="grid items-start gap-5 lg:grid-cols-12">
            <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface lg:col-span-5">
                <div class="space-y-3 px-4 py-4 sm:px-5">
                    <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2">
                        <h3 class="font-bold text-slate-900">{{ __('portal.spatial_map_title') }}</h3>
                        <button type="button" id="btn-all-jakarta" onclick="focusAllJakarta()"
                                class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-700">
                            {{ __('portal.map_all_jakarta') }}
                        </button>
                    </div>
                    <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2">
                        <div class="min-w-0">
                            <label for="region-map-select" class="mb-1 block text-xs font-semibold text-slate-700">{{ __('portal.map_region_filter') }}</label>
                            <select id="region-map-select" onchange="filterCctvByRegion(this.value)"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 focus:border-sky-500">
                                <option value="">{{ __('portal.map_all_regions') }}</option>
                                @foreach($regionCategories as $region)
                                    <option value="{{ $region }}">{{ $region }} ({{ $camerasByRegion[$region]->count() }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="min-w-0">
                            <label for="dest-map-select" class="mb-1 block text-xs font-semibold text-slate-700">{{ __('portal.map_destination_filter') }}</label>
                            <select id="dest-map-select" onchange="if(this.value) { focusDestination(Number(this.value)); } else { focusAllJakarta(); }"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 focus:border-sky-500">
                                <option value="">{{ __('portal.map_select_dest') }}</option>
                                @foreach($mapDestinations as $destOpt)
                                    <option value="{{ $destOpt->id }}">{{ $destOpt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div id="cctv-spatial-map" class="h-[300px] w-full border-y border-slate-200 bg-slate-100 sm:h-[340px] xl:h-[380px]" aria-label="{{ __('portal.spatial_map_title') }}"></div>

                <div class="space-y-2 px-4 py-4 sm:px-5">
                    <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                        <label for="cctv-camera-select" class="text-xs font-bold text-slate-700">{{ __('portal.map_camera_select') }}</label>
                        <span id="cctv-visible-count" aria-live="polite" class="text-xs font-semibold tabular-nums text-slate-600">{{ __('portal.map_camera_count', ['count' => $cameras->count()]) }}</span>
                    </div>
                    <select id="cctv-camera-select" onchange="if(this.value) { selectCamera(Number(this.value)); }"
                            class="w-full min-w-0 rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs font-semibold text-slate-800 focus:border-sky-500" @disabled($cameras->isEmpty())>
                        @forelse($cameras as $cam)
                            <option value="{{ $cam->id }}">{{ $cam->name }}</option>
                        @empty
                            <option value="">{{ __('portal.map_no_cameras') }}</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="min-w-0 lg:col-span-7">
                @foreach($cameras as $index => $cam)
                <div id="cam-panel-{{ $cam->id }}" class="{{ $index > 0 ? 'hidden' : '' }}">
                    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hc-surface">
                        <div class="aspect-video bg-slate-900">
                            <iframe id="cam-iframe-{{ $cam->id }}"
                                    src="{{ $index === 0 ? $cam->stream_url : 'about:blank' }}"
                                    data-src="{{ $cam->stream_url }}"
                                    title="Feed {{ $cam->name }}"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer"
                                    allowfullscreen></iframe>
                        </div>
                        <div class="p-4 sm:p-5 space-y-4">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0 flex-1 basis-60">
                                        @if($cam->region_category)
                                            <p class="mb-1 text-xs font-semibold text-sky-700">{{ $cam->region_category }}</p>
                                        @endif
                                        <h3 class="break-words font-bold leading-snug text-slate-900">{{ $cam->name }}</h3>
                                        <p class="mt-1 text-xs text-slate-600">{{ __('portal.source_label') }} JakCCTV</p>
                                    </div>
                                    <a href="{{ $cam->stream_url }}" target="_blank" rel="noopener noreferrer"
                                       class="shrink-0 rounded-lg bg-sky-700 px-3 py-2 text-xs font-bold text-white hover:bg-sky-800 hc-accent">
                                        {{ __('portal.open_fullscreen') }}
                                    </a>
                                </div>

                                @if($cam->decision_recommendation)
                                <p class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs leading-relaxed text-slate-700 hc-surface">{{ $cam->decision_recommendation }}</p>
                                @endif
                            </div>

                            @if($cam->crowdLogs->isNotEmpty())
                            <details class="border-t border-slate-200 pt-3">
                                <summary class="cursor-pointer text-xs font-semibold text-slate-700">{{ __('portal.recent_logs') }}</summary>
                                <div class="mt-2 flex flex-col gap-1.5">
                                    @foreach($cam->crowdLogs->take(3) as $log)
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 rounded-lg bg-slate-50 p-2.5 text-xs hc-surface">
                                        <span class="w-2 h-2 rounded-full {{ $crowdBadge($log->crowd_level) }} shrink-0"></span>
                                        <span class="font-semibold uppercase">{{ str_replace('_', ' ', $log->crowd_level) }}</span>
                                        <span class="text-slate-500">•</span>
                                        <span class="text-slate-600">{{ __('portal.traffic_label') }}: {{ $log->traffic_status }}</span>
                                        @if($log->estimated_density !== null)
                                        <span class="text-slate-500">• {{ $log->estimated_density }}%</span>
                                        @endif
                                        <span class="ml-auto text-slate-400 whitespace-nowrap">{{ $log->recorded_at->format('H:i') }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </details>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
                <p id="cctv-empty-player" class="{{ $cameras->isNotEmpty() ? 'hidden ' : '' }}rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600 hc-surface">{{ __('portal.map_no_cameras') }}</p>
            </div>
        </div>
    </section>

    {{-- ============================================================
         2. DESTINASI WISATA — IMAGE CARDS (Terpisah dari Fasilitas Inklusif)
         ============================================================ --}}
    <section id="destinasi" class="scroll-mt-32 xl:scroll-mt-24" aria-labelledby="destinasi-heading">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-sky-600">{{ __('portal.dest_eyebrow') }}</span>
                <h2 id="destinasi-heading" class="text-3xl font-extrabold text-slate-900 mt-1">{{ __('portal.dest_title') }}</h2>
                <p class="text-slate-500 mt-1 text-sm">{{ __('portal.dest_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach(['' => __('portal.filter_all'), 'museum' => __('portal.filter_museum'), 'ruang_publik' => __('portal.filter_public_space')] as $key => $label)
                <a href="{{ route('portal.index', array_merge(request()->query(), ['category' => $key])) }}#destinasi"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition border {{ $selectedCategory === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300 hover:border-slate-400' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        @if($destinations->isNotEmpty())
        @php $featured = $destinations->firstWhere('is_featured', true) ?? $destinations->first(); $rest = $destinations->filter(fn($d) => $d->id !== $featured->id); @endphp
        <div class="mb-6">
            <div class="relative rounded-3xl overflow-hidden h-80 sm:h-96 group shadow-lg">
                <img src="{{ $featured->image_path ?? '/images/destinations/museum-sejarah-jakarta.jpg' }}"
                     alt="{{ $featured->name }}"
                     class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/40 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-8">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur text-white text-xs font-bold uppercase">
                                    {{ str_replace('_', ' ', $featured->category) }}
                                </span>
                                @if($featured->is_featured)<span class="px-3 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-bold">{{ __('portal.featured_badge') }}</span>@endif
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-white drop-shadow-lg">{{ $featured->name }}</h3>
                            <p class="text-slate-200 text-sm max-w-xl line-clamp-2">{{ $featured->description }}</p>
                        </div>
                        <div class="shrink-0 bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-4 text-sm space-y-2 min-w-48">
                            <p class="text-slate-300 text-xs"><span class="text-white font-semibold">{{ __('portal.opening_hours') }}</span> {{ $featured->opening_hours ?? '-' }}</p>
                            <p class="text-slate-300 text-xs"><span class="text-white font-semibold">{{ __('portal.ticket') }}</span> {{ $featured->ticket_info ?? __('portal.free') }}</p>
                            <button type="button" onclick="focusDestination({{ $featured->id }}); document.getElementById('cctv').scrollIntoView({behavior:'smooth'});"
                                    class="w-full mt-1 px-3 py-1.5 rounded-lg bg-sky-500 hover:bg-sky-400 text-white text-xs font-bold transition">
                                Lihat CCTV sekitar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-{{ max(min($rest->count(), 3), 1) }} gap-6">
            @foreach($rest as $dest)
            <article class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition hc-surface">
                <div class="relative h-52 overflow-hidden bg-slate-100">
                    <img src="{{ $dest->image_path ?? '/images/destinations/kawasan-kali-besar.jpg' }}"
                         alt="{{ $dest->name }}"
                         class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent"></div>
                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded-full bg-white/90 text-slate-800 text-xs font-bold uppercase">
                            {{ str_replace('_', ' ', $dest->category) }}
                        </span>
                    </div>
                    <div class="absolute bottom-3 left-3 right-3">
                        <h3 class="font-extrabold text-white drop-shadow text-lg leading-tight">{{ $dest->name }}</h3>
                    </div>
                </div>
                <div class="p-5 space-y-3">
                    <p class="text-sm text-slate-600 line-clamp-2">{{ $dest->description }}</p>
                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                        <div><span class="font-semibold">{{ __('portal.opening_hours') }}</span> {{ $dest->opening_hours ?? '-' }}</div>
                        <div><span class="font-semibold">{{ __('portal.ticket') }}</span> {{ $dest->ticket_info ?? __('portal.free') }}</div>
                    </div>
                    <button type="button" onclick="focusDestination({{ $dest->id }}); document.getElementById('cctv').scrollIntoView({behavior:'smooth'});"
                            class="w-full px-3 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition">
                        Lihat CCTV sekitar
                    </button>
                    @if($dest->transportHubs->isNotEmpty())
                    <div class="pt-2 border-t border-slate-100">
                        <p class="text-xs font-bold text-slate-500 uppercase mb-1.5">{{ __('portal.nearest_transport') }}</p>
                        @foreach($dest->transportHubs->take(2) as $hub)
                        <p class="text-xs text-slate-600">
                            <span class="font-bold uppercase text-indigo-700">{{ $hub->mode_type }}</span>
                            {{ $hub->name }} <span class="text-slate-400">({{ $hub->pivot->distance_meters }}m)</span>
                        </p>
                        @endforeach
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
        @endif
    </section>

    {{-- ============================================================
         3. FASILITAS INKLUSIF & KENYAMANAN PENGUNJUNG (Terpisah)
         ============================================================ --}}
    <section id="fasilitas-inklusif" aria-labelledby="inklusif-heading" class="scroll-mt-32 xl:scroll-mt-24 bg-emerald-50/60 border border-emerald-200/80 rounded-3xl p-4 sm:p-8 space-y-8 hc-surface">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">{{ __('portal.inc_eyebrow') }}</span>
                <h2 id="inklusif-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ __('portal.inc_title') }}</h2>
                <p class="text-slate-600 mt-1 text-sm max-w-2xl">{{ __('portal.inc_subtitle') }}</p>
            </div>
            <a href="{{ route('portal.index', array_merge(request()->query(), ['accessible' => $accessibleOnly ? 0 : 1])) }}#fasilitas-inklusif"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition border shrink-0 {{ $accessibleOnly ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:border-emerald-500' }}">
                {{ $accessibleOnly ? __('portal.inc_filter_on') : __('portal.inc_filter_off') }}
            </a>
        </div>

        {{-- ── Facility Image Grid (6 facilities) ── --}}
        @php
        $incFeatures = [
            ['img' => '/images/inclusive/ramp-akses.jpg',
             'title_id' => 'Jalur Landai & Ramp', 'title_en' => 'Step-Free Ramp',
             'desc_id'  => 'Akses tanpa tangga — nyaman untuk stroller, kursi roda & kebutuhan gerak.',
             'desc_en'  => 'Stair-free access for wheelchairs, strollers & all mobility needs.'],
            ['img' => '/images/inclusive/toilet-aksesibel.webp',
             'title_id' => 'Toilet Nyaman & Luas', 'title_en' => 'Spacious Restrooms',
             'desc_id'  => 'Tersedia di seluruh destinasi unggulan kawasan Kota Tua.',
             'desc_en'  => 'Available at all featured venues across Kota Tua district.'],
            ['img' => '/images/inclusive/guiding-block.jpg',
             'title_id' => 'Jalur Pemandu (Guiding Block)', 'title_en' => 'Tactile Guiding Path',
             'desc_id'  => 'Jalur taktil di pedestrian dan area publik kawasan Kota Tua.',
             'desc_en'  => 'Tactile paving along pedestrian routes and public plazas.'],
            ['img' => '/images/inclusive/lift-aksesibel.webp',
             'title_id' => 'Lift Antar Lantai', 'title_en' => 'Elevator Access',
             'desc_id'  => 'Lift tersedia di Museum Bank Indonesia dan Stasiun Jakarta Kota.',
             'desc_en'  => 'Elevators at Museum Bank Indonesia & Jakarta Kota Station.'],
            ['img' => '/images/inclusive/panduan-audio.webp',
             'title_id' => 'Panduan Audio', 'title_en' => 'Audio Guide',
             'desc_id'  => 'Panduan audio interaktif tersedia di venue pilihan.',
             'desc_en'  => 'Interactive audio guides available at selected venues.'],
            ['img' => '/images/inclusive/huruf-timbul.webp',
             'title_id' => 'Informasi Huruf Timbul', 'title_en' => 'Braille Information',
             'desc_id'  => 'Panel informasi huruf timbul di Museum Bank Indonesia.',
             'desc_en'  => 'Braille information panels at Museum Bank Indonesia.'],
        ];
        @endphp

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($incFeatures as $f)
            <div class="group relative bg-white rounded-2xl border border-emerald-100 overflow-hidden shadow-xs hover:shadow-md transition hc-surface">
                <div class="relative aspect-[2/1] overflow-hidden bg-slate-100">
                    <img src="{{ $f['img'] }}" alt="{{ $locale === 'en' ? $f['title_en'] : $f['title_id'] }}"
                         loading="lazy" decoding="async"
                         class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="p-4 space-y-1">
                    <p class="font-bold text-slate-900 text-sm leading-snug">
                        {{ $locale === 'en' ? $f['title_en'] : $f['title_id'] }}
                    </p>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $locale === 'en' ? $f['desc_en'] : $f['desc_id'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ── Destination Accessibility Strips ── --}}
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-4">{{ $locale === 'en' ? 'Facility Availability per Destination' : 'Ketersediaan per Destinasi' }}</p>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($destinations as $dest)
                    @php $a11y = $dest->accessibilityProfile; @endphp
                    <div class="bg-white rounded-2xl border border-emerald-100 p-4 space-y-3 shadow-xs hc-surface">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug">{{ $dest->name }}</h3>
                            @if($a11y?->wheelchair_ramp)
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">{{ __('portal.ramp_badge') }}</span>
                            @endif
                        </div>
                        @if($a11y)
                        <div class="flex flex-wrap gap-1.5">
                            @foreach([
                                'wheelchair_ramp' => 'inc_wheelchair',
                                'accessible_toilet' => 'inc_toilet',
                                'tactile_paving' => 'inc_tactile',
                                'elevator_access' => 'inc_elevator',
                                'audio_guide' => 'inc_audio',
                                'braille_info' => 'inc_braille',
                            ] as $facility => $label)
                                @if($a11y->{$facility})
                                    <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">{{ __('portal.'.$label) }}</span>
                                @endif
                            @endforeach
                        </div>
                        @if($a11y->accessibility_notes)
                            <p class="text-xs text-slate-500 leading-relaxed border-l-2 border-emerald-300 pl-3">{{ $a11y->accessibility_notes }}</p>
                        @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
         4. TRANSPORTASI — Image Hero Cards + CCTV Pills
         ============================================================ --}}
    <section id="transportasi" class="scroll-mt-32 xl:scroll-mt-24" aria-labelledby="transportasi-heading">
        @php
            $transportModes = ['krl' => 'KRL', 'transjakarta' => 'TransJakarta', 'mrt' => 'MRT', 'jaklingko' => 'JakLingko'];
            $transportFilterContext = [
                'stay_area' => $selectedAccommodationArea,
                'category' => $selectedCategory,
                'accessible' => $accessibleOnly ? 1 : 0,
            ];
            $transportResetUrl = route('portal.index', $transportFilterContext + ['transport_area' => '', 'mode' => '']).'#transportasi';
        @endphp
        <div class="mb-5">
            <h2 id="transportasi-heading" class="text-3xl font-extrabold tracking-tight text-slate-900">{{ __('portal.trans_title') }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ __('portal.trans_subtitle') }}</p>
        </div>

        <form method="GET" action="{{ route('portal.index') }}#transportasi" class="mb-4 grid items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_auto] hc-surface">
            @foreach($transportFilterContext as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <div class="min-w-0">
                <label for="transport-area" class="mb-1.5 block text-xs font-semibold text-slate-700">{{ __('portal.trans_area_label') }}</label>
                <select id="transport-area" name="transport_area" class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus-visible:outline-sky-600">
                    <option value="">{{ __('portal.area_filter_all') }}</option>
                    @foreach($areas as $transportArea)
                        <option value="{{ $transportArea->slug }}" @selected($selectedTransportArea === $transportArea->slug)>{{ $transportArea->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="transport-mode" class="mb-1.5 block text-xs font-semibold text-slate-700">{{ __('portal.trans_mode_label') }}</label>
                <select id="transport-mode" name="mode" class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus-visible:outline-sky-600">
                    <option value="">{{ __('portal.trans_all_modes') }}</option>
                    @foreach($transportModes as $mode => $label)
                        <option value="{{ $mode }}" @selected($selectedMode === $mode)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="min-h-10 rounded-lg bg-sky-700 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-800 hc-accent">{{ __('portal.trans_apply_filters') }}</button>
        </form>

        <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-sm">
            <p id="transport-results" class="font-medium text-slate-600">{{ __('portal.trans_results', ['count' => $transportHubs->count()]) }}</p>
            @if($selectedTransportArea !== '' || $selectedMode !== '')
                <a href="{{ $transportResetUrl }}" class="font-semibold text-sky-700 underline underline-offset-4 hover:text-sky-900">{{ __('portal.trans_reset_filters') }}</a>
            @endif
        </div>

        @if($transportHubs->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-700 hc-surface">
            <p>{{ __('portal.no_hubs_in_area') }}</p>
        </div>
        @endif

        @php
            $jaklingkoIllustration = '/images/transport/jaklingko-stasiun-kota.webp';
            $defaultTransportImages = ['krl' => '/images/transport/krl-jakarta-kota.jpg', 'transjakarta' => '/images/transport/halte-transjakarta.jpg', 'mrt' => '/images/transport/mrt-jakarta.jpg', 'jaklingko' => $jaklingkoIllustration];
        @endphp
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-describedby="transport-results">
            @foreach($transportHubs as $hub)
            @php
                $hubImg = $hub->image_path ?: ($defaultTransportImages[$hub->mode_type] ?? null);
                $hubCams = $hub->cctvCameras;
            @endphp
            <article class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm hc-surface">
                @if($hubImg)
                <figure class="relative aspect-[2/1] overflow-hidden bg-slate-100">
                    <img src="{{ $hubImg }}" alt="" class="h-full w-full object-cover" loading="lazy" decoding="async">
                    @if($hubImg === $jaklingkoIllustration)
                        <figcaption class="absolute bottom-2 right-2 rounded-md bg-slate-950/80 px-2 py-1 text-xs font-medium text-white">{{ __('portal.illustrative_image') }}</figcaption>
                    @endif
                </figure>
                @endif
                <div class="flex flex-1 flex-col gap-4 p-5">
                    <header>
                        <div class="mb-2 flex flex-wrap items-center gap-2 text-xs font-semibold">
                            <span class="text-sky-700">{{ $transportModes[$hub->mode_type] ?? strtoupper($hub->mode_type) }}</span>
                            @if($hub->is_wheelchair_accessible)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-800">{{ __('portal.trans_easy_short') }}</span>
                            @endif
                        </div>
                        <h3 class="font-bold leading-snug text-slate-900">{{ $hub->name }}</h3>
                        <p class="mt-1 text-sm leading-snug text-slate-600">{{ $hub->corridor_or_line }}</p>
                    </header>

                    {{-- Address & Hours --}}
                    @if($hub->address || $hub->operating_hours)
                    <dl class="grid grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)] gap-3 border-t border-slate-100 pt-3 text-xs leading-relaxed">
                        @if($hub->address)
                        <div>
                            <dt class="font-semibold text-slate-700">{{ __('portal.trans_hub_address') }}</dt>
                            <dd class="text-slate-600">{{ $hub->address }}</dd>
                        </div>
                        @endif
                        @if($hub->operating_hours)
                        <div>
                            <dt class="font-semibold text-slate-700">{{ __('portal.trans_hub_hours') }}</dt>
                            <dd class="text-slate-600">{{ $hub->operating_hours }}</dd>
                        </div>
                        @endif
                    </dl>
                    @endif

                    {{-- Accessibility note --}}
                    @if($hub->accessibility_notes)
                    <p class="text-xs text-slate-500 leading-relaxed border-l-2 {{ $hub->is_wheelchair_accessible ? 'border-emerald-400' : 'border-amber-400' }} pl-3">
                        {{ $hub->accessibility_notes }}
                    </p>
                    @endif

                    {{-- Nearby CCTV pills --}}
                    @if($hubCams->isNotEmpty())
                    <div class="mt-auto">
                        <p class="text-xs font-bold text-slate-500 uppercase mb-2">{{ __('portal.trans_cctv_nearby') }}</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($hubCams as $cam)
                            <button type="button" onclick="selectCameraAndScroll({{ $cam->id }})"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-800 text-xs font-semibold transition border border-slate-200 hover:border-indigo-300">
                                <span class="w-1.5 h-1.5 rounded-full {{ match($cam->current_crowd_level ?? '') { 'sepi' => 'bg-emerald-500', 'sedang' => 'bg-sky-500', 'padat' => 'bg-amber-500', default => 'bg-slate-400' } }}"></span>
                                {{ Str::limit($cam->name, 30) }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </section>

    {{-- ============================================================
         5. AKOMODASI — Image Cards + OTA Deeplinks
         ============================================================ --}}
    <section id="akomodasi" class="scroll-mt-32 xl:scroll-mt-24" aria-labelledby="akomodasi-heading">
        <div class="mb-5 flex flex-col items-start justify-between gap-4 lg:flex-row lg:items-end">
            <div>
                <h2 id="akomodasi-heading" class="text-3xl font-extrabold tracking-tight text-slate-900">{{ __('portal.acc_title') }}</h2>
                <p class="mt-1 max-w-2xl text-sm text-slate-600">{{ __('portal.acc_subtitle') }}</p>
            </div>
            <form method="GET" action="{{ route('portal.index') }}#akomodasi" class="grid w-full max-w-md grid-cols-[minmax(0,1fr)_auto] items-end gap-2">
                <input type="hidden" name="transport_area" value="{{ $selectedTransportArea }}">
                <input type="hidden" name="mode" value="{{ $selectedMode }}">
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                <input type="hidden" name="accessible" value="{{ $accessibleOnly ? 1 : 0 }}">
                <div class="min-w-0">
                    <label for="stay-area" class="mb-1.5 block text-xs font-semibold text-slate-700">{{ __('portal.acc_area_label') }}</label>
                    <select id="stay-area" name="stay_area" class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus-visible:outline-sky-600">
                        <option value="">{{ __('portal.area_filter_all') }}</option>
                        @foreach($areas as $stayArea)
                            <option value="{{ $stayArea->slug }}" @selected($selectedAccommodationArea === $stayArea->slug)>{{ $stayArea->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="min-h-10 rounded-lg bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800 hc-accent">{{ __('portal.trans_apply_filters') }}</button>
            </form>
        </div>

        @if($accommodations->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-700 hc-surface">
            <p>{{ __('portal.no_acc_in_area') }}</p>
        </div>
        @endif

        @php
            $sharedPhotoOwners = [
                '/images/accommodations/mercure-jakarta-batavia.jpg' => 'Mercure Jakarta Batavia',
                '/images/accommodations/bobopod-kota-tua.jpg' => 'Bobopod Kota Tua, Jakarta',
            ];
        @endphp
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($accommodations as $acc)
            @php
                $photoOwner = $sharedPhotoOwners[$acc->image_path] ?? null;
                $isIllustrative = $photoOwner !== null && $photoOwner !== $acc->name;
            @endphp
            <article class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm hc-surface">
                @if($acc->image_path)
                <figure class="relative aspect-[2/1] overflow-hidden bg-slate-100">
                    <img src="{{ $acc->image_path }}" alt="" class="h-full w-full object-cover" loading="lazy" decoding="async">
                    @if($isIllustrative)
                        <figcaption class="absolute bottom-2 right-2 rounded-md bg-slate-950/80 px-2 py-1 text-xs font-medium text-white">{{ __('portal.illustrative_image') }}</figcaption>
                    @endif
                </figure>
                @endif
                <div class="flex flex-1 flex-col gap-3 p-5">
                    <header>
                        <p class="mb-1 text-xs font-semibold capitalize text-sky-700">
                            {{ $acc->type }} @if($acc->star_rating) · {{ $acc->star_rating }} {{ $locale === 'en' ? 'stars' : 'bintang' }} @endif
                        </p>
                        <h3 class="font-bold leading-snug text-slate-900">{{ $acc->name }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $acc->address }}</p>
                        @if($acc->is_wheelchair_accessible)
                            <span class="mt-2 inline-block rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">{{ __('portal.acc_easy_badge') }}</span>
                        @endif
                    </header>
                    @if($acc->price_range_label)
                    <div class="flex flex-wrap items-center justify-between gap-1 border-t border-slate-100 pt-3 text-sm">
                        <p class="text-sm text-slate-600">{{ __('portal.price_range') }}</p>
                        <p class="font-bold text-sky-700">{{ $acc->price_range_label }}</p>
                    </div>
                    @endif
                    @if($acc->accessibility_notes)
                    <p class="text-xs text-slate-500 leading-relaxed border-l-2 border-emerald-300 pl-3">{{ $acc->accessibility_notes }}</p>
                    @endif
                    @if($acc->otaLinks->isNotEmpty())
                    <div class="mt-auto pt-1">
                        <p class="text-xs font-bold text-slate-500 uppercase mb-2.5">{{ __('portal.book_via_ota') }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($acc->otaLinks as $ota)
                            @php
                                $otaColors = ['Agoda' => 'bg-rose-600 hover:bg-rose-700', 'Traveloka' => 'bg-blue-600 hover:bg-blue-700', 'TripAdvisor' => 'bg-emerald-600 hover:bg-emerald-700'];
                                $color = $otaColors[$ota->platform_name] ?? 'bg-slate-700 hover:bg-slate-800';
                            @endphp
                            <a href="{{ $ota->deeplink_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl {{ $color }} text-white text-xs font-bold transition shadow-sm">
                                <span>{{ $ota->platform_name }}</span>
                                @if($ota->rating_score)
                                <span class="px-1.5 py-0.5 rounded bg-white/20 text-xs">{{ $ota->rating_score }}★</span>
                                @endif
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </section>

</div>

@guest
<div class="bg-gradient-to-r from-sky-800 to-slate-900 text-white py-14">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
        <h2 class="text-2xl sm:text-3xl font-extrabold">{{ __('portal.cta_bottom_title') }}</h2>
        <p class="text-sky-200 leading-relaxed">{{ __('portal.cta_bottom_desc') }}</p>
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-amber-400 text-slate-950 font-bold hover:bg-amber-300 transition shadow-lg hc-accent">
            {{ __('portal.cta_bottom_btn') }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</div>
@endguest

{{-- ============================================================
     JACK — Interactive Avatar & Smart Tourism Chatbot
     ============================================================ --}}
<div id="jack-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3 max-w-[calc(100vw-2rem)]">

    {{-- Proactive Congestion Alert Bubble --}}
    <div id="jack-alert-bubble" hidden
         class="w-80 sm:w-96 bg-white border-2 border-amber-400 rounded-2xl shadow-2xl p-4 space-y-2.5 animate-fade-in">
        <div class="flex items-start justify-between gap-2">
            <p class="text-xs font-extrabold text-slate-900">{{ __('portal.jack_alert_title') }}</p>
            <button type="button" onclick="dismissJackAlert()" aria-label="{{ __('portal.jack_alert_dismiss') }}"
                    class="text-slate-400 hover:text-slate-700 text-sm font-bold px-1">✕</button>
        </div>
        <p id="jack-alert-summary" class="text-xs text-slate-600 leading-relaxed"></p>
        <div id="jack-alert-bubble-list" class="flex flex-wrap gap-1.5 max-h-28 overflow-y-auto"></div>
    </div>
    <template id="jack-alert-button">
        <button type="button" class="inline-flex max-w-full items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-left text-[11px] font-semibold transition">
            <span data-jack-alert-name class="truncate"></span>
            <span data-jack-alert-status class="shrink-0"></span>
        </button>
    </template>
    <span id="jack-alert-announcement" role="status" class="sr-only"></span>

    {{-- Jack Chat Drawer --}}
    <div id="jack-chat-panel"
         class="hidden w-80 sm:w-[400px] bg-white border border-slate-200 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[75vh]">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-sky-700 via-indigo-700 to-slate-900 text-white px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-400/20 border border-amber-300/60 flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <circle cx="32" cy="32" r="28" fill="#0EA5E9"/>
                        <path d="M16 26C16 17 23 11 32 11C41 11 48 17 48 26" fill="#F59E0B"/>
                        <rect x="14" y="23" width="36" height="5" rx="2.5" fill="#FBBF24"/>
                        <circle cx="32" cy="35" r="14" fill="#FDE68A"/>
                        <circle cx="27" cy="33" r="2.2" fill="#0F172A"/>
                        <circle cx="37" cy="33" r="2.2" fill="#0F172A"/>
                        <path d="M26 40C28 43 36 43 38 40" stroke="#0F172A" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <p class="font-extrabold text-sm leading-tight">{{ __('portal.jack_name') }}</p>
                    <p class="text-[11px] text-sky-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ __('portal.jack_subtitle') }}
                    </p>
                </div>
            </div>
            <button type="button" onclick="toggleJackChat()" aria-label="Tutup chat Jack"
                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-sm font-bold">✕</button>
        </div>

        {{-- Messages --}}
        <div id="jack-messages" class="p-4 space-y-3 overflow-y-auto flex-1 bg-slate-50 text-xs">
            <div class="flex items-start gap-2">
                <span class="w-7 h-7 rounded-full bg-sky-600 text-white flex items-center justify-center font-black text-[11px] shrink-0">J</span>
                <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none px-3.5 py-2.5 text-slate-700 leading-relaxed shadow-xs">
                    {{ __('portal.jack_welcome') }}
                </div>
            </div>
            <div id="jack-alert-drawer" hidden class="bg-amber-50 border border-amber-200 rounded-2xl p-3 space-y-1.5">
                <p id="jack-alert-drawer-title" class="font-bold text-amber-900 text-[11px]"></p>
                <div id="jack-alert-drawer-list" class="flex flex-wrap gap-1"></div>
            </div>
        </div>

        {{-- Quick Prompts --}}
        <div class="px-3 py-2 bg-white border-t border-slate-100 flex gap-1.5 overflow-x-auto">
            @php
                $quickPrompts = $locale === 'en'
                    ? ['Which areas are congested?', 'Monas & Kota Tua info', 'MRT & TransJakarta routes', 'Step-free facilities', 'Hotel recommendations']
                    : ['Area mana yang macet?', 'Info Monas & Kota Tua', 'Rute MRT & TransJakarta', 'Fasilitas kursi roda', 'Rekomendasi hotel'];
            @endphp
            @foreach($quickPrompts as $qp)
            <button type="button" onclick="askJackQuick(@js($qp))"
                    class="shrink-0 px-2.5 py-1 rounded-full bg-slate-100 hover:bg-sky-100 text-slate-700 hover:text-sky-800 text-[11px] font-semibold transition">
                {{ $qp }}
            </button>
            @endforeach
        </div>

        {{-- Input --}}
        <form onsubmit="sendJackMessage(event)" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
            <input id="jack-input" type="text" maxlength="500" required
                   placeholder="{{ __('portal.jack_placeholder') }}"
                   class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-sky-500">
            <button id="jack-send-btn" type="submit"
                    class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition shrink-0">
                {{ __('portal.jack_send') }}
            </button>
        </form>
    </div>

    {{-- Interactive Floating Avatar Button ("Jack") --}}
    <button type="button" id="jack-avatar-btn" onclick="toggleJackChat()" aria-controls="jack-chat-panel" aria-expanded="false"
            aria-label="Buka asisten interaktif Jack"
            class="group relative flex items-center gap-2.5 pl-2.5 pr-4 py-2 rounded-full bg-gradient-to-r from-sky-600 to-indigo-700 text-white shadow-2xl hover:shadow-sky-500/30 hover:scale-105 transition duration-200 border-2 border-white">
        <span class="relative flex items-center justify-center w-11 h-11 rounded-full bg-amber-400/20 border border-amber-300/60">
            <svg id="jack-avatar-svg" class="w-9 h-9 transition-transform group-hover:rotate-6" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <circle cx="32" cy="32" r="28" fill="#0EA5E9"/>
                <path d="M16 26C16 17 23 11 32 11C41 11 48 17 48 26" fill="#F59E0B"/>
                <rect x="14" y="23" width="36" height="5" rx="2.5" fill="#FBBF24"/>
                <circle cx="32" cy="35" r="14" fill="#FDE68A"/>
                <circle cx="27" cy="33" r="2.2" fill="#0F172A"/>
                <circle cx="37" cy="33" r="2.2" fill="#0F172A"/>
                <path d="M26 40C28 43 36 43 38 40" stroke="#0F172A" stroke-width="2.4" stroke-linecap="round"/>
                <circle cx="51" cy="35" r="4" fill="#10B981" stroke="#FFFFFF" stroke-width="1.5"/>
            </svg>
        </span>
        <div class="text-left">
            <p class="text-xs font-extrabold leading-tight">Jack</p>
            <p class="text-[10px] text-sky-100 leading-tight">{{ $locale === 'en' ? 'Ask & Alerts' : 'Tanya & Alert' }}</p>
        </div>
        <span id="jack-alert-badge" hidden class="absolute -top-1.5 -right-1.5 px-2 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-black shadow"></span>
    </button>
</div>

@push('scripts')
@php
    $cctvMapData = $cameras->map(fn ($c) => [
        'id' => $c->id,
        'name' => $c->name,
        'region' => $c->region_category,
        'lat' => $c->latitude !== null ? (float) $c->latitude : null,
        'lng' => $c->longitude !== null ? (float) $c->longitude : null,
        'levelKey' => $c->current_crowd_level,
    ])->values();

    $destMapData = $mapDestinations->map(fn ($d) => [
        'id' => $d->id,
        'name' => $d->name,
        'area' => $d->area?->name,
        'lat' => (float) $d->latitude,
        'lng' => (float) $d->longitude,
    ])->values();

    $hubMapData = $transportHubs->filter(fn ($h) => $h->latitude && $h->longitude)->map(fn ($h) => [
        'id' => $h->id,
        'name' => $h->name,
        'mode' => strtoupper($h->mode_type),
        'corridor' => $h->corridor_or_line,
        'lat' => (float) $h->latitude,
        'lng' => (float) $h->longitude,
        'camId' => $h->cctvCameras->first()?->id,
    ])->values();
@endphp
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    const cctvData = @json($cctvMapData);
    const destData = @json($destMapData);
    const hubData = @json($hubMapData);
    const cctvCountLabel = @json(__('portal.map_camera_count'));
    const cctvEmptyLabel = @json(__('portal.map_no_cameras'));

    const crowdColors = {
        sepi: '#10b981',
        sedang: '#0ea5e9',
        padat: '#f59e0b',
        sangat_padat: '#e11d48',
    };

    let spatialMap = null;
    const markersById = {};
    let cameraLayer = null;
    let contextLayer = null;
    let focusCircle = null;
    let visibleCameras = cctvData;
    let activeCamId = cctvData[0]?.id ?? null;

    function hasCameraCoordinates(camera) {
        return Number.isFinite(camera.lat) && Number.isFinite(camera.lng);
    }

    function mapTooltip(label) {
        const element = document.createElement('span');
        element.textContent = label;

        return element;
    }

    function haversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    document.addEventListener('DOMContentLoaded', function () {
        setCameraScope('', '');
        renderCameraChoices(cctvData);

        const mapEl = document.getElementById('cctv-spatial-map');
        if (!mapEl || typeof L === 'undefined') return;

        const centerLat = -6.1754;
        const centerLng = 106.8272;

        spatialMap = L.map('cctv-spatial-map').setView([centerLat, centerLng], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(spatialMap);
        contextLayer = L.layerGroup().addTo(spatialMap);
        cameraLayer = L.layerGroup().addTo(spatialMap);

        // Plot all destination pins (purple/indigo markers)
        destData.forEach(dest => {
            const dMarker = L.circleMarker([dest.lat, dest.lng], {
                radius: 8,
                fillColor: '#6366f1',
                color: '#ffffff',
                weight: 2.5,
                opacity: 1,
                fillOpacity: 0.95,
            }).addTo(contextLayer);

            dMarker.bindTooltip(mapTooltip(dest.name), { direction: 'top', offset: [0, -6] });
            dMarker.on('click', () => focusDestination(dest.id));
        });

        // Plot transport hub pins (teal markers)
        hubData.forEach(hub => {
            const hMarker = L.circleMarker([hub.lat, hub.lng], {
                radius: 7,
                fillColor: '#0d9488',
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.95,
            }).addTo(contextLayer);

            hMarker.bindTooltip(mapTooltip(`${hub.name} (${hub.mode})`), { direction: 'top', offset: [0, -6] });
            hMarker.on('click', () => {
                if (hub.camId) {
                    selectCamera(hub.camId);
                } else if (spatialMap) {
                    spatialMap.panTo([hub.lat, hub.lng]);
                }
            });
        });

        cctvData.filter(hasCameraCoordinates).forEach(cam => {
            const color = crowdColors[cam.levelKey] || '#0ea5e9';
            const marker = L.circleMarker([cam.lat, cam.lng], {
                radius: 6,
                fillColor: color,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.95,
            });

            marker.bindTooltip(mapTooltip(cam.name), { direction: 'top', offset: [0, -6] });
            marker.on('click', () => selectCamera(cam.id));
            markersById[cam.id] = marker;
        });

        renderCameraMarkers(visibleCameras);
        fitCameraMap(visibleCameras);
    });

    function setCameraScope(region, destinationId) {
        document.getElementById('region-map-select').value = region;
        document.getElementById('dest-map-select').value = destinationId;

        if (focusCircle) {
            focusCircle.remove();
            focusCircle = null;
        }

        if (spatialMap && contextLayer) {
            if (region) {
                spatialMap.removeLayer(contextLayer);
            } else {
                spatialMap.addLayer(contextLayer);
            }
        }
    }

    function renderCameraChoices(cameras) {
        visibleCameras = cameras;
        const cameraSelect = document.getElementById('cctv-camera-select');
        const visibleCount = document.getElementById('cctv-visible-count');
        visibleCount.textContent = cctvCountLabel.replace(':count', cameras.length);
        cameraSelect.disabled = cameras.length === 0;
        cameraSelect.replaceChildren(...cameras.map(camera => {
            const distance = camera.distKm === undefined ? '' : ` · ${camera.distKm.toFixed(1)} km`;

            return new Option(camera.name + distance, camera.id);
        }));

        if (cameras.length === 0) {
            cameraSelect.add(new Option(cctvEmptyLabel, ''));
        }
        if (cameras.some(camera => camera.id === activeCamId)) {
            cameraSelect.value = String(activeCamId);
        }
    }

    function renderCameraMarkers(cameras) {
        if (!cameraLayer) return;

        cameraLayer.clearLayers();
        cameras.forEach(camera => {
            const marker = markersById[camera.id];
            if (marker) cameraLayer.addLayer(marker);
        });
        highlightCameraMarker(activeCamId);
    }

    function highlightCameraMarker(cameraId, previousId) {
        markersById[previousId]?.setStyle({ radius: 6, color: '#ffffff', weight: 2 });

        const selectedMarker = markersById[cameraId];
        if (selectedMarker && cameraLayer?.hasLayer(selectedMarker)) {
            selectedMarker.setStyle({ radius: 9, color: '#0f172a', weight: 2.5 }).bringToFront();
        }
    }

    function fitCameraMap(cameras, destination = null) {
        if (!spatialMap) return;

        const points = cameras.filter(hasCameraCoordinates).map(camera => [camera.lat, camera.lng]);
        if (destination) points.push([destination.lat, destination.lng]);
        if (points.length > 0) {
            spatialMap.fitBounds(L.latLngBounds(points), { padding: [26, 26], maxZoom: 15 });
        }
    }

    function focusAllJakarta(fitMap = true) {
        setCameraScope('', '');
        renderCameraChoices(cctvData);
        renderCameraMarkers(cctvData);
        if (activeCamId === null && cctvData[0]) selectCamera(cctvData[0].id, false);
        if (fitMap) fitCameraMap(cctvData);
    }

    function filterCctvByRegion(region) {
        if (!region) {
            focusAllJakarta();
            return;
        }

        const cameras = cctvData.filter(camera => camera.region === region);
        if (cameras.length === 0) {
            focusAllJakarta();
            return;
        }

        setCameraScope(region, '');
        renderCameraChoices(cameras);
        renderCameraMarkers(cameras);
        if (!cameras.some(camera => camera.id === activeCamId)) {
            selectCamera(cameras[0].id, false);
        }
        fitCameraMap(cameras);
    }

    function focusDestination(destId) {
        const destination = destData.find(item => item.id === Number(destId));
        if (!destination) return;

        setCameraScope('', String(destination.id));

        const byDistance = cctvData.filter(hasCameraCoordinates).map(camera => ({
            ...camera,
            distKm: haversineKm(destination.lat, destination.lng, camera.lat, camera.lng),
        })).sort((a, b) => a.distKm - b.distKm);
        const withinRadius = byDistance.filter(camera => camera.distKm <= 2.5);
        const nearby = withinRadius.length > 0 ? withinRadius : byDistance.slice(0, 3);

        if (spatialMap) {
            focusCircle = L.circle([destination.lat, destination.lng], {
                radius: 2500,
                color: '#0ea5e9',
                weight: 1.5,
                dashArray: '5, 5',
                fillOpacity: 0.06,
                interactive: false,
            }).addTo(spatialMap).bringToBack();
        }

        renderCameraChoices(nearby);
        renderCameraMarkers(nearby);
        selectCamera(nearby[0]?.id ?? null, false);
        fitCameraMap(nearby, destination);
    }

    function selectCamera(camId, shouldPan = true) {
        const panel = document.getElementById('cam-panel-' + camId);
        if (camId !== null && !panel) return;

        if (camId !== null && !visibleCameras.some(camera => camera.id === camId)) {
            focusAllJakarta(false);
        }

        const previousId = activeCamId;
        activeCamId = camId;

        if (previousId !== camId) {
            const previousPanel = document.getElementById('cam-panel-' + previousId);
            previousPanel?.classList.add('hidden');
            const previousStream = previousPanel?.querySelector('iframe[data-src]');
            if (previousStream) previousStream.src = 'about:blank';
        }

        if (panel) {
            document.getElementById('cctv-camera-select').value = String(camId);
            panel.classList.remove('hidden');
            const stream = panel.querySelector('iframe[data-src]');
            if (stream && stream.getAttribute('src') !== stream.dataset.src) stream.src = stream.dataset.src;
        }
        document.getElementById('cctv-empty-player').classList.toggle('hidden', panel !== null);

        document.querySelectorAll('[id^="hero-cam-btn-"]').forEach(button => {
            const isSelected = button.id === 'hero-cam-btn-' + camId;
            button.classList.toggle('bg-sky-600', isSelected);
            button.classList.toggle('text-white', isSelected);
            button.classList.toggle('bg-white/10', !isSelected);
            button.classList.toggle('text-slate-300', !isSelected);
        });

        highlightCameraMarker(camId, previousId);
        const marker = markersById[camId];
        if (spatialMap && shouldPan && marker) spatialMap.panTo(marker.getLatLng());
    }

    function selectCameraAndScroll(camId) {
        selectCamera(camId, true);
        const cctvSection = document.getElementById('cctv');
        if (cctvSection) {
            cctvSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    const jackAlertLabels = @js([
        'title' => __('portal.jack_alert_title'),
        'summary' => __('portal.jack_alert_summary'),
        'congested' => __('portal.jack_alert_congested'),
        'crowded' => __('portal.jack_alert_crowded'),
    ]);
    const jackAlertsUrl = @js(route('jack.alerts', [], false));
    let currentJackAlerts = [];
    let jackAlertsRequestPending = false;

    document.addEventListener('DOMContentLoaded', () => {
        renderJackAlerts(@js($jackAlerts->values()));
        setInterval(refreshJackAlerts, 30000);
        document.addEventListener('visibilitychange', refreshJackAlerts);
    });

    function renderJackAlerts(alerts) {
        const displayAlerts = alerts.map(alert => ({
            id: Number(alert.camera_id),
            name: alert.name,
            high: alert.severity === 'high',
            congested: alert.traffic_status === 'macet',
        }));
        if (JSON.stringify(displayAlerts) === JSON.stringify(currentJackAlerts)) return;

        const hasNewAlert = displayAlerts.some(alert => !currentJackAlerts.some(previous =>
            previous.id === alert.id && previous.high === alert.high && previous.congested === alert.congested
        ));
        currentJackAlerts = displayAlerts;
        const count = displayAlerts.length;
        const summary = jackAlertLabels.summary.replace(':count', count);
        const badge = document.getElementById('jack-alert-badge');
        badge.textContent = count;
        badge.hidden = count === 0;
        document.getElementById('jack-alert-summary').textContent = summary;
        document.getElementById('jack-alert-drawer-title').textContent = `${jackAlertLabels.title} (${count})`;
        document.getElementById('jack-alert-drawer').hidden = count === 0;

        const template = document.getElementById('jack-alert-button');
        const renderButtons = (list, limit) => {
            list.replaceChildren(...displayAlerts.slice(0, limit).map(alert => {
                const button = template.content.firstElementChild.cloneNode(true);
                const classes = alert.high
                    ? ['bg-rose-50', 'text-rose-800', 'border-rose-200', 'hover:bg-rose-100']
                    : ['bg-white', 'text-amber-800', 'border-amber-300', 'hover:bg-amber-100'];
                button.classList.add(...classes);
                button.querySelector('[data-jack-alert-name]').textContent = alert.name;
                button.querySelector('[data-jack-alert-status]').textContent = alert.congested ? jackAlertLabels.congested : jackAlertLabels.crowded;
                button.addEventListener('click', () => {
                    if (!document.getElementById('jack-chat-panel').classList.contains('hidden')) toggleJackChat();
                    dismissJackAlert();
                    selectCameraAndScroll(alert.id);
                });
                return button;
            }));
        };

        renderButtons(document.getElementById('jack-alert-bubble-list'), 4);
        renderButtons(document.getElementById('jack-alert-drawer-list'), 3);
        const announcement = document.getElementById('jack-alert-announcement');
        if (!count) {
            dismissJackAlert();
            announcement.textContent = '';
        }
        if (hasNewAlert) {
            announcement.textContent = summary;
            if (document.getElementById('jack-chat-panel').classList.contains('hidden')) {
                document.getElementById('jack-alert-bubble').hidden = false;
            }
        }
    }

    async function refreshJackAlerts() {
        if (document.hidden || jackAlertsRequestPending) return;
        jackAlertsRequestPending = true;
        try {
            const response = await fetch(jackAlertsUrl, {
                cache: 'no-store',
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) return;
            const data = await response.json();
            if (Array.isArray(data.alerts)) renderJackAlerts(data.alerts);
        } catch {
            // Retain the last alert list until the next successful refresh.
        } finally {
            jackAlertsRequestPending = false;
        }
    }

    function toggleJackChat() {
        const panel = document.getElementById('jack-chat-panel');
        if (!panel) return;
        const isHidden = panel.classList.toggle('hidden');
        document.getElementById('jack-avatar-btn').setAttribute('aria-expanded', String(!isHidden));
        if (!isHidden) {
            dismissJackAlert();
            const input = document.getElementById('jack-input');
            if (input) input.focus();
        }
    }

    function dismissJackAlert() {
        document.getElementById('jack-alert-bubble').hidden = true;
    }

    function askJackQuick(text) {
        const input = document.getElementById('jack-input');
        if (!input) return;
        input.value = text;
        sendJackMessage(new Event('submit'));
    }

    function formatJackText(str) {
        return str
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/_(.+?)_/g, '<em class="text-slate-500">$1</em>')
            .replace(/`(.+?)`/g, '<code class="px-1 py-0.5 rounded bg-slate-100 text-sky-800 font-semibold">$1</code>')
            .replace(/\n/g, '<br>');
    }

    async function sendJackMessage(e) {
        if (e) e.preventDefault();
        const input = document.getElementById('jack-input');
        const box = document.getElementById('jack-messages');
        const btn = document.getElementById('jack-send-btn');
        if (!input || !box) return;

        const msg = input.value.trim();
        if (!msg) return;

        const userBubble = document.createElement('div');
        userBubble.className = 'flex justify-end';
        userBubble.innerHTML = `<div class="bg-sky-600 text-white rounded-2xl rounded-tr-none px-3.5 py-2 max-w-[85%] leading-relaxed shadow-xs"></div>`;
        userBubble.firstChild.textContent = msg;
        box.appendChild(userBubble);

        input.value = '';
        input.disabled = true;
        if (btn) btn.disabled = true;

        const typing = document.createElement('div');
        typing.className = 'flex items-start gap-2';
        typing.innerHTML = `<span class="w-7 h-7 rounded-full bg-sky-600 text-white flex items-center justify-center font-black text-[11px] shrink-0">J</span><div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none px-3.5 py-2 text-slate-400 italic">Jack sedang mengetik...</div>`;
        box.appendChild(typing);
        box.scrollTop = box.scrollHeight;

        try {
            const res = await fetch('{{ route('jack.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ message: msg }),
            });
            const data = await res.json();
            typing.remove();

            const replyWrap = document.createElement('div');
            replyWrap.className = 'flex items-start gap-2';
            let camHtml = '';
            if (Array.isArray(data.cameras) && data.cameras.length > 0) {
                camHtml = '<div class="mt-2 pt-2 border-t border-slate-100 flex flex-wrap gap-1">' +
                    data.cameras.map(c => `<button type="button" onclick="selectCameraAndScroll(${c.id})" class="px-2 py-0.5 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200 text-[10px] font-bold">CCTV · ${c.name}</button>`).join('') +
                    '</div>';
            }
            replyWrap.innerHTML = `<span class="w-7 h-7 rounded-full bg-sky-600 text-white flex items-center justify-center font-black text-[11px] shrink-0">J</span><div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none px-3.5 py-2.5 text-slate-700 leading-relaxed shadow-xs max-w-[85%]">${formatJackText(data.reply || 'Maaf, coba tanyakan lagi.')}${camHtml}</div>`;
            box.appendChild(replyWrap);
        } catch (err) {
            typing.remove();
            const errWrap = document.createElement('div');
            errWrap.className = 'text-rose-600 text-xs px-2';
            errWrap.textContent = 'Gagal menghubungi Jack. Silakan coba lagi.';
            box.appendChild(errWrap);
        } finally {
            input.disabled = false;
            if (btn) btn.disabled = false;
            input.focus();
            box.scrollTop = box.scrollHeight;
        }
    }
</script>
@endpush
@endsection
