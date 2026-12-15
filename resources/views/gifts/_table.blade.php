@php
    use App\Models\Gift;
@endphp

@if ($gifts->isEmpty())
    <div class="rounded-2xl border border-[#E6DFD6] bg-white px-6 py-14 text-center shadow-[0_10px_34px_-16px_rgba(38,33,30,0.06)]">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full border border-[#E6DFD6] bg-[#FAF8F5] text-[#9A7B56]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="8" width="18" height="4" rx="1"/>
                <path d="M12 8v13"/>
                <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
                <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
            </svg>
        </div>

        @if ($selectedCategory !== '' || $selectedStatus !== '')
            <h2 class="font-serif text-2xl font-semibold text-[#26211E]">Tidak ada barang pada filter ini</h2>
            <p class="mt-2 text-sm text-[#6E655E]">
                Coba ubah filter kategori atau status, atau tambahkan barang ke kategori ini.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#DDD4C8] bg-[#FAF8F5] px-4 py-2 text-sm font-medium text-[#26211E] transition hover:border-[#9A7B56] hover:bg-white"
                >
                    Tampilkan Semua Barang
                </a>
                @if ($selectedCategory !== '')
                    <button
                        type="button"
                        data-open-create
                        data-default-category="{{ $selectedCategory }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#26211E] px-4 py-2 text-sm font-medium text-[#FAF8F5] shadow-sm transition hover:bg-[#3A322E] cursor-pointer"
                    >
                        Tambah ke {{ $selectedCategory }}
                    </button>
                @endif
            </div>
        @else
            <h2 class="font-serif text-2xl font-semibold text-[#26211E]">Daftar seserahan masih kosong</h2>
            <p class="mt-2 text-sm text-[#6E655E]">
                Mulai catat daftar barang seserahan berdasarkan kategorinya agar persiapan lebih rapi.
            </p>
            <div class="mt-6">
                <button
                    type="button"
                    data-open-create
                    class="inline-flex items-center gap-2 rounded-xl bg-[#26211E] px-4 py-2.5 text-sm font-medium text-[#FAF8F5] shadow-sm transition hover:bg-[#3A322E] cursor-pointer"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="M12 5v14"/>
                    </svg>
                    <span>Tambah Barang Pertama</span>
                </button>
            </div>
        @endif
    </div>
@else
    {{-- Desktop & Tablet Grouped Table --}}
    <div class="hidden md:block rounded-2xl border border-[#E6DFD6] bg-white shadow-[0_10px_34px_-16px_rgba(38,33,30,0.07)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-[#E6DFD6] bg-[#FAF8F5] text-[11px] font-semibold uppercase tracking-wider text-[#6E655E]">
                        <th class="w-12 px-4 py-3.5 text-center">No</th>
                        <th class="w-20 px-3 py-3.5 text-center">Checklist</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Detail</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Brand</th>
                        <th class="px-4 py-3.5 text-right">Budget</th>
                        <th class="px-4 py-3.5 text-right">Realisasi</th>
                        <th class="px-4 py-3.5">Keterangan/Link</th>
                        <th class="w-28 px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>

                @foreach ($groupedGifts as $group)
                    <tbody class="divide-y divide-[#EFEAE3]">
                        {{-- Category Group Header Row --}}
                        <tr class="border-t border-[#E6DFD6] bg-[#F5F0E8]/85">
                            <td colspan="6" class="px-4 py-2.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-serif text-base font-semibold text-[#26211E]">
                                        {{ $group['category'] }}
                                    </span>
                                    <span class="rounded-full border border-[#DDD4C8] bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#6E655E]">
                                        {{ $group['count'] }} barang · {{ $group['checked_count'] }} dibeli
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-2.5 text-right text-xs font-semibold tabular-nums whitespace-nowrap text-[#5A514B]">
                                {{ Gift::formatRupiah($group['budget_subtotal']) }}
                            </td>
                            <td class="px-4 py-2.5 text-right text-xs font-semibold tabular-nums whitespace-nowrap text-[#385347]">
                                {{ Gift::formatRupiah($group['realisasi_subtotal']) }}
                            </td>
                            <td colspan="2" class="px-4 py-2.5 text-right">
                                <button
                                    type="button"
                                    data-open-create
                                    data-default-category="{{ $group['category'] }}"
                                    class="inline-flex items-center gap-1 rounded-lg border border-[#DDD4C8] bg-white px-2.5 py-1 text-[11px] font-medium text-[#26211E] transition hover:border-[#9A7B56] cursor-pointer"
                                >
                                    <span>+ Tambah</span>
                                </button>
                            </td>
                        </tr>

                        @foreach ($group['items'] as $gift)
                            <tr class="transition hover:bg-[#FAF8F5]/75 {{ $gift->is_checked ? 'bg-[#4A6B5D]/[0.03]' : '' }}">
                                <td class="px-4 py-3.5 text-center tabular-nums text-xs font-medium text-[#8B8179]">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3 py-3.5 text-center">
                                    <form method="POST" action="{{ route('gifts.toggle', $gift) }}" class="inline-flex items-center justify-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="_filter_category" value="{{ $selectedCategory }}">
                                        <input type="hidden" name="_filter_status" value="{{ $selectedStatus }}">
                                        <button
                                            type="submit"
                                            aria-label="{{ $gift->is_checked ? 'Batalkan checklist '.$gift->detail : 'Tandai '.$gift->detail.' sudah dibeli' }}"
                                            title="{{ $gift->is_checked ? 'Sudah dibeli (klik untuk ubah)' : 'Tandai sudah dibeli' }}"
                                            class="flex h-5 w-5 items-center justify-center rounded-md border transition cursor-pointer {{ $gift->is_checked ? 'border-[#4A6B5D] bg-[#4A6B5D] text-white' : 'border-[#CFC4B6] bg-white text-transparent hover:border-[#9A7B56]' }}"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </button>
                                    </form>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border border-[#E6DFD6] bg-[#FAF8F5] px-2.5 py-0.5 text-xs font-medium text-[#5A514B]">
                                        {{ $gift->category }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 font-medium text-[#26211E] min-w-[180px]">
                                    <span class="{{ $gift->is_checked ? 'line-through decoration-[#8B8179]/60 text-[#6E655E]' : '' }}">
                                        {{ $gift->detail }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $gift->statusBadgeClasses() }}">
                                        {{ $gift->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 text-[#5A514B]">
                                    {{ $gift->brand ?: '—' }}
                                </td>

                                <td class="px-4 py-3.5 text-right tabular-nums whitespace-nowrap text-[#26211E]">
                                    {{ Gift::formatRupiah($gift->budget) }}
                                </td>

                                <td class="px-4 py-3.5 text-right tabular-nums whitespace-nowrap {{ $gift->realisasi !== null ? 'font-medium text-[#26211E]' : 'text-[#A39A92]' }}">
                                    {{ Gift::formatRupiah($gift->realisasi) }}
                                </td>

                                <td class="px-4 py-3.5 text-xs leading-relaxed text-[#6E655E] max-w-[240px]">
                                    {!! $gift->formattedNotesHtml() !!}
                                </td>

                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            data-open-edit
                                            data-id="{{ $gift->id }}"
                                            data-category="{{ $gift->category }}"
                                            data-detail="{{ $gift->detail }}"
                                            data-status="{{ $gift->status }}"
                                            data-brand="{{ $gift->brand ?? '' }}"
                                            data-budget="{{ $gift->budget }}"
                                            data-realisasi="{{ $gift->realisasi ?? '' }}"
                                            data-notes="{{ $gift->notes_link ?? '' }}"
                                            data-checked="{{ $gift->is_checked ? '1' : '0' }}"
                                            title="Edit barang"
                                            class="rounded-lg border border-[#E6DFD6] bg-[#FAF8F5] px-2.5 py-1.5 text-xs font-medium text-[#26211E] transition hover:border-[#9A7B56] hover:bg-white cursor-pointer"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            data-open-delete
                                            data-id="{{ $gift->id }}"
                                            data-detail="{{ $gift->detail }}"
                                            title="Hapus barang"
                                            class="rounded-lg border border-[#E6DFD6] bg-white px-2.5 py-1.5 text-xs font-medium text-[#9B3B3B] transition hover:border-[#B54B4B]/40 hover:bg-[#B54B4B]/8 cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @endforeach

                <tfoot>
                    <tr class="border-t-2 border-[#E6DFD6] bg-[#FAF8F5] text-sm font-semibold text-[#26211E]">
                        <td colspan="6" class="px-4 py-3.5 text-right text-xs uppercase tracking-wider text-[#6E655E]">
                            Total Keseluruhan {{ ($selectedCategory !== '' || $selectedStatus !== '') ? '(Sesuai Filter)' : '' }}
                        </td>
                        <td class="px-4 py-3.5 text-right tabular-nums whitespace-nowrap">
                            {{ Gift::formatRupiah($summary['filtered_budget']) }}
                        </td>
                        <td class="px-4 py-3.5 text-right tabular-nums whitespace-nowrap text-[#385347]">
                            {{ Gift::formatRupiah($summary['filtered_realisasi']) }}
                        </td>
                        <td colspan="2" class="px-4 py-3.5"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Mobile Grouped Cards --}}
    <div class="md:hidden space-y-6">
        @foreach ($groupedGifts as $group)
            <section class="space-y-3">
                <div class="flex items-center justify-between gap-2 rounded-xl border border-[#E6DFD6] bg-[#F5F0E8] px-3.5 py-2.5">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-[#26211E]">{{ $group['category'] }}</h2>
                        <p class="text-[11px] text-[#6E655E]">
                            {{ $group['count'] }} barang · {{ $group['checked_count'] }} dibeli · Budget {{ Gift::formatRupiah($group['budget_subtotal']) }}
                        </p>
                    </div>
                    <button
                        type="button"
                        data-open-create
                        data-default-category="{{ $group['category'] }}"
                        class="shrink-0 rounded-lg border border-[#DDD4C8] bg-white px-2.5 py-1 text-xs font-medium text-[#26211E]"
                    >
                        + Tambah
                    </button>
                </div>

                @foreach ($group['items'] as $gift)
                    <article class="rounded-2xl border border-[#E6DFD6] bg-white p-4 shadow-[0_6px_22px_-12px_rgba(38,33,30,0.08)] {{ $gift->is_checked ? 'border-[#4A6B5D]/35 bg-[#4A6B5D]/[0.02]' : '' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <form method="POST" action="{{ route('gifts.toggle', $gift) }}" class="inline-flex">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="_filter_category" value="{{ $selectedCategory }}">
                                    <input type="hidden" name="_filter_status" value="{{ $selectedStatus }}">
                                    <button
                                        type="submit"
                                        aria-label="{{ $gift->is_checked ? 'Batalkan checklist '.$gift->detail : 'Tandai '.$gift->detail.' sudah dibeli' }}"
                                        class="flex h-5 w-5 items-center justify-center rounded-md border transition cursor-pointer {{ $gift->is_checked ? 'border-[#4A6B5D] bg-[#4A6B5D] text-white' : 'border-[#CFC4B6] bg-white text-transparent' }}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                    </button>
                                </form>
                                <span class="text-xs font-medium tabular-nums text-[#8B8179]">#{{ $loop->iteration }}</span>
                                <span class="inline-flex items-center rounded-full border border-[#E6DFD6] bg-[#FAF8F5] px-2.5 py-0.5 text-[11px] font-medium text-[#5A514B]">
                                    {{ $gift->category }}
                                </span>
                            </div>

                            <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $gift->statusBadgeClasses() }}">
                                {{ $gift->status }}
                            </span>
                        </div>

                        <div class="mt-3">
                            <h3 class="text-base font-medium text-[#26211E] {{ $gift->is_checked ? 'line-through decoration-[#8B8179]/60 text-[#6E655E]' : '' }}">
                                {{ $gift->detail }}
                            </h3>
                            <p class="mt-0.5 text-xs text-[#6E655E]">
                                Brand: <span class="text-[#26211E]">{{ $gift->brand ?: '—' }}</span>
                            </p>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2.5 rounded-xl border border-[#EFEAE3] bg-[#FAF8F5]/70 p-3">
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-[#8B8179]">Budget</p>
                                <p class="mt-0.5 text-sm font-medium tabular-nums text-[#26211E]">{{ Gift::formatRupiah($gift->budget) }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-[#8B8179]">Realisasi</p>
                                <p class="mt-0.5 text-sm font-medium tabular-nums {{ $gift->realisasi !== null ? 'text-[#385347]' : 'text-[#A39A92]' }}">
                                    {{ Gift::formatRupiah($gift->realisasi) }}
                                </p>
                            </div>
                        </div>

                        @if (filled($gift->notes_link))
                            <div class="mt-3 text-xs leading-relaxed text-[#6E655E]">
                                <span class="font-medium text-[#5A514B]">Keterangan/Link:</span>
                                <div class="mt-0.5">{!! $gift->formattedNotesHtml() !!}</div>
                            </div>
                        @endif

                        <div class="mt-4 flex items-center justify-end gap-2 border-t border-[#EFEAE3] pt-3">
                            <button
                                type="button"
                                data-open-edit
                                data-id="{{ $gift->id }}"
                                data-category="{{ $gift->category }}"
                                data-detail="{{ $gift->detail }}"
                                data-status="{{ $gift->status }}"
                                data-brand="{{ $gift->brand ?? '' }}"
                                data-budget="{{ $gift->budget }}"
                                data-realisasi="{{ $gift->realisasi ?? '' }}"
                                data-notes="{{ $gift->notes_link ?? '' }}"
                                data-checked="{{ $gift->is_checked ? '1' : '0' }}"
                                class="rounded-lg border border-[#E6DFD6] bg-[#FAF8F5] px-3 py-1.5 text-xs font-medium text-[#26211E]"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                data-open-delete
                                data-id="{{ $gift->id }}"
                                data-detail="{{ $gift->detail }}"
                                class="rounded-lg border border-[#E6DFD6] bg-white px-3 py-1.5 text-xs font-medium text-[#9B3B3B]"
                            >
                                Hapus
                            </button>
                        </div>
                    </article>
                @endforeach
            </section>
        @endforeach

        <div class="rounded-2xl border border-[#E6DFD6] bg-[#FAF8F5] p-4 flex items-center justify-between text-xs">
            <div>
                <p class="text-[#8B8179] uppercase tracking-wider">Total Budget</p>
                <p class="mt-0.5 text-sm font-semibold tabular-nums text-[#26211E]">{{ Gift::formatRupiah($summary['filtered_budget']) }}</p>
            </div>
            <div class="text-right">
                <p class="text-[#8B8179] uppercase tracking-wider">Total Realisasi</p>
                <p class="mt-0.5 text-sm font-semibold tabular-nums text-[#385347]">{{ Gift::formatRupiah($summary['filtered_realisasi']) }}</p>
            </div>
        </div>
    </div>
@endif
