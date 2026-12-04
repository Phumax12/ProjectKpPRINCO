# PRD — PRINT.CO
**Product Requirements Document**  
**Versi:** 1.0  
**Status:** Draft untuk implementasi  
**Tanggal:** 28 Oktober 2026

---

## 1. Ringkasan Produk

**PRINT.CO** adalah aplikasi web untuk mendukung operasional usaha fotokopi dan percetakan. Aplikasi menghubungkan pelanggan, pegawai, dan admin dalam satu sistem untuk mengelola unggahan file, pesanan cetak, harga layanan, pembayaran, persediaan kertas dan ATK, serta laporan operasional.

Aplikasi dirancang dengan tampilan clean, modern, responsif, dan mobile-friendly. Tema utama menggunakan warna biru. Pelanggan wajib login untuk mengirim pesanan dan melihat riwayatnya. Admin mengelola layanan, harga, stok, pengguna, laporan, dan verifikasi pembayaran. Pegawai menangani pesanan dan aktivitas operasional sesuai hak akses yang diberikan.

### 1.1 Tujuan
- Memusatkan pencatatan pesanan dan transaksi dalam satu aplikasi.
- Memudahkan pelanggan mengunggah file dan memantau status pesanan.
- Mengurangi kesalahan pencatatan stok kertas dan ATK.
- Menstandarkan harga layanan agar total pesanan dihitung otomatis.
- Menyediakan riwayat pesanan, pembayaran, dan aktivitas yang dapat ditelusuri.
- Membantu admin memantau penjualan, persediaan, dan layanan terlaris.

### 1.2 Indikator keberhasilan
- Setiap pesanan memiliki nomor unik, pemilik akun, rincian layanan, status, dan total harga.
- Pelanggan hanya dapat melihat pesanan dan file miliknya sendiri.
- Perubahan stok tercatat dalam riwayat stok.
- Pesanan tidak dapat diproses jika stok bahan yang diperlukan tidak mencukupi.
- Pembayaran tidak dianggap terverifikasi sebelum disetujui oleh pengguna berwenang.
- Laporan dapat difilter berdasarkan periode dan menampilkan data yang konsisten dengan transaksi.
- Halaman utama, formulir, tabel, dan alur pesanan dapat digunakan pada desktop maupun perangkat mobile.

---

## 2. Ruang Lingkup

### 2.1 Termasuk dalam versi pertama
1. Autentikasi dan hak akses untuk admin, pegawai, dan pelanggan.
2. Dashboard berbeda sesuai peran.
3. Registrasi dan pengelolaan profil pelanggan.
4. Unggah file pelanggan dengan format PDF, DOCX, JPG/JPEG, dan PNG.
5. Pembuatan pesanan cetak dan pilihan opsi cetak.
6. Pengelolaan jenis layanan dan harga oleh admin.
7. Perhitungan total harga otomatis.
8. Pengelolaan status pesanan.
9. Pembayaran melalui transfer bank atau QRIS dengan unggah bukti pembayaran dan verifikasi manual.
10. Pengelolaan stok kertas per lembar dan ATK berdasarkan satuan masing-masing.
11. Pengurangan stok otomatis saat pesanan mulai diproses.
12. Riwayat stok masuk dan keluar serta peringatan stok minimum.
13. Notifikasi status di dashboard pelanggan.
14. Riwayat pesanan dan layanan pelanggan.
15. Laporan penjualan, transaksi, stok, layanan terlaris, dan aktivitas pegawai.
16. Log aktivitas, validasi unggahan, pembatasan percobaan login, serta prosedur backup.

### 2.2 Tidak termasuk dalam versi pertama
- Payment gateway dengan konfirmasi otomatis.
- Integrasi notifikasi email, SMS, atau WhatsApp.
- Aplikasi Android/iOS native.
- Pelacakan kurir atau pengiriman.
- Konversi otomatis DOCX menjadi PDF atau mesin pratinjau dokumen kompleks.
- Sinkronisasi stok dengan pemasok atau sistem akuntansi eksternal.
- Pengelolaan cabang atau multi-toko.
- Program loyalitas, kupon, dan poin pelanggan.

Fitur di luar ruang lingkup dapat dipertimbangkan pada versi berikutnya.

---

## 3. Pengguna dan Hak Akses

### 3.1 Admin
Admin memiliki hak akses penuh untuk:
- Melihat dashboard dan seluruh data operasional.
- Membuat, mengubah, menonaktifkan, dan mengelola akun pegawai.
- Melihat serta mengelola data pelanggan.
- Membuat dan mengubah layanan, harga, serta opsi cetak.
- Mengelola data stok, satuan, stok minimum, dan penyesuaian stok.
- Melihat seluruh pesanan serta mengubah status sesuai aturan.
- Memverifikasi atau menolak bukti pembayaran dengan alasan.
- Melihat laporan dan log aktivitas.
- Mengelola konfigurasi operasional yang tersedia di aplikasi.

### 3.2 Pegawai
Pegawai dapat, sesuai izin yang diberikan:
- Melihat dashboard operasional.
- Melihat pesanan yang masuk.
- Memeriksa rincian file dan opsi cetak.
- Mengubah status pesanan sesuai alur yang diizinkan.
- Memverifikasi atau menolak pembayaran jika diberi izin.
- Mencatat stok masuk atau penyesuaian jika diberi izin.
- Melihat data pelanggan yang diperlukan untuk menjalankan pesanan.
- Melihat riwayat transaksi operasional.

Pegawai tidak boleh mengubah harga standar layanan, mengelola hak akses admin, atau menghapus log aktivitas.

### 3.3 Pelanggan
Pelanggan wajib memiliki akun dan login untuk:
- Mengelola profil sendiri.
- Mengunggah file dan membuat pesanan.
- Memilih layanan dan opsi cetak yang tersedia.
- Melihat estimasi harga sebelum mengirim pesanan.
- Mengunggah bukti transfer/QRIS.
- Melihat status pesanan dan status pembayaran.
- Melihat riwayat pesanan sendiri.
- Mengakses file miliknya sesuai aturan penyimpanan.

