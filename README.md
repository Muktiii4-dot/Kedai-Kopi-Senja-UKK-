Kedai Kopi Senja — Sistem Manajemen Kedai
Dokumentasi instalasi, penggunaan, dan pemeriksaan proyek UKK Kedai Kopi Senja.
Catatan status dokumen: README ini disusun berdasarkan source project yang tersedia pada arsip Kedai-Kopi-Senja-UKK-(3).zip, isi perancangan.md, dan informasi pengerjaan yang telah dikonfirmasi. Arsip tersebut belum memuat folder atau file APK dan belum memuat dokumen Lampiran A yang berisi 14 butir penerimaan. Karena itu, bagian APK dan lembar self-check diberi keterangan sesuai bukti yang tersedia, bukan mengarang detail yang belum ada.

1. Ringkasan
Nama sistem: Kedai Kopi Senja — Sistem Manajemen Kedai Kopi.
Kedai Kopi Senja merupakan sistem untuk membantu operasional kedai yang melibatkan Manager dan Kasir melalui aplikasi web, serta direncanakan menyediakan layanan pemesanan bagi Pelanggan melalui aplikasi Android. Masalah utama yang ditangani adalah pengelolaan menu, bahan baku, resep, persediaan, pembelian stok, transaksi, dan laporan yang sebelumnya perlu dicatat serta dihitung secara terpisah. Manager mengelola bahan, menu, resep, pembelian, dan laporan; Kasir membuat pesanan serta memperbarui status pesanan; sedangkan alur pelanggan dirancang agar pelanggan dapat melihat menu dan melakukan pemesanan melalui aplikasi Android. Sistem menghubungkan resep dengan stok bahan sehingga kebutuhan bahan pesanan dapat diperhitungkan, dan menyediakan pencatatan harga historis agar transaksi lama tidak berubah ketika harga menu diperbarui.


2. Teknologi
Bagian	Teknologi	Alasan pemilihan
Bahasa backend	PHP ^8.3	Digunakan untuk logika aplikasi, autentikasi, validasi, transaksi, dan komunikasi API.
Framework backend	Laravel ^13.17	Menyediakan routing, middleware, Eloquent ORM, migration, validasi, dan struktur aplikasi yang terorganisasi.
Database	MySQL (disarankan untuk instalasi lokal proyek)	Menyimpan akun, menu, kategori, bahan, resep, pesanan, pembelian, dan pergerakan stok secara relasional.
Tampilan web	Blade, HTML, Tailwind CSS 4	Blade terintegrasi dengan Laravel; Tailwind membantu membangun tampilan yang konsisten dan responsif.
Interaksi frontend	JavaScript dan Alpine.js 3	Mendukung interaksi antarmuka tanpa menambah framework frontend besar.
Build frontend	Vite 8 dan Node.js/npm	Mengelola proses build aset CSS dan JavaScript.
Dependency PHP	Composer	Menginstal dan mengelola library PHP.
Kontrol versi	Git	Mencatat perubahan source code dan mendukung penyimpanan repositori.
Aplikasi Android	Belum dapat dipastikan dari source yang dikirim	Arsip tidak menyertakan folder /apk, source Android, file APK, atau konfigurasi build Android. Bahasa dan framework APK tidak boleh diasumsikan sebelum source APK tersedia.


3. Cara menjalankan server
Lingkungan yang dituju
Langkah berikut ditulis untuk Windows 10/11 menggunakan PowerShell. Untuk Linux, perintah Laravel dan npm pada umumnya sama, tetapi cara memasang PHP, Composer, Node.js, dan MySQL menyesuaikan distribusi Linux.
3.1. Persiapan perangkat lunak
Pasang terlebih dahulu:
- PHP versi 8.3 atau lebih baru yang kompatibel dengan project.
- Composer.
- MySQL Server dan aplikasi pengelola database (misalnya phpMyAdmin atau MySQL Workbench).
- Node.js dan npm yang kompatibel dengan Vite 8.
- Git.
Pastikan perintah berikut dapat dijalankan di PowerShell:
php -v
composer -V
node -v
npm -v
mysql --version
3.2. Ambil source dari repositori
Clone repositori, lalu masuk ke folder project. Ganti URL contoh di bawah dengan URL repositori milik pemilik project.
git clone <URL_REPOSITORI>
cd Kedai-Kopi-Senja-UKK
Jika source sudah diunduh sebagai ZIP, ekstrak ZIP lalu buka folder project melalui PowerShell.
3.3. Instal dependency
composer install
npm install
3.4. Buat database MySQL
Buat database kosong melalui MySQL, misalnya dengan nama kedai_kopi_senja:
CREATE DATABASE kedai_kopi_senja
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
3.5. Konfigurasi file .env
Salin file contoh menjadi .env:
Copy-Item .env.example .env
Atur bagian aplikasi dan database pada .env. Contoh konfigurasi MySQL lokal:
APP_NAME="Kedai Kopi Senja"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai_kopi_senja
DB_USERNAME=root
DB_PASSWORD=
Sesuaikan DB_PORT, DB_USERNAME, dan DB_PASSWORD dengan konfigurasi MySQL di perangkat masing-masing. Jangan menyalin kredensial database milik perangkat lain.

