# TASKS — Implementasi PRINT.CO

**Dokumen acuan:** `prd.md` / PRD PRINT.CO versi terbaru  
**Target implementasi:** Google Antigravity  
**Stack:** Laravel 12, PHP 8.2 (pastikan kompatibilitas dependensi), Blade, Tailwind CSS, Vite, MySQL XAMPP  
**Nama database:** `print_co`  
**Bahasa antarmuka:** Bahasa Indonesia  
**Zona waktu aplikasi:** `Asia/Jakarta`

---

## Instruksi untuk Google Antigravity

1. Kerjakan task sesuai urutan fase dan tandai `[x]` hanya setelah task benar-benar diimplementasikan dan diverifikasi. Jangan menandai selesai hanya karena kode sudah dibuat.
2. Mulai dari **Task 0 — membuat database `print_co` di MySQL XAMPP**. Jangan melewati langkah ini.
3. Baca `prd.md` sebelum mengubah kode. Jika repo/proyek sudah berisi kode, periksa dan pertahankan kode yang masih relevan; jangan membuat proyek Laravel bersarang tanpa alasan.
4. Implementasikan aplikasi yang berfungsi, bukan hanya mockup. Semua tombol, formulir, filter, tautan, status, dan aksi harus memiliki perilaku nyata.
5. Terapkan standar tampilan **clean, modern, mobile-friendly, dan no-slop** dari PRD. Hindari dashboard generik, data palsu di luar seeder demo, placeholder, tombol mati, ikon campur-aduk, gradien/glow dekoratif yang tidak perlu, dan komponen tanpa fungsi.
6. Gunakan fitur inti Laravel (Eloquent, migrations, validation, policies/middleware, CSRF, hashing, storage privat, transaksi database) kecuali ada alasan teknis yang jelas untuk pilihan lain.
7. Jangan menghapus data atau menjalankan perintah destruktif seperti `migrate:fresh` pada database berisi data tanpa persetujuan eksplisit. Untuk setup baru, gunakan `migrate`.
8. Akun contoh hanya untuk lingkungan lokal/demo. Jangan membuat kredensial demo aktif secara default pada produksi.
9. Setelah setiap fase, jalankan pemeriksaan yang relevan, perbaiki error, dan catat hasilnya. Jika terhalang konfigurasi lokal yang tidak dapat diakses, jelaskan blocker dan berikan instruksi manual yang tepat; jangan mengklaim task sudah berhasil.

---

## Fase 0 — Buat database MySQL XAMPP terlebih dahulu

### Task 0.1 — Siapkan MySQL XAMPP
- [ ] Buka XAMPP Control Panel.
- [ ] Jalankan service **MySQL** dan pastikan statusnya aktif. Apache boleh dijalankan jika phpMyAdmin pada instalasi lokal memerlukannya.
- [ ] Buka `http://localhost/phpmyadmin`.
- [ ] Pastikan koneksi ke server MySQL berhasil sebelum melanjutkan.

### Task 0.2 — Buat database aplikasi
- [ ] Pada phpMyAdmin, buka tab **SQL** dan jalankan perintah berikut:

```sql
CREATE DATABASE IF NOT EXISTS `print_co`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

- [ ] Pastikan database bernama `print_co` muncul di daftar database.
- [ ] Jangan membuat tabel secara manual di phpMyAdmin; struktur tabel akan dibuat dan dilacak menggunakan Laravel migrations.
- [ ] Jangan menjalankan `DROP DATABASE`, `migrate:fresh`, atau perintah penghapusan lain sebagai bagian dari setup normal.

### Task 0.3 — Catat konfigurasi koneksi lokal
- [ ] Periksa username, password, host, dan port MySQL XAMPP yang benar. Instalasi lokal sering memakai host `127.0.0.1`, port `3306`, username `root`, dan password kosong, tetapi **verifikasi konfigurasi aktual** sebelum menggunakannya.
- [ ] Simpan konfigurasi database hanya dalam `.env`; jangan hardcode kredensial ke kode atau commit `.env` ke Git.

**Kriteria selesai Fase 0:** database `print_co` sudah ada dan bisa dipilih di phpMyAdmin.

---

## Fase 1 — Audit lingkungan dan siapkan proyek

### Task 1.1 — Periksa toolchain
- [ ] Periksa versi PHP CLI dengan `php -v` dan lokasi PHP dengan `where php` pada Windows.
- [ ] Pastikan versi PHP CLI, PHP yang digunakan Apache XAMPP, dan dependensi Laravel konsisten. Jika PHP 8.2 tidak cocok dengan paket yang dipilih, laporkan dan selaraskan lingkungan sebelum melanjutkan.
- [ ] Periksa Composer dengan `composer --version`.
- [ ] Periksa Node.js dan npm dengan `node -v` dan `npm -v`.
- [ ] Periksa ekstensi PHP yang diperlukan Laravel/MySQL, khususnya `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl`, dan `zip` sesuai dependensi yang dipakai.
- [ ] Jika suatu tool belum tersedia, berikan instruksi instalasi spesifik untuk Windows; jangan berpura-pura sudah menjalankannya.

### Task 1.2 — Audit workspace
- [ ] Periksa folder kerja saat ini dan identifikasi apakah proyek Laravel sudah ada.
- [ ] Jika proyek Laravel tersedia, gunakan proyek tersebut dan pertahankan perubahan yang relevan.
- [ ] Jika workspace belum berisi proyek Laravel, buat proyek Laravel 12 pada folder proyek yang dimaksud tanpa menghasilkan folder Laravel bersarang.
- [ ] Pastikan `composer.json` menunjukkan versi Laravel yang ditargetkan dan aplikasi dapat melakukan bootstrap.

### Task 1.3 — Konfigurasi `.env`
- [ ] Salin `.env.example` menjadi `.env` jika belum tersedia.
- [ ] Atur `APP_NAME="PRINT.CO"`, `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://127.0.0.1:8000`, serta `APP_TIMEZONE=Asia/Jakarta` atau mekanisme timezone Laravel yang sesuai.
- [ ] Konfigurasi `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=print_co`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai XAMPP.
- [ ] Jalankan `php artisan key:generate` hanya jika `APP_KEY` belum tersedia; jangan mengganti key aplikasi yang sudah dipakai tanpa alasan.
- [ ] Pastikan `.env` masuk `.gitignore` dan jangan tampilkan rahasia di log atau halaman error.
- [ ] Jalankan `php artisan config:clear` lalu verifikasi koneksi database dengan perintah Laravel yang sesuai.

