# WordPress Event Page - Custom Template

Custom WordPress template untuk menampilkan halaman event dengan fitur sorting by price.

## Cara Install

1. Install WordPress di localhost (XAMPP/MAMP)
2. Copy file `template-event-page.php` ke folder theme:
   ```
   wp-content/themes/twentytwentyfive/template-event-page.php
   ```
3. Tambahkan kode shortcode dari file `functions.php` ke theme Anda

## Cara Menjalankan

1. Login ke WordPress Admin
2. Buat halaman baru: Pages → Add New
3. Pilih template "Event Page" di sidebar
4. Publish dan lihat hasilnya
5. Gunakan dropdown untuk sorting by price

## Penjelasan Logic

### Sorting (PHP)
Menggunakan `$_GET['sort']` untuk mengambil parameter sorting dari URL, kemudian array `$events` diurutkan dengan fungsi `usort()` berdasarkan harga. Sorting dilakukan di server-side PHP, bukan JavaScript.

### Responsive Design (CSS Grid)
Card event menggunakan CSS Grid dengan `auto-fit` dan `minmax(300px, 1fr)` agar otomatis menyesuaikan lebar layar. Di mobile menjadi 1 kolom.

### Shortcode
Shortcode `[simple_event_count]` menghitung jumlah event dengan `count($events)` dan return string "Total Events: X".