Pelanggan tidak dapat mengakses data, pesanan, atau file milik pelanggan lain.

---

## 4. Alur Utama

### 4.1 Alur pemesanan pelanggan
1. Pelanggan mendaftar atau login.
2. Pelanggan membuka halaman pemesanan.
3. Pelanggan mengunggah file yang didukung dengan ukuran maksimal 20 MB per file.
4. Pelanggan memilih layanan dan opsi cetak yang tersedia.
5. Sistem memvalidasi format, ukuran, pilihan, dan kelengkapan pesanan.
6. Sistem menghitung estimasi total berdasarkan harga yang ditetapkan admin.
7. Pelanggan mengonfirmasi pesanan.
8. Sistem membuat nomor pesanan unik dengan status **Menunggu**.
9. Pelanggan melakukan transfer bank atau pembayaran melalui QRIS sesuai instruksi toko, lalu mengunggah bukti pembayaran.
10. Admin atau pegawai yang berwenang memeriksa bukti dan memperbarui status pembayaran.
11. Pegawai memeriksa pesanan dan ketersediaan stok.
12. Ketika status diubah menjadi **Diproses**, sistem memeriksa stok lalu mengurangi stok bahan sesuai aturan konsumsi.
13. Pegawai menyelesaikan pekerjaan dan mengubah status menjadi **Selesai**.
14. Setelah pesanan diserahkan kepada pelanggan, status diubah menjadi **Diambil**.
15. Pesanan muncul dalam riwayat pelanggan dan laporan yang relevan.

### 4.2 Status pesanan
Status utama:
- **Menunggu** — pesanan telah dibuat dan menunggu pemeriksaan/penanganan.
- **Diproses** — pesanan mulai dikerjakan; stok bahan terkait dikurangi.
- **Selesai** — pekerjaan cetak selesai dan siap diserahkan.
- **Diambil** — pesanan telah diserahkan kepada pelanggan.
- **Batal** — pesanan dibatalkan.

Aturan transisi:
- Menunggu → Diproses atau Batal.
- Diproses → Selesai.
- Selesai → Diambil.
- Pesanan yang sudah Diambil tidak dapat dibatalkan melalui alur normal.
- Pembatalan setelah status Diproses memerlukan izin admin dan prosedur penyesuaian stok jika bahan tidak dapat dikembalikan.
- Setiap perubahan status harus mencatat pelaku, waktu, status sebelumnya, dan status baru.

### 4.3 Alur pembayaran
1. Pelanggan memilih transfer bank atau QRIS.
2. Pelanggan mengunggah bukti pembayaran.
3. Status pembayaran menjadi **Menunggu Verifikasi**.
4. Admin/pegawai berwenang menyetujui atau menolak bukti.
5. Jika ditolak, alasan penolakan ditampilkan kepada pelanggan dan pelanggan dapat mengunggah bukti baru.
6. Jika disetujui, status pembayaran menjadi **Terverifikasi**.

Status pembayaran:
- Belum Dibayar
- Menunggu Verifikasi
- Terverifikasi
- Ditolak

Verifikasi dalam versi pertama bersifat manual. Unggahan bukti bukan bukti bahwa pembayaran telah benar-benar diterima; petugas harus memeriksa pembayaran melalui kanal yang digunakan toko.

---

## 5. Kebutuhan Fungsional

### FR-01 — Autentikasi
- Sistem menyediakan login dan logout.
- Pelanggan dapat mendaftar sebagai pelanggan.
- Akun admin dan pegawai dibuat atau dikelola oleh admin.
- Password disimpan menggunakan hashing aman bawaan Laravel.
- Sistem menerapkan pembatasan percobaan login.
- Pengguna hanya dapat mengakses halaman sesuai perannya.

### FR-02 — Dashboard
Dashboard admin/pegawai dapat menampilkan:
- Jumlah pesanan berdasarkan status.
- Ringkasan penjualan pada periode terpilih.
- Pembayaran yang menunggu verifikasi.
- Stok yang mencapai atau berada di bawah batas minimum.
- Pesanan terbaru.

Dashboard pelanggan menampilkan:
- Pesanan aktif.
- Status pesanan dan pembayaran.
- Notifikasi terbaru.
- Riwayat pesanan.

### FR-03 — Pengelolaan pelanggan
- Admin dan pegawai berizin dapat mencari pelanggan berdasarkan nama, email, atau nomor telepon.
- Profil pelanggan menyimpan informasi kontak yang diperlukan.
- Riwayat pelanggan menampilkan pesanan dan transaksi yang terkait.
- Pelanggan hanya dapat memperbarui profil sendiri, selain data yang dibatasi sistem.

### FR-04 — Pengelolaan layanan dan harga
Admin dapat membuat, mengubah, mengaktifkan, dan menonaktifkan layanan. Data layanan sekurang-kurangnya mencakup:
- Nama layanan.
- Deskripsi.
- Kategori layanan, misalnya print, fotokopi, scan, jilid, atau laminasi.
- Satuan penjualan atau perhitungan.
- Harga dasar.
- Status aktif/nonaktif.

Harga standar hanya dapat diubah admin. Harga dan nama layanan yang digunakan pada pesanan harus disimpan sebagai snapshot pada detail pesanan agar perubahan harga di masa depan tidak mengubah transaksi lama.

### FR-05 — Pemesanan dan opsi cetak
- Pelanggan harus login sebelum membuat pesanan.
- Format file yang didukung: PDF, DOCX, JPG/JPEG, dan PNG.
- Ukuran maksimal unggahan: 20 MB per file.
- Opsi cetak dapat mencakup ukuran kertas, warna/hitam-putih, jumlah salinan, jenis kertas, rentang halaman, cetak satu sisi/bolak-balik, dan finishing.
- Opsi yang muncul harus disesuaikan dengan layanan yang dipilih.
- Sistem membuat nomor pesanan unik.
- Pelanggan dapat melihat rincian pesanan dan estimasi total sebelum konfirmasi.
- Sistem menampilkan pesan validasi yang jelas jika data tidak lengkap atau file tidak valid.