**Kriteria selesai Fase 1:** proyek Laravel dapat dijalankan dan terhubung ke database `print_co`.

---

## Fase 2 — Fondasi antarmuka dan standar no-slop

### Task 2.1 — Siapkan frontend
- [ ] Gunakan Blade, Tailwind CSS, dan Vite sesuai stack PRD.
- [ ] Pastikan build frontend berjalan dengan dependency dan konfigurasi yang sesuai versi proyek; hindari menambahkan paket yang tidak diperlukan.
- [ ] Buat layout dasar yang konsisten untuk halaman publik, autentikasi, pelanggan, pegawai, dan admin.

### Task 2.2 — Terapkan design system PRINT.CO
- [ ] Terapkan token desain terpusat: primary blue `#2563EB`, deep navy `#0F172A`, background `#F8FAFC`, surface `#FFFFFF`, border `#E2E8F0`, serta warna semantik success/warning/danger yang konsisten.
- [ ] Tetapkan satu keluarga ikon yang konsisten; jangan mengganti ikon dengan emoji.
- [ ] Tetapkan skala tipografi, spasi, ukuran kontrol, radius, border, fokus, dan elevasi melalui komponen/token yang dapat digunakan ulang.
- [ ] Gunakan sidebar desktop dan pola navigasi mobile yang sesuai; navigasi harus mudah digunakan pada layar kecil.
- [ ] Buat komponen reusable untuk tombol, input, select, textarea, badge status, alert, modal/confirmation, tabel, pagination, empty state, loading state, dan error state.
- [ ] Pastikan fokus keyboard terlihat, label input jelas, pesan error dapat dipahami, dan status tidak dibedakan berdasarkan warna saja.
- [ ] Gunakan animasi secukupnya, hormati `prefers-reduced-motion`, dan hindari gradient, glow, glassmorphism, shadow, atau radius berlebihan.
- [ ] Jangan menampilkan statistik atau chart palsu ketika belum ada data; tampilkan empty state yang tepat.

### Task 2.3 — Periksa responsivitas
- [ ] Uji halaman utama pada viewport 360 px, 768 px, 1024 px, dan 1440 px.
- [ ] Pastikan tidak ada horizontal overflow yang tidak disengaja.
- [ ] Pastikan tabel pada layar kecil menggunakan strategi yang dapat digunakan (responsive table, scroll container yang jelas, atau tampilan kartu yang sesuai).
- [ ] Pastikan menu, dialog, form, tabel, dan tombol dapat digunakan dengan mouse, sentuhan, dan keyboard.

**Kriteria selesai Fase 2:** seluruh layout inti menggunakan sistem desain yang konsisten dan responsif, bukan sekadar template statis.

---

## Fase 3 — Database schema, migration, dan data awal

