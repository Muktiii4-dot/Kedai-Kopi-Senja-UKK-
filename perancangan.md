# ANALISIS SOAL UKK CAFE
**KLIENT: "Kedai Kopi Senja"**

**Kebutuhan Klient**
Klient membutuhkan sebuah sistem manajemen kedai kopi yang terintegrasi dengan aplikasi web untuk pegawai dan aplikasi android untuk pelanggan, dengan pengelolaan stok bahan yang terhubung dengan transaksi penjualan.

**Sistem yang Dibutuhkan Klient**
- Mengelola data menu makanan dan minuman
- Mengelola bahan baku dan resep setiap menu
- Memantau persediaan bahan baku
- Melakukan transaksi pesanan
- Mengelola status pesanan
- Menghitung biaya bahan baku dan keuntungan
- Membuat laporan penjualan
- Memberikan fasilitas pemesanan kepada pelanggan melalui aplikasi android

**Ada 3 role yang diinginkan oleh klient**
1. Kasir
    - Membuat pesanan
    - Melihat daftar menu
    - Mengubah status pesanan
    - Membatalkan pesanan dengan ketentuan tertentu
    - Melihat detail pesanan
    - Melakukan reset password pelanggan
    - Mengubah password akun sendiri

2. Manager
    - Mengelola menu (CRUD)
    - Mengaktifkan dan menonaktifkan menu
    - Mengelola bahan
    - Mengelola rasap
    - Mengatur batas minimum stok bahan
    - mencatat pembelian atau penambahan stok
    - Melihat stok menipis
    - Melihat HPP dan margin
    - Melihat laporan
    - Mengubah password sendiri

3. Pelanggan
    - Login
    - Logout
    - Register
    - Mengubah password
    - Melihat daftar menu
    - Memilih meja
    - Memilih metode pembayaran
    - Membuat pesanan
    - Melihat status pesanan sendiri
    - Melihat struk pesanan sendiri

**Hak Akses Manager Dalam Kelola**
1. Kelola Bahan
    - Menambah bahan baku
    - Melihat daftar bahan baku
    - Mengubah data bahan baku
    - Menghapus bahan baku sesuai relasi dan ketentuan sistem
    - Mengatur batas minimum stok bahan
    - Mencatat pembelian atau penambahan stok

>Satuan dasar yang digunakan pada bahan baku yaitu ml, g, pcs.
>Setiap bahan baku mempunyai data:
- Nama bahan
- Satuan
- Harga persatuan
- Jumlah stok
- Batas minimum stok
>Batas minimum berjalan apabila suatu bahan telah mencapai kurang atau sama dari nilai yang ditentukan. Contoh:
    Susu dibatasi hingga 1000ml
    jumlah susu yang ada hanya 500ml
>Maka sistem akan mendeteksi bahwa bahan menipis dan memberikan informasi.

2. Manajemen Menu
    - Menambah menu
    - Melihat daftar menu
    - Mengedit menu
    - Menghapus menu sesuai aturan relasi
    - Mengaktifkan/menonaktifkan menu

>Jika salah satu menu ada yang dinonaktifkan oleh manager, maka pelanggan/kasir tidak bisa menambahkan menu tersebut kedalam pesanan. Dan jika ada salah satu menu yang belum memiliki resep maka tidak dapat dipesan.

3. Manajemen Resep
    - Memilih menu
    - Menambahkan bahan baku ke resep
    - Menentukan jumlah setiap bahan
    - Mengubah komposisi resep
    - Mengelola hubungan antar menu dan bahan baku

4. Pengelolaan stok dan pembelian bahan baku
Kedai membeli 2 liter susu, maka sistem akan mencatat tanggal pembelian, nama bahan, jumlah pembelian. Stok bahan baku bertambah sesuai jumlah pembelian. Misal: 
    Stok susu yang ada hanya 1000ml
    manager membeli 2 liter susu
maka sistem akan mencatat dan menambahkannya, dan hasil akhirnya susu yang ada akan bertambah menjadi 3000ml

Sistem juga harus mempunyai fitur stok minimum agar ketika bahan yang kurang atau sama dengan batas minimum yang ditentukan maka sistem akan menandai bahan baku tersebut sebagai "stok rendah"

**Hak Akses Kasir dan Pelanggan**
1. Sistem transaksi pemesanan
>Alur sistem pada pemesanan
    1. Pilih menu
    2. Tentukan jumlah
    3. Pilih meja
    4. pilih metode pembayaran
    5. validasi menu dan stok
    6. buat pesanan
    7. tampilkan struk

>Pelanggan hanya boleh memiliki satu pesanan berstatus New/baru pada satu waktu
>Pesanan pelanggan tidak dapat dibatalkan melalui APK
>Sistem harus memiliki stok seluruh menu sekaligus

2. Validasi stok bahan baku saat transaksi
Klien secara khusus meminta sistem agar tidak hanya memeriksa stok satu menu, tetapi juga menghitung total kebutuhan bahan baku dari seluruh item dalam satu transaksi.

Contohnya:

Pelanggan memesan:
- 2 Es Kopi Susu.
- 2 Kopi Gula Aren.
Misalnya, kedua menu menggunakan susu UHT.

Kebutuhan susu dihitung dari gabungan seluruh menu, bukan diperiksa secara terpisah.
Menu	Susu per porsi	Jumlah pesanan	Total
Es Kopi Susu	100 ml	2	200 ml
Kopi Gula Aren	80 ml	2	160 ml
Total kebutuhan			360 ml

Jika stok susu hanya 300 ml, sistem harus menolak seluruh transaksi.

