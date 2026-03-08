<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Produk;
use App\Models\Pembelian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Filament\Widgets\UserStatsOverview;
use App\Filament\Widgets\PurchaseChart;
use App\Filament\Widgets\RecentPurchasesWidget;
use App\Filament\Widgets\WelcomeUserWidget;


class ComprehensiveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test product inline instead of seeder
        Produk::create([
            'kode' => 'P001',
            'nama' => 'Test Printer',
            'tipe' => 'Inkjet',
            'jenis' => 'All-in-One',
            'harga' => 1000000,
            'stok' => 10,
            'image' => '',
        ]);
    }

    // ==================== HOMEPAGE TESTS ====================
    
    #[Test]
    public function guest_can_access_homepage()
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertViewIs('utama');
        $response->assertViewHas('produk');
    }

    #[Test]
    public function homepage_displays_active_products_only()
    {
        // Create a product and soft delete it
        $deletedProduct = Produk::create([
            'kode' => 'P999',
            'nama' => 'Deleted Printer',
            'tipe' => 'Test',
            'jenis' => 'Test',
            'harga' => 1000,
            'stok' => 5,
            'image' => '',
        ]);
        $deletedProduct->delete(); // Soft delete

        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertDontSee('Deleted Printer');
    }

    #[Test]
    public function catalog_page_shows_products_without_soft_deleted_ones()
    {
        $activeProduct = Produk::first();
        
        $response = $this->get('/katalog');
        
        $response->assertStatus(200);
        $response->assertSee($activeProduct->nama);
    }

    // ==================== REGISTRATION TESTS ====================

    #[Test]
    public function guest_can_access_register_page()
    {
        $response = $this->get('/register');
        
        $response->assertStatus(200);
        $response->assertViewIs('register');
    }

    #[Test]
    public function user_can_register_with_valid_data()
    {
        $response = $this->post('/register/action', [
            'username' => 'TestUser',
            'email' => 'testuser@example.com',
            'password' => 'password123',
            'role' => 'Guest',
        ]);

        $response->assertRedirect('/admin');
        $this->assertDatabaseHas('users', [
            'email' => 'testuser@example.com',
            'role' => 'Guest',
        ]);
        $this->assertAuthenticated();
    }

    #[Test]
    public function registration_auto_logs_in_user()
    {
        $this->post('/register/action', [
            'username' => 'AutoLoginUser',
            'email' => 'autologin@example.com',
            'password' => 'password123',
            'role' => 'Guest',
        ]);

        $this->assertAuthenticated();
        $this->assertEquals('autologin@example.com', auth()->user()->email);
    }

    #[Test]
    public function registration_with_duplicate_email_fails()
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
        ]);

        $response = $this->post('/register/action', [
            'username' => 'NewUser',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'role' => 'Guest',
        ]);

        $response->assertSessionHasErrors('email');
    }

    #[Test]
    public function registration_always_assigns_guest_role()
    {
        $this->post('/register/action', [
            'username' => 'HackerUser',
            'email' => 'hacker@example.com',
            'password' => 'password123',
            'role' => 'Admin', // Try to spoof admin
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'hacker@example.com',
            'role' => 'Guest', // Should stay Guest
        ]);
    }

    #[Test]
    public function registration_gives_welcome_balance_of_3_million()
    {
        $this->post('/register/action', [
            'username' => 'RichUser',
            'email' => 'rich@example.com',
            'password' => 'password123',
        ]);

        $user = User::where('email', 'rich@example.com')->first();
        $this->assertEquals(3000000, $user->saldo);
    }

    #[Test]
    public function purchase_exceeding_welcome_balance_fails_with_alert()
    {
        // 1. Register a new user (gets 3M balance)
        $this->post('/register/action', [
            'username' => 'BuyerLimit',
            'email' => 'limit@test.com',
            'password' => 'password123',
        ]);
        $user = User::where('email', 'limit@test.com')->first();
        
        // 2. Try to buy 4 units of product (Price is 1M each in setUp)
        // Total = 4M, which is > 3M
        $produk = Produk::first();
        $response = $this->actingAs($user)->post('/pembelian/storeinput', [
            'kodeproduk' => $produk->id,
            'banyak' => 4,
            'harga' => $produk->harga,
        ]);

        // 3. Verify rejection and error message
        $response->assertRedirect();
        $response->assertSessionHas('error');
        
        $this->followRedirects($response)->assertSeeText('Saldo tidak cukup');
        
        // 4. Verify balance is still 3M
        $this->assertEquals(3000000, $user->refresh()->saldo);
    }

    // ==================== PURCHASE TESTS ====================

    #[Test]
    public function guest_user_can_create_purchase()
    {
        $guest = User::create([
            'name' => 'Test Guest',
            'email' => 'guest@test.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
            'saldo' => 10000000, // Give enough balance
        ]);

        $produk = Produk::first();

        $response = $this->actingAs($guest)->post('/pembelian/storeinput', [
            'kodeproduk' => $produk->id,
            'banyak' => 5,
            'harga' => $produk->harga,
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('pembelians', [
            'produk_id' => $produk->id,
            'user_id' => $guest->id,
            'banyak' => 5,
            'bayar' => $produk->harga * 5,
            'status' => 'Proses',
        ]);
    }

    #[Test]
    public function admin_user_can_create_purchase()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'saldo' => 5000000,
        ]);

        $produk = Produk::first();

        $response = $this->actingAs($admin)->post('/pembelian/storeinput', [
            'kodeproduk' => $produk->id,
            'banyak' => 3,
            'harga' => $produk->harga,
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('pembelians', [
            'produk_id' => $produk->id,
            'user_id' => $admin->id,
            'banyak' => 3,
        ]);
    }

    #[Test]
    public function unauthenticated_user_cannot_create_purchase()
    {
        $produk = Produk::first();

        $response = $this->post('/pembelian/storeinput', [
            'kodeproduk' => $produk->id,
            'banyak' => 1,
            'harga' => $produk->harga,
        ]);

        $response->assertRedirect('/admin/login');
        $this->assertDatabaseMissing('pembelians', [
            'produk_id' => $produk->id,
        ]);
    }

    #[Test]
    public function purchase_calculates_total_payment_correctly()
    {
        $user = User::create([
            'name' => 'Buyer',
            'email' => 'buyer@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
            'saldo' => 10000000,
        ]);

        $produk = Produk::first();
        $quantity = 5;

        $this->actingAs($user)->post('/pembelian/storeinput', [
            'kodeproduk' => $produk->id,
            'banyak' => $quantity,
            'harga' => $produk->harga,
        ]);

        $this->assertDatabaseHas('pembelians', [
            'produk_id' => $produk->id,
            'banyak' => $quantity,
            'bayar' => $produk->harga * $quantity,
        ]);
    }

    #[Test]
    public function purchase_generates_unique_code()
    {
        $user = User::create([
            'name' => 'CodeTester',
            'email' => 'codetester@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
        ]);

        $produk = Produk::first();

        // Give user enough balance
        $user->saldo = 10000000; // 10 million
        $user->save();

        $this->actingAs($user)->post('/pembelian/storeinput', [
            'kodeproduk' => $produk->id,
            'banyak' => 1,
            'harga' => $produk->harga,
        ]);

        $pembelian = Pembelian::where('user_id', $user->id)->first();
        
        $this->assertNotNull($pembelian->kode_pembelian);
        $this->assertStringContainsString('P-', $pembelian->kode_pembelian);
        $this->assertStringContainsString((string)$user->id, $pembelian->kode_pembelian);
    }

    // ==================== LOGOUT TESTS ====================

    #[Test]
    public function authenticated_user_can_logout()
    {
        $user = User::create([
            'name' => 'Logout User',
            'email' => 'logout@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    #[Test]
    public function logout_redirects_to_homepage()
    {
        $user = User::create([
            'name' => 'Redirect Test',
            'email' => 'redirect@example.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
    }

    // ==================== DASHBOARD WIDGET TESTS ====================

    #[Test]
    public function guest_user_has_access_to_dashboard_and_widgets_are_registered()
    {
        $guest = User::create([
            'name' => 'Widget Tester',
            'email' => 'widget@test.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
        ]);

        $response = $this->actingAs($guest)->get('/admin');
        $response->assertStatus(200);
        
        // Logical verification of widget visibility
        $this->assertTrue(WelcomeUserWidget::canView());
        $this->assertTrue(UserStatsOverview::canView());
        $this->assertTrue(PurchaseChart::canView());
        $this->assertTrue(RecentPurchasesWidget::canView());
    }

    #[Test]
    public function admin_user_can_access_dashboard()
    {
        $admin = User::create([
            'name' => 'Admin Tester',
            'email' => 'admin_widget@test.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        
        $response->assertStatus(200);
    }
}
