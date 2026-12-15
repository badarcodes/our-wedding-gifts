@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<header class="border-b border-[#E6DFD6] bg-white/85 backdrop-blur-sm">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <span class="flex h-9 w-9 items-center justify-center rounded-full border border-[#E6DFD6] bg-[#FAF8F5] text-[#9A7B56] transition group-hover:border-[#9A7B56]/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="8" width="18" height="4" rx="1"/>
                    <path d="M12 8v13"/>
                    <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
                    <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
                </svg>
            </span>
            <span class="font-serif text-xl font-semibold tracking-tight text-[#26211E]">
                {{ config('app.name', 'Our Wedding Gifts') }}
            </span>
        </a>

        <div class="flex items-center gap-4">
            <div class="hidden sm:block text-right">
                <p class="text-sm font-medium text-[#26211E]">{{ auth()->user()->name }}</p>
                <p class="text-xs text-[#6E655E]">{{ '@' . auth()->user()->username }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#DDD4C8] bg-[#FAF8F5] px-3.5 py-2 text-xs font-medium text-[#26211E] transition hover:border-[#9A7B56] hover:bg-white cursor-pointer"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#6E655E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="flex-1 mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
    <section class="rounded-2xl border border-[#E6DFD6] bg-white p-8 sm:p-10 shadow-[0_10px_34px_-16px_rgba(38,33,30,0.07)]">
        <div class="inline-flex items-center gap-2 rounded-full border border-[#4A6B5D]/20 bg-[#4A6B5D]/8 px-3 py-1 text-xs font-medium text-[#385347]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#4A6B5D]"></span>
            <span>Terautentikasi</span>
        </div>

        <h1 class="mt-4 font-serif text-3xl sm:text-4xl font-semibold tracking-tight text-[#26211E]">
            Selamat datang, {{ auth()->user()->name }}
        </h1>

        <p class="mt-3 max-w-2xl text-sm sm:text-base leading-relaxed text-[#6E655E]">
            Anda telah masuk ke <span class="font-medium text-[#26211E]">{{ config('app.name', 'Our Wedding Gifts') }}</span>.
            Fondasi aplikasi pencatatan daftar barang seserahan telah siap digunakan dan kedua akun pasangan memiliki hak akses yang setara.
        </p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 border-t border-[#EFEAE3] pt-8">
            <div class="rounded-xl border border-[#EFEAE3] bg-[#FAF8F5]/70 p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8B8179]">Akun Aktif</p>
                <p class="mt-1.5 text-base font-medium text-[#26211E]">{{ auth()->user()->name }}</p>
                <p class="mt-0.5 text-sm text-[#6E655E]">Username: {{ auth()->user()->username }}</p>
            </div>

            <div class="rounded-xl border border-[#EFEAE3] bg-[#FAF8F5]/70 p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8B8179]">Status Akses</p>
                <p class="mt-1.5 text-base font-medium text-[#26211E]">Akses Penuh (Setara)</p>
                <p class="mt-0.5 text-sm text-[#6E655E]">Siap untuk pengembangan modul daftar seserahan pada tahap selanjutnya.</p>
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-[#EFEAE3] py-6">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 text-center text-xs text-[#8B8179]">
        &copy; {{ date('Y') }} {{ config('app.name', 'Our Wedding Gifts') }}
    </div>
</footer>
@endsection
