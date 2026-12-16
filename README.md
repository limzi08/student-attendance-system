<div align="center">
  <h1>📍 Sistem Presensi Mahasiswa Multi-Platform</h1>
  <p>Aplikasi presensi mahasiswa berbasis validasi GPS dan autentikasi wajah dengan panel administrasi <b>Laravel 12 + Filament 4</b> serta aplikasi mobile <b>Vue 3 + Capacitor 8</b>.</p>

  <p>
    <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white" />
    <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" />
    <img src="https://img.shields.io/badge/Filament-4-FDAE4B?style=flat-square" />
    <img src="https://img.shields.io/badge/Vue-3-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white" />
    <img src="https://img.shields.io/badge/Capacitor-8-119EFF?style=flat-square&logo=capacitor&logoColor=white" />
    <img src="https://img.shields.io/badge/TypeScript-5-3178C6?style=flat-square&logo=typescript&logoColor=white" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-4-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white" />
  </p>
</div>

---

## 📁 Struktur Repository

- **`presensi-demo/`** — Backend REST API, autentikasi token (`Laravel Sanctum`), manajemen role & permission (`Filament Shield`), panel admin (`Filament 4`), dokumentasi API (`Scramble`), serta ekspor data (`Maatwebsite Excel`).
- **`mobile-presensi-demo/`** — Aplikasi mobile berbasis `Vue 3`, `TypeScript`, `Pinia`, `Vue Router`, `Tailwind CSS 4`, dan `DaisyUI 5`, dibungkus ke Android menggunakan `Capacitor 8` dengan dukungan `MediaPipe Face Mesh`, `face-api.js`, `Leaflet`, dan `@capacitor/geolocation`.

---

## ✨ Fitur Utama

- **Autentikasi & Manajemen Akses:** Login berbasis token (`Laravel Sanctum`), endpoint profil (`/api/auth/me`, `/api/user/profile-photo`), logout, serta pengelolaan hak akses di panel admin menggunakan `Filament Shield`.
- **Alur Presensi Harian:** Endpoint check-in (`/api/attendance/check-in`), check-out (`/api/attendance/check-out`), status presensi hari ini (`/api/attendance/today`), dan riwayat presensi (`/api/attendance/history`).
- **Manajemen Kelas / Mata Kuliah & Perusahaan:** Pengelolaan data kelas/mata kuliah, jadwal, serta titik koordinat & radius lokasi presensi.
- **Biometrik Wajah & Geolocation di Mobile:** Integrasi `MediaPipe Face Mesh` & `face-api.js` untuk verifikasi wajah/liveness, `Leaflet` & `@vue-leaflet/vue-leaflet` untuk peta titik GPS, serta `@capacitor/geolocation` untuk validasi lokasi perangkat.
- **Pelaporan & Dokumentasi API:** Ekspor laporan menggunakan `maatwebsite/excel` dan dokumentasi endpoint melalui `dedoc/scramble`.

---

## 📸 Preview Aplikasi

### Panel Admin / Backend (Laravel + Filament)
<p align="center">
  <img width="48%" alt="Dashboard Admin" src="https://github.com/user-attachments/assets/716ec3f8-9aaa-4ebe-a28d-ad01e796a2c0" />
  <img width="48%" alt="Manajemen Mata Kuliah" src="https://github.com/user-attachments/assets/c419c950-5911-43a1-9ad4-44edcf2f73d5" />
</p>

### Aplikasi Mobile Presensi (Vue 3 + Capacitor)
<p align="center">
  <img width="240" alt="Beranda Kelas & Kehadiran" src="https://github.com/user-attachments/assets/311449f5-2e5d-497a-814c-d156fe13a535" />
  <img width="240" alt="Validasi GPS & Otentikasi Wajah" src="https://github.com/user-attachments/assets/57f0c332-b1c1-4019-ba4b-9f1265316edc" />
</p>

> *Catatan: Project ini dijalankan di lingkungan pengembangan lokal. Pratinjau antarmuka dan alur kerja dapat dilihat melalui tangkapan layar di atas atau dicoba langsung secara lokal dengan panduan di bawah.*

---


cd presensi-demo
composer run setup
composer run dev