### Task 3.1 — Rancang dan buat migrations
- [ ] Buat migrations dengan foreign key, indeks, unique constraint, dan aturan penghapusan yang menjaga integritas data.
- [ ] Buat tabel `users` dengan `name`, `email` unik, `password`, `role` (`admin`, `employee`, `customer`), status aktif/nonaktif, `last_login_at` bila diperlukan, `remember_token`, dan timestamps.
- [ ] Buat `customer_profiles` terkait ke `users` untuk nomor telepon dan alamat opsional.
- [ ] Buat tabel `services` untuk nama, kategori, deskripsi, satuan, harga dasar decimal, dan status aktif.
- [ ] Buat tabel `service_options` dan/atau `service_prices` untuk opsi ukuran kertas, warna, jenis kertas, cetak satu sisi/bolak-balik, finishing, serta tambahan harga. Pilih struktur yang benar-benar dipakai oleh kalkulasi; hindari tabel duplikat tanpa tujuan.
- [ ] Buat tabel `inventory_items` untuk SKU, nama, kategori kertas/ATK, satuan, stok saat ini, stok minimum, dan status aktif.
- [ ] Buat tabel `inventory_movements` untuk tipe mutasi, jumlah, saldo sebelum/sesudah, alasan, actor, referensi pesanan, dan waktu.
- [ ] Buat tabel `orders` untuk nomor unik, pelanggan, status pesanan, status pembayaran, metode pembayaran, subtotal, total, catatan, serta timestamps penting.
- [ ] Buat tabel `order_items` untuk layanan, snapshot nama/harga, kuantitas yang ditagihkan, jumlah halaman/salinan, opsi yang dipilih, dan subtotal.
- [ ] Buat tabel `order_files` untuk nama asli, nama penyimpanan acak, MIME type, ukuran, disk/path privat, uploader, dan relasi ke pesanan.
- [ ] Buat tabel `order_materials` untuk kebutuhan bahan per pesanan dan penanda apakah pengurangan stok telah dilakukan.
- [ ] Jika dibutuhkan untuk konfigurasi konsumsi bahan per layanan, buat tabel pemetaan layanan-ke-bahan agar pemakaian dapat dikonfigurasi; jika tidak bisa dihitung otomatis, sediakan konfirmasi jumlah bahan oleh pegawai sebelum mulai diproses.
- [ ] Buat tabel `payment_proofs` untuk metode, file bukti privat, status, alasan penolakan, pemeriksa, waktu pemeriksaan, dan riwayat unggahan.
- [ ] Buat tabel `notifications` untuk notifikasi internal yang ditampilkan di dashboard pelanggan.
- [ ] Buat tabel `activity_logs` untuk pelaku, aksi, entitas, perubahan relevan, dan waktu.
- [ ] Gunakan decimal untuk uang dan jumlah stok yang membutuhkan pecahan; jangan menggunakan float untuk uang.
- [ ] Gunakan tipe status yang konsisten dan validasi transisi status di level aplikasi.

### Task 3.2 — Buat model dan relasi Eloquent
- [ ] Buat model untuk setiap entitas dan relasi `belongsTo`, `hasMany`, atau relasi lain yang sesuai.
- [ ] Tambahkan casts untuk decimal, boolean, tanggal, dan JSON opsi yang diperlukan.
- [ ] Tentukan `$fillable`/mass assignment secara eksplisit dan aman.
- [ ] Jangan simpan detail rahasia atau password mentah ke log.

### Task 3.3 — Buat seed data demo yang aman dan idempotent
- [ ] Buat seeder untuk layanan awal yang relevan, misalnya Print, Fotokopi, Scan, Jilid, dan Laminasi; tandai data sebagai data awal/demo dan izinkan admin memperbaruinya.
- [ ] Buat seeder inventori demo dengan beberapa jenis kertas dan ATK serta stok awal non-nol sehingga fitur stok dapat langsung diuji.
- [ ] Buat `DemoUserSeeder` dengan akun demo di bawah ini; gunakan `Hash::make()`/hasher Laravel dan `updateOrCreate()` atau pola idempotent yang tidak menduplikasi akun saat seeder dijalankan ulang.
- [ ] Batasi pembuatan akun demo hanya untuk lingkungan `local` dan/atau flag `PRINTCO_SEED_DEMO_USERS=true`; akun demo tidak boleh otomatis dibuat pada production.
- [ ] Tambahkan `PRINTCO_SEED_DEMO_USERS=true` pada `.env` lokal saja, dokumentasikan risikonya, dan pastikan konfigurasi default produksi tidak mengaktifkan seeder demo.
- [ ] Buat seeder data demo dengan nama dan email domain lokal yang jelas; data contoh tidak boleh menyerupai pelanggan nyata.

**Akun demo untuk login lokal**

| Role | Nama | Email | Password awal |
|---|---|---|---|
| Admin | Admin PRINT.CO | `admin@printco.local` | `PrintCoAdmin#2026` |
| Pegawai | Pegawai PRINT.CO | `pegawai@printco.local` | `PrintCoPegawai#2026` |
| Pelanggan | Pelanggan Demo | `pelanggan@printco.local` | `PrintCoPelanggan#2026` |

- [ ] Pastikan pelanggan demo memiliki `customer_profiles`.
- [ ] Catat akun demo di README atau dokumen setup lokal. Jangan menampilkan password demo di UI produksi.
- [ ] Pastikan pelanggan bisa login, admin bisa mengakses dashboard admin, dan pegawai bisa mengakses dashboard operasional.

