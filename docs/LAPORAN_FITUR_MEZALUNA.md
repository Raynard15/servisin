# Laporan Fitur untuk Mezaluna

## Ringkasan

Dokumen ini menjelaskan fitur yang masuk pada commit `a576c0a` (`fitur: tambah laporan operasional dan nota tunai (Mezaluna)`). Cakupannya hanya laporan operasional, nota WO, dan perapian input pembayaran tunai yang ikut dalam commit tersebut.

Tidak ada tabel atau migration baru. Implementasi memakai tabel `work_orders`, `work_order_items`, `payments`, dan `mechanics` yang sudah ada.

## Struktur folder dan file

```text
app/
└── Http/Controllers/
    ├── ReportController.php        # Query laporan dan ringkasan angka
    └── WorkOrderController.php     # Nota WO dan penerimaan pembayaran tunai

public/
└── css/servisin-ui.css             # Tampilan ringkasan laporan dan info kembalian

resources/views/
├── layouts/app.blade.php           # Menu Laporan dan formatter input uang
├── reports/index.blade.php         # Filter, kartu ringkasan, tabel laporan
└── work-orders/
    ├── index.blade.php             # Form bayar tunai dari daftar WO
    ├── show.blade.php              # Form bayar tunai dan tombol Cetak nota
    └── print.blade.php             # Layout nota untuk layar dan printer 80 mm

routes/web.php                      # Route laporan dan nota
```

## 1. Laporan operasional

### Akses dan route

- URL: `/laporan`
- Nama route: `reports.index`
- Controller: `ReportController@index`
- Akses: admin dan kasir
- Link **Laporan** tampil di sidebar admin dan kasir.

### Filter

Laporan memakai metode GET, jadi pilihan filter terlihat di URL dan bisa disimpan sebagai tautan. Filter yang tersedia:

- Tanggal mulai dan tanggal akhir; default dari awal bulan ini sampai hari ini.
- Status servis: antre, dikerjakan, menunggu sparepart, selesai, atau batal.
- Status pembayaran: sudah bayar atau belum bayar.
- Mekanik.

Rentang tanggal diterapkan inklusif dari awal tanggal mulai sampai akhir tanggal akhir. Daftar WO juga dibatasi dengan status, pembayaran, dan mekanik yang dipilih. Hasil tabel dipaginasi 15 WO per halaman; query filter dipertahankan saat pindah halaman.

### Arti kartu ringkasan

Empat kartu dihitung untuk rentang tanggal saja. Filter status, pembayaran, dan mekanik menyaring tabel, tetapi tidak mengubah kartu ringkasan.

| Kartu | Perhitungan |
| --- | --- |
| Jumlah WO pada periode | Jumlah WO berdasarkan `work_orders.created_at`, semua status |
| Nilai WO selesai | Jumlah `grand_total` untuk WO berstatus `selesai` yang dibuat pada periode |
| Pembayaran tunai masuk | Jumlah `payments.paid_amount` untuk pembayaran berstatus `paid` berdasarkan `payments.paid_at` pada periode |
| Tagihan selesai belum dibayar | Jumlah `grand_total` untuk WO selesai dan belum dibayar yang dibuat pada periode |

`paid_amount` adalah uang yang diserahkan pelanggan ke kasir, sehingga termasuk bagian yang kemudian menjadi kembalian. Nilai penjualan/tagihan yang diterima bengkel tersimpan di `payments.amount`. Jika rekap akuntansi harus menghitung pemasukan bersih, gunakan `amount`, bukan `paid_amount`.

### Alur data laporan

1. `ReportController` memvalidasi parameter filter dari request.
2. Query WO periode dibuat berdasarkan `created_at`.
3. Query tabel menambahkan filter pilihan lalu memuat relasi `vehicle` dan `mechanic`.
4. Controller mengirim data ke `resources/views/reports/index.blade.php`.
5. View menampilkan filter, empat kartu ringkasan, tabel WO, dan pagination.

## 2. Nota WO

### Akses dan route

- URL: `/work-orders/{workOrder}/note`
- Nama route: `work-orders.note`
- Method controller: `WorkOrderController::note`
- Mengikuti pemeriksaan akses WO yang sama dengan halaman detail.
- Tombol **Cetak nota** berada di halaman detail WO.

Invoice dan bukti pembayaran sengaja memakai satu route dan satu layout nota. Dokumen menyesuaikan data pembayaran WO:

- Belum dibayar: menampilkan rincian tagihan dan status **BELUM DIBAYAR**.
- Lunas: menampilkan **LUNAS · TUNAI**, uang diterima, kembalian, dan waktu pembayaran.

`resources/views/work-orders/print.blade.php` adalah view mandiri tanpa sidebar aplikasi. Tombol **Cetak nota** memanggil dialog cetak browser. Aturan `@media print` mengatur lebar konten untuk printer nota 80 mm dan menyembunyikan tombol layar.

Isi nota mencakup nomor WO, tanggal, pemilik, kendaraan, mekanik, daftar jasa/sparepart, jumlah, harga satuan, subtotal, total jasa, total sparepart, dan grand total.

## 3. Input pembayaran tunai dan kembalian

Pembayaran bisa dicatat dari dropdown pada daftar WO atau form di detail WO. Keduanya memakai input rupiah yang sama.

### Cara kerja format input

1. Nilai awal ditampilkan dengan titik pemisah ribuan, misalnya `160.000`.
2. JavaScript pada `layouts/app.blade.php` memformat angka yang diketik memakai format Indonesia.
3. Pratinjau di bawah input menampilkan **Kembalian** jika uang cukup atau **Kurang bayar** jika nominal belum cukup.
4. Saat form dikirim, JavaScript menghapus pemisah ribuan. Controller juga menormalisasi titik dan spasi sebagai perlindungan di sisi server.
5. Controller memvalidasi nominal rupiah sebagai bilangan bulat dan menolak pembayaran di bawah total WO.
6. Pembayaran disimpan dalam tabel `payments`, termasuk jumlah tagihan (`amount`), uang diterima (`paid_amount`), kembalian (`change_amount`), metode tunai, status, dan waktu pembayaran. WO kemudian ditandai lunas.

Contoh: tagihan `Rp160.000`, uang diterima `Rp200.000`; pratinjau menunjukkan kembalian `Rp40.000`. Nominal tersebut juga muncul pada nota setelah pembayaran tercatat.

## File yang perlu dipelajari berurutan

1. `routes/web.php` — lihat middleware role dan nama route.
2. `app/Http/Controllers/ReportController.php` — pelajari validasi filter, query, dan agregasi laporan.
3. `resources/views/reports/index.blade.php` — lihat bagaimana query filter dan angka ditampilkan.
4. `app/Http/Controllers/WorkOrderController.php` — pelajari metode `note` dan `payCash`.
5. `resources/views/work-orders/print.blade.php` — pelajari isi nota dan CSS cetak 80 mm.
6. `resources/views/layouts/app.blade.php` — lihat formatter input pembayaran dan navigasi laporan.
7. `resources/views/work-orders/index.blade.php` serta `show.blade.php` — lihat pemakaian input pembayaran di dua halaman.

## Pemeriksaan yang sudah dilakukan

- `php -l` pada controller yang diubah.
- Kompilasi Blade dengan `php artisan view:cache`, lalu menghapus cache dengan `php artisan view:clear`.
- Pemeriksaan route laporan dan nota melalui `php artisan route:list`.
- `git diff --check`.

Pemeriksaan di atas memastikan sintaks, template, dan route dapat dimuat. Pengujian browser dengan transaksi nyata belum dicatat di dokumen ini.
