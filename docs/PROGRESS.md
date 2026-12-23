# Progress Servisin

Status diperbarui pada 21 Desember 2026. Branch `main` berada di commit `a576c0a` (`fitur: tambah laporan operasional dan nota tunai (Mezaluna)`) dan perubahan tersebut sudah di-push ke `origin/main`. Perapian dashboard terbaru masih lokal.

## Selesai

1. [x] Setup Laravel dan konfigurasi dasar — Laravel 12, `.env.example`, konfigurasi MySQL, dan struktur aplikasi tersedia.
2. [x] Skema database dan model — migration, model Eloquent, relasi, serta seeder awal tersedia.
3. [x] Middleware dan keamanan dasar — middleware role, pembatasan akses, throttle login, regenerasi sesi, dan akun aktif.
4. [x] Login dan akses role — login/logout admin, kasir, dan mekanik serta pembatasan route.
5. [x] Master data admin — daftar, tambah, dan edit mekanik, kendaraan, jasa, serta sparepart.
6. [x] Work Order dasar — buat, daftar, detail, pencatatan harga snapshot, dan penugasan mekanik.
7. [x] Dashboard, desain login/navbar, dan data demo.
8. [x] Perubahan dashboard dan data demo sudah masuk ke `main`.
9. [x] Alur status servis — mekanik dapat melihat WO yang ditugaskan dan memperbarui status; perubahan status tercatat. Aksi status ringkas tersedia di daftar WO.
10. [x] Perapian UI/UX — pencarian inventory, kendaraan, dan WO; filter status/pembayaran WO; warna status; dropdown status; serta perapian form, navigasi, tabel, dashboard, responsivitas, dan format angka Indonesia. Nilai uang ditandai `Rp` dan memakai pemisah ribuan, sedangkan stok/kuantitas memakai pemisah ribuan dan komisi memakai format persen. Dashboard menampilkan WO per halaman 10 baris dengan filter status langsung, WO selesai berada di akhir daftar, dan kartu perhatian menuju data terkait.
11. [x] Manajemen stok — stok masuk/keluar dan riwayat pergerakan tersedia. Stok sparepart dikurangi saat WO selesai dan dikembalikan saat status dikoreksi keluar dari selesai. WO dapat menunggu sparepart jika stok tidak cukup.
12. [x] Pembayaran tunai — WO selesai dapat dibayar tunai. Sistem mencatat tagihan, uang diterima, kembalian, dan status pembayaran. Input rupiah menggunakan pemisah ribuan dan menampilkan pratinjau kekurangan/kembalian. Payment gateway tidak termasuk rencana saat ini.
13. [x] Komisi mekanik otomatis — saat WO selesai, komisi dihitung dari total jasa memakai tarif profil mekanik. Snapshot tarif disimpan; jika WO dikoreksi keluar dari status selesai, komisi direset. Komisi tampil pada detail WO.
14. [x] Laporan, rekap, dan nota — tersedia halaman laporan dengan filter periode, status servis, pembayaran, dan mekanik. Ringkasan mencakup jumlah WO, nilai WO selesai, pembayaran tunai masuk, serta tagihan selesai yang belum dibayar. Nota cetak tunggal menyesuaikan status pembayaran dan memuat rincian jasa/sparepart; jika lunas, nota menampilkan uang diterima dan kembalian.

## Dalam proses

15. [~] Pengujian alur lengkap dan persiapan rilis — validasi PHP, kompilasi Blade, daftar route, dan pemeriksaan diff sudah dilakukan untuk perubahan terakhir. Test suite lengkap dan pengujian transaksi dari browser belum diverifikasi. README juga masih perlu diselaraskan sebelum persiapan rilis.

## Pemeriksaan terakhir

- `php -l` pada `WorkOrderController.php` dan `ReportController.php` — berhasil.
- `php artisan view:cache`, kemudian `php artisan view:clear` — berhasil.
- `php artisan route:list` — route laporan dan nota terdaftar.
- `git diff --check` — berhasil.
- Automated test suite dan alur transaksi melalui browser — belum dijalankan pada pemeriksaan terakhir.

## Dokumentasi fitur Mezaluna

Laporan rincian fitur pada commit `a576c0a`, struktur folder, alur laporan/nota, serta panduan mempelajari kode tersedia di [`docs/LAPORAN_FITUR_MEZALUNA.md`](LAPORAN_FITUR_MEZALUNA.md). Dokumen tersebut masih lokal dan belum di-commit atau di-push.
