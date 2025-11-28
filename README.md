# WordPress Event Page - Custom Template

Project ini adalah custom WordPress template untuk menampilkan halaman event dengan fitur sorting dan shortcode.

## 🚀 Cara Install

### Prerequisites
- XAMPP/MAMP/LocalWP sudah terinstall
- WordPress sudah terinstall di localhost
- PHP 7.4 atau lebih tinggi
- MySQL/MariaDB

### Langkah-langkah Instalasi

1. **Clone repository ini**
   ```bash
   git clone <repository-url>
   ```

2. **Copy files ke WordPress theme**
   - Copy file `template-event-page.php` ke folder theme aktif Anda:
     ```
     wp-content/themes/[your-theme]/template-event-page.php
     ```
   - Atau jika menggunakan Twenty Twenty Five:
     ```
     wp-content/themes/twentytwentyfive/template-event-page.php
     ```

3. **Update functions.php**
   - Buka file `functions.php` di theme Anda
   - Tambahkan kode shortcode dari repository ini ke bagian bawah file
   - Atau copy file `functions.php` yang sudah dimodifikasi (backup dulu file asli)

## 🎯 Cara Menjalankan

### Membuat Halaman Event

1. Login ke WordPress Admin (`http://localhost/wordpress/wp-admin`)

2. Buat halaman baru:
   - Klik **Pages** → **Add New**
   - Beri judul halaman, misalnya: "Event Kami"

3. Pilih template:
   - Di sidebar kanan, cari bagian **Page Attributes** atau **Template**
   - Pilih template: **Event Page**
   - Klik **Publish**

4. Lihat hasilnya:
   - Buka halaman yang baru dibuat
   - URL: `http://localhost/wordpress/event-kami/` (sesuai slug halaman)

### Menggunakan Shortcode

Untuk menampilkan jumlah total event, gunakan shortcode di halaman/post manapun:

```
[simple_event_count]
```

Hasil output: **"Total Events: 3"**

## 📝 Penjelasan Logic

### 1. Custom Page Template (`template-event-page.php`)

**Struktur File:**
- Template Name comment di atas untuk mendaftarkan template ke WordPress
- Array `$events` berisi data hardcode 3 event dengan struktur:
  - `event_name`: Nama event
  - `event_date`: Tanggal event (format: YYYY-MM-DD)
  - `event_location`: Lokasi event
  - `event_price`: Harga tiket (dalam Rupiah)

**Sorting Logic:**
```php
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : '';

if ($sort_by == 'price_low') {
    usort($events, function($a, $b) {
        return $a['event_price'] - $b['event_price'];
    });
} elseif ($sort_by == 'price_high') {
    usort($events, function($a, $b) {
        return $b['event_price'] - $a['event_price'];
    });
}
```
- Mengambil parameter `sort` dari URL menggunakan `$_GET`
- Menggunakan fungsi `usort()` untuk sorting array berdasarkan harga
- `price_low`: mengurutkan dari harga terendah ke tertinggi
- `price_high`: mengurutkan dari harga tertinggi ke terendah
- Sorting dilakukan di sisi server (PHP), bukan JavaScript

**Dropdown Form:**
```php
<form method="GET" action="">
    <select name="sort" onchange="this.form.submit()">
        <option value="price_low">Price (Low to High)</option>
        <option value="price_high">Price (High to Low)</option>
    </select>
</form>
```
- Form menggunakan method GET untuk mengirim parameter ke URL
- Saat dropdown berubah, form otomatis submit dan halaman reload dengan parameter sorting

### 2. CSS Styling (Inline)

**Responsive Grid:**
```css
.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}
```
- Menggunakan CSS Grid untuk layout responsive
- `auto-fit` membuat kolom otomatis menyesuaikan lebar layar
- `minmax(300px, 1fr)` setiap card minimal 300px lebar
- Grid otomatis menjadi 1 kolom di mobile (media query)

**Card Design:**
- Banner dengan gradient warna berbeda untuk setiap card (menggunakan `:nth-child`)
- Shadow dan hover effect untuk interaktivitas
- Flexbox untuk layout konten di dalam card

### 3. Shortcode (`functions.php`)

```php
function simple_event_count_shortcode() {
    $events = array( /* data event */ );
    $total = count($events);
    return "Total Events: " . $total;
}
add_shortcode('simple_event_count', 'simple_event_count_shortcode');
```

**Cara Kerja:**
- Fungsi `simple_event_count_shortcode()` menghitung jumlah event dari array
- `add_shortcode()` mendaftarkan shortcode `[simple_event_count]` ke WordPress
- Saat shortcode dipanggil, WordPress menjalankan fungsi dan menampilkan output
- Return string "Total Events: X" dimana X adalah hasil `count($events)`

## 🎨 Fitur

✅ Custom page template tanpa plugin
✅ 3 dummy event dengan data hardcode
✅ Card design responsive (flexbox/grid)
✅ Banner gradient warna untuk setiap card
✅ Sorting by price (low to high & high to low)
✅ Sorting dilakukan di PHP (server-side)
✅ Shortcode untuk menampilkan total event
✅ Mobile responsive

## 📁 Struktur File

```
wp-content/
└── themes/
    └── twentytwentyfive/
        ├── template-event-page.php  (Custom template)
        └── functions.php            (Modified - dengan shortcode)
```

## 🔧 Customization

### Menambah Event Baru

Edit array `$events` di file `template-event-page.php`:

```php
$events = array(
    array(
        'event_name' => 'Nama Event',
        'event_date' => '2025-12-31',
        'event_location' => 'Lokasi Event',
        'event_price' => 200000
    ),
    // Tambahkan event baru di sini
);
```

**Jangan lupa update juga array di `functions.php` untuk shortcode!**

### Mengubah Warna Banner

Edit CSS di `template-event-page.php`:

```css
.event-banner {
    background: linear-gradient(135deg, #warna1 0%, #warna2 100%);
}
```

## 📌 Notes

- Project ini tidak menggunakan plugin tambahan
- Semua CSS dan HTML ada dalam 1 file template (inline)
- Data event di-hardcode dalam array PHP
- Cocok untuk WordPress versi 5.0 ke atas
- Theme yang digunakan: Twenty Twenty Five (bisa disesuaikan dengan theme lain)

## 🐛 Troubleshooting

**Template tidak muncul di dropdown:**
- Pastikan file berada di folder theme yang aktif
- Cek komentar `Template Name:` di baris pertama file
- Clear cache WordPress

**Sorting tidak berfungsi:**
- Cek permalink settings: Settings → Permalinks
- Pastikan menggunakan Pretty Permalinks (Post name)

**Shortcode tidak bekerja:**
- Pastikan kode sudah ditambahkan ke `functions.php`
- Clear cache browser
- Coba di halaman/post baru

## 📄 License

Free to use for learning purposes.

---

**Dibuat untuk memenuhi requirement WordPress Custom Template Test**