Buat application key:
php artisan key:generate
3.6. Jalankan migration
php artisan migrate
Perintah tersebut membuat struktur tabel berdasarkan file migration di database/migrations. Jangan menggunakan php artisan migrate:fresh pada database yang berisi data penting karena perintah tersebut menghapus tabel sebelum membuatnya kembali.
3.7. Isi data awal melalui CSV
Template CSV tersedia di:
public/template-csv/bahan.csv
public/template-csv/menu.csv
public/template-csv/resep.csv
Login sebagai Manager, lalu gunakan fitur impor CSV pada halaman pengelolaan bahan, menu, atau resep. Gunakan template yang sesuai sebagai acuan kolom dan format data.

Ketentuan penting berdasarkan implementasi importer:
- File yang diterima berformat CSV atau TXT dengan ukuran maksimal 5 MB.
- Baris yang tidak memenuhi validasi akan dilewati dan dilaporkan.
- Data bahan mendukung satuan masukan kg, g, liter, l, ml, dan pcs; sistem mengonversi satuan ke satuan dasar g, ml, atau pcs.
- Harga harus lebih dari nol.
- Nama bahan atau menu yang sudah ada dapat dilewati agar tidak dibuat sebagai data duplikat.
- Impor resep perlu merujuk bahan dan menu yang tersedia. Periksa kembali kecocokan nama bahan dan kode menu sebelum mengimpor.
- Kolom kode pada template bahan/menu merupakan informasi template; importer pada source yang diperiksa tidak menggunakan kolom tersebut untuk membuat kode supplier atau kode menu.
Urutan yang disarankan: impor bahan terlebih dahulu, kemudian menu, lalu resep. Setelah impor, periksa hasil dan relasi data dari halaman Manager.
3.8. Jalankan seeder data demo
Seeder utama:
php artisan db:seed
Berdasarkan DatabaseSeeder.php, perintah tersebut memanggil:
- UserSeeder untuk akun Manager dan Kasir.
- KategoriSeeder untuk kategori awal Minuman dan Makanan.
- BahanSeeder (saat source diperiksa, method run() masih kosong sehingga tidak menambahkan data bahan).
Akun demo yang dibuat oleh UserSeeder:
Peran	Email	Password sementara
Manager	managerkedai@senja.com	manager123
Kasir	kasirkedai@senja.com	kasir123


Seeder akun pelanggan yang ditambahkan untuk pengujian terpisah dijalankan dengan:
php artisan db:seed --class=CustomerTestSeeder
Seeder pelanggan tersebut membuat lima akun dengan nomor HP dan password uji yang tercantum pada bagian 5. Akun uji. Jalankan seeder pelanggan hanya jika file database/seeders/CustomerTestSeeder.php tersedia di source lokal. Seeder ini tidak dipanggil oleh DatabaseSeeder pada arsip yang diperiksa.
Seeder menggunakan create() untuk akun Manager/Kasir dan akun pelanggan. Hindari menjalankannya berulang kali pada database yang sama tanpa memeriksa data, karena dapat menimbulkan duplikasi atau pelanggaran unique constraint.

3.9. Isi alamat layanan Supplier API dan API key
Tambahkan konfigurasi berikut ke .env:
LAYANAN_URL=https://alamat-layanan-supplier-anda
LAYANAN_API_KEY=isi_api_key_supplier_anda
- LAYANAN_URL adalah alamat dasar layanan Supplier API.
- LAYANAN_API_KEY adalah API key yang diberikan penyedia layanan.
- Backend menambahkan endpoint /harga-bahan saat melakukan permintaan.
- API key dikirim melalui header X-API-Key.
- Jangan menulis API key langsung di source code dan jangan mengunggah .env ke repositori publik.
Setelah mengubah .env, jalankan:
php artisan config:clear
Pastikan URL dan API key yang dimasukkan sesuai dokumentasi layanan Supplier API yang digunakan. Source mengambil harga dari layanan; jika layanan gagal diakses, proses sinkronisasi menampilkan pesan kegagalan dan harga terakhir di database tetap digunakan.
3.10. Build aset dan jalankan server
Untuk build aset frontend:
npm run build
Jalankan server Laravel:
php artisan serve
Buka alamat berikut pada browser komputer:
http://127.0.0.1:8000
Untuk pengembangan frontend dengan Vite, jalankan pada terminal terpisah:
npm run dev


