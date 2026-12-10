@extends('layouts.app')

@section('title', 'Dashboard RBAC — Jakarta Smart Tourism City')

@section('content')
@php
    $roleLabel = match ($user->role) {
        'super_admin' => 'Administrator',
        'operator_cctv' => 'Operator CCTV',
        'contributor_mitra' => 'Mitra Destinasi',
        default => 'Pengguna',
    };
    $knownCrowdLevels = ['sepi', 'sedang', 'padat', 'sangat_padat'];
    $analyzedCameraCount = $cameras->filter(fn ($camera) => in_array($camera->current_crowd_level, $knownCrowdLevels, true))->count();
@endphp
<div class="mx-auto max-w-7xl space-y-7 px-4 py-7 sm:px-6 lg:px-8 lg:py-9">

    <section id="ringkasan" class="grid overflow-hidden rounded-3xl bg-slate-950 text-white shadow-lg sm:grid-cols-5">
        <div class="relative min-h-48 sm:col-span-2 sm:min-h-56">
            <img src="{{ asset('images/areas/kota-tua-hero.jpg') }}" alt="Kawasan Kota Tua Jakarta"
                 class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/10 via-slate-950/15 to-slate-950/40"></div>
        </div>
        <div class="flex flex-col justify-center gap-5 p-6 sm:col-span-3 sm:p-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300">{{ $roleLabel }}{{ $user->assigned_area_slug ? ' · '.str($user->assigned_area_slug)->replace('-', ' ')->title() : '' }}</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Ruang kerja operasional</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Selamat datang, {{ $user->name }}. Kelola pemantauan dan informasi pariwisata Jakarta dari satu tempat.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('portal.index') }}" class="inline-flex items-center rounded-xl bg-sky-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600 hc-accent">Lihat portal publik</a>
                @if($user->canMonitorCctv())
                    <a href="#cctv-section" class="px-2 py-2.5 text-sm font-semibold text-slate-300 transition hover:text-white">Buka pantauan CCTV</a>
                @elseif($user->canUpdatePartnerInfo())
                    <a href="#aksesibilitas-admin" class="px-2 py-2.5 text-sm font-semibold text-slate-300 transition hover:text-white">Kelola informasi destinasi</a>
                @endif
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-3 {{ $user->canManageMasterData() ? 'sm:grid-cols-3 xl:grid-cols-5' : '' }}" aria-label="Ringkasan operasional">
        @if($user->canMonitorCctv())
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs hc-surface">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kamera aktif</p>
                <p class="mt-1 text-3xl font-black text-slate-900">{{ $cameras->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Titik pemantauan</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs hc-surface">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Sudah dianalisis</p>
                <p class="mt-1 text-3xl font-black text-slate-900">{{ $analyzedCameraCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Dari {{ $cameras->count() }} kamera</p>
            </article>
        @endif
        @if($user->canUpdatePartnerInfo())
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs hc-surface">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Destinasi</p>
                <p class="mt-1 text-3xl font-black text-slate-900">{{ $destinations->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Profil fasilitas</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs hc-surface">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Akomodasi</p>
                <p class="mt-1 text-3xl font-black text-slate-900">{{ $accommodations->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Data pemesanan</p>
            </article>
        @endif
        @if($user->canManageMasterData())
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs hc-surface">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pengguna</p>
                <p class="mt-1 text-3xl font-black text-slate-900">{{ $users->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Akun terdaftar</p>
            </article>
        @endif
    </section>

    {{-- ── Flash Alerts ─────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
            {{ session('success') }}
        </div>
    @endif
    @if(session('ai_result'))
        @php $aiRes = session('ai_result'); @endphp
        <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-slate-800" role="status">
            <p class="font-bold text-sky-900">Hasil analisis kamera</p>
            <p class="mt-1"><strong>Keramaian:</strong> {{ str_replace('_',' ', $aiRes['crowd_level'] ?? '-') }} · <strong>Lalu lintas:</strong> {{ $aiRes['traffic_status'] ?? '-' }} · <strong>Orang:</strong> {{ $aiRes['human_count_estimate'] ?? '?' }} · <strong>Kendaraan:</strong> {{ $aiRes['vehicle_count_estimate'] ?? '?' }}</p>
            @if(!empty($aiRes['recommendation']))
                <p><strong>Rekomendasi AI:</strong> {{ $aiRes['recommendation'] }}</p>
            @endif
            @if(!empty($aiRes['raw_summary']))
                <p class="text-xs text-violet-700 italic">{{ $aiRes['raw_summary'] }}</p>
            @endif
        </div>
    @endif
    @if(session('ai_error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
            {{ session('ai_error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-sm" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ── CCTV Command Center ───────────────────────────────────── --}}
    @if($user->canMonitorCctv())
        <section id="cctv-section" class="scroll-mt-32 space-y-5 xl:scroll-mt-24">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-sky-700">Pemantauan kota</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Kamera CCTV</h2>
                    <p class="mt-1 text-sm text-slate-600">Pilih titik untuk melihat feed, memperbarui status, atau memeriksa hasil analisis.</p>
                </div>
                @if($geminiConfigured)
                    <span class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">
                        Gemini dikonfigurasi
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                        Gemini belum dikonfigurasi
                    </span>
                @endif
            </div>

            <div class="grid gap-3 lg:grid-cols-2">
                @foreach($cameras as $cam)
                    @php
                        $crowdIsKnown = in_array($cam->current_crowd_level, $knownCrowdLevels, true);
                        $trafficLevels = ['lancar', 'padat', 'macet'];
                        $trafficIsKnown = in_array($cam->current_traffic_status, $trafficLevels, true);
                    @endphp
                    <details class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
                        <summary class="cursor-pointer p-4 transition hover:bg-slate-50">
                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $cam->area?->name }} · {{ $cam->jakcctv_code }}</p>
                                    <h3 class="mt-1 truncate font-bold text-slate-900">{{ $cam->name }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $cam->last_verified_at ? 'Diperbarui '.$cam->last_verified_at->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : 'Belum memiliki hasil analisis' }}</p>
                                </div>
                                <span @class([
                                    'shrink-0 rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-800' => $crowdIsKnown && in_array($cam->current_crowd_level, ['sepi', 'sedang'], true),
                                    'bg-amber-50 text-amber-800' => $crowdIsKnown && $cam->current_crowd_level === 'padat',
                                    'bg-rose-50 text-rose-800' => $crowdIsKnown && $cam->current_crowd_level === 'sangat_padat',
                                    'bg-slate-100 text-slate-600' => ! $crowdIsKnown,
                                ])>{{ $crowdIsKnown ? str_replace('_', ' ', ucfirst($cam->current_crowd_level)) : 'Belum dianalisis' }}</span>
                            </div>
                        </summary>

                        <div class="border-t border-slate-100 p-4 sm:p-5">
                            <div class="grid gap-5 xl:grid-cols-5">
                                <div class="space-y-3 xl:col-span-2">
                                    <div class="aspect-video overflow-hidden rounded-xl bg-slate-950">
                                        <iframe src="{{ $cam->stream_url }}" title="Tayangan {{ $cam->name }}" class="h-full w-full border-0" loading="lazy" allowfullscreen referrerpolicy="no-referrer"></iframe>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                                        <span>{{ $cam->region_category ?? $cam->area?->name }}</span>
                                        <a href="{{ $cam->stream_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-700 hover:underline">Buka feed penuh</a>
                                    </div>
                                </div>

                                <div class="space-y-4 xl:col-span-3">
                                    <form method="POST" action="{{ route('dashboard.cctv.status', $cam) }}" class="space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        @csrf
                                        <div>
                                            <h4 class="font-bold text-slate-900">Catat kondisi saat ini</h4>
                                            <p class="mt-1 text-xs text-slate-500">Pembaruan manual akan masuk ke log pemantauan.</p>
                                        </div>
                                        <div class="grid gap-3 sm:grid-cols-3">
                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Keramaian</label>
                                                <select name="current_crowd_level" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                                    <option value="" disabled @selected(! $crowdIsKnown)>Pilih status</option>
                                                    @foreach(['sepi' => 'Sepi', 'sedang' => 'Sedang', 'padat' => 'Padat', 'sangat_padat' => 'Sangat padat'] as $val => $label)
                                                        <option value="{{ $val }}" @selected($cam->current_crowd_level === $val)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Lalu lintas</label>
                                                <select name="current_traffic_status" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                                    <option value="" disabled @selected(! $trafficIsKnown)>Pilih status</option>
                                                    @foreach(['lancar' => 'Lancar', 'padat' => 'Padat', 'macet' => 'Macet'] as $val => $label)
                                                        <option value="{{ $val }}" @selected($cam->current_traffic_status === $val)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Kepadatan (%)</label>
                                                <input type="number" name="estimated_density" min="0" max="100" placeholder="0–100" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                            </div>
                                        </div>
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Catatan lapangan</label>
                                                <input type="text" name="notes" placeholder="Kondisi yang perlu dicatat" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                            </div>
                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Rekomendasi</label>
                                                <input type="text" name="decision_recommendation" value="{{ $cam->decision_recommendation }}" placeholder="Saran untuk pengunjung" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                            </div>
                                        </div>
                                        <button type="submit" class="rounded-lg bg-sky-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 hc-accent">Simpan kondisi</button>
                                    </form>

                                    <details class="rounded-xl border border-slate-200">
                                        <summary class="cursor-pointer px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Analisis gambar dengan Gemini</summary>
                                        <div class="border-t border-slate-100 p-4">
                                            @if($geminiConfigured)
                                                <form method="POST" action="{{ route('dashboard.cctv.analyze', $cam) }}" enctype="multipart/form-data" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                                                    @csrf
                                                    <div class="space-y-2">
                                                        <label class="block text-xs font-semibold text-slate-700" for="frame-image-{{ $cam->id }}">Unggah tangkapan layar atau gunakan URL gambar</label>
                                                        <input id="frame-image-{{ $cam->id }}" type="file" name="frame_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-semibold file:text-slate-700">
                                                        <input type="url" name="snapshot_url" placeholder="https://…/kamera.jpg" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900">
                                                        @if($cam->stream_type === 'embed')
                                                            <p class="text-xs leading-relaxed text-slate-500">Feed ini ditampilkan sebagai pemutar. Gunakan tangkapan layar atau URL snapshot untuk mengirim gambar ke analisis.</p>
                                                        @endif
                                                    </div>
                                                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 hc-accent">Analisis gambar</button>
                                                </form>
                                            @else
                                                <p class="text-sm leading-relaxed text-slate-600">Gemini belum dikonfigurasi. Tambahkan kunci API agar analisis gambar dapat digunakan.</p>
                                            @endif
                                        </div>
                                    </details>
                                </div>
                            </div>
                        </div>
                    </details>
                @endforeach
            </div>

            {{-- Recent Crowd Logs Table --}}
            <details id="log-pemantauan" class="scroll-mt-32 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface xl:scroll-mt-24">
                <summary class="cursor-pointer px-5 py-4 font-bold text-slate-900 transition hover:bg-slate-50">
                    <span class="flex items-center justify-between gap-4">
                        <span>Log pemantauan terbaru</span>
                        <span class="text-xs font-medium text-slate-500">{{ $recentLogs->count() }} catatan</span>
                    </span>
                </summary>
                @if($recentLogs->isNotEmpty())
                    <div class="overflow-x-auto border-t border-slate-100 p-5">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 uppercase">
                                <th class="py-2 pr-4">Waktu</th>
                                <th class="py-2 pr-4">Kamera</th>
                                <th class="py-2 pr-4">Keramaian</th>
                                <th class="py-2 pr-4">Lalu Lintas</th>
                                <th class="py-2 pr-4">Manusia</th>
                                <th class="py-2 pr-4">Kendaraan</th>
                                <th class="py-2 pr-4">Verifikator</th>
                                <th class="py-2">Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentLogs as $log)
                                <tr class="{{ ($log->analysis_source && str_starts_with($log->analysis_source, 'ai_')) ? 'bg-violet-50' : '' }}">
                                    <td class="py-2.5 pr-4 whitespace-nowrap">
                                        {{ $log->recorded_at->format('d M H:i') }}
                                        @if($log->analysis_source && str_starts_with($log->analysis_source, 'ai_'))
                                            <span class="ml-1 text-violet-600 font-bold text-[10px]">AI</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 pr-4 font-semibold">{{ $log->cctvCamera?->name }}</td>
                                    <td class="py-2.5 pr-4 uppercase">
                                        @php
                                            $clBadge = match($log->crowd_level) {
                                                'sepi' => 'bg-emerald-100 text-emerald-800',
                                                'sedang' => 'bg-yellow-100 text-yellow-800',
                                                'padat' => 'bg-orange-100 text-orange-800',
                                                'sangat_padat' => 'bg-rose-100 text-rose-800',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $clBadge }}">
                                            {{ str_replace('_', ' ', $log->crowd_level) }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 pr-4 capitalize">{{ $log->traffic_status }}</td>
                                    <td class="py-2.5 pr-4">{{ $log->human_count_estimate !== null ? '~' . $log->human_count_estimate : '—' }}</td>
                                    <td class="py-2.5 pr-4">{{ $log->vehicle_count_estimate !== null ? '~' . $log->vehicle_count_estimate : '—' }}</td>
                                    <td class="py-2.5 pr-4">{{ $log->verifier?->name ?? '— AI —' }}</td>
                                    <td class="py-2.5">{{ $log->decision_recommendation ?? $log->notes ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <p class="border-t border-slate-100 px-5 py-6 text-sm text-slate-600">Belum ada catatan pemantauan untuk area ini.</p>
                @endif
            </details>
        </section>
    @endif

    {{-- ── Contributor: Accessibility & OTA ─────────────────────── --}}
    @if($user->canUpdatePartnerInfo())
        <section class="grid items-start gap-6 lg:grid-cols-2">
            <div id="aksesibilitas-admin" class="scroll-mt-32 space-y-4 xl:scroll-mt-24">
                <div class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs sm:grid-cols-[9rem_minmax(0,1fr)] hc-surface">
                    <img src="{{ asset('images/inclusive/ramp-akses.jpg') }}" alt="Jalur landai yang ramah kursi roda dan stroller" class="h-32 w-full object-cover sm:h-full">
                    <div class="p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-emerald-700">Informasi destinasi</p>
                        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Aksesibilitas</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Perbarui fasilitas dan catatan untuk pengunjung.</p>
                    </div>
                </div>
                @foreach($destinations as $dest)
                    @php $a11y = $dest->accessibilityProfile; @endphp
                    <form method="POST" action="{{ route('dashboard.destinations.accessibility', $dest) }}"
                          class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
                        @csrf
                        @method('PATCH')
                        <details>
                            <summary class="cursor-pointer p-4 transition hover:bg-slate-50">
                                <span class="flex items-center justify-between gap-4">
                                    <span class="min-w-0">
                                        <span class="block truncate font-bold text-slate-900">{{ $dest->name }}</span>
                                        <span class="mt-1 block truncate text-xs text-slate-500">{{ $dest->area?->name ?? 'Jakarta' }}</span>
                                    </span>
                                    <span class="shrink-0 text-xs font-semibold text-emerald-800">{{ $a11y?->wheelchair_ramp ? 'Akses mudah' : 'Perlu diperbarui' }}</span>
                                </span>
                            </summary>
                            <div class="space-y-4 border-t border-slate-100 p-4">
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 text-sm">
                            @foreach([
                                'wheelchair_ramp' => 'Jalur landai dan ramp',
                                'accessible_toilet' => 'Toilet aksesibel',
                                'tactile_paving' => 'Jalur pemandu taktil',
                                'elevator_access' => 'Lift antar lantai',
                                'audio_guide' => 'Panduan audio',
                                'braille_info' => 'Informasi huruf timbul',
                            ] as $field => $label)
                                <label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-slate-700">
                                    <input type="checkbox" name="{{ $field }}" value="1" @checked($a11y?->$field) class="rounded border-slate-300 text-emerald-700">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                                </div>
                                <div>
                                    <label for="accessibility-notes-{{ $dest->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Catatan untuk pengunjung</label>
                                    <input id="accessibility-notes-{{ $dest->id }}" type="text" name="accessibility_notes" value="{{ $a11y?->accessibility_notes }}" placeholder="Contoh: lift tersedia di lantai 1–3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900">
                                </div>
                                <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 hc-accent">Simpan fasilitas</button>
                            </div>
                        </details>
                    </form>
                @endforeach
            </div>

            <div id="akomodasi-admin" class="scroll-mt-32 space-y-4 xl:scroll-mt-24">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-sky-700">Informasi menginap</p>
                    <h2 class="mt-1 text-xl font-extrabold text-slate-900">Akomodasi dan tautan pemesanan</h2>
                    <p class="mt-1 text-sm text-slate-600">Kelola tautan resmi dan rating tiap akomodasi.</p>
                </div>
                @foreach($accommodations as $acc)
                    <form method="POST" action="{{ route('dashboard.accommodations.ota', $acc) }}"
                          class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
                        @csrf
                        <details>
                        <summary class="cursor-pointer p-4 transition hover:bg-slate-50">
                            <span class="flex items-center justify-between gap-4">
                                <span class="min-w-0">
                                    <span class="block truncate font-bold text-slate-900">{{ $acc->name }}</span>
                                    <span class="mt-1 block truncate text-xs text-slate-500">{{ $acc->area?->name ?? $acc->address }}</span>
                                </span>
                                <span class="shrink-0 text-xs font-semibold text-slate-500">{{ $acc->otaLinks->count() }} tautan</span>
                            </span>
                        </summary>
                        <div class="space-y-3 border-t border-slate-100 p-4">
                        <div class="flex flex-wrap gap-1.5 text-xs">
                            @foreach($acc->otaLinks as $ota)
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                                    {{ $ota->platform_name }} ({{ $ota->rating_score ?? '—' }})
                                </span>
                            @endforeach
                        </div>
                        <div class="grid sm:grid-cols-3 gap-2">
                            <select name="platform_name" class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs text-slate-900">
                                <option value="Agoda">Agoda</option>
                                <option value="Traveloka">Traveloka</option>
                                <option value="TripAdvisor">TripAdvisor</option>
                            </select>
                            <input type="number" step="0.1" min="0" max="10" name="rating_score" placeholder="Rating (0–10)"
                                   class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs text-slate-900">
                            <input type="url" name="deeplink_url" required placeholder="https://..."
                                   class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs text-slate-900 sm:col-span-3">
                        </div>
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 hc-accent">Simpan tautan</button>
                        </div>
                        </details>
                    </form>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ── Super Admin: User & Role Management ─────────────────── --}}
    @if($user->canManageMasterData())
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hc-surface">
            <details id="pengguna-admin" class="scroll-mt-32 xl:scroll-mt-24">
                <summary class="cursor-pointer border-b border-slate-100 p-5 transition hover:bg-slate-50">
                    <span class="flex items-center justify-between gap-3">
                        <span>
                            <span class="block text-xs font-bold uppercase tracking-wide text-slate-500">Administrator</span>
                            <span class="mt-1 block text-xl font-extrabold text-slate-900">Pengguna dan akses</span>
                        </span>
                        <span class="shrink-0 text-sm text-slate-500">{{ $users->count() }} akun · buka daftar</span>
                    </span>
                </summary>
                <div class="overflow-x-auto p-5">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                        <th class="py-2 pr-4">ID</th>
                        <th class="py-2 pr-4">Nama</th>
                        <th class="py-2 pr-4">Email</th>
                        <th class="py-2 pr-4">Area</th>
                        <th class="py-2">Role &amp; Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-3 pr-4">{{ $u->id }}</td>
                            <td class="py-3 pr-4 font-semibold">{{ $u->name }}</td>
                            <td class="py-3 pr-4">{{ $u->email }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $u->assigned_area_slug ?? 'Semua' }}</td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('dashboard.users.role', $u) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="rounded-lg border border-slate-300 px-2 py-1 text-xs text-slate-900">
                                        @foreach(['super_admin', 'operator_cctv', 'contributor_mitra', 'wisatawan'] as $r)
                                            <option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                    <label class="inline-flex items-center gap-1 text-xs">
                                        <input type="checkbox" name="is_active" value="1" @checked($u->is_active)>
                                        <span>Aktif</span>
                                    </label>
                                    <button type="submit" class="px-2.5 py-1 rounded bg-sky-700 text-white text-xs font-semibold hover:bg-sky-800 hc-accent">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
                </div>
            </details>
        </section>
    @endif

</div>
@endsection
