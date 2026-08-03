# Deploy langsung ke VPS

Stack ini menjalankan Caddy (HTTPS otomatis), Nginx, Laravel PHP-FPM, dan MySQL.
Database serta gambar upload disimpan dalam Docker named volumes sehingga tetap ada setelah container dibangun ulang.

## Persiapan

1. Arahkan DNS record `A` domain ke IP publik VPS.
2. Pastikan port `80` dan `443` terbuka.
3. Install Docker Engine dan plugin Docker Compose di VPS.
4. Clone repository dan masuk ke folder proyek.

## Konfigurasi

```bash
cp .env.vps.example .env.vps
nano .env.vps
```

Buat nilai rahasia:

```bash
echo "APP_KEY=base64:$(openssl rand -base64 32)"
openssl rand -hex 24
openssl rand -hex 24
openssl rand -base64 24
```

Masukkan hasilnya masing-masing ke `APP_KEY`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, dan `ADMIN_PASSWORD` di `.env.vps`. Jangan commit file `.env.vps`.

## Build dan jalankan

```bash
docker compose --env-file .env.vps up -d --build
```

Pantau status dan log startup:

```bash
docker compose --env-file .env.vps ps
docker compose --env-file .env.vps logs -f app caddy
```

Saat DNS sudah aktif, buka `https://DOMAIN_ANDA`. Login admin tersedia di `/login` menggunakan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env.vps`.

## Update aplikasi

```bash
git pull
docker compose --env-file .env.vps up -d --build
```

Migrasi berjalan otomatis. Seeder aman dijalankan ulang dan tidak menimpa admin maupun produk yang telah ada.

## Backup database

```bash
docker compose --env-file .env.vps exec db sh -c 'mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' > backup.sql
```
