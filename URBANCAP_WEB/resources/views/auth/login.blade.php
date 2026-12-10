@extends('layouts.app')

@section('title', 'Masuk — Jakarta Smart Tourism City')

@section('content')
<div class="max-w-md mx-auto px-4 py-12 space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-5 hc-surface">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Masuk Sistem</h1>
            <p class="text-sm text-slate-600 mt-1">Gunakan akun sesuai role RBAC untuk mengakses portal atau command center.</p>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-sm" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" name="remember" type="checkbox" class="rounded border-slate-300 text-sky-700">
                <label for="remember" class="text-sm text-slate-600">Ingat sesi saya</label>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-sky-700 text-white font-bold text-sm hover:bg-sky-800 hc-accent">
                Masuk
            </button>
        </form>
    </div>

    <div class="bg-slate-100 border border-slate-200 rounded-2xl p-5 text-xs space-y-2 hc-surface">
        <p class="font-bold text-slate-800 uppercase">Akun Demo RBAC (Password: <code>password</code>)</p>
        <ul class="space-y-1 text-slate-700">
            <li><strong>super_admin:</strong> admin@urbancap.jakarta.go.id</li>
            <li><strong>pemangku_kebijakan:</strong> pemangku.kebijakan@urbancap.jakarta.go.id</li>
            <li><strong>operator_cctv:</strong> operator.kotatua@urbancap.jakarta.go.id</li>
            <li><strong>contributor_mitra:</strong> mitra.kotatua@urbancap.jakarta.go.id</li>
            <li><strong>wisatawan:</strong> wisatawan@example.com</li>
        </ul>
    </div>
</div>
@endsection