### FR-06 — Perhitungan harga
Sistem menghitung total berdasarkan layanan dan opsi yang dipilih serta harga yang ditetapkan admin.

Rumus konseptual:

`Subtotal item = harga satuan sesuai opsi × kuantitas yang ditagihkan`

`Total pesanan = jumlah seluruh subtotal item + biaya tambahan yang dikonfigurasi`

Ketentuan:
- Harga untuk warna, ukuran, jenis kertas, finishing, dan opsi lain dapat berbeda jika admin mengaturnya.
- Jumlah halaman yang ditagihkan harus dibedakan dari jumlah salinan.
- Sistem tidak boleh menebak jumlah halaman file DOCX secara tidak akurat. Pada versi pertama, jumlah/rentang halaman dapat dikonfirmasi pelanggan dan diperiksa pegawai.
- Semua perhitungan harus dilakukan ulang di server; nilai total dari browser tidak boleh dipercaya.
- Aturan pembulatan dan biaya tambahan harus konsisten.
- Harga final dan rincian kalkulasi disimpan pada pesanan.

### FR-07 — Pengelolaan stok
Sistem mengelola:
- Kertas per lembar.
- ATK berdasarkan satuan yang sesuai, misalnya buah, pak, botol, atau unit.
- Stok awal, stok masuk, stok keluar, penyesuaian, dan stok saat ini.
- Batas stok minimum.
- Riwayat mutasi stok dengan waktu dan pelaku.

Aturan:
- Pengurangan stok otomatis dilakukan ketika pesanan masuk ke status **Diproses**.
- Sebelum status berubah, sistem memeriksa kecukupan stok.
- Jika stok tidak cukup, sistem menolak perubahan status dan menampilkan bahan yang kurang.
- Kebutuhan bahan per pesanan ditentukan oleh aturan pemakaian yang dikonfigurasi. Jika pemakaian tidak dapat dihitung otomatis dari file, pegawai perlu mengonfirmasi jumlah pemakaian sebelum memulai proses.
- Proses perubahan status dan pengurangan stok harus atomik dalam transaksi database untuk menghindari stok berkurang dua kali.
- Sistem mencegah pengurangan stok ganda jika status diproses disimpan ulang.
- Penyesuaian stok manual harus memiliki alasan dan tercatat dalam log.
- Pembatalan setelah proses dimulai tidak otomatis mengembalikan stok tanpa pemeriksaan; admin mencatat bahan yang benar-benar dapat dipulihkan.

### FR-08 — Pembayaran
- Pelanggan dapat memilih transfer bank atau QRIS.
- Pelanggan wajib mengunggah bukti pembayaran.
- Format bukti pembayaran harus divalidasi dan disimpan secara privat.
- Petugas berwenang dapat menyetujui atau menolak bukti dengan alasan.
- Setiap keputusan verifikasi mencatat pelaku dan waktu.
- Status pembayaran ditampilkan di dashboard pelanggan.
- Sistem tidak mengintegrasikan payment gateway pada versi pertama.

### FR-09 — File dan privasi
- File pesanan disimpan pada server lokal.
- File disimpan di lokasi privat di luar direktori publik yang dapat diakses langsung.
- Unduhan dilakukan melalui endpoint terautentikasi yang memeriksa hak akses.
- Nama file asli disimpan sebagai metadata; nama penyimpanan menggunakan nama acak/unik.
- Sistem memvalidasi ekstensi yang diizinkan, ukuran, MIME type, dan isi file sejauh dapat dilakukan.
- File tidak boleh dijalankan sebagai kode.
- Akses file dicatat jika diperlukan untuk audit.
- Kebijakan retensi dan penghapusan file harus dikonfigurasi oleh admin atau ditetapkan sebagai kebijakan operasional.
- File hanya dapat diakses pelanggan pemiliknya dan pegawai/admin yang berwenang.
- Backup harus mencakup file yang masih dibutuhkan serta database terkait.

### FR-10 — Notifikasi dashboard
Sistem membuat notifikasi internal untuk pelanggan saat:
- Pesanan berhasil dibuat.
- Bukti pembayaran diterima, ditolak, atau diverifikasi.
- Status pesanan berubah.
- Pesanan selesai dan siap diambil.
- Pesanan dibatalkan.

Notifikasi versi pertama ditampilkan di dashboard. Email, WhatsApp, dan SMS tidak termasuk.

### FR-11 — Laporan
Admin dapat melihat dan memfilter:
- Penjualan harian.
- Laporan bulanan dan grafik penjualan.
- Riwayat transaksi dan status pembayaran.
- Stok masuk, keluar, penyesuaian, dan stok minimum.
- Layanan paling sering dipesan.
- Aktivitas admin dan pegawai.

Laporan harus memiliki filter tanggal. Total penjualan harus dihitung berdasarkan definisi yang konsisten, dengan transaksi batal tidak dihitung sebagai penjualan. Laporan pembayaran harus membedakan pembayaran yang belum diverifikasi dan yang sudah terverifikasi.

### FR-12 — Log aktivitas
Sistem mencatat tindakan penting, sekurang-kurangnya:
- Login berhasil/gagal yang relevan untuk keamanan.
- Perubahan layanan dan harga.
- Perubahan status pesanan.
- Verifikasi pembayaran.
- Mutasi dan penyesuaian stok.
- Perubahan akun dan hak akses.
- Penghapusan atau perubahan data penting.

Log tidak dapat diedit oleh pegawai biasa.

---

## 6. Aturan Bisnis

1. Pelanggan wajib login untuk membuat pesanan.
2. Pelanggan hanya dapat melihat data dan file miliknya sendiri.
3. Hanya admin yang dapat mengubah harga standar layanan.
4. Total harga dihitung di server menggunakan harga yang tersimpan.
5. Bukti transfer/QRIS wajib diunggah dan harus diverifikasi petugas berwenang.
6. Pesanan hanya boleh mulai diproses jika stok bahan yang diperlukan mencukupi.
7. Stok dikurangi satu kali saat transisi pesanan ke status Diproses.
8. Perubahan harga tidak mengubah harga pesanan yang telah dibuat.
9. Pembatalan dan penyesuaian stok harus memiliki jejak audit.
10. Pesanan berstatus Diambil dianggap telah diserahkan kepada pelanggan.
11. File pelanggan disimpan privat dan tidak boleh memiliki URL publik yang dapat ditebak.
12. Penghapusan file mengikuti kebijakan retensi dan tidak boleh menghilangkan bukti transaksi yang diwajibkan untuk disimpan.
13. Status pesanan dan status pembayaran merupakan dua hal terpisah.
14. Pengguna nonaktif tidak dapat login.
15. Semua tanggal dan waktu operasional ditampilkan dalam zona waktu Asia/Jakarta.

