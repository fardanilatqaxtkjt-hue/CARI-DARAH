# Aplikasi Web Cari Darah

Template awal aplikasi web Cari Darah berbasis HTML, CSS, Bootstrap 5, dan MySQL.

## Deskripsi

Cari Darah adalah template aplikasi web layanan sosial untuk membantu masyarakat mencari pendonor darah berdasarkan golongan darah, rhesus, lokasi, dan status ketersediaan. Template ini juga menyediakan halaman admin dan halaman pendonor.

## Fitur Utama

### Masyarakat Umum
- Beranda
- Pencarian pendonor darah
- Registrasi pendonor
- Form permintaan darah
- Informasi tentang aplikasi
- Kontak admin

### User Pendonor Darah
- Login pendonor dalam bentuk template
- Dashboard pendonor
- Edit profil
- Update riwayat donor
- Daftar permintaan darah yang relevan

### User Admin
- Login admin dalam bentuk template
- Dashboard admin
- Kelola data pendonor
- Kelola permintaan darah
- Kelola riwayat donor
- Laporan dan rekap data

## Struktur Folder

```text
cari-darah/
├── index.html
├── cari-darah.html
├── registrasi-pendonor.html
├── permintaan-darah.html
├── tentang.html
├── kontak.html
├── admin/
│   ├── admin-login.html
│   ├── admin-dashboard.html
│   ├── admin-pendonor.html
│   ├── admin-permintaan.html
│   ├── admin-riwayat-donor.html
│   └── admin-laporan.html
├── pendonor/
│   ├── pendonor-login.html
│   ├── pendonor-dashboard.html
│   ├── pendonor-profil.html
│   ├── pendonor-riwayat.html
│   └── pendonor-permintaan.html
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── img/
│   └── icons/
└── database/
    └── cari_darah.sql
```

## Cara Membuka

1. Ekstrak folder `cari-darah`.
2. Buka `index.html` melalui browser.
3. Untuk halaman admin, buka `admin/admin-login.html` atau `admin/admin-dashboard.html`.
4. Untuk halaman pendonor, buka `pendonor/pendonor-login.html` atau `pendonor/pendonor-dashboard.html`.
5. Import file `database/cari_darah.sql` ke MySQL jika ingin memakai struktur database.

## Catatan Pengembangan Lanjutan

Pada tahap berikutnya, template ini dapat dikembangkan menjadi aplikasi dinamis menggunakan PHP, MySQL, validasi form, login multiuser, CRUD, pencarian real-time, notifikasi WhatsApp, integrasi maps, dashboard statistik, dan verifikasi pendonor.

## Batasan

Template ini belum menggunakan PHP, belum memiliki CRUD aktif, belum memiliki login dinamis, dan belum menggunakan JavaScript custom.