4. Cara memasang APK
4.1. Alat, sumber, dan bantuan pengembangan
ChatGPT digunakan sebagai pendamping untuk diskusi kebutuhan, penjelasan konsep, pemeriksaan error, saran implementasi, dan penyusunan dokumentasi. Saran atau potongan kode perlu diperiksa, disesuaikan dengan struktur project, lalu diuji oleh pengembang. ChatGPT bukan pengganti pengujian aplikasi di perangkat.

Source yang tersedia pada arsip ini tidak menunjukkan teknologi Android yang dipakai. Tidak ada bukti yang cukup untuk menyebut Kotlin, Java, Flutter, React Native, Android Studio, atau alat build tertentu sebagai teknologi APK proyek ini. Cantumkan alat dan teknologi Android yang sebenarnya setelah source APK disertakan.
4.2. Pemasangan APK
Belum dapat dilakukan dari arsip yang diperiksa. Tidak ditemukan folder /apk maupun file berekstensi .apk di dalam arsip. Setelah APK final tersedia, letakkan file APK di folder /apk pada repositori, lalu dokumentasikan nama file dan versi build-nya di bagian ini.

Secara umum, pemasangan APK Android yang telah tersedia dapat dilakukan dengan menyalin file APK ke HP, membuka file tersebut, mengizinkan pemasangan dari sumber yang digunakan jika Android meminta izin, lalu memilih Install. Langkah ini merupakan panduan umum Android, bukan langkah build khusus untuk source APK proyek ini.
4.3. Mengatur alamat server pada APK
APK yang berjalan di HP tidak dapat menggunakan localhost atau 127.0.0.1 untuk menunjuk server Laravel di komputer. Alamat tersebut menunjuk perangkat HP itu sendiri.

Untuk pengujian HP dan komputer pada jaringan Wi-Fi yang sama:
1. Jalankan Laravel agar menerima koneksi dari jaringan lokal, misalnya:
   php artisan serve --host=0.0.0.0 --port=8000
2. Cari alamat IPv4 komputer melalui PowerShell:
   ipconfig
3. Cari alamat IPv4 pada adapter Wi-Fi yang terhubung ke jaringan yang sama, misalnya 192.168.1.10.
4. Atur base URL API pada konfigurasi APK menjadi alamat komputer tersebut, misalnya http://192.168.1.10:8000/api.
5. Pastikan firewall Windows mengizinkan koneksi masuk pada port yang digunakan dan HP serta komputer berada di jaringan yang sama.
6. Uji endpoint dari HP.
Alamat IP di atas hanya contoh. Ganti dengan alamat IPv4 komputer yang sebenarnya. Untuk penggunaan di luar jaringan lokal, gunakan server yang dapat dijangkau melalui internet dan HTTPS. Konfigurasi base URL aktual pada APK belum dapat dituliskan karena source APK tidak ada di arsip.


5. Akun uji
Akun berikut adalah akun demo/pengujian. Ganti password sebelum aplikasi digunakan secara nyata atau dipublikasikan.
5.1. Akun web
Peran	Email	Password sementara
Manager	managerkedai@senja.com	manager123
Kasir	kasirkedai@senja.com	kasir123


5.2. Akun pelanggan untuk pengujian
Lima akun berikut berasal dari seeder CustomerTestSeeder yang dibuat untuk pengujian reset password pelanggan. Login pelanggan menggunakan nomor HP sesuai mekanisme autentikasi pelanggan.
Nama	Nomor HP	Password sementara
Andi	081234567891	andi123
Budi	081234567892	budi123
Citra	081234567893	citra123
Dina	081234567894	dina123
Eko	081234567895	eko123


Catatan: Akun pelanggan tersebut adalah data uji database. Karena APK tidak disertakan pada arsip, keberhasilan login akun tersebut melalui APK belum dapat diverifikasi dari source yang tersedia.