---

## 7. Struktur Database Awal

Nama database: **`print_co`**

Database dan tabel dibuat melalui migration Laravel setelah konfigurasi koneksi MySQL XAMPP tersedia. Aplikasi tidak boleh menganggap database dapat dibuat tanpa izin MySQL yang memadai.

### 7.1 Tabel yang disarankan

| Tabel | Tujuan dan data utama |
|---|---|
| `users` | Nama, email, password hash, role, status akun, waktu login |
| `customer_profiles` | User pelanggan, nomor telepon, alamat opsional |
| `services` | Nama layanan, kategori, deskripsi, satuan, status |
| `service_options` | Opsi layanan, nilai opsi, jenis tambahan harga |
| `service_prices` | Harga layanan/opsi dan masa berlaku jika dibutuhkan |
| `inventory_items` | Nama bahan, SKU, kategori, satuan, stok saat ini, stok minimum |
| `inventory_movements` | Item, tipe mutasi, jumlah, saldo sebelum/sesudah, alasan, pelaku, waktu |
| `orders` | Nomor pesanan, pelanggan, status pesanan, status pembayaran, subtotal, total, waktu |
| `order_items` | Layanan, kuantitas, harga snapshot, subtotal, opsi yang dipilih |
| `order_files` | Pesanan, nama asli, nama penyimpanan, MIME type, ukuran, pemilik, lokasi privat |
| `order_materials` | Pesanan, item stok, jumlah pemakaian, status pengurangan stok |
| `payment_proofs` | Pesanan, metode, lokasi file privat, status verifikasi, catatan, pemeriksa |
| `notifications` | Penerima, isi notifikasi, waktu dibaca |
| `activity_logs` | Pelaku, aksi, entitas, nilai relevan, waktu |
| `password_reset_tokens` | Dukungan reset password |
| `sessions` | Sesi jika menggunakan penyimpanan sesi database Laravel |

### 7.2 Ketentuan relasi dan integritas
- Satu pelanggan dapat memiliki banyak pesanan.
- Satu pesanan dapat memiliki banyak item pesanan dan file.
- Satu pesanan dapat memiliki satu atau lebih bukti pembayaran sesuai kebijakan revisi bukti.
- Satu item stok dapat memiliki banyak mutasi stok.
- Mutasi stok dan detail pemakaian bahan harus terhubung ke pesanan jika berasal dari pesanan.
- Gunakan foreign key, indeks, dan constraint yang sesuai.
- Gunakan tipe desimal untuk nilai uang; hindari floating point.
- Nomor pesanan harus unik.
- Data historis pesanan menyimpan snapshot harga, nama layanan, dan opsi penting.

Struktur di atas adalah rancangan awal. Nama kolom, indeks, kebijakan soft delete, serta aturan cascade ditentukan saat desain migration dan tidak boleh menyebabkan hilangnya catatan transaksi penting.

---

## 8. Persyaratan Antarmuka dan UX

### 8.1 Prinsip visual: clean, modern, dan no-slop
PRINT.CO harus terlihat seperti produk digital yang dirancang dengan sengaja untuk usaha percetakan, bukan template dashboard generik atau antarmuka hasil generasi otomatis tanpa penyuntingan. Istilah **no-slop** dalam PRD ini berarti visual yang konsisten, matang, relevan dengan alur kerja percetakan, fungsional, dan bebas dari dekorasi atau komponen asal tempel.

Prinsip wajib:
- Setiap halaman harus memiliki tujuan yang jelas, hierarki informasi kuat, dan fokus pada tugas utama pengguna.
- Gunakan desain yang sederhana namun bukan kosong atau terlalu polos. Ruang kosong harus membantu keterbacaan dan pemisahan konten.
- Utamakan keterbacaan, konsistensi, dan kecepatan kerja dibanding dekorasi.
- Hindari tampilan yang terasa generik, terlalu padat, terlalu banyak kartu, atau menggunakan pola yang sama tanpa mempertimbangkan isi halaman.
- Jangan menggunakan teks placeholder, angka statistik palsu, grafik dekoratif tanpa data, tombol yang tidak berfungsi, tautan mati, atau konten demo yang terlihat seperti data produksi.
- Gunakan bahasa Indonesia yang natural, konsisten, dan sesuai konteks percetakan. Hindari teks pengisi, label generik seperti “Card Title”, serta pesan kesalahan yang tidak menjelaskan tindakan berikutnya.
- Jangan menggunakan emoji sebagai pengganti ikon antarmuka. Gunakan satu keluarga ikon yang konsisten.
- Hindari gradien mencolok di seluruh halaman, efek glassmorphism yang tidak diperlukan, glow, bayangan berlebihan, animasi dekoratif, elemen melayang, garis hias acak, dan sudut yang terlalu membulat pada semua komponen.
- Efek visual harus mendukung fungsi. Gunakan bayangan, garis batas, warna, radius, dan animasi secara hemat dan konsisten.
- Jangan menampilkan elemen visual yang seolah-olah interaktif apabila tidak memiliki fungsi nyata.

### 8.2 Sistem desain dan token visual
Gunakan design system kecil dan konsisten yang diterapkan pada seluruh halaman melalui konfigurasi Tailwind CSS, CSS variables, atau pendekatan setara.

**Palet dasar yang direkomendasikan:**
- Primary blue: `#2563EB` untuk aksi utama dan elemen merek.
- Deep navy: `#0F172A` untuk judul atau teks utama tertentu.
- App background: `#F8FAFC`.
- Surface: `#FFFFFF`.
- Border: `#E2E8F0`.
- Secondary text: warna abu-abu gelap yang tetap mudah dibaca.
- Success, warning, dan danger menggunakan warna semantik yang konsisten; jangan membedakan status hanya dengan warna.

