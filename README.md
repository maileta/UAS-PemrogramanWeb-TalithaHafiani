#UAS Pemrograman Web 2 TALITHA HAFIANI 701250005 - Sistem Manajemen Laundry

Aplikasi web sederhana menggunakan PHP OOP dan Bootstrap.

## Fitur
- Menambah pesanan laundry.
- Menghitung biaya otomatis berdasarkan jenis layanan dan berat.
- Validasi nama, nomor HP, berat, dan jenis layanan.
- Mengubah status: Diproses, Selesai, Diambil.
- Menghapus pesanan.
- Menampilkan ringkasan jumlah transaksi dan pendapatan.

## Cara menjalankan di XAMPP
1. Ekstrak folder `sistem-manajemen-laundry` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dari XAMPP Control Panel.
3. Buka browser: `http://localhost/sistem-manajemen-laundry/`.

Data disimpan dalam session, sehingga bersifat sementara dan dapat hilang saat session browser berakhir.

## Ketentuan tugas
- OOP: class `Laundry` dan `TransaksiLaundry`.
- Object: object `$laundry` dan object `$pesanan`.
- Property: data transaksi pada class `TransaksiLaundry`.
- Method/function: `tambahTransaksi()`, `tentukanHarga()`, `ubahStatus()`, `hapusTransaksi()`, `hitungPendapatanSelesai()`, dan lainnya.
- Encapsulation: seluruh property dibuat `private`, diakses melalui method.
- Logic: validasi nama, nomor HP, berat, layanan, dan status menggunakan `if` serta `switch-case`.
- Perulangan: `foreach` untuk menelusuri transaksi.
- Input: formulir pesanan.
- Proses: validasi dan perhitungan harga.
- Output: daftar pesanan, status, dan ringkasan pendapatan.