6. Letak berkas
Kebutuhan	Lokasi
Migration database	database/migrations/
Seeder utama	database/seeders/DatabaseSeeder.php
Seeder Manager dan Kasir	database/seeders/UserSeeder.php
Seeder kategori	database/seeders/KategoriSeeder.php
Seeder bahan	database/seeders/BahanSeeder.php
Seeder pelanggan pada source arsip	database/seeders/CustomerSeeder.php
Seeder pelanggan tambahan untuk pengujian lokal	database/seeders/CustomerTestSeeder.php (pastikan file ini ikut dimasukkan ke repositori)
Template impor bahan	public/template-csv/bahan.csv
Template impor menu	public/template-csv/menu.csv
Template impor resep	public/template-csv/resep.csv
Logika impor CSV	app/Http/Controllers/manager/ImportController.php
Layanan Supplier API	app/Services/SupplierPriceService.php
Sinkronisasi harga supplier	app/Http/Controllers/manager/SupplierPriceSyncController.php
Konfigurasi Supplier API	config/services.php dan .env
Route web	routes/web.php
Route API	routes/api.php


Perintah seeder:
# Seeder utama: Manager, Kasir, dan kategori
php artisan db:seed

# Seeder pelanggan untuk uji reset password (jika file tersedia)
php artisan db:seed --class=CustomerTestSeeder
Jumlah migration pada arsip yang diperiksa adalah 27 file. Pertahankan file migration sebagai riwayat pembentukan dan perubahan struktur database; jangan menghapusnya hanya karena tabel atau fitur terlihat jarang digunakan.
7. Keputusan Anda
Keputusan implementasi yang tercermin pada dokumen perancangan dan source project:
1. Satuan bahan baku: sistem menggunakan satuan dasar g, ml, dan pcs. Saat impor CSV, satuan kg dikonversi ke g, sedangkan liter/`l` dikonversi ke ml.
2. Stok minimum: bahan dianggap menipis ketika jumlah stok mencapai atau berada di bawah batas minimum yang ditentukan.
3. Validasi stok gabungan: kebutuhan bahan dari seluruh item pesanan perlu dihitung secara gabungan, sehingga satu bahan yang dipakai beberapa menu tidak hanya diperiksa per item secara terpisah.
4. Harga historis transaksi: harga menu saat pesanan dibuat perlu disimpan pada detail transaksi agar perubahan harga menu tidak mengubah struk dan laporan transaksi lama.
5. Biaya tambahan: spesifikasi perancangan menetapkan service charge 5% dari subtotal dan pajak 10% dari subtotal ditambah service charge.
6. Metode pembayaran: Cash dan QRIS dicatat oleh sistem. Dokumen kebutuhan tidak meminta integrasi payment gateway.
7. Status pesanan: status yang diminta adalah New, Processing, dan Completed. Pembatalan hanya diperbolehkan ketika pesanan masih New; pesanan yang telah Processing tidak dapat dibatalkan.
8. Harga supplier: URL dan API key disimpan di .env, bukan ditanam di source code. Harga terakhir yang tersimpan tetap digunakan ketika layanan supplier tidak dapat diakses.
9. Data awal CSV yang belum rapi: importer membaca header CSV, menormalkan nama kolom, mengabaikan baris kosong, melakukan validasi, dan melaporkan baris yang dilewati. Untuk bahan, satuan dikonversi ke satuan dasar. Nama yang telah ada dilewati agar tidak menambah duplikasi. Sebelum impor, data tetap perlu dibersihkan dan diperiksa, khususnya konsistensi nama bahan yang digunakan dalam resep.
10. Ruang lingkup aplikasi: aplikasi web difokuskan untuk Manager dan Kasir. Pelanggan direncanakan menggunakan aplikasi Android. Pada arsip yang diperiksa, APK belum disertakan sehingga teknologi dan konfigurasi Android belum dapat dinyatakan.
Jika dokumen soal UKK memiliki bagian yang secara eksplisit meminta keputusan bertanda “Anda tentukan sendiri”, cocokkan kembali butir tersebut dengan naskah soal asli. Arsip yang diperiksa memuat perancangan.md, tetapi tidak memuat lampiran keputusan atau Lampiran A secara terpisah.
8. Lembar self-check
Penting: Dokumen Lampiran A yang berisi 14 butir penerimaan tidak ditemukan di dalam arsip. Tabel berikut adalah 14 butir pemeriksaan yang dirangkum dari perancangan.md, bukan salinan resmi Lampiran A. Sesuaikan nama dan urutannya jika naskah Lampiran A asli tersedia. Langkah uji merupakan panduan; status lulus harus ditentukan setelah pengujian pada database dan perangkat yang digunakan.

