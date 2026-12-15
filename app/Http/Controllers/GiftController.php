<?php

namespace App\Http\Controllers;

use App\Http\Requests\GiftRequest;
use App\Models\Gift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GiftController extends Controller
{
    /**
     * Display the main seserahan list page.
     */
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));
        $selectedStatus = trim((string) $request->query('status', ''));

        $giftsQuery = Gift::query()
            ->orderBy('category')
            ->orderBy('id');

        if ($selectedCategory !== '') {
            $giftsQuery->where('category', $selectedCategory);
        }

        if ($selectedStatus !== '' && in_array($selectedStatus, Gift::STATUSES, true)) {
            $giftsQuery->where('status', $selectedStatus);
        } else {
            $selectedStatus = '';
        }

        $gifts = $giftsQuery->get();

        $allGifts = Gift::query()->select(['category', 'is_checked', 'budget', 'realisasi'])->get();

        $categoryCounts = $allGifts
            ->groupBy('category')
            ->map(fn ($items) => $items->count())
            ->sortKeys();

        $suggestedCategories = collect(Gift::SUGGESTED_CATEGORIES)
            ->merge($categoryCounts->keys())
            ->unique()
            ->values();

        return view('dashboard', [
            'gifts' => $gifts,
            'selectedCategory' => $selectedCategory,
            'selectedStatus' => $selectedStatus,
            'categoryCounts' => $categoryCounts,
            'suggestedCategories' => $suggestedCategories,
            'statuses' => Gift::STATUSES,
            'summary' => [
                'total_items' => $allGifts->count(),
                'checked_items' => $allGifts->where('is_checked', true)->count(),
                'total_budget' => (int) $allGifts->sum('budget'),
                'total_realisasi' => (int) $allGifts->sum(fn (Gift $item) => $item->realisasi ?? 0),
                'filtered_budget' => (int) $gifts->sum('budget'),
                'filtered_realisasi' => (int) $gifts->sum(fn (Gift $item) => $item->realisasi ?? 0),
            ],
        ]);
    }

    /**
     * Store a newly created seserahan item.
     */
    public function store(GiftRequest $request): RedirectResponse
    {
        $data = $this->syncChecklistState($request->validated(), $request->boolean('is_checked'));
        $data['user_id'] = $request->user()->id;

        Gift::create($data);

        return redirect()
            ->route('dashboard', $this->activeFilters($request))
            ->with('status', 'Barang seserahan berhasil ditambahkan.');
    }

    /**
     * Update an existing seserahan item.
     */
    public function update(GiftRequest $request, Gift $gift): RedirectResponse
    {
        $data = $this->syncChecklistState($request->validated(), $request->boolean('is_checked'));

        $gift->update($data);

        return redirect()
            ->route('dashboard', $this->activeFilters($request))
            ->with('status', 'Data barang seserahan berhasil diperbarui.');
    }

    /**
     * Toggle the checklist state of a seserahan item.
     */
    public function toggle(Request $request, Gift $gift): RedirectResponse
    {
        $newChecked = ! $gift->is_checked;

        $gift->update([
            'is_checked' => $newChecked,
            'status' => $newChecked ? Gift::STATUS_BOUGHT : Gift::STATUS_NOT_BOUGHT,
        ]);

        return redirect()
            ->route('dashboard', $this->activeFilters($request))
            ->with('status', $newChecked
                ? 'Barang ditandai sudah dibeli.'
                : 'Checklist barang dibatalkan.');
    }

    /**
     * Remove a seserahan item from storage.
     */
    public function destroy(Request $request, Gift $gift): RedirectResponse
    {
        $gift->delete();

        return redirect()
            ->route('dashboard', $this->activeFilters($request))
            ->with('status', 'Barang seserahan berhasil dihapus.');
    }

    /**
     * Keep checklist boolean and status label synchronized.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function syncChecklistState(array $data, bool $checkedInput): array
    {
        if ($data['status'] === Gift::STATUS_BOUGHT) {
            $data['is_checked'] = true;
        } elseif ($checkedInput) {
            $data['is_checked'] = true;
            $data['status'] = Gift::STATUS_BOUGHT;
        } else {
            $data['is_checked'] = false;
        }

        return $data;
    }

    /**
     * Preserve active category/status filters across redirects.
     *
     * @return array<string, string>
     */
    private function activeFilters(Request $request): array
    {
        return array_filter([
            'category' => trim((string) $request->input('_filter_category', '')),
            'status' => trim((string) $request->input('_filter_status', '')),
        ], fn (string $value): bool => $value !== '');
    }
}