### Task 3.4 — Jalankan migration dan seeder
- [ ] Jalankan `php artisan migrate` pada database `print_co`.
- [ ] Jalankan seeder dengan pola yang aman, misalnya `php artisan db:seed`, setelah konfigurasi demo lokal dipastikan benar.
- [ ] Periksa tabel dan data awal melalui phpMyAdmin atau query yang aman.
- [ ] Jangan gunakan `migrate:fresh` pada database berisi data.

**Kriteria selesai Fase 3:** struktur database terbentuk dengan migration, data awal tersedia, serta tiga akun demo bisa ditemukan di tabel `users` dengan password ter-hash.

---

## Fase 4 — Autentikasi, role, dan keamanan akses

### Task 4.1 — Autentikasi
- [ ] Implementasikan login, logout, registrasi pelanggan, dan reset password sesuai kemampuan lingkungan pengembangan.
- [ ] Simpan password menggunakan hashing Laravel, bukan plaintext.
- [ ] Terapkan validasi server dan CSRF pada formulir.
- [ ] Terapkan rate limiting pada login dan endpoint sensitif.
- [ ] Perbarui `last_login_at` setelah login berhasil jika kolom tersedia.
- [ ] Akun nonaktif tidak dapat login.

### Task 4.2 — Otorisasi berbasis role
- [ ] Implementasikan middleware/policy untuk `admin`, `employee`, dan `customer`.
- [ ] Jangan menerima role dari formulir registrasi publik; akun yang baru mendaftar harus selalu menjadi `customer`.
- [ ] Hanya admin yang dapat membuat atau mengubah akun pegawai dan hak akses.
- [ ] Hanya admin yang dapat mengubah harga standar layanan.
- [ ] Batasi pegawai ke fungsi operasional yang disetujui, seperti mengelola pesanan, memverifikasi pembayaran bila diberi izin, dan memutasi stok sesuai izin.
- [ ] Pelanggan hanya boleh membaca atau mengubah profil, pesanan, bukti, file, dan notifikasi miliknya sendiri.
- [ ] Tambahkan tes IDOR: ubah ID di URL/API tidak boleh membuka data pelanggan lain.

### Task 4.3 — Halaman autentikasi
- [ ] Buat halaman login dan registrasi yang responsif dan sesuai design system.
- [ ] Tampilkan error validasi yang spesifik namun tidak membocorkan informasi sensitif.
- [ ] Setelah login, arahkan pengguna ke dashboard sesuai role.
- [ ] Sediakan logout yang benar-benar mengakhiri sesi dan meregenerasi token sesi sesuai praktik Laravel.

**Kriteria selesai Fase 4:** ketiga akun demo dapat login dan tidak bisa mengakses halaman di luar hak akses masing-masing.

---

## Fase 5 — Dashboard dan master data

### Task 5.1 — Dashboard berdasarkan role
- [ ] Buat dashboard admin yang menampilkan data sungguhan: pesanan per status, transaksi/penjualan sesuai definisi, pembayaran menunggu verifikasi, stok minimum, dan pesanan terbaru.
- [ ] Buat dashboard pegawai yang menonjolkan antrean pesanan, pembayaran yang menunggu pemeriksaan, serta pekerjaan yang perlu ditangani.
- [ ] Buat dashboard pelanggan yang menampilkan pesanan aktif, status pembayaran, notifikasi, dan riwayat pesanan.
- [ ] Gunakan empty state saat belum ada transaksi; jangan mengisi statistik palsu.
- [ ] Pastikan query dashboard efisien dan menggunakan agregasi database bila sesuai.

### Task 5.2 — Profil dan data pelanggan
- [ ] Implementasikan profil pelanggan dan penyuntingan data yang diperbolehkan.
- [ ] Buat halaman daftar pelanggan untuk admin serta pegawai yang memiliki izin.
- [ ] Tambahkan pencarian berdasarkan nama, email, dan/atau nomor telepon, dengan pagination.
- [ ] Tampilkan riwayat pesanan pelanggan kepada role yang diizinkan.

### Task 5.3 — Layanan dan harga
- [ ] Buat CRUD layanan untuk admin dengan validasi.
- [ ] Buat pengelolaan opsi dan aturan harga yang digunakan dalam kalkulasi.
- [ ] Validasi harga harus berupa nilai non-negatif dan disimpan sebagai decimal.
- [ ] Layanan nonaktif tidak dapat digunakan untuk membuat pesanan baru, tetapi nama/harga pada transaksi lama tetap utuh.
- [ ] Simpan snapshot nama layanan dan harga pada `order_items`.
- [ ] Pastikan pegawai dan pelanggan tidak dapat mengubah harga standar melalui URL atau request langsung.

**Kriteria selesai Fase 5:** masing-masing role melihat dashboard relevan dan admin bisa mengelola master layanan/harga.

---

## Fase 6 — Inventori kertas dan ATK

