<div align="center">

# CRISPBAR — Artisan Crispy Chicken & Spice House

**Website kuliner ayam goreng crispy artisan berbasis Laravel Blade & Tailwind CSS dengan desain color-block cerah, menu filterable, Supreme Combos, Crunch Box Sidebar, formulir catering Purwokerto, dan Admin Dashboard.**

[![Vercel Deploy](https://img.shields.io/badge/Live%20Demo-crispbar--kitchen.vercel.app-000000?style=for-the-badge&logo=vercel&logoColor=white)](https://crispbar-kitchen.vercel.app)
[![Laravel](https://img.shields.io/badge/Backend-Laravel%2013%20%7C%20Blade%20PHP-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](#struktur-proyek)
[![Tailwind CSS](https://img.shields.io/badge/Frontend-Tailwind%20CSS%20v4%20%7C%20Vite-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](#struktur-proyek)

</div>

---

## Tautan Live Website

| Layanan | URL | Keterangan |
|---|---|---|
| **Website Utama (Vercel)** | [https://crispbar-kitchen.vercel.app](https://crispbar-kitchen.vercel.app) | Website pemesanan menu & catering CRISPBAR |
| **Admin Dashboard** | [https://crispbar-kitchen.vercel.app/admin](https://crispbar-kitchen.vercel.app/admin) | Manajemen pesanan dapur & permintaan catering |

---

## Pratinjau Antarmuka (Live Screenshots)

### 1. Halaman Utama (Spiced Paprika Color-Block Hero)
![Halaman Utama CRISPBAR](docs/screenshots/01-hero.png)

### 2. Halaman Masuk Admin Dashboard
![Admin Login CRISPBAR](docs/screenshots/02-admin.png)

---

## Fitur Utama

1. **Desain Color-Block Berani & Menggugah Selera:** Kombinasi *Spiced Paprika* (`#d64527`), *Golden Mustard* (`#f2a922`), dan *Butter-Cream* (`#fff6e6`) dengan tipografi `Archivo Black` + `Rubik`.
2. **Menu Crispy Filterable & Crunch Box Sidebar:** Filter kategori (*Signature*, *Wings*, *Burgers*, *Sides*, *Combos*) dengan kartu berpita warna dan sidebar pemesanan *Delivery / Pickup*.
3. **Section Supreme Combos:** Tipografi tumpuk `CRUNCH` dengan kartu paket hemat untuk keluarga & acara.
4. **Catering Purwokerto & Admin Dashboard (`/admin`):** Formulir pesanan & catering masuk langsung ke SQLite dan dikelola via `/admin` (akses cepat: klik 5× pada logo/tanda `nbL` atau tekan `Ctrl + Shift + A`).
5. **Responsif Desktop & Mobile:** Dilengkapi *Mobile Bottom Navigation Bar* khusus layar HP serta alamat outlet Purwokerto, Banyumas, Jawa Tengah.

---

## Struktur Proyek

```text
Crispbar-Kitchen/
├── docs/screenshots/         # Screenshot live antarmuka
├── frontend/                 # Vite + Tailwind CSS v4 + JavaScript
└── backend/                  # Laravel 13 PHP + Blade + SQLite + Vercel API
    ├── api/index.php
    ├── app/Http/Controllers/ # Web, Api, & Admin Controllers
    ├── app/Models/           # FoodOrder
    ├── app/Services/         # CrispbarCatalogService
    └── vercel.json
```

---

## Menjalankan Secara Lokal

```powershell
cd backend
composer install
php artisan migrate --seed --seeder=AdminUserSeeder
php artisan serve
```
