# Final Project Praktikum Komputasi Awan (1 Repo, Multi-Branch)

Repository ini berisi platform aplikasi web berbasis **Laravel 12 + Vite 6 + Tailwind CSS v4** lengkap dengan `Dockerfile` dan `docker-compose.yml` untuk 4 variasi paket tema **Final Project Praktikum Komputasi Awan (Konsep Time-Boxed Relay / Estafet)**.

Setiap tema dipisahkan ke dalam **branch** berbeda dalam satu repository yang sama.

## Daftar Branch & Tema Paket

| Branch | Paket | Tema Proyek | Fokus Infrastruktur Cloud |
| :--- | :--- | :--- | :--- |
| `main` | — | Dokumentasi & Template Handover | Panduan repository & format `Kelompok[X]_Handover.md` |
| `paket-a-klinik` | **Paket A** | Pelayanan Kesehatan (Klinik Sehat Terpadu) | Linux IP Statis (Netplan), Cloud Object Storage (RustFS/S3 `berkas-medis`), SDN Tailscale |
| `paket-b-dokumen-kantor` | **Paket B** | Dokumen Perkantoran (Enterprise WFH Hub) | Linux IP Statis (Netplan), Nextcloud (`HR` & `Keuangan`), SDN Tailscale |
| `paket-c-pos-kasir` | **Paket C** | POS Kasir Retail High-Availability | Docker Swarm (3–5 replica), Cloud Object Storage (RustFS/S3 `pos-arsip`), Stress Test |
| `paket-d-lms` | **Paket D** | LMS Sederhana & Gudang Materi Kuliah | Docker Swarm (1–5 replica), Nextcloud (`Materi_Kuliah` & `Pengumpulan_Tugas`), Stress Test |

---

## Cara Clone Branch Sesuai Paket

Mahasiswa cukup melakukan clone pada branch sesuai paket yang diterima:

```bash
# Paket A — Pelayanan Kesehatan
git clone -b paket-a-klinik <URL-REPO-GITHUB>

# Paket B — Dokumen Perkantoran
git clone -b paket-b-dokumen-kantor <URL-REPO-GITHUB>

# Paket C — POS Kasir
git clone -b paket-c-pos-kasir <URL-REPO-GITHUB>

# Paket D — LMS Sederhana
git clone -b paket-d-lms <URL-REPO-GITHUB>
```

---

## Cara Push Semua Branch ke GitHub (Untuk Asisten)

Setelah membuat repository kosong di GitHub, hubungkan remote dan push seluruh branch sekaligus:

```bash
git remote add origin https://github.com/<username>/<nama-repo>.git
git push -u origin --all
```

---

## Format Handover Estafet

Salin file `Kelompok[X]_Handover.md` sesuai nomor kelompok (misal `Kelompok1_Handover.md`) dan perbarui setiap akhir sesi (Sesi 1, Sesi 2, Sesi 3) tanpa komunikasi lisan.

## Catatan untuk Asisten (Opsional: Mode Bug Konfigurasi)

Semua branch saat ini disiapkan dalam kondisi **siap jalan bersih** (termasuk `Dockerfile`, `docker-compose.yml`, dan `.env.example` yang valid). Jika asisten ingin mengaktifkan skenario *bug konfigurasi disengaja* sebelum ujian dimulai, asisten dapat memodifikasi nilai berikut di `.env.example` pada masing-masing branch:
- **Paket A**: Ubah `AWS_BUCKET=berkas-medis` menjadi `berkas-pasien-salah` atau `AWS_ENDPOINT` ke port yang salah.
- **Paket B**: Ubah `NEXTCLOUD_URL` ke `http://localhost:9999`.
- **Paket C**: Ubah `AWS_BUCKET=pos-arsip` menjadi `pos-struk-lama` atau `APP_PORT` tidak cocok.
- **Paket D**: Ubah `NEXTCLOUD_MATERI_URL` / `NEXTCLOUD_TUGAS_URL` ke URL placeholder yang salah.