### Task 6.1 — Manajemen stok
- [ ] Buat halaman daftar inventori dengan pencarian, filter kategori, pagination, satuan, stok saat ini, dan penanda stok minimum.
- [ ] Buat formulir tambah item dan edit item yang hanya tersedia untuk role berizin.
- [ ] Buat fungsi stok masuk, penyesuaian, dan catatan alasan.
- [ ] Simpan semua mutasi dalam `inventory_movements`, termasuk saldo sebelum dan sesudah serta pelaku.
- [ ] Tampilkan riwayat mutasi per item.
- [ ] Cegah perubahan stok yang tidak valid, termasuk jumlah negatif jika tidak dimaksudkan oleh tipe mutasi.
- [ ] Buat notifikasi visual stok minimum di dashboard admin/pegawai.

### Task 6.2 — Aturan pemakaian bahan
- [ ] Gunakan kertas dalam satuan lembar dan ATK dengan satuan masing-masing.
- [ ] Sediakan konfigurasi konsumsi bahan per layanan bila kuantitas dapat dihitung dari opsi/kuantitas pesanan.
- [ ] Jika konsumsi tidak bisa disimpulkan dengan aman, minta pegawai mengonfirmasi bahan dan jumlah yang akan digunakan sebelum mengubah pesanan ke Diproses.
- [ ] Tampilkan bahan yang diperlukan dan jumlahnya agar pegawai dapat memeriksa sebelum memulai produksi.

**Kriteria selesai Fase 6:** stok masuk/keluar dapat ditelusuri, stok minimum terlihat, dan setiap perubahan manual memiliki alasan dan pelaku.

---

## Fase 7 — Pemesanan dan unggah file pelanggan

### Task 7.1 — Formulir pemesanan
- [ ] Buat halaman pelanggan untuk membuat pesanan baru setelah login.
- [ ] Sediakan layanan aktif dan opsi yang sesuai dengan layanan terpilih: ukuran kertas, warna/hitam-putih, jumlah salinan, jenis kertas, rentang halaman, satu/dua sisi, dan finishing sesuai konfigurasi.
- [ ] Dukung format file PDF, DOCX, JPG/JPEG, dan PNG dengan batas maksimal 20 MB per file.
- [ ] Validasi ekstensi, MIME type, ukuran, dan input form pada server; jangan hanya mengandalkan validasi browser.
- [ ] Simpan file memakai nama acak di disk privat di luar direktori publik.
- [ ] Simpan nama asli dan metadata file di database.
- [ ] Jangan membuat URL publik yang dapat ditebak untuk file pelanggan.
- [ ] Buat endpoint unduh yang memeriksa autentikasi, kepemilikan pesanan, dan role sebelum mengirim file.
- [ ] Tangani kegagalan unggah dengan aman: jangan tinggalkan pesanan setengah jadi atau file yatim tanpa penanganan.

### Task 7.2 — Perhitungan harga
- [ ] Hitung harga di server; jangan pernah mempercayai total yang dikirim browser.
- [ ] Bedakan jumlah halaman yang ditagihkan dari jumlah salinan.
- [ ] Terapkan aturan harga untuk layanan dan opsi berdasarkan konfigurasi admin.
- [ ] Tampilkan rincian subtotal, biaya tambahan yang berlaku, dan total sebelum pelanggan mengonfirmasi pesanan.
- [ ] Simpan snapshot harga, nama layanan, dan opsi pada pesanan agar perubahan harga berikutnya tidak mengubah transaksi lama.
- [ ] Untuk DOCX, jangan menebak jumlah halaman secara tidak akurat; gunakan jumlah/rentang halaman dari pelanggan dan pemeriksaan pegawai.
- [ ] Pastikan jumlah/opsi kosong, nilai negatif, service nonaktif, atau harga tidak valid ditolak.

### Task 7.3 — Simpan pesanan
- [ ] Buat nomor pesanan unik dan mudah dibaca, tanpa menjadikannya pengganti otorisasi.
- [ ] Simpan status awal pesanan `menunggu` dan status pembayaran awal `belum_dibayar`.
- [ ] Simpan detail opsi dan file terkait dengan transaksi database yang sesuai.
- [ ] Tampilkan halaman konfirmasi/rincian pesanan setelah berhasil dibuat.
- [ ] Buat notifikasi dashboard untuk pelanggan saat pesanan berhasil dibuat.

**Kriteria selesai Fase 7:** pelanggan demo dapat membuat pesanan, mengunggah file, melihat total, dan melihat pesanan tersebut di dashboard/riwayatnya.

---

## Fase 8 — Pembayaran transfer/QRIS dan verifikasi manual

