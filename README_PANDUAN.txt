PROJECT TUGAS PHP DASAR - MARKETPLACE NELAYAN (LautKita)

Tema:
Marketplace hasil laut nelayan Pangandaran (LautKita).

========================================================================
DAFTAR HALAMAN
========================================================================

0. index.php
   Halaman utama (dashboard) yang menghubungkan seluruh program.
   Menampilkan ringkasan stok, nilai persediaan, omzet, dan kartu menu.

1. program1_kesegaran_ikan.php
   Materi: if-elseif-else dan foreach.
   Fungsi halaman: menampilkan data ikan, tingkat kesegaran, dan kondisi stok.
   Method: GET (filter kesegaran dan pencarian nama).

2. program2_kalkulator_pendapatan.php
   Materi: operator aritmatika, if-elseif-else, fungsi tanpa parameter dan
   tanpa return value.
   Fungsi halaman: menghitung pendapatan kotor dan bersih nelayan.
   Method: POST.

3. program3_simulasi_transaksi.php
   Materi: operator aritmatika, if-elseif-else, foreach, array, fungsi
   berparameter, return value, parameter default, dan fungsi yang memanggil
   fungsi lain.
   Fungsi halaman: simulasi keranjang dan rincian pembayaran.
   Method: GET (pilih pengiriman) + POST (jumlah pesanan).
   Fitur tambahan: setiap pesanan yang dihitung otomatis disimpan ke riwayat.

4. program4_manajemen_stok.php                    [BARU]
   Materi: CRUD (Create, Read, Update, Delete), validasi form, session,
   flash message, keamanan CSRF, pagination, sorting, filter, dan ekspor CSV.
   Fungsi halaman: menambah, mengubah, mencari, mengurutkan, dan menghapus
   data stok ikan. Data disimpan ke data/ikan.json tanpa database.
   Method: GET (tampil/cari/filter/ekspor) + POST (tambah/ubah/hapus).

5. program5_riwayat_pesanan.php                   [BARU]
   Materi: membaca data JSON, filter tanggal, pencarian, foreach, statistik,
   session, CSRF, dan POST untuk menghapus riwayat.
   Fungsi halaman: menampilkan arsip transaksi dari program 3, total omzet,
   rincian per pesanan, serta filter berdasarkan tanggal dan kata kunci.
   Method: GET (filter/pagination) + POST (hapus riwayat).

Folder pendukung:
- inc/functions.php  : kumpulan fungsi bantu (format rupiah, validasi,
                       pencarian, filter, sorting, pagination, statistik,
                       penyimpanan JSON, session, CSRF, ekspor CSV).
- inc/layout.php     : header, navigasi, flash message, dan footer bersama.
- data/              : tempat file ikan.json dan pesanan.json dibuat otomatis.
                       File .htaccess melindungi folder ini di Apache.

========================================================================
MATERI PHP YANG DITERAPKAN
========================================================================

| Materi                              | Contoh penerapan                          |
|-------------------------------------|-------------------------------------------|
| Variabel & array                    | $daftarIkan, $produkIkan, $keranjang      |
| if / elseif / else                  | status kesegaran, diskon, status stok     |
| foreach                             | menampilkan tabel dan keranjang           |
| Fungsi tanpa parameter/return       | hitungPendapatanNelayan()                 |
| Fungsi berparameter & return value  | hitungSubtotal(), hitungDiskon()          |
| Parameter default                   | hitungSubtotal($harga, $jumlah = 1)       |
| Fungsi memanggil fungsi lain        | hitungTotalPembelian()                    |
| Method GET                          | filter, pencarian, sorting, pagination    |
| Method POST                         | form pendapatan, transaksi, CRUD stok     |
| Validasi input                      | validasiIkan() di program 4               |
| Session & flash message             | notifikasi setelah simpan/hapus           |
| Keamanan CSRF                       | token pada setiap form POST               |
| Baca/tulis file JSON                | data/ikan.json dan data/pesanan.json      |
| Pagination & sorting                | program 4 dan program 5                   |
| Ekspor CSV                          | tombol "Ekspor CSV" di program 4          |

========================================================================
CARA MENJALANKAN (XAMPP)
========================================================================

1. Pastikan XAMPP sudah terpasang.
2. Salin seluruh folder project ini ke dalam folder htdocs.
   Contoh: C:\xampp\htdocs\tugas-php
3. Jalankan Apache dari XAMPP Control Panel.
4. Buka browser dan akses halaman utama:
   http://localhost/tugas-php/index.php

   Halaman lain:
   http://localhost/tugas-php/program1_kesegaran_ikan.php
   http://localhost/tugas-php/program2_kalkulator_pendapatan.php
   http://localhost/tugas-php/program3_simulasi_transaksi.php
   http://localhost/tugas-php/program4_manajemen_stok.php
   http://localhost/tugas-php/program5_riwayat_pesanan.php

CATATAN PENTING:
- Tailwind CSS dimuat melalui CDN, jadi koneksi internet diperlukan agar
  tampilan (styling) muncul dengan benar.
- Data stok dan riwayat pesanan disimpan otomatis sebagai JSON di folder
  data/. Folder ini harus dapat ditulis oleh server.
- Jika muncul pesan "Data gagal disimpan", pastikan folder data/ ada dan
  memiliki izin tulis. Di Linux/macOS jalankan: chmod -R 775 data
- File data/ikan.json dan data/pesanan.json dibuat otomatis saat pertama
  kali halaman dibuka, jadi tidak perlu dibuat manual.
- Jika ingin mengembalikan data contoh, hapus data/ikan.json lalu buka
  program4_manajemen_stok.php kembali.
- Data produk dan transaksi adalah data contoh/simulasi, bukan transaksi
  sungguhan.

========================================================================
ALUR DEMO YANG DISARANKAN
========================================================================

1. Buka index.php, tunjukkan ringkasan dan kartu program.
2. Program 1: coba filter "Sangat Segar" dan cari "Tuna" (GET).
3. Program 2: isi form lalu klik hitung (POST).
4. Program 3: isi jumlah, pilih pengiriman, klik "Hitung total".
   Tunjukkan bahwa pesanan otomatis masuk ke riwayat.
5. Program 4: tambah produk, coba validasi (kosongkan nama), ubah produk,
   cari/filter, lalu hapus produk. Tunjukkan tombol Ekspor CSV.
6. Program 5: tunjukkan pesanan dari langkah 4, buka rincian, coba filter
   tanggal, lalu hapus riwayat.
