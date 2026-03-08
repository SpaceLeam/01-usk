<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Produk;
use App\Models\Pembelian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RefundSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $produk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test Rider',
            'email' => 'rider@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
            'saldo' => 3000000, // 3M
        ]);

        $this->produk = Produk::create([
            'kode' => 'P-TEST',
            'nama' => 'Piston Racing',
            'tipe' => 'Engine',
            'jenis' => 'OEM',
            'harga' => 1000000, // 1M
            'stok' => 10,
            'image' => '',
        ]);
    }

    #[Test]
    public function initial_purchase_deducts_balance()
    {
        $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => 1,
            'harga' => $this->produk->harga,
        ]);

        $this->user->refresh();
        $this->assertEquals(2000000, $this->user->saldo);
        $this->assertEquals(1, Pembelian::count());
    }

    #[Test]
    public function canceling_order_refunds_user_balance_automatically()
    {
        // 1. Create purchase (deducts 1M)
        $pembelian = Pembelian::create([
            'user_id' => $this->user->id,
            'produk_id' => $this->produk->id,
            'banyak' => 1,
            'bayar' => 1000000,
            'status' => 'Proses',
        ]);
        
        // Manually deduct balance as Pembelian::create here doesn't trigger Controller logic
        $this->user->saldo -= 1000000;
        $this->user->save();

        $this->user->refresh();
        $this->assertEquals(2000000, $this->user->saldo);

        // 2. Admin (Model update) changes status to Dibatalkan
        $pembelian->update(['status' => 'Dibatalkan']);

        // 3. Assert balance is restored
        $this->user->refresh();
        $this->assertEquals(3000000, $this->user->saldo, 'Saldo should be restored to 3M after cancellation');
    }

    #[Test]
    public function subsequent_updates_do_not_trigger_double_refunds()
    {
        // 1. Create purchase and cancel (refunds once)
        $pembelian = Pembelian::create([
            'user_id' => $this->user->id,
            'produk_id' => $this->produk->id,
            'banyak' => 1,
            'bayar' => 1000000,
            'status' => 'Proses',
        ]);
        $this->user->saldo -= 1000000;
        $this->user->save();

        $pembelian->update(['status' => 'Dibatalkan']);
        $this->assertEquals(3000000, $this->user->refresh()->saldo);

        // 2. Update status again (staying Dibatalkan or something else)
        $pembelian->update(['kode_pembelian' => 'something-else']);
        
        // 3. Assert no double refund
        $this->assertEquals(3000000, $this->user->refresh()->saldo, 'Subsequent updates should NOT trigger additional refunds');
    }

    #[Test]
    public function non_cancellation_updates_do_not_affect_balance()
    {
        // 1. Create purchase
        $pembelian = Pembelian::create([
            'user_id' => $this->user->id,
            'produk_id' => $this->produk->id,
            'banyak' => 1,
            'bayar' => 1000000,
            'status' => 'Proses',
        ]);
        $this->user->saldo -= 1000000;
        $this->user->save();

        // 2. Update to Kirim (no refund)
        $pembelian->update(['status' => 'Kirim']);
        $this->assertEquals(2000000, $this->user->refresh()->saldo);

        // 3. Update to Selesai (no refund)
        $pembelian->update(['status' => 'Selesai']);
        $this->assertEquals(2000000, $this->user->refresh()->saldo);
    }
}