### Task 8.1 — Unggah bukti pembayaran
- [ ] Sediakan pilihan metode `transfer bank` dan `QRIS`.
- [ ] Tampilkan instruksi pembayaran yang dapat dikonfigurasi oleh admin (nomor rekening/pemilik rekening atau informasi QRIS), tanpa mengarang informasi rekening aktual.
- [ ] Wajibkan pelanggan mengunggah bukti pembayaran sebelum mengajukan verifikasi.
- [ ] Validasi format, MIME type, dan ukuran bukti; simpan di disk privat.
- [ ] Ubah status menjadi `menunggu_verifikasi` setelah bukti terkirim.
- [ ] Izinkan unggahan bukti baru setelah bukti sebelumnya ditolak, sambil mempertahankan riwayat verifikasi.

### Task 8.2 — Verifikasi pembayaran
- [ ] Buat antrean pembayaran yang menunggu verifikasi untuk admin/pegawai berwenang.
- [ ] Sediakan aksi setujui atau tolak dengan catatan/alasan.
- [ ] Setelah disetujui, ubah status menjadi `terverifikasi` dan catat pemeriksa/waktu.
- [ ] Setelah ditolak, ubah status menjadi `ditolak`, simpan alasan, dan beri notifikasi kepada pelanggan.
- [ ] Ingatkan di antarmuka bahwa bukti harus dicocokkan dengan transaksi nyata; unggahan file tidak otomatis membuktikan dana diterima.
- [ ] Catat semua keputusan pada activity log.
- [ ] Tidak perlu mengintegrasikan payment gateway pada versi pertama.

### Task 8.3 — Kebijakan pembayaran sebelum produksi
- [ ] Buat satu konfigurasi yang jelas dan terdokumentasi untuk menentukan apakah pesanan wajib dibayar/terverifikasi sebelum mulai diproses.
- [ ] Untuk implementasi awal, gunakan perilaku aman **wajib terverifikasi sebelum Diproses** sebagai default lokal, tetapi buat perilaku ini dapat dikonfigurasi melalui konfigurasi aplikasi, bukan hardcode tersebar.
- [ ] Dokumentasikan konfigurasi ini sebagai keputusan operasional yang dapat diubah oleh pemilik PRINT.CO.

**Kriteria selesai Fase 8:** pelanggan dapat mengunggah bukti, petugas berwenang dapat memverifikasi/menolak, status terlihat di kedua dashboard, dan seluruh keputusan tercatat.

---

## Fase 9 — Alur status pesanan dan pengurangan stok otomatis

### Task 9.1 — Implementasikan transisi status
- [ ] Implementasikan status `menunggu`, `diproses`, `selesai`, `diambil`, dan `batal`.
- [ ] Izinkan transisi normal: Menunggu → Diproses/Batal; Diproses → Selesai; Selesai → Diambil.
- [ ] Tolak transisi tidak valid di server, bukan hanya dengan menyembunyikan tombol.
- [ ] Setelah status Diproses, pembatalan harus membutuhkan izin admin dan keputusan eksplisit tentang bahan yang bisa dipulihkan.
- [ ] Pesanan Diambil tidak bisa dibatalkan melalui alur normal.
- [ ] Catat siapa yang mengubah status, waktu, status lama, dan status baru.

### Task 9.2 — Pengurangan stok yang aman
- [ ] Saat transisi pertama kali ke `diproses`, periksa semua bahan yang diperlukan.
- [ ] Jika stok tidak cukup, gagalkan perubahan status dan jelaskan item serta jumlah kekurangannya.
- [ ] Kurangi stok dan ubah status dalam satu transaksi database agar keduanya berhasil/gagal bersama.
- [ ] Gunakan row locking/strategi konkurensi yang sesuai untuk mencegah dua pesanan memakai stok yang sama secara bersamaan.
- [ ] Buat mekanisme idempotensi sehingga request berulang tidak mengurangi stok dua kali.
- [ ] Catat mutasi stok dengan referensi pesanan dan tandai pemakaian pada `order_materials`.
- [ ] Pengembalian stok saat pembatalan tidak dilakukan otomatis tanpa penilaian; catat penyesuaian berdasarkan jumlah bahan yang benar-benar dapat dipulihkan.

**Kriteria selesai Fase 9:** status mengikuti aturan, stok cukup diperlukan untuk produksi, dan pengurangan stok terjadi tepat satu kali.

---

## Fase 10 — Notifikasi dashboard dan riwayat pelanggan

- [ ] Buat notifikasi untuk pesanan baru, bukti pembayaran diunggah, bukti ditolak/disetujui, status pesanan berubah, pesanan selesai/siap diambil, dan pesanan dibatalkan.
- [ ] Tampilkan notifikasi yang belum dibaca dan sediakan aksi menandai sudah dibaca.
- [ ] Pelanggan bisa membuka rincian pesanan dan riwayat pesanan miliknya.
- [ ] Pastikan pemberitahuan untuk data sensitif tidak bocor ke pengguna lain.
- [ ] Tidak perlu menambahkan email, WhatsApp, atau SMS pada versi pertama.

**Kriteria selesai Fase 10:** notifikasi muncul pada akun pemilik yang benar dan aksi status dapat ditelusuri.

---

## Fase 11 — Laporan dan log aktivitas

