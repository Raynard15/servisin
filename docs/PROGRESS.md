# Progress Servisin

Status diperiksa dari source code dan riwayat Git pada 21 Desember 2026. Branch `main` berada di commit `8b30605` dan tersinkron dengan `origin/main`. Fitur baru setelah commit tersebut masih berupa perubahan lokal dan belum di-commit atau di-push. `docs/PROGRESS.md` dan `docs/PRD.md` juga masih untracked.

## Selesai

1. [x] Setup Laravel dan konfigurasi dasar — Laravel 12, `.env.example`, konfigurasi MySQL, dan struktur aplikasi tersedia.
2. [x] Skema database dan model — migrasi, model Eloquent, relasi, serta seeder awal tersedia.
3. [x] Middleware dan keamanan dasar — middleware role, pembatasan akses, throttle login, regenerasi sesi, dan akun aktif.
4. [x] Login dan akses role — login/logout admin, kasir, dan mekanik serta pembatasan route.
5. [x] Master data admin — daftar, tambah, dan edit mekanik, kendaraan, jasa, dan sparepart.
6. [x] Work Order dasar — buat, daftar, detail, dan pencatatan harga snapshot.
7. [x] Dashboard, desain login/navbar, dan data demo tersedia.
8. [x] Perubahan dashboard/data demo dan perapian UI awal sudah masuk ke `main`.
9. [x] Alur status servis — mekanik melihat WO yang ditugaskan dan memperbarui status; perpindahan status tercatat. Perubahan lokal terbaru menambahkan aksi status ringkas di daftar WO.
10. [~] Perapian UI/UX — versi dasar sudah masuk `main`. Pencarian inventori/kendaraan/WO, filter WO, dropdown status, dan perapian terbaru masih lokal dan belum di-commit/push.
11. [x] Manajemen stok — stok masuk/keluar dan riwayat pergerakan tersedia; sparepart dikurangi saat WO selesai dan dikembalikan saat status dikoreksi keluar dari selesai. WO dapat menunggu sparepart ketika stok tidak cukup.
12. [x] Pembayaran tunai — tersedia untuk WO selesai yang belum lunas; sistem mencatat uang diterima, tagihan, kembalian, dan status pembayaran. Status pembayaran terpisah dari status servis. Integrasi payment gateway tidak termasuk rencana saat ini.

## Belum selesai / ditangani rekan tim

13. [x] Komisi mekanik otomatis — saat WO selesai, komisi dihitung dari total jasa menggunakan tarif profil mekanik dan snapshot tarif tersimpan di WO. Jika WO dikoreksi keluar dari status selesai, nominal dan snapshot komisi direset. Komisi tampil pada detail WO.
14. [ ] Laporan, rekap, dan struk/invoice — belum tersedia; bagian ini ditangani rekan tim.
15. [~] Pengujian alur lengkap dan persiapan rilis — feature test untuk beberapa alur login, WO, status, mekanik, dan stok tersedia. Test suite belum berhasil dijalankan di lingkungan ini karena PHPUnit berhenti pada bootstrap `vendor/autoload.php`. Perubahan lokal terbaru juga belum diverifikasi dengan test suite.

## Pemeriksaan terakhir

- `php artisan route:list --except-vendor` — berhasil, 36 route terdaftar termasuk endpoint pembayaran tunai.
- Kompilasi Blade (`php artisan view:cache`, kemudian `php artisan view:clear`) — berhasil pada perubahan UI terakhir.
- Sintaks PHP dan `git diff --check` — berhasil pada pemeriksaan perubahan terkait.
- Test suite — belum terverifikasi; percobaan sebelumnya berhenti dengan `Cannot open bootstrap script .../vendor/autoload.php` sebelum test case berjalan.

## Catatan kolaborasi dan tindak lanjut

- Laporan, rekap, dan struk menjadi bagian rekan tim. Nama rekan belum dicantumkan di dokumen; tambahkan saat menyiapkan commit yang memberi kredit kepadanya.
- Perubahan lokal perlu ditinjau lalu dibuat commit dan di-push ke `main` sesuai rencana pemilik proyek.
- Jalankan kembali seluruh test suite setelah masalah bootstrap PHPUnit diperbaiki.
- Selaraskan README dengan fitur terbaru sebelum persiapan rilis.
