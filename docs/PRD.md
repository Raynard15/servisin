# PRD — Servisin

**Status:** Draft berdasarkan implementasi repository per 16 Desember 2026  
**Produk:** Aplikasi operasional POS bengkel dan servis kendaraan  
**Pengguna utama:** Admin bengkel, kasir, dan mekanik

## 1. Ringkasan

Servisin membantu bengkel mengelola data operasional, membuat Work Order (WO), menugaskan mekanik, mengikuti progres servis, mencatat pembayaran, mengelola stok, serta melihat hasil operasional dan komisi. Aplikasi saat ini sudah mendukung autentikasi berbasis role, data master, pembuatan dan pelacakan WO, dashboard, dan alur status. Inventori transaksi, pembayaran, komisi otomatis, laporan, dan invoice menjadi ruang lingkup pengembangan berikutnya.

## 2. Masalah dan tujuan

Bengkel memerlukan catatan yang konsisten untuk kendaraan pelanggan, keluhan, pekerjaan dan suku cadang, mekanik yang bertanggung jawab, status servis, dan pembayaran. Servisin ditujukan untuk mengurangi pencatatan terpisah dan memudahkan setiap peran melihat pekerjaan yang relevan.

### Tujuan produk

- Menyediakan satu alur dari penerimaan kendaraan sampai WO selesai dan dibayar.
- Menjaga histori perubahan status serta nilai transaksi yang tercatat pada saat WO dibuat.
- Mengurangi selisih stok dengan mencatat setiap pergerakan suku cadang.
- Menghasilkan rekap yang membantu pemilik bengkel memantau pekerjaan, pemasukan, stok, dan komisi.

### Bukan tujuan rilis awal

- Akuntansi umum, pajak, payroll, multi-cabang, aplikasi pelanggan, dan integrasi pemasok.
- Pembayaran online wajib; pembayaran tunai harus tersedia lebih dulu.

## 3. Peran dan hak akses

| Peran | Kebutuhan utama | Hak akses inti |
|---|---|---|
| Admin | Mengatur operasional dan memantau bengkel | Dashboard, master data, seluruh WO, penugasan mekanik, koreksi status dengan alasan, laporan dan pengaturan |
| Kasir | Menerima kendaraan dan mencatat transaksi | Dashboard kasir, membuat/melihat WO, memperbarui status sesuai transisi yang diizinkan, menerima pembayaran dan mencetak bukti |
| Mekanik | Melaksanakan pekerjaan servis | Dashboard tugas pribadi, melihat WO yang ditugaskan, memperbarui status pekerjaan yang diizinkan |

Akun nonaktif tidak boleh login. Mekanik hanya dapat melihat WO yang terhubung ke profil mekaniknya.

## 4. Alur utama

1. Kasir memilih atau mendaftarkan kendaraan, mencatat keluhan dan odometer, memilih jasa/sparepart, lalu membuat WO.
2. Admin atau kasir menugaskan mekanik aktif yang memiliki akun aktif.
3. Mekanik memproses WO: `antre` → `dikerjakan` → `selesai`, atau `menunggu_part` lalu kembali `dikerjakan`; WO juga dapat dibatalkan sesuai aturan.
4. Setelah selesai, kasir mencatat pembayaran tunai atau memulai pembayaran online bila integrasi tersedia.
5. Sistem mengurangi stok item yang digunakan, menghitung komisi jasa, menyimpan histori, dan menyediakan invoice serta rekap.

Transisi terminal selesai/batal tidak dapat diubah oleh pengguna biasa. Koreksi oleh admin wajib memiliki alasan dan masuk ke histori audit.

## 5. Kebutuhan fungsional

### Sudah tersedia

- Login/logout dengan role admin, kasir, mekanik; pembatasan route dan akun aktif.
- CRUD terbatas (daftar/tambah/edit) untuk mekanik, kendaraan, jasa, dan sparepart.
- WO berisi kendaraan, mekanik opsional, keluhan, odometer, item, harga snapshot, subtotal, dan total.
- Daftar dan detail WO, dashboard per role, filter akses mekanik, penugasan mekanik oleh admin.
- Validasi transisi status, timestamp selesai, riwayat perubahan status, koreksi admin dengan alasan.

### P0 — selesaikan alur operasional MVP

**Inventori**

- Catat stok masuk dan penyesuaian dengan jenis transaksi, kuantitas, waktu, pelaku, dan catatan.
- Saat WO diselesaikan, kurangi stok sparepart yang benar-benar digunakan secara atomik; jasa tidak memengaruhi stok.
- Cegah stok negatif; validasi ketersediaan dan tangani dua transaksi bersamaan.
- Sediakan histori stok dan indikator stok minimum. Perubahan item/kuantitas WO perlu membalik atau menyesuaikan pergerakan stok secara tercatat.

**Pembayaran tunai**