### Task 11.1 — Laporan
- [ ] Buat laporan penjualan harian.
- [ ] Buat laporan bulanan dengan grafik yang bersumber dari data transaksi nyata.
- [ ] Buat laporan transaksi dan status pembayaran, dengan filter tanggal.
- [ ] Buat laporan stok masuk, stok keluar, penyesuaian, dan stok minimum.
- [ ] Buat laporan layanan terlaris berdasarkan kuantitas/jumlah pesanan dengan definisi yang jelas.
- [ ] Buat ringkasan aktivitas pegawai sesuai hak akses admin.
- [ ] Jangan menghitung pesanan batal sebagai penjualan final.
- [ ] Bedakan nilai pesanan, nilai pembayaran menunggu verifikasi, dan nilai pembayaran terverifikasi; definisinya harus terlihat jelas.
- [ ] Tambahkan pagination/limit atau agregasi untuk menghindari pemuatan seluruh transaksi sekaligus.

### Task 11.2 — Activity log
- [ ] Catat perubahan harga/layanan, akun/hak akses, status pesanan, verifikasi pembayaran, mutasi stok, dan tindakan penting lainnya.
- [ ] Simpan actor, aksi, entitas, ID entitas, waktu, dan ringkasan perubahan yang aman.
- [ ] Jangan menyimpan password, token sesi, atau isi file pribadi ke log.
- [ ] Log tidak dapat diubah atau dihapus oleh pegawai biasa.

**Kriteria selesai Fase 11:** laporan memakai data database sebenarnya dan log memungkinkan admin menelusuri tindakan utama.

---

## Fase 12 — Keamanan unggahan, privasi, dan keandalan

- [ ] Pastikan file pesanan dan bukti pembayaran berada di disk privat, bukan di `public`.
- [ ] Pastikan semua rute unduhan memvalidasi role dan kepemilikan.
- [ ] Pastikan file disimpan dengan nama acak dan tidak dapat dieksekusi sebagai kode.
- [ ] Validasi MIME type dan ekstensi, ukuran maksimal 20 MB per file, serta tangani kegagalan file dengan aman.
- [ ] Tambahkan proteksi terhadap mass assignment, CSRF, SQL injection, XSS, dan akses lintas akun sesuai pola Laravel.
- [ ] Jangan menampilkan stack trace pada halaman pengguna selain lingkungan debug lokal.
- [ ] Pastikan aksi status, pembayaran, dan stok menggunakan transaksi database jika saling terkait.
- [ ] Buat prosedur backup database dan file privat serta petunjuk restore; jangan menyimpan backup di lokasi publik.
- [ ] Dokumentasikan retensi dan penghapusan file. Gunakan kebijakan konfigurabel/terdokumentasi jika durasi spesifik belum ditetapkan pemilik bisnis.
- [ ] Sediakan pesan error yang membantu pengguna tetapi tidak membocorkan rahasia atau detail internal.

---

## Fase 13 — Testing dan quality assurance

### Task 13.1 — Automated tests
- [ ] Tambahkan unit test untuk kalkulasi harga, validasi pilihan cetak, status pesanan, dan kebijakan stok.
- [ ] Tambahkan feature test untuk registrasi/login/logout, pembuatan pesanan, unggahan file, pembayaran, verifikasi, notifikasi, serta laporan.
- [ ] Tambahkan authorization test untuk setiap role.
- [ ] Uji pelanggan tidak dapat mengakses pesanan/file pelanggan lain dengan mengganti ID.
- [ ] Uji pegawai tidak dapat mengubah harga standar atau mengelola akun admin.
- [ ] Uji file format tidak diizinkan, file lebih dari 20 MB, dan akses file tanpa izin.
- [ ] Uji stok cukup, stok kurang, request ganda, dan rollback jika pembaruan pesanan gagal.
- [ ] Uji status tidak valid dan pembatalan setelah proses.
- [ ] Uji laporan untuk rentang tanggal dan pesanan batal.
- [ ] Jalankan `php artisan test` dan perbaiki semua kegagalan relevan.

### Task 13.2 — Visual QA no-slop
- [ ] Tinjau setiap halaman dengan data demo nyata.
- [ ] Pastikan hierarki visual sesuai tugas pengguna dan tidak semua halaman dipaksa memakai kumpulan kartu generik yang sama.
- [ ] Pastikan palet, font, jarak, border, radius, badge, ikon, dan pola komponen konsisten.
- [ ] Pastikan tidak ada teks placeholder, grafik palsu, tombol mati, tautan mati, menu yang tidak berfungsi, atau console error.
- [ ] Periksa default, hover, focus, disabled, loading, success, error, dan empty state yang relevan.
- [ ] Periksa viewport 360, 768, 1024, dan 1440 px.
- [ ] Periksa kontras, keyboard navigation, label form, dan fokus yang terlihat.
- [ ] Pastikan ikon tidak bercampur gaya dan animasi hanya digunakan untuk membantu interaksi.