Warna akhir dapat disesuaikan saat implementasi, tetapi seluruh halaman wajib memakai token yang sama. Hindari memperkenalkan warna baru hanya untuk dekorasi tanpa alasan fungsional. Pastikan teks dan kontrol memiliki kontras yang memadai.

**Tipografi:**
- Gunakan satu keluarga font utama yang mudah dibaca, misalnya Inter dengan fallback system sans-serif.
- Tetapkan skala ukuran dan bobot yang terbatas untuk judul halaman, judul bagian, isi, label, bantuan, dan metadata.
- Hindari terlalu banyak ukuran font, penggunaan huruf kapital penuh, teks terlalu tipis, atau ukuran teks kecil demi menampung lebih banyak informasi.
- Angka penting seperti total transaksi, stok, dan harga harus mudah dipindai serta menggunakan format angka dan mata uang yang konsisten.

**Spasi dan bentuk:**
- Gunakan skala spasi yang konsisten berbasis kelipatan 4 atau 8 piksel.
- Terapkan radius sudut secara konsisten: komponen kecil, input, panel, dan modal tidak boleh memiliki radius acak.
- Gunakan garis batas tipis untuk memisahkan area; bayangan hanya untuk elemen yang benar-benar perlu terangkat dari halaman.
- Atur lebar konten dan jarak antarbagiannya supaya halaman tidak terlalu melebar di monitor besar atau terlalu padat di ponsel.

**Ikon dan aset:**
- Gunakan satu pustaka ikon konsisten, misalnya Lucide, dengan ukuran dan ketebalan garis yang seragam.
- Ikon harus memperjelas fungsi dan dilengkapi label ketika maknanya tidak jelas.
- Jangan memakai gambar stok atau ilustrasi dekoratif tanpa tujuan. Logo PRINT.CO, bila tersedia, harus digunakan konsisten dan tidak dibuat ulang secara berbeda di setiap halaman.

### 8.3 Struktur layout dan pola komponen
**Layout admin dan pegawai:**
- Sidebar desktop yang stabil dengan ikon dan label navigasi; pada layar kecil berubah menjadi drawer atau navigasi yang sesuai.
- Header/topbar memuat konteks halaman, breadcrumb bila bermanfaat, dan akses akun/notifikasi.
- Area konten memiliki judul halaman yang jelas, deskripsi singkat bila diperlukan, serta satu aksi utama yang menonjol.
- Statistik hanya ditampilkan apabila membantu keputusan. Hindari memenuhi dashboard dengan kartu yang mengulang informasi sama.
- Tabel operasional harus mengutamakan keterbacaan, urutan kolom yang logis, pencarian/filter, pagination, dan tindakan per baris yang jelas.

**Layout pelanggan:**
- Alur pemesanan sederhana dan bertahap: unggah file, pilih layanan dan opsi, tinjau rincian/biaya, lalu konfirmasi.
- Tampilkan batas ukuran dan format file sebelum pelanggan mengunggah.
- Jelaskan langkah selanjutnya setelah pesanan dikirim dan setelah bukti pembayaran diunggah.
- Status pesanan harus terlihat jelas pada dashboard dan halaman detail.

**Komponen bersama:**
- Tombol primary, secondary, destructive, dan link dengan gaya serta perilaku yang konsisten.
- Input, select, textarea, upload file, tabel, pagination, badge status, dialog konfirmasi, toast, tab, dan navigasi harus mengikuti sistem desain yang sama.
- Formulir memiliki label yang terlihat, bantuan kontekstual jika diperlukan, validasi, pesan kesalahan dekat dengan kolom, serta ringkasan kesalahan jika formulir panjang.
- Aksi berisiko seperti pembatalan, penyesuaian stok, dan penolakan pembayaran memerlukan konfirmasi atau alasan sesuai kebutuhan.
- Status pesanan dan pembayaran harus dibedakan secara visual dan teks agar tidak tertukar.

### 8.4 Responsivitas
- Desain harus berfungsi pada ponsel, tablet, laptop, dan desktop tanpa horizontal overflow yang tidak diperlukan.
- Pada layar kecil, tabel dapat memakai tata letak adaptif atau scroll horizontal yang disengaja pada area tabel saja; seluruh halaman tidak boleh ikut melebar.
- Tombol utama dan kontrol form harus mudah disentuh dengan jari.
- Sidebar desktop harus berubah menjadi drawer/menu mobile, bukan sekadar mengecilkan semua elemen hingga sulit digunakan.
- Urutan konten pada ponsel mengikuti prioritas tugas, bukan hanya mengecilkan tata letak desktop.
- Uji minimal pada lebar viewport 360 px, 768 px, 1024 px, dan 1440 px.

### 8.5 Status interaksi dan micro-interaction
Setiap komponen interaktif harus memiliki status yang dirancang secara eksplisit, sesuai kebutuhan:
- Default.
- Hover pada perangkat yang mendukung hover.
- Focus yang terlihat saat menggunakan keyboard.
- Active/pressed.
- Disabled.
- Loading atau proses berjalan.
- Success dan error.
- Empty state ketika belum ada data.

Gunakan animasi singkat dan halus hanya jika membantu memahami perubahan, umumnya sekitar 120–200 ms. Sediakan penghormatan terhadap preferensi reduced motion. Hindari animasi berulang atau transisi yang memperlambat penyelesaian tugas. Unggah file, submit pesanan, verifikasi pembayaran, dan perubahan stok harus menampilkan umpan balik yang jelas agar pengguna tidak mengirim tindakan berulang kali.

