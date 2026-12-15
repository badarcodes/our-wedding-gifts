@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<main class="flex-1 flex items-center justify-center px-4 py-12 sm:px-6">
    <div class="w-full max-w-[420px]">
        <div class="rounded-2xl border border-[#E6DFD6] bg-white/95 p-8 sm:p-10 shadow-[0_12px_40px_-16px_rgba(38,33,30,0.08)]">
            <div class="text-center mb-8">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full border border-[#E6DFD6] bg-[#FAF8F5] text-[#9A7B56]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="8" width="18" height="4" rx="1"/>
                        <path d="M12 8v13"/>
                        <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
                        <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
                    </svg>
                </div>

                <h1 class="font-serif text-3xl font-semibold tracking-tight text-[#26211E]">
                    {{ config('app.name', 'Our Wedding Gifts') }}
                </h1>
                <p class="mt-1 font-serif text-lg font-medium tracking-wide text-[#9A7B56]">
                    Badar &amp; Riri
                </p>
                <p class="mt-2 text-sm text-[#6E655E]">
                    Silakan masuk untuk mengakses catatan seserahan
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-xl border border-[#4A6B5D]/25 bg-[#4A6B5D]/8 px-4 py-3 text-sm text-[#385347]" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-[#B54B4B]/25 bg-[#B54B4B]/8 px-4 py-3 text-sm text-[#8F3535]" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label for="username" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-2">
                        Username
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan username"
                        class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-4 py-2.5 text-sm text-[#26211E] placeholder-[#A39A92] transition focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-4 py-2.5 pr-11 text-sm text-[#26211E] placeholder-[#A39A92] transition focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#8B8179] hover:text-[#26211E] transition cursor-pointer"
                        >
                            <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                <line x1="2" x2="22" y1="2" y2="22"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2.5 text-sm text-[#6E655E] cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-[#CFC4B6] text-[#9A7B56] accent-[#9A7B56] focus:ring-[#9A7B56]/30"
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#26211E] px-4 py-2.5 text-sm font-medium text-[#FAF8F5] shadow-sm transition hover:bg-[#3A322E] active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/40 cursor-pointer"
                >
                    Masuk
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-[#8B8179]">
            &copy; {{ date('Y') }} {{ config('app.name', 'Our Wedding Gifts') }} · Badar &amp; Riri
        </p>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleButton = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        if (!toggleButton || !passwordInput) {
            return;
        }

        toggleButton.addEventListener('click', function () {
            const isHidden = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });
    });
</script>
@endpush
