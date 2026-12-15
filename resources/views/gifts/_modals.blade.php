{{-- Add / Edit Modal --}}
<div
    id="gift-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-[#26211E]/45 px-4 py-6 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="gift-modal-title"
>
    <div class="relative w-full max-w-lg rounded-2xl border border-[#E6DFD6] bg-white p-6 sm:p-7 shadow-2xl max-h-[92vh] overflow-y-auto">
        <div class="flex items-start justify-between gap-4 border-b border-[#EFEAE3] pb-4">
            <div>
                <h2 id="gift-modal-title" class="font-serif text-2xl font-semibold text-[#26211E]">
                    Tambah Barang Seserahan
                </h2>
                <p class="mt-1 text-xs text-[#6E655E]">
                    Lengkapi rincian barang seserahan di bawah ini.
                </p>
            </div>
            <button
                type="button"
                data-close-modal="gift-modal"
                aria-label="Tutup modal"
                class="rounded-lg p-1.5 text-[#8B8179] transition hover:bg-[#FAF8F5] hover:text-[#26211E] cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-[#B54B4B]/25 bg-[#B54B4B]/8 px-4 py-3 text-xs text-[#8F3535]" role="alert">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            id="gift-form"
            method="POST"
            action="{{ old('_form_mode') === 'edit' && ctype_digit((string) old('_edit_id')) ? route('gifts.update', old('_edit_id')) : route('gifts.store') }}"
            class="mt-5 space-y-4"
        >
            @csrf
            <input type="hidden" id="gift-form-method" name="_method" value="{{ old('_form_mode') === 'edit' ? 'PUT' : 'POST' }}">
            <input type="hidden" id="gift-form-mode" name="_form_mode" value="{{ old('_form_mode', 'create') }}">
            <input type="hidden" id="gift-edit-id" name="_edit_id" value="{{ old('_edit_id', '') }}">
            <input type="hidden" name="_filter_category" value="{{ $selectedCategory }}">
            <input type="hidden" name="_filter_status" value="{{ $selectedStatus }}">

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="gift-category" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                        Kategori <span class="text-[#B54B4B]">*</span>
                    </label>
                    <input
                        id="gift-category"
                        name="category"
                        type="text"
                        list="category-suggestions"
                        value="{{ old('category') }}"
                        required
                        placeholder="Misal: Sepatu & Tas"
                        class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm text-[#26211E] placeholder-[#A39A92] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                    >
                    <datalist id="category-suggestions">
                        @foreach ($suggestedCategories as $categoryOption)
                            <option value="{{ $categoryOption }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="gift-status" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                        Status <span class="text-[#B54B4B]">*</span>
                    </label>
                    <select
                        id="gift-status"
                        name="status"
                        required
                        class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm text-[#26211E] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                    >
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" {{ old('status', \App\Models\Gift::STATUS_NOT_BOUGHT) === $statusOption ? 'selected' : '' }}>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="gift-detail" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                    Detail Barang <span class="text-[#B54B4B]">*</span>
                </label>
                <input
                    id="gift-detail"
                    name="detail"
                    type="text"
                    value="{{ old('detail') }}"
                    required
                    placeholder="Misal: Tas kulit warna ivory / Mukena sutra"
                    class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm text-[#26211E] placeholder-[#A39A92] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                >
            </div>

            <div>
                <label for="gift-brand" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                    Brand
                </label>
                <input
                    id="gift-brand"
                    name="brand"
                    type="text"
                    value="{{ old('brand') }}"
                    placeholder="Misal: Charles & Keith, Wardah, Sejauh Mata Memandang"
                    class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm text-[#26211E] placeholder-[#A39A92] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                >
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="gift-budget" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                        Budget (Rp) <span class="text-[#B54B4B]">*</span>
                    </label>
                    <input
                        id="gift-budget"
                        name="budget"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('budget', 0) }}"
                        required
                        placeholder="0"
                        class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm tabular-nums text-[#26211E] placeholder-[#A39A92] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                    >
                </div>

                <div>
                    <label for="gift-realisasi" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                        Realisasi (Rp)
                    </label>
                    <input
                        id="gift-realisasi"
                        name="realisasi"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('realisasi') }}"
                        placeholder="Kosongkan jika belum dibeli"
                        class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm tabular-nums text-[#26211E] placeholder-[#A39A92] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                    >
                </div>
            </div>

            <div>
                <label for="gift-notes" class="block text-xs font-medium uppercase tracking-wider text-[#6E655E] mb-1.5">
                    Keterangan / Link
                </label>
                <textarea
                    id="gift-notes"
                    name="notes_link"
                    rows="2"
                    placeholder="Catatan ukuran, warna, toko, atau tempel tautan produk (https://...)"
                    class="w-full rounded-xl border border-[#DDD4C8] bg-[#FAF8F5]/60 px-3.5 py-2.5 text-sm text-[#26211E] placeholder-[#A39A92] focus:border-[#9A7B56] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#9A7B56]/15"
                >{{ old('notes_link') }}</textarea>
            </div>

            <div class="rounded-xl border border-[#EFEAE3] bg-[#FAF8F5]/70 px-3.5 py-2.5">
                <label class="inline-flex items-center gap-2.5 text-sm text-[#26211E] cursor-pointer select-none">
                    <input
                        id="gift-checked"
                        type="checkbox"
                        name="is_checked"
                        value="1"
                        {{ old('is_checked') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-[#CFC4B6] accent-[#4A6B5D]"
                    >
                    <span>Checklist — Tandai barang ini sudah dibeli</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-[#EFEAE3] pt-4">
                <button
                    type="button"
                    data-close-modal="gift-modal"
                    class="rounded-xl border border-[#DDD4C8] bg-[#FAF8F5] px-4 py-2 text-sm font-medium text-[#26211E] transition hover:bg-white cursor-pointer"
                >
                    Batal
                </button>
                <button
                    id="gift-submit-btn"
                    type="submit"
                    class="rounded-xl bg-[#26211E] px-5 py-2 text-sm font-medium text-[#FAF8F5] shadow-sm transition hover:bg-[#3A322E] cursor-pointer"
                >
                    Simpan Barang
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div
    id="delete-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-[#26211E]/45 px-4 py-6 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-modal-title"
>
    <div class="w-full max-w-md rounded-2xl border border-[#E6DFD6] bg-white p-6 shadow-2xl">
        <h2 id="delete-modal-title" class="font-serif text-2xl font-semibold text-[#26211E]">
            Hapus Barang Seserahan?
        </h2>
        <p class="mt-2 text-sm leading-relaxed text-[#6E655E]">
            Anda yakin ingin menghapus <span id="delete-item-name" class="font-medium text-[#26211E]">barang ini</span> dari daftar? Data yang dihapus tidak dapat dikembalikan.
        </p>

        <form id="delete-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <input type="hidden" name="_filter_category" value="{{ $selectedCategory }}">
            <input type="hidden" name="_filter_status" value="{{ $selectedStatus }}">

            <button
                type="button"
                data-close-modal="delete-modal"
                class="rounded-xl border border-[#DDD4C8] bg-[#FAF8F5] px-4 py-2 text-sm font-medium text-[#26211E] transition hover:bg-white cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                class="rounded-xl bg-[#9B3B3B] px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-[#822F2F] cursor-pointer"
            >
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
