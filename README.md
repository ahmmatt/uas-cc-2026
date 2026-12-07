# Paket C — POS Kasir Retail High-Availability & Arsip Struk Cloud

Aplikasi Point of Sale (POS) berbasis **Laravel 12 + Vite 6 + Tailwind CSS v4** yang dirancang *stateless* untuk **Docker Swarm multi-replica (3–5 replica)**, terintegrasi dengan **Cloud Object Storage (RustFS / S3)** bucket `pos-arsip`, dan siap diuji dengan **Stress Test**.

## 1. Build Image & Smoke Test (Docker Compose)
```bash
cp .env.example .env
docker compose up -d --build
```
Buka Konsol RustFS di `http://<IP-SERVER>:9001` (`rustfsadmin` / `rustfsadmin`) dan buat bucket **`pos-arsip`**.
Setelah smoke test selesai, hentikan Compose sebelum deploy Swarm:
```bash
docker compose down
```

## 2. Deploy ke Docker Swarm (3 Replica)
```bash
docker swarm init
docker stack deploy -c docker-stack.yml pos-stack
docker service ls
docker service ps pos-stack_app
```

## 3. Scale Up ke 5 Replica & Stress Test
```bash
# Baseline 3 replica
ab -n 500 -c 50 http://<IP-SERVER>:8000/api/products

# Scale up ke 5 replica
docker service scale pos-stack_app=5
ab -n 500 -c 50 http://<IP-SERVER>:8000/api/products
```
