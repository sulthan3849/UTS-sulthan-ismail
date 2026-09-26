# Event Management & Registration Platform 🎟️📅

Platform Manajemen Event dan Pendaftaran Acara berbasis **PHP & MySQL**. Memudahkan penyelenggara untuk mempublikasikan agenda acara, jadwal, lokasi, serta pencatatan pendaftar peserta.

---

## ✨ Fitur Utama

- 🎪 **Katalog Event**: Publikasi informasi acara, deskripsi, tanggal pelaksanaan, dan tiket/kapasitas.
- 📝 **Pendaftaran Peserta**: Formulir registrasi peserta secara interaktif.
- 📊 **Manajemen Data Acara**: Pengelolaan jadwal, status event, dan verifikasi peserta.

---

## 📁 Struktur Direktori

```text
event-management-platform/
├── css/                   # Stylesheet tampilan acara
├── js/                    # Validasi form & script
├── database/              # Skema SQL event_db.sql
├── event/                 # Modul operasional event
├── index.php              # Beranda / daftar event aktif
├── koneksi.php            # Konfigurasi koneksi MySQL
├── navbar.php             # Navigasi halaman
└── README.md
```

---

## 🚀 Instalasi Lokal

1. Salin ke folder web server (`htdocs/`).
2. Impor `database/event_db.sql` ke MySQL.
3. Sesuaikan konfigurasi database pada `koneksi.php`.
4. Buka di browser: `http://localhost/event-management-platform/`.
