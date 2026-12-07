# Paket B — Portal Dokumen Perkantoran (Enterprise WFH Hub)

Portal informasi internal kantor berbasis **Laravel 12 + Vite 6 + Tailwind CSS v4** yang terintegrasi dengan **Nextcloud** untuk kolaborasi dokumen lintas divisi (**HR** & **Keuangan**) melalui jaringan privat **SDN Tailscale**.

## Menjalankan dengan Docker Compose

1. Salin file environment dan sesuaikan `NEXTCLOUD_URL` serta `NEXTCLOUD_TRUSTED_DOMAINS` dengan IP Statis LAN dan IP Tailscale server:
   ```bash
   cp .env.example .env
   ```
2. Build dan jalankan layanan (Portal Kantor + Nextcloud):
   ```bash
   docker compose up -d --build
   ```
3. Buka Nextcloud di `http://<IP-TAILSCALE>:8080`, inisialisasi akun Admin, buat grup `HR` dan `Keuangan` beserta staf masing-masing, atur kuota 1 GB, dan bagikan folder `SOP HR` (Read-Only untuk Keuangan).
4. Buka Portal Kantor di `http://<IP-TAILSCALE>:8000` dari perangkat klien WFH via Tailscale.

## Endpoint Penting
- `GET /` — Portal Informasi Internal & Direktori Divisi
- `GET /api/health` — Cek status portal & konfigurasi Nextcloud
- `GET /up` — Laravel healthcheck untuk Docker