No.	Klaim / kriteria pemeriksaan	Langkah uji singkat
1	Manager dan Kasir dapat login dengan akun sesuai perannya, dan halaman dibatasi berdasarkan role.	Login dengan akun Manager lalu akses halaman Manager; logout dan login sebagai Kasir; pastikan Kasir tidak dapat membuka route Manager.
2	Manager dapat menambah, melihat, mengubah, dan menghapus bahan baku sesuai aturan relasi.	Buka Kelola Bahan; lakukan tambah, edit, dan hapus pada bahan uji yang tidak sedang terikat transaksi/resep.
3	Sistem menyimpan stok dan batas minimum serta menandai stok yang rendah.	Atur batas minimum bahan; ubah stok hingga sama dengan atau di bawah batas; periksa indikator stok menipis.
4	Manager dapat mengelola menu dan mengaktifkan atau menonaktifkan menu.	Tambah dan edit menu; nonaktifkan salah satu menu; periksa apakah menu tersebut tidak dapat dipilih untuk pesanan baru.
5	Manager dapat membuat dan mengubah resep dengan relasi bahan dan takaran.	Buat resep untuk menu uji; tambahkan beberapa bahan dengan takaran; simpan lalu buka kembali untuk memeriksa relasi.
6	Pembelian atau stok masuk menambah stok bahan sesuai jumlah yang diterima dan tercatat.	Buat transaksi pembelian bahan; catat penerimaan; periksa jumlah stok akhir dan riwayat pergerakan stok.
7	Kasir dapat membuat pesanan dengan beberapa menu, jumlah, meja, dan metode pembayaran.	Login Kasir; buat pesanan uji dengan lebih dari satu menu; periksa detail pesanan dan struk.
8	Validasi stok memperhitungkan total kebutuhan bahan dari seluruh menu dalam satu pesanan.	Buat dua menu uji yang memakai bahan sama; atur stok di bawah total kebutuhan; pastikan pesanan ditolak dan stok tidak berkurang sebagian.
9	Kasir dapat mengubah status pesanan sesuai alur dan aturan pembatalan.	Uji perubahan New ke Processing dan Completed sesuai alur; coba batalkan pesanan New; pastikan pesanan Processing tidak dapat dibatalkan.
10	Pembatalan pesanan New mengembalikan stok bahan yang sebelumnya digunakan.	Catat stok awal; buat pesanan hingga stok berkurang; batalkan saat masih New; pastikan stok kembali sesuai jumlah pemakaian pesanan.
11	Harga jual pada transaksi lama tetap sama meskipun harga menu diubah kemudian.	Buat pesanan; catat harga pada detail transaksi; ubah harga menu; buka kembali pesanan lama dan pastikan harga historis tidak berubah.
12	Manager dapat melihat HPP, margin, dan laporan berdasarkan data transaksi.	Login Manager; periksa HPP dan margin menu; buka laporan dengan rentang tanggal yang mencakup transaksi uji dan cocokkan totalnya.
13	Sinkronisasi Supplier API menggunakan URL dan API key dari konfigurasi serta mempertahankan harga terakhir saat layanan gagal.	Isi LAYANAN_URL dan LAYANAN_API_KEY; jalankan sinkronisasi; periksa harga dan tanggal pembaruan. Uji kegagalan layanan dan pastikan harga tersimpan tidak dikosongkan.
14	Pelanggan dapat mendaftar/login, melihat menu, memesan, melihat status pesanan, dan mengelola password melalui APK.	Setelah APK dan endpoint API tersedia, uji register/login, daftar menu, pembuatan pesanan, riwayat/status pesanan, logout, serta perubahan password. Belum dapat diverifikasi dari arsip ini karena APK tidak disertakan dan controller API pelanggan tidak ditemukan pada source yang diperiksa.


