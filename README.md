# Paket A — Klinik Sehat Terpadu (Pelayanan Kesehatan)

Aplikasi web rekam medis ringan berbasis **Laravel 12 + Vite 6 + Tailwind CSS v4** yang terintegrasi dengan **Cloud Object Storage (RustFS / S3)** pada bucket `berkas-medis` dan dirancang untuk diakses melalui jaringan privat **SDN Tailscale**.

## Menjalankan dengan Docker Compose

1. Salin file environment:
   ```bash
   cp .env.example .env
   ```
2. Build dan jalankan layanan (Aplikasi Klinik + RustFS):
   ```bash
   docker compose up -d --build
   ```
3. Buka Konsol RustFS di `http://<IP-SERVER>:9001` (default user/pass: `rustfsadmin` / `rustfsadmin`) lalu buat bucket bernama **`berkas-medis`**.
4. Buka Aplikasi Klinik di `http://<IP-TAILSCALE>:8000`, buat data pasien uji, unggah berkas lab/radiologi, dan uji unduhan kembali.

## Endpoint Penting
- `GET /` — Dashboard Rekam Medis & Upload S3
- `GET /api/health` — Cek status aplikasi & koneksi bucket S3
- `GET /up` — Laravel healthcheck untuk Docker
