<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gift extends Model
{
    use HasFactory;

    public const STATUS_NOT_BOUGHT = 'Belum Dibeli';
    public const STATUS_IN_PROGRESS = 'Dalam Proses';
    public const STATUS_BOUGHT = 'Sudah Dibeli';

    public const STATUSES = [
        self::STATUS_NOT_BOUGHT,
        self::STATUS_IN_PROGRESS,
        self::STATUS_BOUGHT,
    ];

    public const CATEGORIES = [
        'Perlengkapan Ibadah',
        'Skincare',
        'Makeup',
        'Body Care',
        'Parfum',
        'Pakaian',
        'Pakaian Dalam',
        'Tas & Dompet',
        'Sepatu & Sandal',
        'Perhiasan & Aksesori',
        'Perlengkapan Mandi',
        'Perlengkapan Pria',
        'Makanan & Buah-buahan',
        'Perlengkapan Rumah Tangga',
        'Mahar',
        'Lain-lain',
    ];

    protected $fillable = [
        'user_id',
        'is_checked',
        'category',
        'detail',
        'status',
        'brand',
        'budget',
        'realisasi',
        'notes_link',
    ];

    protected function casts(): array
    {
        return [
            'is_checked' => 'boolean',
            'budget' => 'integer',
            'realisasi' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format an integer amount in Indonesian Rupiah.
     */
    public static function formatRupiah(?int $amount): string
    {
        if ($amount === null) {
            return '—';
        }

        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Get the Tailwind badge classes for the item's status.
     */
    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_BOUGHT => 'border-[#4A6B5D]/25 bg-[#4A6B5D]/10 text-[#355044]',
            self::STATUS_IN_PROGRESS => 'border-[#B4823E]/30 bg-[#B4823E]/10 text-[#865D23]',
            default => 'border-[#DDD4C8] bg-[#FAF8F5] text-[#6E655E]',
        };
    }

    /**
     * Render notes_link safely with clickable http(s) URLs.
     */
    public function formattedNotesHtml(): string
    {
        if (! filled($this->notes_link)) {
            return '<span class="text-[#A39A92]">—</span>';
        }

        $escaped = e($this->notes_link);

        $linked = preg_replace_callback(
            '/(https?:\/\/[^\s<]+)/i',
            fn (array $matches): string => '<a href="'.$matches[1].'" target="_blank" rel="noopener noreferrer" class="underline decoration-[#9A7B56]/50 underline-offset-2 text-[#866642] hover:text-[#26211E] break-all">'.$matches[1].'</a>',
            $escaped
        );

        return nl2br($linked ?? $escaped, false);
    }
}