- Kasir hanya dapat menerima pembayaran WO selesai dan belum lunas.
- Validasi uang diterima minimal sebesar tagihan; hitung dan simpan kembalian.
- Simpan metode, nominal tagihan, nominal diterima, status, waktu, dan pengguna pencatat secara konsisten pada payment dan WO.
- Cegah pembayaran ganda dengan transaksi database dan pengecekan status terkini.

**Komisi**

- Hitung komisi berdasarkan total jasa WO dan tarif mekanik yang berlaku saat WO diselesaikan.
- Simpan snapshot tarif dan nilai komisi agar perubahan tarif berikutnya tidak mengubah histori.
- Tetapkan perilaku untuk pembatalan, koreksi WO, dan mekanik yang belum ditugaskan.

**Invoice/bukti pembayaran**

- Cetak atau simpan bukti berisi identitas bengkel, nomor/tanggal WO, pelanggan/kendaraan, rincian item, total, pembayaran, dan status.
- Invoice menampilkan snapshot harga serta tidak mengubah transaksi saat dicetak ulang.

### P1 — kontrol dan integrasi

- Midtrans: membuat transaksi, menyimpan referensi, memvalidasi signature webhook, menangani notifikasi idempoten dan status gagal/kedaluwarsa.
- Laporan rentang tanggal untuk WO, pendapatan/pembayaran, jasa dan sparepart, stok, serta komisi; filter dan ekspor CSV.
- Pencarian dan filter WO berdasarkan nomor, plat, status, mekanik, dan tanggal.
- Pengelolaan pembatalan/refund dan audit perubahan data yang berdampak finansial.

## 6. Kebutuhan nonfungsional

- Otorisasi diperiksa di server pada setiap endpoint; jangan mengandalkan penyembunyian tombol di UI.
- Operasi pembayaran, stok, komisi, dan status yang saling terkait memakai transaksi database, validasi kepemilikan, serta perlindungan duplikasi.
- Nilai uang memakai presisi desimal yang konsisten; jangan menggunakan floating point untuk keputusan nominal.
- Password di-hash; login diberi pembatasan percobaan; secret integrasi tidak disimpan di repository.
- UI responsif dan berbahasa Indonesia; tampilkan pesan validasi yang jelas.
- Histori transaksi dapat ditelusuri ke pengguna dan timestamp.

## 7. Kriteria penerimaan MVP

- Admin dapat membuat data master, akun mekanik, WO, dan menetapkan mekanik.
- Kasir dapat menuntaskan pembayaran tunai hanya satu kali; jumlah, kembalian, dan status WO cocok.
- Mekanik hanya dapat melihat WO miliknya dan tidak dapat mengubah WO pengguna lain.
- Perubahan status mengikuti transisi yang diizinkan; koreksi admin mencatat alasan.
- Penggunaan sparepart mengurangi stok satu kali; stok tidak pernah negatif; semua pergerakan dapat ditelusuri.
- WO selesai menyimpan nilai komisi berdasarkan aturan yang disepakati dan tarif snapshot.
- Invoice menampilkan data WO dan pembayaran yang sama dengan catatan tersimpan.
- Test feature mencakup jalur sukses, validasi, akses role, duplikasi, transaksi bersamaan, dan kasus gagal untuk stok serta pembayaran.
- Instalasi bersih, migrasi/seeder, aset UI, konfigurasi environment, backup dasar, dan panduan rilis terdokumentasi.

## 8. Ukuran keberhasilan

- Seluruh WO baru dicatat melalui aplikasi dan memiliki status serta penanggung jawab yang dapat ditelusuri.
- Tidak ada selisih stok akibat penggunaan WO yang tidak tercatat.
- Pembayaran duplikat dan saldo negatif ditolak oleh server.
- Pemilik dapat menghasilkan rekap periode tanpa menjumlahkan catatan manual.
- Feature test jalur inti berjalan lulus pada lingkungan pengembangan dan CI.

## 9. Asumsi dan keputusan yang masih perlu ditetapkan

- Komisi dihitung dari nilai jasa sebelum diskon; tarif yang digunakan diambil ketika WO selesai. Jika kebijakan bengkel berbeda, aturan dan snapshot harus disesuaikan.
- Versi pertama mendukung satu pembayaran lunas per WO; cicilan dan refund perlu keputusan tersendiri.
- Perlu ditentukan apakah stok dikurangi saat status `selesai` atau pada tahap pemakaian/serah terima part. Rekomendasi awal: ketika WO diselesaikan, dalam transaksi yang sama.
- Format nomor invoice, identitas bengkel, zona waktu, retensi data, dan format ekspor perlu ditetapkan sebelum rilis.
- Dokumen ini disusun dari keadaan kode saat ini dan daftar progres pemilik proyek; aturan bisnis yang belum tegas ditandai sebagai asumsi.
