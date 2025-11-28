# WordPress Event Page - Custom Template

Custom WordPress template untuk menampilkan halaman event dengan fitur sorting harga.

## Instalasi WordPress

1. **Download dan Install XAMPP**
   - Download XAMPP dari website resmi
   - Install dan jalankan Apache + MySQL

2. **Buat Database**
   - Buka `localhost/phpmyadmin`
   - Klik "New" untuk membuat database baru
   - Beri nama: `wordpress_db`

3. **Install WordPress**
   - Download WordPress dari wordpress.org
   - Extract ke folder `C:\xampp\htdocs\wordpress`
   - Buka browser, ketik: `localhost/wordpress`
   - Ikuti wizard instalasi:
     - Database name: `wordpress_db`
     - Username: `root`
     - Password: (kosongkan)
     - Database host: `localhost`
   - Buat username dan password admin
   - Klik Install

4. **Login WordPress**
   - Setelah instalasi selesai, buka: `localhost/wordpress/wp-admin`
   - Login dengan username dan password yang dibuat

## Cara Menggunakan Template

### 1. Buat Halaman Event

- Login ke WordPress Admin
- Klik menu **Pages → Add New**
- Ketik judul halaman: "Event Kami"
- Di sidebar kanan, cari bagian **Template**
- Pilih: **Event Page**
- Klik **Publish**
- Klik **View Page** untuk melihat hasil

### 2. Cara Sorting Event

- Buka halaman event yang sudah dibuat
- Di atas daftar event ada dropdown "Sort by"
- Pilih **Price (Low to High)** untuk urut harga murah ke mahal
- Pilih **Price (High to Low)** untuk urut harga mahal ke murah
- Halaman akan otomatis reload dengan urutan baru

### 3. Menggunakan Shortcode

- Buat page/post baru di WordPress
- Di editor, ketik: `[simple_event_count]`
- Publish halaman
- Akan muncul tulisan: "Total Events: 3"


## Penjelasan Logic

### Data Event

Data event disimpan dalam array PHP yang di-hardcode di file template. Setiap event punya 4 informasi: nama event, tanggal, lokasi, dan harga. Total ada 3 event yang ditampilkan.

### Cara Kerja Sorting

Saat user pilih sorting dari dropdown, form akan kirim parameter ke URL (misalnya `?sort=price_low`). PHP baca parameter ini, lalu urutkan array event pakai fungsi `usort()` berdasarkan harga.

Untuk urut dari murah ke mahal: PHP bandingkan harga event A dengan event B, yang lebih murah ditaruh duluan. Untuk urut mahal ke murah: kebalikannya, yang lebih mahal ditaruh duluan.

Sorting ini terjadi di server (PHP), bukan di browser (JavaScript), jadi setiap kali sorting halaman akan reload.

### Responsive Design

Layout pakai CSS Grid yang otomatis sesuaikan jumlah kolom berdasarkan lebar layar:
- **Desktop** (layar lebar): tampil 3 kolom
- **Tablet** (layar sedang): tampil 2 kolom  
- **Mobile** (layar kecil): tampil 1 kolom

Pergantian jumlah kolom otomatis tanpa perlu coding tambahan, karena CSS Grid pakai `auto-fit` yang pintar.

### Format Tampilan

**Tanggal** diubah dari format database (2025-12-20) jadi format Indonesia yang enak dibaca (20 Desember 2025).

**Harga** diformat jadi Rupiah dengan titik sebagai pemisah ribuan, jadi angka 500000 tampil jadi "Rp 500.000".

### Shortcode

Shortcode adalah kode pendek yang bisa ditulis di editor WordPress untuk jalankan fungsi PHP. Shortcode `[simple_event_count]` akan hitung jumlah event dan tampilkan hasilnya sebagai "Total Events: 3".

---

**Developer:** Chandra  
**Repository:** https://github.com/chandra2005/Intership-Wordpress