### 8.6 Empty state, loading, error, dan data nyata
- Halaman tanpa data harus menjelaskan mengapa data belum ada dan menyediakan aksi berikutnya bila relevan.
- Loading state harus sesuai dengan proses yang berjalan; gunakan skeleton hanya ketika membantu dan tidak sebagai hiasan.
- Error state harus menjelaskan masalah dalam bahasa yang mudah dipahami serta tindakan pemulihan yang memungkinkan.
- Gunakan data contoh hanya untuk seeder atau lingkungan demo, dan beri penanda yang jelas. Jangan mencampur data contoh dengan transaksi nyata.
- Grafik dan kartu statistik harus bersumber dari data aplikasi. Jika belum ada data, tampilkan empty state, bukan nilai atau grafik palsu.

### 8.7 Halaman utama
**Umum**
- Login.
- Registrasi pelanggan.
- Lupa/reset password.

**Pelanggan**
- Dashboard pelanggan.
- Buat pesanan.
- Rincian pesanan.
- Unggah bukti pembayaran.
- Riwayat pesanan.
- Notifikasi.
- Profil.

**Pegawai**
- Dashboard operasional.
- Daftar pesanan dan detail pesanan.
- Pemeriksaan pembayaran sesuai izin.
- Pengelolaan stok sesuai izin.
- Riwayat transaksi.

**Admin**
- Dashboard admin.
- Pengelolaan akun dan pelanggan.
- Pengelolaan layanan, opsi, dan harga.
- Pengelolaan stok dan mutasi.
- Pengelolaan pesanan dan pembayaran.
- Laporan dan grafik.
- Log aktivitas.
- Pengaturan operasional.

### 8.8 Aksesibilitas dan kemudahan penggunaan
- Kontras teks dan latar harus memadai, dengan target WCAG 2.1 AA untuk kontras teks dan kontrol penting sejauh memungkinkan.
- Tombol dan input memiliki label yang jelas; kontrol ikon-only harus memiliki accessible name.
- Status tidak hanya dibedakan berdasarkan warna, tetapi juga teks atau ikon yang konsisten.
- Formulir dan dialog dapat digunakan dengan keyboard, dengan fokus yang terlihat dan urutan fokus yang logis.
- Jangan menghapus outline fokus tanpa menggantinya dengan indikator yang jelas.
- Pesan kesalahan menjelaskan masalah dan cara memperbaiki input.
- Struktur heading, label form, dan tabel harus semantik dan konsisten.

---

## 9. Persyaratan Nonfungsional

### NFR-01 — Teknologi
- Backend: Laravel 12.
- Bahasa server: PHP 8.2 atau versi yang kompatibel dengan dependensi Laravel 12 yang dipasang.
- Frontend: Blade dan Tailwind CSS, kecuali implementasi memerlukan pilihan lain yang disepakati.
- Database: MySQL melalui XAMPP untuk pengembangan lokal.
- Lingkungan pengembangan: Windows dan VS Code dapat digunakan.
- Pengelolaan skema: Laravel migrations dan seeders.

### NFR-02 — Kompatibilitas lingkungan
Sebelum instalasi, periksa versi PHP yang aktif di terminal dan web server XAMPP serta ekstensi PHP yang diperlukan. Laravel 12 membutuhkan versi PHP yang sesuai; jika lingkungan PHP 8.2 tidak memenuhi kebutuhan paket atau ekstensi, perbarui konfigurasi PHP agar konsisten. Jangan mengasumsikan versi PHP CLI dan Apache selalu sama.

### NFR-03 — Keamanan
- Gunakan autentikasi dan otorisasi berbasis role/policy/middleware.
- Gunakan proteksi CSRF pada formulir web.
- Validasi input di server.
- Gunakan query builder/Eloquent untuk mengurangi risiko SQL injection.
- Escape output untuk mengurangi risiko XSS.
- Lindungi endpoint unduhan file dengan autentikasi dan otorisasi.
- Jangan menyimpan password dalam bentuk teks biasa.
- Rahasia aplikasi disimpan pada `.env` dan tidak dimasukkan ke version control.
- Gunakan HTTPS pada lingkungan produksi.
- Terapkan pembatasan percobaan login.
- Batasi jenis, MIME type, dan ukuran file unggahan.
- Jangan menaruh file pribadi di direktori `public`.
- Terapkan prinsip hak akses minimum.

### NFR-04 — Kinerja
- Halaman daftar menggunakan pagination.
- Gunakan indeks database untuk kolom pencarian dan relasi yang sering digunakan.
- Hindari memuat semua data transaksi sekaligus.
- Target awal: halaman operasional umum merespons dalam sekitar 2 detik pada data dan lingkungan uji yang wajar; target ini perlu diuji, bukan dianggap sebagai jaminan.

### NFR-05 — Keandalan dan pemulihan
- Operasi pengurangan stok dan perubahan status harus menggunakan transaksi database.
- Backup database dan file dilakukan berkala.
- Prosedur pemulihan backup harus didokumentasikan dan diuji.
- Kegagalan unggah atau pembayaran tidak boleh membuat pesanan tersimpan dalam keadaan setengah jadi.
- Pesan kesalahan kepada pengguna tidak boleh membocorkan stack trace atau rahasia sistem.

### NFR-06 — Privasi dan retensi
- Kumpulkan hanya data pelanggan yang diperlukan.
- Batasi akses terhadap file dan informasi pembayaran.
- Tetapkan durasi retensi file dan proses penghapusan yang aman.
- Simpan data transaksi yang diperlukan untuk audit sesuai kebijakan operasional dan ketentuan yang berlaku.
- Backup juga harus dilindungi karena dapat berisi data pribadi.

### NFR-07 — Kualitas visual dan standar no-slop
- Seluruh halaman harus mengikuti sistem desain PRINT.CO yang sama, termasuk token warna, tipografi, spasi, radius, ikon, komponen, dan pola status.
- Tampilan harus terasa spesifik untuk alur percetakan: unggah file, pilihan cetak, status pesanan, pembayaran, serta persediaan harus menjadi prioritas visual sesuai peran pengguna.
- Tidak boleh ada tombol mati, tautan placeholder, teks pengisi, angka/grafik palsu, ikon campur-aduk, atau elemen dekoratif yang mengganggu fungsi.
- Dilarang menyalin pola dashboard generik tanpa penyesuaian pada tugas pengguna. Setiap kartu, badge, grafik, dan panel harus memiliki tujuan yang jelas.
- Hindari penggunaan gradien, bayangan, border, radius besar, warna aksen, dan animasi secara berlebihan.
- Semua komponen utama harus memiliki state yang sesuai: default, focus, disabled, loading, success, error, serta empty state bila relevan.
- Antarmuka harus lulus pemeriksaan visual manual pada lebar 360 px, 768 px, 1024 px, dan 1440 px.
- Perubahan visual tidak boleh mengurangi keamanan, aksesibilitas, kinerja, atau keterbacaan data operasional.

