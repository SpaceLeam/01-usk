<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TrashSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);
    }

    /** @test */
    public function product_can_be_soft_deleted()
    {
        $produk = Produk::create([
            'kode' => 'TEST001',
            'nama' => 'Test Printer',
            'tipe' => 'Inkjet',
            'jenis' => 'All-in-One',
            'harga' => 1000000,
            'stok' => 10,
        ]);

        $produk->delete();

        $this->assertSoftDeleted('produks', [
            'id' => $produk->id,
        ]);

        // Check still exists in database
        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
        ]);
    }

    /** @test */
    public function soft_deleted_product_can_be_restored()
    {
        $produk = Produk::create([
            'kode' => 'TEST002',
            'nama' => 'Restore Test',
            'tipe' => 'Laser',
            'jenis' => 'Printer',
            'harga' => 2000000,
            'stok' => 5,
        ]);

        $produk->delete();
        $this->assertSoftDeleted('produks', ['id' => $produk->id]);

        $produk->restore();

        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'deleted_at' => null,
        ]);
    }

    /** @test */
    public function product_can_be_force_deleted()
    {
        $produk = Produk::create([
            'kode' => 'TEST003',
            'nama' => 'Force Delete Test',
            'tipe' => 'Inkjet',
            'jenis' => 'Photo',
            'harga' => 1500000,
            'stok' => 8,
        ]);

        $produk->delete();
        $produk->forceDelete();

        $this->assertDatabaseMissing('produks', [
            'id' => $produk->id,
        ]);
    }

    /** @test */
    public function only_trashed_products_shown_in_trash_resource()
    {
        $active = Produk::create([
            'kode' => 'ACTIVE',
            'nama' => 'Active Product',
            'tipe' => 'Laser',
            'jenis' => 'Office',
            'harga' => 3000000,
            'stok' => 15,
        ]);

        $trashed = Produk::create([
            'kode' => 'TRASHED',
            'nama' => 'Trashed Product',
            'tipe' => 'Inkjet',
            'jenis' => 'Home',
            'harga' => 500000,
            'stok' => 3,
        ]);

        $trashed->delete();

        $trashedQuery = Produk::onlyTrashed()->get();
        
        $this->assertTrue($trashedQuery->contains('id', $trashed->id));
        $this->assertFalse($trashedQuery->contains('id', $active->id));
    }

    /** @test */
    public function guest_cannot_delete_products()
    {
        $guest = User::create([
            'name' => 'Guest User',
            'email' => 'guest@test.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
        ]);

        $produk = Produk::create([
            'kode' => 'PROTECTED',
            'nama' => 'Protected Product',
            'tipe' => 'Laser',
            'jenis' => 'Office',
            'harga' => 4000000,
            'stok' => 20,
        ]);

        $this->actingAs($guest);

        // Guest should not be able to delete (based on ProdukPolicy)
        $canDelete = $guest->can('delete', $produk);
        
        $this->assertFalse($canDelete);
    }
}