Sistem tidak boleh:
- Membuat sebagian pesanan saja.
- Mengurangi stok sebagian.
- Membiarkan stok menjadi negatif.
- Tetap membuat transaksi meskipun stok tidak cukup.
Sistem harus menampilkan bahan baku yang tidak mencukupi.

Contoh pesan:
Pesanan tidak dapat diproses karena stok Susu UHT tidak mencukupi. Dibutuhkan 360 ml, sedangkan stok tersedia 300 ml.

Jika stok bahan baku tidak cukup untuk membuat satu porsi suatu menu, menu tersebut juga harus otomatis ditandai Habis.

3. Pengelolaan Status pesanan
Setiap pesanan mempunyai 3 status yaitu: new/baru, proses, selesai.
Hanya kasir yang boleh mengubah status.

Kasir tidak boleh langsung mengubah status New menjadi Completed. Pembatalan hanya boleh dilakukan ketika status pesanan masih New.

Jika pesanan dibatalkan:
- Status pesanan menjadi dibatalkan.
- Stok bahan baku yang sebelumnya dikurangi harus dikembalikan.
Jika pesanan sudah berstatus Processing, pesanan tidak boleh dibatalkan.

Manajer dan pelanggan tidak mempunyai hak untuk membatalkan pesanan.

4. Perhitungan harga, biaya layanan, dan pajak
Klien menetapkan dua komponen tambahan:
- Service charge: 5% dari subtotal.
- Pajak: 10% dari subtotal ditambah service charge.
Contoh:
Komponen	Perhitungan	Hasil
Subtotal	Harga seluruh menu	Rp100.000
Service charge	5% × Rp100.000	Rp5.000
Pajak	10% × Rp105.000	Rp10.500
Total		Rp115.500

Struk harus memperlihatkan:
- Daftar menu.
- Jumlah setiap menu.
- Harga setiap menu.
- Subtotal.
- Service charge.
- Pajak.
- Total pembayaran.
- Metode pembayaran.
Metode pembayaran Cash dan QRIS hanya dicatat oleh sistem. Klien tidak meminta integrasi payment gateway.

5. Penyimpanan harga historis pesanan
Klien menginginkan harga menu pada saat transaksi dibuat tetap tersimpan dan tidak berubah meskipun manajer mengubah harga menu di kemudian hari.

Contoh:
- Hari Senin, Es Kopi Susu dijual Rp18.000.
- Pelanggan membeli Es Kopi Susu.
- Hari Selasa, manajer mengubah harga menjadi Rp20.000.
Pesanan hari Senin tetap harus menunjukkan harga Rp18.000.

Artinya, harga jual harus disimpan sebagai snapshot pada detail transaksi.

Hal ini penting agar laporan pendapatan dan struk lama tidak berubah ketika harga menu diperbarui.

6. Perhitungan HPP dan margin keuntungan
Manajer juga membutuhkan fitur untuk mengetahui biaya pembuatan dan keuntungan setiap menu.

Ada dua istilah penting.

HPP (Harga Pokok Penjualan)

HPP dihitung dari total biaya bahan baku yang digunakan untuk membuat satu porsi menu.

Contoh:
Bahan	Biaya
Biji kopi	Rp2.000
Susu UHT	Rp3.000
Gula	Rp500
Es batu	Rp500
HPP	Rp6.000

Margin

Margin nominal yang diminta modul dihitung dari:

Harga jual - HPP.

Jika harga jual Es Kopi Susu Rp18.000 dan HPP Rp6.000:

Margin = Rp12.000.

Manajer harus dapat melihat informasi HPP dan margin, sedangkan kasir tidak boleh mengakses informasi tersebut.

7. Laporan
Manajer membutuhkan laporan untuk melihat hasil operasional kedai.

Modul meminta fitur laporan, terutama informasi penjualan dan pendapatan.

Informasi laporan harus menggunakan data transaksi yang benar, termasuk harga historis pesanan.

Jangan sampai perubahan harga menu membuat laporan transaksi lama ikut berubah.

Modul tidak menetapkan secara rinci semua format laporan, kolom, atau grafik yang harus dibuat. Jadi, bagian visual laporan dapat dirancang berdasarkan data yang memang tersedia tanpa mengarang kebutuhan bisnis tambahan.

8. Integrasi Supplier API
Klien meminta backend mengambil informasi harga bahan baku dari Supplier API.

Ketentuannya:
- API key disimpan di file .env.
- Pemanggilan Supplier API dilakukan dari backend.
- Jika Supplier API tersedia, sistem mengambil harga terbaru.
- Jika Supplier API sedang tidak tersedia atau API key tidak valid, sistem menggunakan harga terakhir yang tersimpan.
- Sistem harus menampilkan tanggal pembaruan harga terakhir.
- Aplikasi harus tetap dapat digunakan meskipun Supplier API bermasalah.
Ada hal khusus: penguji dapat mengganti URL layanan dan API key untuk menguji integrasi.

Jadi, URL dan API key tidak boleh ditanam langsung di kode program.

**Fitur Akun dan Autentikasi Pelanggan**
Pelanggan menggunakan aplikasi Android.

Pelanggan dapat mendaftar menggunakan:
- Nomor telepon.
- Password.
Aturannya:
Ketentuan	Aturan
Nomor telepon	Harus unik
Format nomor	Angka saja
Panjang nomor	Minimal 10 digit
Password	Minimal 8 karakter

Jika kasir melakukan reset password pelanggan, sistem harus memberikan password sementara.

Ketika pelanggan login menggunakan password sementara tersebut, pelanggan wajib mengganti password terlebih dahulu sebelum melanjutkan penggunaan aplikasi.

Pelanggan juga dapat mengubah password sendiri dan logout.

**Fitur Aplikasi Android Pelanggan**
Setelah pelanggan berhasil login, tampilan pertama yang harus muncul adalah daftar menu.