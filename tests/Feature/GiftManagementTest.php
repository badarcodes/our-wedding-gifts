<?php

namespace Tests\Feature;

use App\Models\Gift;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_gift_endpoints(): void
    {
        $gift = Gift::create([
            'category' => 'Sepatu & Sandal',
            'detail' => 'Sepatu hak rendah',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'budget' => 750000,
        ]);

        $this->get('/')->assertRedirect(route('login'));
        $this->post('/gifts', [])->assertRedirect(route('login'));
        $this->put("/gifts/{$gift->id}", [])->assertRedirect(route('login'));
        $this->patch("/gifts/{$gift->id}/toggle")->assertRedirect(route('login'));
        $this->delete("/gifts/{$gift->id}")->assertRedirect(route('login'));
    }

    public function test_dashboard_renders_all_nine_required_table_columns_and_all_category_options(): void
    {
        $this->seed(DatabaseSeeder::class);
        $badar = User::where('username', 'Badar')->firstOrFail();

        Gift::create([
            'user_id' => $badar->id,
            'category' => 'Perhiasan & Aksesori',
            'detail' => 'Jam tangan couple',
            'status' => Gift::STATUS_IN_PROGRESS,
            'brand' => 'Seiko',
            'budget' => 3500000,
            'realisasi' => 3250000,
            'notes_link' => 'https://example.com/seiko',
        ]);

        $response = $this->actingAs($badar)->get('/');

        $response->assertOk()
            ->assertSee('No')
            ->assertSee('Checklist')
            ->assertSee('Kategori')
            ->assertSee('Detail')
            ->assertSee('Status')
            ->assertSee('Brand')
            ->assertSee('Budget')
            ->assertSee('Realisasi')
            ->assertSee('Keterangan/Link')
            ->assertSee('Jam tangan couple')
            ->assertSee('Seiko')
            ->assertSee('Rp 3.500.000')
            ->assertSee('Rp 3.250.000');

        foreach (Gift::CATEGORIES as $category) {
            $response->assertSee($category);
        }
    }

    public function test_both_users_can_create_edit_toggle_and_delete_shared_items(): void
    {
        $this->seed(DatabaseSeeder::class);
        $badar = User::where('username', 'Badar')->firstOrFail();
        $riri = User::where('username', 'Riri')->firstOrFail();

        // Badar creates an item
        $createResponse = $this->actingAs($badar)->post('/gifts', [
            'category' => 'Perlengkapan Ibadah',
            'detail' => 'Mukena sutra putih',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'brand' => 'Siti Khadijah',
            'budget' => '1.200.000',
            'realisasi' => '',
            'notes_link' => 'Ukuran standar, warna putih gading',
        ]);

        $createResponse->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('gifts', [
            'category' => 'Perlengkapan Ibadah',
            'detail' => 'Mukena sutra putih',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'brand' => 'Siti Khadijah',
            'budget' => 1200000,
            'realisasi' => null,
            'is_checked' => false,
        ]);

        $gift = Gift::firstOrFail();

        // Riri toggles checklist ON -> marks as Sudah Dibeli
        $this->actingAs($riri)
            ->patch("/gifts/{$gift->id}/toggle")
            ->assertRedirect(route('dashboard'));

        $gift->refresh();
        $this->assertTrue($gift->is_checked);
        $this->assertSame(Gift::STATUS_BOUGHT, $gift->status);

        // Riri toggles checklist OFF -> reverts to Belum Dibeli
        $this->actingAs($riri)
            ->patch("/gifts/{$gift->id}/toggle")
            ->assertRedirect(route('dashboard'));

        $gift->refresh();
        $this->assertFalse($gift->is_checked);
        $this->assertSame(Gift::STATUS_NOT_BOUGHT, $gift->status);

        // Riri edits the item created by Badar
        $this->actingAs($riri)->put("/gifts/{$gift->id}", [
            'category' => 'Perlengkapan Ibadah',
            'detail' => 'Mukena sutra bordir',
            'status' => Gift::STATUS_BOUGHT,
            'brand' => 'Siti Khadijah',
            'budget' => 1200000,
            'realisasi' => 1150000,
            'notes_link' => 'https://example.com/mukena',
        ])->assertRedirect(route('dashboard'));

        $gift->refresh();
        $this->assertSame('Mukena sutra bordir', $gift->detail);
        $this->assertSame(1150000, $gift->realisasi);
        $this->assertTrue($gift->is_checked);
        $this->assertSame(Gift::STATUS_BOUGHT, $gift->status);

        // Badar deletes the item
        $this->actingAs($badar)
            ->delete("/gifts/{$gift->id}")
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseCount('gifts', 0);
    }

    public function test_items_are_grouped_into_their_respective_categories_in_canonical_order(): void
    {
        $this->seed(DatabaseSeeder::class);
        $badar = User::where('username', 'Badar')->firstOrFail();
        $riri = User::where('username', 'Riri')->firstOrFail();

        // Add Mahar first, then Skincare, then another Mahar, then Perlengkapan Ibadah
        $this->actingAs($badar)->post('/gifts', [
            'category' => 'Mahar',
            'detail' => 'Logam mulia 10 gram',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'budget' => 15000000,
        ]);
        $this->actingAs($riri)->post('/gifts', [
            'category' => 'Skincare',
            'detail' => 'Serum wajah',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'budget' => 350000,
        ]);
        $this->actingAs($riri)->post('/gifts', [
            'category' => 'Mahar',
            'detail' => 'Uang tunai hias',
            'status' => Gift::STATUS_BOUGHT,
            'budget' => 2028000,
            'realisasi' => 2028000,
        ]);
        $this->actingAs($badar)->post('/gifts', [
            'category' => 'Perlengkapan Ibadah',
            'detail' => 'Sajadah travel',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'budget' => 250000,
        ]);

        $response = $this->actingAs($badar)->get('/');

        $response->assertOk()
            ->assertSee('2 barang · 1 dibeli')
            ->assertSeeInOrder([
                'Sajadah travel',
                'Serum wajah',
                'Logam mulia 10 gram',
                'Uang tunai hias',
            ]);
    }

    public function test_category_and_status_filters_work(): void
    {
        $this->seed(DatabaseSeeder::class);
        $riri = User::where('username', 'Riri')->firstOrFail();

        Gift::create([
            'category' => 'Tas & Dompet',
            'detail' => 'Tas pesta beige',
            'status' => Gift::STATUS_BOUGHT,
            'is_checked' => true,
            'budget' => 900000,
            'realisasi' => 850000,
        ]);

        Gift::create([
            'category' => 'Skincare',
            'detail' => 'Paket skincare lengkap',
            'status' => Gift::STATUS_IN_PROGRESS,
            'is_checked' => false,
            'budget' => 1500000,
        ]);

        $this->actingAs($riri)
            ->get('/?category='.urlencode('Tas & Dompet'))
            ->assertOk()
            ->assertSee('Tas pesta beige')
            ->assertDontSee('Paket skincare lengkap');

        $this->actingAs($riri)
            ->get('/?status='.urlencode(Gift::STATUS_IN_PROGRESS))
            ->assertOk()
            ->assertSee('Paket skincare lengkap')
            ->assertDontSee('Tas pesta beige');
    }

    public function test_validation_rejects_invalid_category_and_input(): void
    {
        $this->seed(DatabaseSeeder::class);
        $badar = User::where('username', 'Badar')->firstOrFail();

        $response = $this->actingAs($badar)->from('/')->post('/gifts', [
            'category' => 'Kategori Bebas Tidak Terdaftar',
            'detail' => '',
            'status' => 'Status Tidak Valid',
            'budget' => -500,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['category', 'detail', 'status', 'budget']);
        $this->assertDatabaseCount('gifts', 0);
    }

    public function test_both_users_see_and_modify_the_exact_same_shared_list(): void
    {
        $this->seed(DatabaseSeeder::class);
        $badar = User::where('username', 'Badar')->firstOrFail();
        $riri = User::where('username', 'Riri')->firstOrFail();

        // Badar adds an item
        $this->actingAs($badar)->post('/gifts', [
            'category' => 'Pakaian',
            'detail' => 'Kemeja batik pasangan',
            'status' => Gift::STATUS_NOT_BOUGHT,
            'brand' => 'Danar Hadi',
            'budget' => 1500000,
            'realisasi' => '',
            'notes_link' => 'Warna coklat sogan',
        ])->assertRedirect(route('dashboard'));

        $gift = Gift::firstOrFail();

        // Riri sees the item added by Badar
        $this->actingAs($riri)->get('/')
            ->assertOk()
            ->assertSee('Kemeja batik pasangan')
            ->assertSee('Danar Hadi')
            ->assertSee('Rp 1.500.000');

        // Riri updates status, checklist, budget, realisasi, and keterangan
        $this->actingAs($riri)->put("/gifts/{$gift->id}", [
            'category' => 'Pakaian',
            'detail' => 'Kemeja batik tulis pasangan',
            'status' => Gift::STATUS_BOUGHT,
            'brand' => 'Danar Hadi',
            'budget' => 1600000,
            'realisasi' => 1550000,
            'notes_link' => 'Sudah dibungkus kotak seserahan',
            'is_checked' => '1',
        ])->assertRedirect(route('dashboard'));

        // Badar reloads and sees every change made by Riri
        $this->actingAs($badar)->get('/')
            ->assertOk()
            ->assertSee('Kemeja batik tulis pasangan')
            ->assertSee('Sudah Dibeli')
            ->assertSee('Rp 1.600.000')
            ->assertSee('Rp 1.550.000')
            ->assertSee('Sudah dibungkus kotak seserahan');

        // Badar toggles checklist back to Belum Dibeli
        $this->actingAs($badar)->patch("/gifts/{$gift->id}/toggle")
            ->assertRedirect(route('dashboard'));

        // Riri reloads and sees Belum Dibeli
        $this->actingAs($riri)->get('/')
            ->assertOk()
            ->assertSee('Belum Dibeli');

        // Riri deletes the item and Badar sees an empty list on reload
        $this->actingAs($riri)->delete("/gifts/{$gift->id}")
            ->assertRedirect(route('dashboard'));

        $this->actingAs($badar)->get('/')
            ->assertOk()
            ->assertDontSee('Kemeja batik tulis pasangan')
            ->assertSee('Daftar seserahan masih kosong');
    }
}