---

## 10. Database dan Instalasi Lokal

### 10.1 Konfigurasi yang diharapkan
Contoh konfigurasi `.env` untuk MySQL lokal:

```dotenv
APP_NAME="PRINT.CO"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=print_co
DB_USERNAME=root
DB_PASSWORD=
```

Nilai di atas hanya contoh untuk instalasi XAMPP lokal dengan konfigurasi default. Sesuaikan username dan password dengan instalasi pengguna. Jangan gunakan konfigurasi lokal tanpa password pada server produksi.

### 10.2 Pembuatan database dan tabel
- Pastikan MySQL pada XAMPP berjalan.
- Buat database `print_co` melalui phpMyAdmin atau perintah SQL, menggunakan akun yang memiliki izin membuat database.
- Atur `.env` sesuai konfigurasi MySQL.
- Jalankan migration Laravel untuk membuat tabel.
- Jalankan seeder untuk data awal, seperti akun admin awal, kategori layanan, dan contoh layanan bila dibutuhkan.
- Jangan membuat akun admin produksi dengan password default yang tidak diganti.
- Database yang belum ada harus ditangani melalui instruksi setup yang aman; aplikasi tidak boleh mencoba membuat database menggunakan kredensial tanpa izin.

Contoh perintah pengembangan:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
```

Perintah `db:seed` hanya dijalankan jika seeder sudah dibuat dan telah diperiksa. Jangan menjalankan `migrate:fresh` pada database yang berisi data penting karena perintah tersebut dapat menghapus tabel dan data.

### 10.3 Penyimpanan file
- Simpan file pesanan dan bukti pembayaran di disk privat.
- Gunakan Laravel Storage dan konfigurasi disk privat.
- Buat endpoint unduhan yang memeriksa kepemilikan dan role.
- Pastikan folder penyimpanan dan backup memiliki izin akses yang sesuai.
- Siapkan pemeriksaan kapasitas disk karena file disimpan pada server lokal.

---

## 11. Kriteria Penerimaan

### Autentikasi dan hak akses
- [ ] Pelanggan dapat mendaftar, login, dan logout.
- [ ] Admin dapat mengelola akun pegawai.
- [ ] Pelanggan tidak dapat membuka pesanan pelanggan lain dengan mengganti ID pada URL.
- [ ] Pegawai tidak dapat mengubah harga standar jika tidak berwenang.
- [ ] Percobaan login dibatasi sesuai konfigurasi.

### Pesanan dan unggahan
- [ ] File PDF, DOCX, JPG/JPEG, dan PNG yang valid dapat diunggah.
- [ ] File lebih dari 20 MB ditolak dengan pesan yang jelas.
- [ ] Format yang tidak diizinkan ditolak.
- [ ] Pesanan mendapat nomor unik dan status Menunggu.
- [ ] Total harga dihitung di server dan sesuai harga/opsi aktif.
- [ ] Harga historis tidak berubah setelah admin mengubah harga layanan.
- [ ] File hanya dapat diakses pengguna yang berwenang.

### Pembayaran
- [ ] Pelanggan dapat mengunggah bukti pembayaran.
- [ ] Bukti yang menunggu pemeriksaan memiliki status Menunggu Verifikasi.
- [ ] Petugas berwenang dapat menyetujui atau menolak bukti.
- [ ] Penolakan menyertakan alasan yang dapat dilihat pelanggan.
- [ ] Semua keputusan verifikasi tercatat dalam log.

### Stok
- [ ] Stok diperiksa sebelum pesanan mulai diproses.
- [ ] Stok tidak cukup menyebabkan proses ditolak.
- [ ] Stok berkurang tepat satu kali saat pesanan mulai diproses.
- [ ] Mutasi stok menyimpan jumlah, waktu, alasan, dan pelaku.
- [ ] Penyesuaian stok manual memiliki alasan.
- [ ] Pembatalan tidak mengembalikan stok secara otomatis tanpa aturan yang ditetapkan.

### Laporan dan notifikasi
- [ ] Dashboard menampilkan ringkasan yang sesuai dengan data database.
- [ ] Pelanggan menerima notifikasi dashboard ketika status berubah.
- [ ] Laporan dapat difilter berdasarkan tanggal.
- [ ] Pesanan batal tidak dihitung sebagai penjualan final.
- [ ] Stok minimum ditampilkan sebagai peringatan.
- [ ] Aktivitas penting dapat ditelusuri melalui log.

### Tampilan dan standar no-slop
- [ ] Semua halaman mengikuti token warna, tipografi, spasi, radius, ikon, dan komponen yang konsisten.
- [ ] Tampilan terasa dirancang khusus untuk kebutuhan percetakan, bukan template dashboard generik tanpa penyesuaian.
- [ ] Hierarki informasi dan aksi utama jelas; kartu hanya digunakan bila membantu memahami atau mengelompokkan informasi.
- [ ] Tidak ada tombol mati, tautan placeholder, teks pengisi, statistik palsu, grafik dekoratif tanpa data, atau ikon yang tidak konsisten.
- [ ] Gradien, shadow, efek dekoratif, dan animasi digunakan seperlunya serta tidak mengganggu pekerjaan.
- [ ] Komponen menampilkan state interaksi yang sesuai, termasuk focus, disabled, loading, error, success, dan empty state.
- [ ] Halaman berfungsi pada lebar viewport 360 px, 768 px, 1024 px, dan 1440 px tanpa overflow halaman yang tidak disengaja.
- [ ] Navigasi sesuai dengan peran pengguna dan dapat digunakan pada layar kecil.
- [ ] Formulir menampilkan label, validasi, dan pesan kesalahan yang dapat ditindaklanjuti.
- [ ] Tabel memiliki pencarian/filter/pagination sesuai kebutuhan halaman dan tetap terbaca di ponsel.
- [ ] Kontrol dapat digunakan dengan keyboard dan memiliki indikator fokus yang jelas.
- [ ] Dashboard, statistik, dan grafik hanya menampilkan data nyata dari aplikasi atau empty state yang tepat.

---

## 12. Strategi Pengujian

1. **Unit test:** perhitungan harga, validasi opsi, aturan transisi status, dan perhitungan stok.
2. **Feature test:** registrasi, login, pembuatan pesanan, unggah file, unggah bukti pembayaran, verifikasi, dan laporan.
3. **Authorization test:** pelanggan tidak dapat mengakses file/pesanan orang lain dan pegawai tidak dapat menjalankan aksi admin tanpa izin.
4. **Inventory test:** stok cukup, stok tidak cukup, transaksi gagal, pengulangan request, pembatalan, dan pencegahan pengurangan ganda.
5. **Upload test:** format tidak diizinkan, file terlalu besar, nama file berbahaya, dan file privat.
6. **UI test manual:** ukuran desktop, tablet, dan ponsel.
7. **Visual QA no-slop:** periksa konsistensi token desain, hierarki visual, state komponen, tautan/tombol, empty/loading/error state, kualitas data contoh, dan ketiadaan dekorasi generik yang tidak diperlukan.
8. **Backup/restore test:** pulihkan database dan file dari backup untuk memastikan prosedur dapat digunakan.

---

## 13. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Stok berkurang dua kali akibat request berulang | Transaksi database, constraint, dan pencatatan pemakaian stok per pesanan |
| Harga transaksi berubah setelah daftar harga diperbarui | Simpan snapshot harga dan opsi pada detail pesanan |
| File pelanggan diakses pengguna lain | Penyimpanan privat dan pemeriksaan otorisasi pada setiap akses |
| Bukti transfer palsu atau tidak sesuai | Verifikasi manual melalui kanal pembayaran yang digunakan toko |
| File DOCX menghasilkan jumlah halaman berbeda | Pelanggan mengisi rentang/jumlah halaman dan pegawai memeriksa sebelum diproses |
| Ruang disk server lokal habis | Batas unggahan, kebijakan retensi, monitoring kapasitas, dan backup |
| Database hilang atau rusak | Backup berkala dan pengujian pemulihan |
| Versi PHP CLI berbeda dari XAMPP Apache | Periksa `php -v`, `where php`, dan versi PHP yang dipakai web server sebelum instalasi |

---

## 14. Asumsi dan Keputusan yang Masih Perlu Dikonfirmasi

PRD ini menggunakan asumsi berikut agar implementasi awal dapat dimulai:
1. Nama database adalah `print_co`.
2. Aplikasi digunakan pada satu toko terlebih dahulu.
3. Pelanggan wajib login.
4. Unggahan dan bukti pembayaran disimpan pada server lokal secara privat.
5. Pembayaran diverifikasi manual; tidak ada integrasi payment gateway pada versi pertama.
6. Admin adalah satu-satunya peran yang dapat mengubah harga standar.
7. Status pesanan yang digunakan adalah Menunggu, Diproses, Selesai, Diambil, dan Batal.
8. Notifikasi versi pertama tersedia di dashboard.
9. Harga opsi cetak, pemakaian bahan per layanan, stok minimum, serta durasi retensi file perlu dikonfigurasi saat implementasi.
10. Kebijakan apakah pesanan harus dibayar sebelum mulai diproses perlu diputuskan oleh pemilik usaha. Untuk versi awal, sistem tetap memisahkan status pesanan dan status pembayaran sehingga aturan tersebut dapat dikonfigurasi tanpa mencampur keduanya.

### Keputusan operasional yang direkomendasikan
- Tetapkan apakah pesanan boleh diproses sebelum pembayaran terverifikasi.
- Tentukan daftar harga aktual setiap layanan dan opsi cetak.
- Tentukan rumus pemakaian kertas untuk setiap layanan.
- Tentukan durasi penyimpanan file dan bukti pembayaran.
- Tentukan akun dan izin pegawai yang boleh memverifikasi pembayaran atau menyesuaikan stok.
- Tentukan lokasi penyimpanan backup dan jadwal backup.

---

## 15. Tahapan Implementasi yang Disarankan

1. **Fondasi proyek:** instalasi Laravel, konfigurasi Tailwind, koneksi MySQL, layout, dan migration.
2. **Autentikasi dan role:** registrasi pelanggan, login, middleware, policy, dan dashboard sesuai role.
3. **Master data:** pelanggan, layanan, opsi cetak, harga, dan persediaan.
4. **Pesanan:** unggah file, rincian opsi, kalkulasi harga, nomor pesanan, dan status.
5. **Pembayaran:** unggah bukti, verifikasi manual, dan notifikasi dashboard.
6. **Stok:** aturan pemakaian bahan, mutasi, stok minimum, dan pengamanan pengurangan ganda.
7. **Laporan dan audit:** laporan penjualan, transaksi, stok, layanan terlaris, serta log aktivitas.
8. **Pengujian dan deployment:** pengujian akses, keamanan unggahan, responsivitas, backup, dan dokumentasi setup.

---

## 16. Definisi Selesai (*Definition of Done*)

Fitur dinyatakan selesai apabila:
- Kebutuhan fungsional dan kriteria penerimaan terkait telah terpenuhi.
- Validasi sisi server dan otorisasi telah diterapkan.
- Tidak ada akses tidak sah ke data atau file pengguna lain.
- Operasi yang memengaruhi pembayaran, pesanan, dan stok memiliki jejak audit.
- Pengujian yang relevan lulus.
- Tampilan diuji pada desktop dan perangkat mobile.
- Instruksi instalasi lokal, konfigurasi `.env`, migration, seeder, backup, dan pemulihan tersedia.
- Tidak ada password, token, atau rahasia produksi yang disimpan di repository.

---

**Akhir dokumen PRD PRINT.CO — Versi 1.0**
