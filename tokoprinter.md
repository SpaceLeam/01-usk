# Toko Printer System Documentation

Dokumentasi ini menjelaskan arsitektur sistem, struktur database, logika program, dan sistem perizinan yang diimplementasikan pada aplikasi Toko Printer.

---

## 1. Arsitektur Database & Query

Sistem ini menggunakan tiga tabel utama: `users`, `produks`, dan `pembelians`.

### A. Tabel `produks` (Katalog)
- **Soft Deletes**: Menggunakan fitur `SoftDeletes` Laravel. Produk yang dihapus tidak hilang dari database melainkan hanya ditandai di kolom `deleted_at`.
- **Query Logic**:
  - Halaman Utama: `Produk::all()` secara otomatis memfilter produk yang aktif (tidak terhapus).
  - Trash: `Produk::onlyTrashed()` digunakan untuk melihat produk yang ada di tempat sampah.
- **Data Integrity**: Produk tidak dapat dihapus (bahkan soft delete) jika sudah pernah dibeli oleh user untuk menjaga integritas riwayat transaksi.

### B. Tabel `pembelians` (Transaksi)
- **Status Enum**: `['Verifikasi', 'Proses', 'Kirim', 'Sampai', 'Selesai']`.
- **Filter Query**:
  - **Pemesanan Aktif**: Menyembunyikan status 'Selesai' dari tabel utama agar fokus pada transaksi yang sedang berjalan.
  - **History**: Hanya menampilkan transaksi dengan status 'Selesai'.
  - **Ownership**: User dengan role 'Guest' hanya bisa melihat data miliknya sendiri (`user_id`).

### C. Tabel `users`
- **Roles**: Terdiri dari `Admin` dan `Guest`.
- **Registration**: Proses registrasi menggunakan `RegisterCon` yang mengimplementasikan **Auto-Login** (user langsung masuk ke dashboard setelah daftar) dan pemberian role default 'Guest'.

---

## 2. Sistem Perizinan & Keamanan (Permissions)

Keamanan diatur melalui **Laravel Policies** dan **Custom Middleware**.

### A. Produk Policy (`ProdukPolicy`)
- **Admin**: Full CRUD (Create, Read, Update, Delete, Restore, Force Delete).
- **Guest**: Read-Only (Hanya bisa melihat daftar produk dan detail). Button 'Add', 'Edit', dan 'Delete' disembunyikan secara otomatis oleh Filament.

### B. Pembelian Policy (`PembelianPolicy`)
- **Create**: Dinonaktifkan (`return false`) untuk semua role di area Admin. Pembelian hanya bisa dilakukan melalui form publik di halaman utama.
- **Update**: Hanya **Admin** yang boleh mengubah data atau mengganti status (misal: dari 'Proses' ke 'Kirim').
- **View**: 'Guest' hanya bisa melihat detail transaksi jika `user_id` cocok dengan ID mereka.

### C. Middleware (`EnsureGuestHasProperAccess`)
- Memvalidasi setiap request di panel. Menghasilkan:
  - `401 Unauthorized`: Jika user mencoba akses tanpa login.
  - `403 Forbidden`: Jika user tidak memiliki role yang valid.

---

## 3. Implementasi Logic & UI

### A. Alur Pembelian (Frontend Showcase)
1. User (Guest) memilih produk di `utama.blade.php`.
2. Klik tombol "Beli" akan membuka modal konfirmasi.
3. Form mengirim data ke `PembelianCon@storeinput`.
4. Sistem menghitung total bayar otomatis dan membuat kode pembelian unik (format: `P-[ID Produk]-[ID User][Counter]`).
5. User diarahkan ke dashboard untuk memantau status.

### B. Customizations di Filament
- **AltLogin**: Halaman login yang dimodifikasi untuk mengganti judul, branding orange, link registrasi, dan link kembali ke homepage dengan efek hover kuning.
- **Redirects**: Setelah melakukan Create atau Edit data di Filament, sistem secara otomatis mengarahkan user kembali ke tabel utama (Index) dan menampilkan push notification sukses.
- **Orange Theme**: Warna utama aplikasi diubah menjadi `#ea580c` (Orange-600) untuk memberikan kesan premium dan konsisten.

### C. Trash System
- Implementasi `TrashProdukResource` memungkinkan Admin memulihkan produk yang tidak sengaja terhapus atau menghapusnya secara permanen (Force Delete).

---

## 4. Fitur yang Di-disable (Restriksi)

| Fitur | Status | Alasan |
| :--- | :--- | :--- |
| Add Produk (Guest) | **Disabled** | Keamanan Katalog |
| Edit/Delete Produk (Guest) | **Disabled** | Keamanan Katalog |
| Create Pembelian Manual | **Disabled** | Menghindari manipulasi kode/harga, harus lewat form publik |
| Edit Pembelian (Guest) | **Disabled** | Mencegah perubahan jumlah beli/harga setelah checkout |
| Delete History (Guest) | **Disabled** | Menjaga integritas data transaksi |

---

## 5. Implementasi Best Practices

Sistem ini mengikuti standar pengembangan web modern:

- **Security Implementation**:
  - **Request Validation**: Semua input publik divalidasi menggunakan `$request->validate()` untuk mencegah data sampah atau serangan injeksi.
  - **Role Hardcoding**: Role saat registrasi dikunci ke 'Guest' di level controller untuk mencegah user memalsukan input menjadi 'Admin'.
  - **Mass Assignment Protection**: Menggunakan properti `$fillable` di Model Eloquent.
- **Data Integrity**:
  - **Eloquent Models**: Menggunakan Eloquent untuk semua manipulasi data agar terintegrasi dengan Observers dan Events.
  - **Unique Transaction Codes**: Kode pembelian di-generate menggunakan kombinasi unik (Timestamp/ID) untuk menghindari duplikasi data.
- **UI/UX Excellence**:
  - **Optimistic Redirects**: User diarahkan ke halaman yang relevan setelah proses berhasil dengan feedback berupa flash message/notifikasi.
  - **Soft Deletes**: Memungkinkan pemulihan data dan menjaga integritas histori transaksi.

---
*Dokumentasi ini dibuat untuk referensi pengembangan teknis sistem Toko Printer.*
