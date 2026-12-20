# Servisin

Servisin adalah fondasi aplikasi POS bengkel untuk pencatatan jasa servis, sparepart, work order, pembayaran, dan komisi mekanik. Tahap ini menyiapkan skema serta relasi dasar; alur operasional dan CRUD akan dikembangkan kemudian.

## Struktur data

- `users`: akun dengan peran admin, kasir, atau mekanik.
- `mechanics`: profil mekanik dan tarif komisi.
- `vehicles`: kendaraan pelanggan.
- `catalog_items`: item inventory jasa dan sparepart beserta harga dan stok.
- `work_orders`: pekerjaan servis, status, dan ringkasan total.
- `work_order_items`: rincian jasa/sparepart dalam work order.
- `payments`: pembayaran tunai atau Midtrans dan statusnya.

## Instalasi lokal (Laragon, langkah demi langkah)

### Cara yang disarankan: migrasi Laravel

1. Buka Laragon lalu klik **Start All** agar Apache dan MySQL berjalan.
2. Buka **Database** / phpMyAdmin dari menu Laragon, lalu buat database bernama `servisin` dengan collation `utf8mb4_unicode_ci`.
3. Buka Terminal Laragon dan masuk ke folder proyek:

   ```powershell
   cd D:\laragon\www\servisin
   ```

4. Pasang dependency Laravel:

   ```powershell
   composer install
   ```

5. Buat file konfigurasi lokal dan kunci aplikasi:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

6. Pastikan `.env` berisi pengaturan database Laragon yang sesuai. Umumnya database `servisin`, user `root`, dan password kosong:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=servisin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Buat tabel dan data demo:

   ```powershell
   php artisan migrate --seed
   ```

8. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

9. Buka alamat yang ditampilkan di terminal, biasanya `http://127.0.0.1:8000`. Halaman awal akan mengarahkan ke form login.

Untuk masuk setelah data seeder dibuat, gunakan `admin@servisin.test` atau `kasir@servisin.test` dengan password `password`. Route dashboard dibatasi berdasarkan role. Akun mekanik dapat dipakai setelah tersedia user dengan role `mekanik`.

Admin dapat membuka menu **Mekanik**, **Kendaraan**, dan **Inventory** untuk melihat, menambah, atau mengubah data master. Penghapusan data belum disediakan agar data yang mungkin sudah dipakai work order tidak terhapus tanpa sengaja.

Admin dan kasir dapat membuka menu **Work Order** untuk membuat work order dari kendaraan, mekanik, jasa, dan sparepart yang aktif. Harga disalin sebagai snapshot saat WO dibuat. Tahap awal ini belum mengubah stok, status pembayaran, maupun menghitung komisi otomatis.

## Mengisi dashboard dengan data demo tambahan

Setelah tabel dibuat dan data awal di-seed, impor file `database/dummy-data.sql` melalui phpMyAdmin (**pilih database `servisin` → Import**). Query tersebut menambahkan contoh kendaraan dari merek Yamaha, Honda, Suzuki, Kawasaki, Vespa, TVS, Benelli, dan KTM; item inventory jasa dan sparepart; serta beberapa work order dengan status berbeda. Refresh dashboard untuk melihat ringkasan dan WO demo. Data ini hanya untuk lokal/pengembangan.

### Alternatif: import SQL lewat phpMyAdmin

Jika ingin menyiapkan database melalui SQL, buat database `servisin`, pilih database tersebut di phpMyAdmin, buka tab **Import**, lalu pilih file `database/servisin.sql` dan klik **Import/Go**. File ini membuat skema dan data demo sekaligus, serta menandai migrasi yang sudah dibuat.

Setelah import, tetap lakukan langkah `composer install`, salin `.env.example`, dan jalankan `php artisan key:generate` seperti di atas. Tidak perlu menjalankan `php artisan migrate --seed` lagi. Bila ingin memakai perintah Laravel untuk mengisi ulang data demo, `php artisan db:seed` dapat dijalankan.

Data seeder lokal memakai akun `admin@servisin.test`, `kasir@servisin.test`, dan `mekanik@servisin.test`, semuanya berpassword `password`. Akun mekanik demo ditautkan ke profil Budi Santoso. Kredensial ini hanya untuk pengembangan lokal; ganti sebelum digunakan di luar lingkungan lokal. Kredensial Midtrans masih placeholder di `.env.example`.

## Manajemen stok

Jalankan migration dengan `php artisan migrate`. Admin dapat membuka **Inventory**, edit sparepart, lalu pilih **Kelola stok** untuk mencatat stok masuk atau keluar beserta alasannya. Saldo dan riwayat pergerakan diperbarui bersama dalam satu transaksi; stok keluar melebihi saldo ditolak.

Stok sparepart pada WO dikurangi saat status WO menjadi **Selesai**. Jika stok tidak cukup, WO tidak diselesaikan dan aplikasi menampilkan jumlah tersedia serta jumlah yang dibutuhkan. Jika admin mengoreksi WO selesai ke status lain, stok terpakai dikembalikan dan dicatat. Jasa tidak memengaruhi stok.