Fitur tambahan / opsional yang ditemukan pada project
- Impor data bahan, menu, dan resep melalui CSV.
- Pencatatan pembelian bahan dan penerimaan stok.
- Riwayat pergerakan stok (stock movements).
- Sinkronisasi harga bahan melalui Supplier API.
- Penyimpanan kode supplier dan tanggal pembaruan harga.
- Akun pelanggan untuk pengujian reset password melalui seeder terpisah.
Fitur di atas merupakan fitur tambahan yang ditemukan pada source atau informasi pengerjaan. Keberhasilan setiap fitur tetap perlu dinilai berdasarkan pengujian aplikasi yang sebenarnya.
9. Belum selesai / keterbatasan
1. APK tidak tersedia pada arsip yang diperiksa. Tidak ada folder /apk, file .apk, atau source Android, sehingga teknologi, proses build, pemasangan spesifik, dan konfigurasi base URL APK belum dapat diverifikasi.
2. Controller API pelanggan belum ditemukan pada arsip. routes/api.php mereferensikan App\Http\Controllers\Api\CustomerApiController, tetapi file controller tersebut tidak ditemukan pada source yang diperiksa. Jika endpoint API pelanggan akan digunakan, pastikan controller dan implementasi terkait dimasukkan serta diuji sebelum dianggap siap.
3. Lampiran A asli belum tersedia. Self-check pada README ini dirangkum dari perancangan.md dan perlu dicocokkan dengan 14 butir resmi pada Lampiran A.
4. Seeder BahanSeeder masih kosong pada arsip yang diperiksa. Data bahan awal perlu diimpor melalui CSV atau dilengkapi melalui seeder yang memang disiapkan untuk demo.
5. Seeder pelanggan tambahan bersifat terpisah. CustomerTestSeeder yang dipakai untuk uji reset password harus ikut disimpan di repositori agar perintahnya dapat dijalankan oleh orang lain. File tersebut tidak tampak pada daftar seeder dalam arsip yang diperiksa.
6. Kredensial demo bersifat sementara. Password yang ditulis pada README hanya untuk pengujian lokal. Jangan gunakan password tersebut pada lingkungan produksi.
7. Supplier API bergantung pada layanan eksternal. Sinkronisasi memerlukan URL, API key, format respons, dan koneksi jaringan yang benar. Jika layanan eksternal bermasalah, proses sinkronisasi tidak dapat mengambil harga baru.
Keterbatasan di atas disimpulkan dari source arsip dan bukan berarti seluruh fitur web yang sudah diuji pengguna pasti gagal. Perbarui bagian ini setelah source terbaru dan hasil uji final dimasukkan ke repositori.
10. Referensi dan Bantuan
Referensi teknis
- Laravel Documentation: https://laravel.com/docs
- Laravel Installation: https://laravel.com/docs/installation
- Laravel Migrations: https://laravel.com/docs/migrations
- Laravel Seeding: https://laravel.com/docs/seeding
- Laravel Routing: https://laravel.com/docs/routing
- Tailwind CSS Documentation: https://tailwindcss.com/docs
- Alpine.js Documentation: https://alpinejs.dev/start-here
- Vite Documentation: https://vite.dev/guide/
- PHP Documentation: https://www.php.net/docs.php
- Composer Documentation: https://getcomposer.org/doc/
- MySQL Documentation: https://dev.mysql.com/doc/
Bantuan penggunaan
Jika instalasi gagal, periksa kembali versi PHP, Composer, Node.js, konfigurasi .env, koneksi database, dan hasil perintah pada terminal. Untuk masalah migrasi, baca pesan error Laravel terlebih dahulu dan pastikan database yang dipakai benar. Jangan membagikan file .env, password, atau API key saat meminta bantuan.
Dokumen: README Kedai Kopi Senja
Tujuan: Panduan instalasi, akun uji, struktur berkas, keputusan implementasi, self-check, dan keterbatasan proyek UKK.


### Alat bantu AI

Selama pengerjaan proyek, pengembang menggunakan alat bantu AI berikut:

- **ChatGPT (OpenAI):** membantu diskusi perancangan fitur, penjelasan konsep Laravel dan Tailwind CSS, analisis error, peninjauan kode, penyusunan langkah implementasi.
- **Claude (Anthropic):** membantu diskusi dan analisis alternatif solusi, memahami kode atau dokumentasi, meninjau implementasi, serta membantu penyusunan dan perbaikan dokumentasi.

AI digunakan sebagai pendamping kerja dan sumber saran. Jawaban, kode, maupun rekomendasi dari AI tetap diverifikasi terhadap dokumentasi resmi, kebutuhan sistem, dan hasil pengujian. Pengembang tetap bertanggung jawab atas keputusan teknis, keamanan, kualitas, dan pengujian akhir aplikasi.

Dokumentasi resmi layanan AI:

- ChatGPT: https://chatgpt.com
- OpenAI Help Center: https://help.openai.com
- Claude: https://claude.ai
- Anthropic Support: https://support.anthropic.com