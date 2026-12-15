@extends('layouts.app')

@section('title', 'Daftar Seserahan')

@section('content')
@php
    use App\Models\Gift;
@endphp

<header class="sticky top-0 z-30 border-b border-[#E6DFD6] bg-white/90 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <span class="flex h-9 w-9 items-center justify-center rounded-full border border-[#E6DFD6] bg-[#FAF8F5] text-[#9A7B56] transition group-hover:border-[#9A7B56]/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="8" width="18" height="4" rx="1"/>
                    <path d="M12 8v13"/>
                    <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
                    <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
                </svg>
            </span>
            <div>
                <span class="block font-serif text-xl font-semibold leading-none tracking-tight text-[#26211E]">
                    {{ config('app.name', 'Our Wedding Gifts') }}
                </span>
                <span class="mt-0.5 block text-[11px] font-medium tracking-wider text-[#9A7B56]">
                    Badar &amp; Riri
                </span>
            </div>
        </a>

        <div class="flex items-center gap-3 sm:gap-4">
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

<main class="flex-1 mx-auto w-full max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8 space-y-6">
    {{-- Page Title & CTA --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-widest text-[#9A7B56]">Seserahan Pernikahan · Badar &amp; Riri</p>
            <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-semibold tracking-tight text-[#26211E]">
                Daftar Barang Seserahan
            </h1>
            <p class="mt-1.5 text-sm text-[#6E655E]">
                Catat, kelompokkan per kategori, dan pantau realisasi biaya seserahan bersama.
            </p>
        </div>

        <button
            type="button"
            data-open-create
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#26211E] px-4 py-2.5 text-sm font-medium text-[#FAF8F5] shadow-sm transition hover:bg-[#3A322E] active:scale-[0.99] cursor-pointer shrink-0"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/>
                <path d="M12 5v14"/>
            </svg>
            <span>Tambah Barang</span>
        </button>
    </div>

    {{-- Status Alert --}}
    @if (session('status'))
        <div class="rounded-xl border border-[#4A6B5D]/25 bg-[#4A6B5D]/8 px-4 py-3 text-sm text-[#355044]" role="status">
            {{ session('status') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <section aria-label="Ringkasan seserahan" class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-[#E6DFD6] bg-white p-4 sm:p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#8B8179]">Total Barang</p>
            <p class="mt-1.5 text-xl sm:text-2xl font-semibold tabular-nums text-[#26211E]">
                {{ $summary['total_items'] }}
                <span class="text-xs font-normal text-[#6E655E]">item</span>
            </p>
        </div>

        <div class="rounded-2xl border border-[#E6DFD6] bg-white p-4 sm:p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#8B8179]">Sudah Dibeli</p>
            <p class="mt-1.5 text-xl sm:text-2xl font-semibold tabular-nums text-[#385347]">
                {{ $summary['checked_items'] }}
                <span class="text-xs font-normal text-[#6E655E]">/ {{ $summary['total_items'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl border border-[#E6DFD6] bg-white p-4 sm:p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#8B8179]">Total Budget</p>
            <p class="mt-1.5 text-lg sm:text-2xl font-semibold tabular-nums text-[#26211E]">
                {{ Gift::formatRupiah($summary['total_budget']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-[#E6DFD6] bg-white p-4 sm:p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#8B8179]">Total Realisasi</p>
            <p class="mt-1.5 text-lg sm:text-2xl font-semibold tabular-nums text-[#9A7B56]">
                {{ Gift::formatRupiah($summary['total_realisasi']) }}
            </p>
        </div>
    </section>

    {{-- Category & Status Filter Bar --}}
    <section aria-label="Filter daftar barang" class="flex flex-col gap-3 rounded-2xl border border-[#E6DFD6] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <div class="flex items-center gap-2 flex-1 sm:flex-initial">
                <label for="filter-category" class="text-xs font-medium text-[#6E655E] whitespace-nowrap">Kategori:</label>
                <select
                    id="filter-category"
                    name="category"
                    onchange="this.form.submit()"
                    class="w-full sm:w-56 rounded-xl border border-[#DDD4C8] bg-[#FAF8F5] px-3 py-1.5 text-xs font-medium text-[#26211E] focus:border-[#9A7B56] focus:outline-none"
                >
                    <option value="">Semua Kategori ({{ $summary['total_items'] }})</option>
                    @foreach ($categories as $categoryOption)
                        @php $count = $categoryCounts->get($categoryOption, 0); @endphp
                        <option value="{{ $categoryOption }}" {{ $selectedCategory === $categoryOption ? 'selected' : '' }}>
                            {{ $categoryOption }}{{ $count > 0 ? " ({$count})" : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 flex-1 sm:flex-initial">
                <label for="filter-status" class="text-xs font-medium text-[#6E655E] whitespace-nowrap">Status:</label>
                <select
                    id="filter-status"
                    name="status"
                    onchange="this.form.submit()"
                    class="w-full sm:w-44 rounded-xl border border-[#DDD4C8] bg-[#FAF8F5] px-3 py-1.5 text-xs font-medium text-[#26211E] focus:border-[#9A7B56] focus:outline-none"
                >
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption }}" {{ $selectedStatus === $statusOption ? 'selected' : '' }}>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($selectedCategory !== '' || $selectedStatus !== '')
                <a
                    href="{{ route('dashboard') }}"
                    class="text-xs font-medium text-[#9A7B56] underline underline-offset-2 hover:text-[#26211E]"
                >
                    Reset Filter
                </a>
            @endif
        </form>

        <p class="text-xs text-[#8B8179]">
            Dikelompokkan dalam <span class="font-medium text-[#26211E]">{{ $groupedGifts->count() }}</span> kategori aktif
        </p>
    </section>

    {{-- Gift Items Table & Mobile Cards --}}
    @include('gifts._table')
</main>

<footer class="border-t border-[#EFEAE3] py-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center text-xs text-[#8B8179]">
        &copy; {{ date('Y') }} {{ config('app.name', 'Our Wedding Gifts') }} · Badar &amp; Riri
    </div>
</footer>

@include('gifts._modals')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const giftModal = document.getElementById('gift-modal');
        const deleteModal = document.getElementById('delete-modal');
        const giftForm = document.getElementById('gift-form');
        const giftModalTitle = document.getElementById('gift-modal-title');
        const giftSubmitBtn = document.getElementById('gift-submit-btn');
        const giftFormMethod = document.getElementById('gift-form-method');
        const giftFormMode = document.getElementById('gift-form-mode');
        const giftEditId = document.getElementById('gift-edit-id');

        const categoryInput = document.getElementById('gift-category');
        const detailInput = document.getElementById('gift-detail');
        const statusSelect = document.getElementById('gift-status');
        const brandInput = document.getElementById('gift-brand');
        const budgetInput = document.getElementById('gift-budget');
        const realisasiInput = document.getElementById('gift-realisasi');
        const notesInput = document.getElementById('gift-notes');
        const checkedInput = document.getElementById('gift-checked');

        const deleteForm = document.getElementById('delete-form');
        const deleteItemName = document.getElementById('delete-item-name');

        const storeUrl = @json(route('gifts.store'));
        const updateUrlTemplate = @json(route('gifts.update', ['gift' => '__ID__']));
        const deleteUrlTemplate = @json(route('gifts.destroy', ['gift' => '__ID__']));

        function openModal(modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function openCreateModal(defaultCategory = '') {
            giftModalTitle.textContent = 'Tambah Barang Seserahan';
            giftSubmitBtn.textContent = 'Simpan Barang';
            giftForm.action = storeUrl;
            giftFormMethod.value = 'POST';
            giftFormMode.value = 'create';
            giftEditId.value = '';

            categoryInput.value = defaultCategory || '';
            detailInput.value = '';
            statusSelect.value = @json(Gift::STATUS_NOT_BOUGHT);
            brandInput.value = '';
            budgetInput.value = '';
            realisasiInput.value = '';
            notesInput.value = '';
            checkedInput.checked = false;

            openModal(giftModal);
            if (categoryInput.value) {
                detailInput.focus();
            } else {
                categoryInput.focus();
            }
        }

        function openEditModal(button) {
            const id = button.dataset.id;
            giftModalTitle.textContent = 'Edit Barang Seserahan';
            giftSubmitBtn.textContent = 'Simpan Perubahan';
            giftForm.action = updateUrlTemplate.replace('__ID__', id);
            giftFormMethod.value = 'PUT';
            giftFormMode.value = 'edit';
            giftEditId.value = id;

            categoryInput.value = button.dataset.category || '';
            detailInput.value = button.dataset.detail || '';
            statusSelect.value = button.dataset.status || @json(Gift::STATUS_NOT_BOUGHT);
            brandInput.value = button.dataset.brand || '';
            budgetInput.value = button.dataset.budget ?? '0';
            realisasiInput.value = button.dataset.realisasi ?? '';
            notesInput.value = button.dataset.notes || '';
            checkedInput.checked = button.dataset.checked === '1';

            openModal(giftModal);
            detailInput.focus();
        }

        document.querySelectorAll('[data-open-create]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openCreateModal(btn.dataset.defaultCategory || '');
            });
        });

        document.querySelectorAll('[data-open-edit]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openEditModal(btn);
            });
        });

        document.querySelectorAll('[data-open-delete]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.dataset.id;
                deleteForm.action = deleteUrlTemplate.replace('__ID__', id);
                deleteItemName.textContent = btn.dataset.detail || 'barang ini';
                openModal(deleteModal);
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = document.getElementById(btn.dataset.closeModal);
                if (target) closeModal(target);
            });
        });

        [giftModal, deleteModal].forEach(function (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal(modal);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModal(giftModal);
                closeModal(deleteModal);
            }
        });

        statusSelect.addEventListener('change', function () {
            checkedInput.checked = statusSelect.value === @json(Gift::STATUS_BOUGHT);
        });

        checkedInput.addEventListener('change', function () {
            if (checkedInput.checked) {
                statusSelect.value = @json(Gift::STATUS_BOUGHT);
            } else if (statusSelect.value === @json(Gift::STATUS_BOUGHT)) {
                statusSelect.value = @json(Gift::STATUS_NOT_BOUGHT);
            }
        });

        @if ($errors->any())
            if (giftFormMode.value === 'edit') {
                giftModalTitle.textContent = 'Edit Barang Seserahan';
                giftSubmitBtn.textContent = 'Simpan Perubahan';
            }
            openModal(giftModal);
        @endif
    });
</script>
@endpush
