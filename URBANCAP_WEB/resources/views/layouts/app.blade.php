<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jakarta Smart Tourism City')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
    <style>
        html.font-sm { font-size: 14px; }
        html.font-lg { font-size: 18px; }
        html.high-contrast body {
            background-color: #000000 !important;
            color: #ffffff !important;
        }
        html.high-contrast header,
        html.high-contrast nav,
        html.high-contrast section,
        html.high-contrast article,
        html.high-contrast aside,
        html.high-contrast footer,
        html.high-contrast .hc-surface {
            background-color: #111111 !important;
            color: #ffffff !important;
            border-color: #facc15 !important;
        }
        html.high-contrast a,
        html.high-contrast button {
            outline-color: #facc15 !important;
        }
        html.high-contrast .hc-accent {
            background-color: #facc15 !important;
            color: #000000 !important;
        }
    </style>
</head>
@php
    $isExecutiveDashboard = request()->routeIs('executive.*');
    $isInternalDashboard = request()->routeIs('dashboard.*');
@endphp
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-sky-700 focus:text-white focus:px-4 focus:py-2 focus:rounded-lg">
        {{ __('portal.skip_to_content') }}
    </a>

    <!-- Global Inclusive & Language Bar -->
    <div class="bg-slate-900 text-slate-100 text-xs py-2 px-4 border-b border-slate-800" role="region" aria-label="Pengaturan Tampilan & Bahasa">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-sky-300">{{ __('portal.a11y_bar_title') }}</span>
                <span>{{ __('portal.a11y_bar_desc') }}</span>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-slate-400">{{ __('portal.text_size') }}</span>
                <button type="button" onclick="setFontSize('sm')" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-slate-700 focus:ring-2 focus:ring-sky-400" aria-label="Smaller text">A-</button>
                <button type="button" onclick="setFontSize('md')" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-slate-700 focus:ring-2 focus:ring-sky-400" aria-label="Normal text">A</button>
                <button type="button" onclick="setFontSize('lg')" class="px-2 py-0.5 rounded bg-slate-800 hover:bg-slate-700 focus:ring-2 focus:ring-sky-400" aria-label="Larger text">A+</button>
                <button type="button" id="hc-toggle" onclick="toggleHighContrast()" class="ml-1 px-2.5 py-0.5 rounded bg-amber-400 text-slate-950 font-semibold hover:bg-amber-300 focus:ring-2 focus:ring-white">
                    {{ __('portal.high_contrast') }}
                </button>
                <div class="ml-2 inline-flex items-center rounded-md bg-slate-800 p-0.5 border border-slate-700" role="group" aria-label="Language Switcher">
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}"
                       class="px-2 py-0.5 rounded text-xs font-bold {{ app()->getLocale() === 'id' ? 'bg-sky-600 text-white' : 'text-slate-300 hover:text-white' }}">
                        ID
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}"
                       class="px-2 py-0.5 rounded text-xs font-bold {{ app()->getLocale() === 'en' ? 'bg-sky-600 text-white' : 'text-slate-300 hover:text-white' }}">
                        EN
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="mx-auto flex min-h-16 max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-1 px-4 py-2 sm:px-6 lg:px-8 xl:flex-nowrap">
            <a href="{{ route('portal.index') }}" class="flex min-w-0 flex-1 items-center gap-2 font-bold leading-tight text-slate-900 sm:text-lg xl:flex-none">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-700 text-sm font-extrabold text-white hc-accent">JKT</span>
                <span>Jakarta Smart Tourism</span>
            </a>

            <nav class="order-3 flex min-w-0 basis-full items-center gap-5 overflow-x-auto whitespace-nowrap py-1.5 text-sm font-medium text-slate-700 xl:order-none xl:basis-auto xl:overflow-visible" aria-label="Navigasi utama">
                @if($isExecutiveDashboard)
                    <a href="#ringkasan" class="transition hover:text-sky-700">Ringkasan</a>
                    <a href="#pantauan-cctv" class="transition hover:text-sky-700">Pantauan CCTV</a>
                    <a href="#peta-pemantauan" class="transition hover:text-sky-700">Peta &amp; peringatan</a>
                    <a href="#indikator-sdgs" class="transition hover:text-sky-700">Indikator SDGs</a>
                    <a href="#konsultasi-kebijakan" class="transition hover:text-sky-700">Konsultasi</a>
                @elseif($isInternalDashboard)
                    @if(auth()->user()->canMonitorCctv())
                        <a href="#cctv-section" class="transition hover:text-sky-700">Pantauan CCTV</a>
                        <a href="#log-pemantauan" class="transition hover:text-sky-700">Log pemantauan</a>
                    @endif
                    @if(auth()->user()->canUpdatePartnerInfo())
                        <a href="#aksesibilitas-admin" class="transition hover:text-sky-700">Aksesibilitas</a>
                        <a href="#akomodasi-admin" class="transition hover:text-sky-700">Akomodasi</a>
                    @endif
                    @if(auth()->user()->canManageMasterData())
                        <a href="#pengguna-admin" class="transition hover:text-sky-700">Pengguna</a>
                    @endif
                @else
                    <a href="{{ route('portal.index') }}#cctv" class="hover:text-sky-700">{{ __('portal.nav_cctv') }}</a>
                    <a href="{{ route('portal.index') }}#destinasi" class="hover:text-sky-700">{{ __('portal.nav_destinations') }}</a>
                    <a href="{{ route('portal.index') }}#fasilitas-inklusif" class="hover:text-sky-700">{{ __('portal.nav_inclusive') }}</a>
                    <a href="{{ route('portal.index') }}#transportasi" class="hover:text-sky-700">{{ __('portal.nav_transport') }}</a>
                    <a href="{{ route('portal.index') }}#akomodasi" class="hover:text-sky-700">{{ __('portal.nav_accommodation') }}</a>
                @endif
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                @auth
                    @if(!auth()->user()->hasRole('wisatawan'))
                        <a href="{{ route(auth()->user()->hasRole('pemangku_kebijakan') ? 'executive.dashboard' : 'dashboard.index') }}"
                           class="px-3.5 py-2 rounded-lg bg-sky-700 text-white text-sm font-semibold hover:bg-sky-800 hc-accent">
                            {{ app()->getLocale() === 'en' ? 'Dashboard' : 'Dasbor' }}
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-lg border border-slate-300 text-sm font-medium hover:bg-slate-100">
                            {{ __('portal.logout_btn') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 hc-accent">
                        {{ __('portal.login_btn') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-medium" role="status">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 py-8 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-sm">
            <div>
                <p class="font-semibold text-white">Jakarta Smart Tourism City</p>
                <p class="text-slate-400">{{ __('portal.footer_desc') }}</p>
            </div>
            <a href="https://jakcctv.jakarta.go.id/publik" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:underline">
                JakCCTV: jakcctv.jakarta.go.id/publik &rarr;
            </a>
        </div>
    </footer>

    <script>
        function setFontSize(size) {
            const root = document.documentElement;
            root.classList.remove('font-sm', 'font-lg');
            if (size === 'sm') root.classList.add('font-sm');
            if (size === 'lg') root.classList.add('font-lg');
            localStorage.setItem('jkt_font_size', size);
        }
        function toggleHighContrast() {
            const root = document.documentElement;
            root.classList.toggle('high-contrast');
            localStorage.setItem('jkt_high_contrast', root.classList.contains('high-contrast') ? '1' : '0');
        }
        (function initA11y() {
            const savedFont = localStorage.getItem('jkt_font_size');
            if (savedFont) setFontSize(savedFont);
            if (localStorage.getItem('jkt_high_contrast') === '1') {
                document.documentElement.classList.add('high-contrast');
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