### Task 13.3 — Uji end-to-end manual
- [ ] Login sebagai admin dan kelola satu layanan, satu item stok, dan satu akun pegawai.
- [ ] Login sebagai pelanggan, buat pesanan demo, unggah file valid, dan unggah bukti pembayaran.
- [ ] Login sebagai pegawai, verifikasi bukti jika memiliki izin, lalu mulai proses pesanan.
- [ ] Verifikasi stok berkurang tepat satu kali, riwayat mutasi tercatat, dan notifikasi pelanggan diperbarui.
- [ ] Ubah pesanan ke Selesai lalu Diambil.
- [ ] Pastikan laporan serta riwayat pelanggan mencerminkan transaksi tersebut.
- [ ] Ulangi skenario dengan stok tidak cukup dan pastikan proses ditolak tanpa perubahan parsial.

**Kriteria selesai Fase 13:** test otomatis lulus dan alur demo end-to-end berhasil tanpa bug penghalang.

---

## Fase 14 — Dokumentasi, cara menjalankan, dan serah terima

- [ ] Buat/Perbarui `README.md` berisi prasyarat, setup Windows/XAMPP, cara membuat database, pengaturan `.env`, migration, seeder, dan cara menjalankan aplikasi.
- [ ] Dokumentasikan perintah dari root proyek, minimal sesuai setup: `composer install`, `npm install`, `npm run build` atau `npm run dev`, `php artisan key:generate` bila diperlukan, `php artisan migrate`, dan `php artisan db:seed`.
- [ ] Jelaskan cara menjalankan server lokal dengan `php artisan serve` dan URL yang digunakan.
- [ ] Cantumkan akun demo lokal dan ingatkan untuk tidak mengaktifkan/menjaga password demo di production.
- [ ] Dokumentasikan cara menjalankan tes, membuat backup, dan memulihkan database/file.
- [ ] Pastikan `storage` dan `bootstrap/cache` dapat ditulis oleh proses PHP sesuai lingkungan.
- [ ] Jangan menambahkan file `.env`, password produksi, bukti pembayaran asli, atau file pribadi ke repository.
- [ ] Catat task yang belum selesai dan alasan teknis/bisnisnya; jangan menyatakan proyek selesai jika masih ada alur utama yang rusak.

---

## Daftar akun demo lokal

Gunakan akun berikut setelah migration dan seeder berhasil. Akun hanya boleh diaktifkan pada lingkungan lokal/demo.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@printco.local` | `PrintCoAdmin#2026` |
| Pegawai | `pegawai@printco.local` | `PrintCoPegawai#2026` |
| Pelanggan | `pelanggan@printco.local` | `PrintCoPelanggan#2026` |

Pastikan ketiga akun memiliki role yang tepat, status aktif, dan password ter-hash. Jangan mengandalkan keamanan email domain `.local`; keselamatan dijaga dengan membatasi seeder ke lingkungan lokal dan menonaktifkan akun demo di production.

---

## Perintah verifikasi dasar

Jalankan dari root proyek Laravel, setelah dependensi dan konfigurasi tersedia:

```bash
php artisan --version
php artisan config:clear
php artisan migrate:status
php artisan migrate
php artisan db:seed
php artisan test
npm run build
```

Jangan menjalankan seeder demo pada production. Jangan gunakan `migrate:fresh` pada database yang berisi data penting.

---

## Definition of Done — PRINT.CO

- [ ] Database `print_co` dibuat di MySQL XAMPP sebelum task implementasi lainnya dimulai.
- [ ] Laravel dapat terhubung ke MySQL; migration dapat dijalankan dengan aman.
- [ ] Tiga akun contoh (admin, pegawai, pelanggan) dapat login di lingkungan lokal.
- [ ] Hak akses ketiga role ditegakkan di server, bukan hanya di tampilan.
- [ ] Pelanggan dapat membuat pesanan dan mengunggah file privat dengan format/ukuran yang ditentukan.
- [ ] Harga dihitung di server dan snapshot transaksi tidak berubah ketika harga master berubah.
- [ ] Bukti pembayaran dapat diunggah, diverifikasi, atau ditolak dengan alasan.
- [ ] Alur status pesanan berfungsi dan stok berkurang satu kali saat pesanan mulai diproses, dengan stok cukup.
- [ ] Dashboard, notifikasi, riwayat, laporan, dan log memakai data aplikasi yang sebenarnya.
- [ ] Tampilan lulus pemeriksaan clean, modern, mobile-friendly, dan no-slop.
- [ ] Tes otomatis relevan lulus; skenario end-to-end berhasil.
- [ ] README menjelaskan instalasi, login demo, test, backup, dan pemulihan.
- [ ] Tidak ada tombol mati, tautan mati, placeholder yang tertinggal, akses file tanpa izin, atau kredensial rahasia yang ter-commit.

**Selesai dokumen tasklist. Implementasi baru dianggap selesai setelah checklist yang relevan diverifikasi, bukan hanya ditandai.**
