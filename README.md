<div align="center">

# ARVÉA — Contemporary Architecture Studio

**Website studio arsitektur kontemporer berbasis Laravel Blade & Tailwind CSS dengan slider parallax interaktif, portofolio filterable, jurnal arsitektur, studio editions bag, formulir konsultasi proyek, dan Admin Dashboard.**

[![Vercel Deploy](https://img.shields.io/badge/Live%20Demo-arvea--architecture.vercel.app-000000?style=for-the-badge&logo=vercel&logoColor=white)](https://arvea-architecture.vercel.app)
[![Laravel](https://img.shields.io/badge/Backend-Laravel%2013%20%7C%20Blade%20PHP-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](#struktur-proyek)
[![Tailwind CSS](https://img.shields.io/badge/Frontend-Tailwind%20CSS%20v4%20%7C%20Vite-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](#struktur-proyek)

</div>

---

## Tautan Live Website

| Layanan | URL | Keterangan |
|---|---|---|
| **Website Utama (Vercel)** | [https://arvea-architecture.vercel.app](https://arvea-architecture.vercel.app) | Etalase utama studio arsitektur ARVÉA |
| **Admin Dashboard** | [https://arvea-architecture.vercel.app/admin](https://arvea-architecture.vercel.app/admin) | Manajemen konsultasi proyek & reservasi edisi studio |

---

## Pratinjau Antarmuka (Live Screenshots)

### 1. Halaman Utama (Hero & Architectural Showcase)
![Halaman Utama ARVÉA](docs/screenshots/01-hero.png)

### 2. Halaman Masuk Admin Dashboard
![Admin Login ARVÉA](docs/screenshots/02-admin.png)

---

## Fitur Utama

1. **Fullscreen Parallax Hero & Portofolio Filterable:** Slider 4 karya arsitektur orisinal dengan efek parallax halus, filter kategori (*Residential*, *Retreat*, *Pavilion*), serta modal detail spesifikasi proyek.
2. **Nuansa Kayu Gelap & Grid Arsitektur Halus:** Permukaan *smoked oak* dan garis arsitektur tipis saat di-scroll dengan animasi reveal tenang yang ramah mata.
3. **Jurnal Arsitektur & Studio Editions Bag:** Modal pembaca artikel jurnal serta drawer *Studio Bag* untuk reservasi monograf & objek studio.
4. **Formulir Konsultasi & Admin Dashboard (`/admin`):** Semua pesan konsultasi & reservasi tersimpan di SQLite dan dikelola langsung melalui `/admin` (akses cepat: klik 5× pada logo/tanda `nbL` atau tekan `Ctrl + Shift + A`).
5. **Responsif Desktop & Mobile:** Dilengkapi *Mobile Bottom Navigation Bar* khusus layar HP serta alamat studio Purwokerto, Banyumas, Jawa Tengah.

---

## Struktur Proyek

Repositori ini memisahkan `frontend/` (tooling Tailwind CSS v4 & Vite) dan `backend/` (Laravel PHP, Blade Views, SQLite, & Vercel Serverless):

```text
Arvea-Architecture/
├── docs/screenshots/         # Screenshot live antarmuka
├── frontend/                 # Vite + Tailwind CSS v4 + JavaScript interaktif
│   ├── src/css/app.css
│   ├── src/js/app.js
│   └── vite.config.js        # Output build langsung ke ../backend/public/build
└── backend/                  # Laravel 13 PHP + Blade + SQLite + Vercel API
    ├── api/index.php         # Entrypoint serverless Vercel (vercel-php)
    ├── app/Http/Controllers/ # Web, Api, & Admin Controllers
    ├── app/Models/           # Inquiry & User
    ├── app/Services/         # Katalog proyek, berita, & studio editions
    ├── resources/views/      # Blade modular (layouts, partials, sections, admin)
    └── vercel.json
```

---

## Menjalankan Secara Lokal

```powershell
# 1. Jalankan backend Laravel
cd backend
composer install
php artisan migrate --seed --seeder=AdminUserSeeder
php artisan serve

# 2. (Opsional) Pengembangan frontend live-reload
cd ../frontend
npm install
npm run dev
```
