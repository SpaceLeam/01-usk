<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Produk;
use App\Models\Deposit;
use App\Models\Pembelian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BalanceSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $produk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
            'saldo' => 0,
        ]);

        $this->produk = Produk::create([
            'kode' => 'P-TEST',
            'nama' => 'Test Product',
            'tipe' => 'Test',
            'jenis' => 'Test',
            'harga' => 100000, // 100k
            'stok' => 10,
            'image' => '',
        ]);
    }

    // ==================== DEPOSIT TESTS ====================

    #[Test]
    public function user_can_access_deposit_page()
    {
        $response = $this->actingAs($this->user)->get('/deposit');
        $response->assertStatus(200);
        $response->assertSee('Deposit Saldo');
    }

    #[Test]
    public function guest_cannot_access_deposit_page()
    {
        $response = $this->get('/deposit');
        $response->assertRedirect('/login');
    }

    #[Test]
    public function user_can_deposit_money_successfully()
    {
        $depositAmount = 500000; // 500k
        
        $response = $this->actingAs($this->user)->post('/deposit', [
            'jumlah' => $depositAmount,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');
        
        $this->user->refresh();
        // Balance should NOT be added yet
        $this->assertEquals(0, $this->user->saldo);
        
        $this->assertDatabaseHas('deposits', [
            'user_id' => $this->user->id,
            'jumlah' => $depositAmount,
            'status' => 'Proses',
        ]);
    }

    #[Test]
    public function admin_can_approve_deposit_to_credit_balance()
    {
        $deposit = Deposit::create([
            'user_id' => $this->user->id,
            'jumlah' => 500000,
            'status' => 'Proses',
        ]);

        // Admin updates status to Berhasil
        $deposit->update(['status' => 'Berhasil']);

        $this->user->refresh();
        $this->assertEquals(500000, $this->user->saldo);
    }

    #[Test]
    public function deposit_requires_minimum_amount()
    {
        $response = $this->actingAs($this->user)->post('/deposit', [
            'jumlah' => 5000, // Below 10k
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertEquals(0, $this->user->refresh()->saldo);
    }

    #[Test]
    public function deposit_has_maximum_limit()
    {
        $response = $this->actingAs($this->user)->post('/deposit', [
            'jumlah' => 15000000, // Above 10m
        ]);

        $response->assertSessionHasErrors('jumlah');
        $this->assertEquals(0, $this->user->refresh()->saldo);
    }

    // ==================== PURCHASE & BALANCE TESTS ====================

    #[Test]
    public function purchase_fails_with_insufficient_balance()
    {
        $this->user->update(['saldo' => 50000]); // Only 50k, product is 100k
        
        $response = $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => 1,
            'harga' => $this->produk->harga,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        
        // Follow redirect to see the error message on homepage
        $this->followRedirects($response)->assertSeeText('Saldo tidak cukup');
        
        $this->assertEquals(0, Pembelian::count());
        $this->assertEquals(50000, $this->user->refresh()->saldo);
    }

    #[Test]
    public function purchase_deducts_exact_amount_from_user_balance()
    {
        $initialBalance = 200000;
        $this->user->update(['saldo' => $initialBalance]);
        
        $quantity = 1;
        $totalCost = $this->produk->harga * $quantity;

        $response = $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => $quantity,
            'harga' => $this->produk->harga,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        $this->user->refresh();
        $this->assertEquals($initialBalance - $totalCost, $this->user->saldo);
    }

    #[Test]
    public function multiple_purchases_deduct_balance_sequentially()
    {
        $this->user->update(['saldo' => 300000]); // 300k
        
        // First purchase (100k)
        $response1 = $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => 1,
            'harga' => $this->produk->harga,
        ]);
        $response1->assertRedirect('/');
        $response1->assertSessionHas('success');
        
        $this->assertEquals(200000, $this->user->refresh()->saldo);

        // Second purchase (2 units = 200k)
        $response2 = $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => 2,
            'harga' => $this->produk->harga,
        ]);
        $response2->assertRedirect('/');
        $response2->assertSessionHas('success');

        $this->assertEquals(0, $this->user->refresh()->saldo);
        
        // Third purchase (should fail)
        $response3 = $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => 1,
            'harga' => $this->produk->harga,
        ]);
        
        $response3->assertSessionHas('error');
        $this->assertEquals(0, $this->user->refresh()->saldo);
    }

    #[Test]
    public function user_balance_cannot_go_negative()
    {
        $this->user->update(['saldo' => 10000]);
        
        $response = $this->actingAs($this->user)->post('/pembelian/storeinput', [
            'kodeproduk' => $this->produk->id,
            'banyak' => 1,
            'harga' => $this->produk->harga,
        ]);

        $response->assertSessionHas('error');
        $this->user->refresh();
        $this->assertGreaterThanOrEqual(0, $this->user->saldo);
    }
}
