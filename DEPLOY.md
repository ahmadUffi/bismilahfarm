# Deployment bismilahfarm

Panduan ini adalah satu-satunya acuan deployment production bismilahfarm ke VPS. Stack menggunakan Docker Compose dengan Nginx, Laravel PHP-FPM, MySQL, serta Certbot dari host VPS untuk HTTPS Let's Encrypt.

Database dan gambar upload disimpan dalam Docker named volumes sehingga tetap ada ketika container diperbarui atau dibangun ulang.

## Arsitektur

```text
Internet
   |
   | 80 / 443
   v
Nginx (Docker, SSL termination)
   |
   v
Laravel PHP-FPM (Docker)
   |
   v
MySQL (Docker, tidak diekspos ke internet)
```

## 1. Persiapan VPS

Pastikan VPS memiliki:

- Ubuntu/Debian;
- Docker Engine dan Docker Compose v2;
- Git;
- Certbot;
- port 80 dan 443 terbuka.

Periksa instalasi:

```bash
docker --version
docker compose version
git --version
```

Install Certbot:

```bash
sudo apt update
sudo apt install -y certbot
```

## 2. DNS

Buat record DNS berikut:

```text
Type  : A
Name  : @
Value : IP publik VPS
TTL   : Auto
```

Pastikan domain sudah mengarah ke VPS:

```bash
getent hosts domain-anda.com
```

## 3. Pastikan port 80 dan 443 kosong

```bash
sudo ss -ltnp | grep -E ':80 |:443 ' || true
docker ps --format 'table {{.Names}}\t{{.Ports}}'
```

Jika Nginx atau Apache dari host memakai port tersebut:

```bash
sudo systemctl disable --now nginx 2>/dev/null || true
sudo systemctl disable --now apache2 2>/dev/null || true
```

## 4. Clone repository

```bash
git clone URL_REPOSITORY bismilahfarm
cd bismilahfarm
```

Untuk repository yang sudah ada:

```bash
cd /path/ke/bismilahfarm
git pull
```

## 5. Konfigurasi environment production

```bash
cp .env.vps.example .env.vps
nano .env.vps
```

Buat secret production:

```bash
echo "base64:$(openssl rand -base64 32)"
openssl rand -hex 24
openssl rand -hex 24
openssl rand -base64 24
```

Masukkan hasil tersebut ke:

```dotenv
DOMAIN=domain-anda.com
SSL_EMAIL=admin@domain-anda.com
APP_KEY=base64:HASIL_RANDOM
DB_PASSWORD=HASIL_RANDOM
DB_ROOT_PASSWORD=HASIL_RANDOM
ADMIN_EMAIL=admin@domain-anda.com
ADMIN_PASSWORD=HASIL_RANDOM
```

Jangan commit `.env.vps` karena berisi kredensial production.

## 6. Membuat sertifikat SSL pertama

Muat konfigurasi domain dari `.env.vps`:

```bash
set -a
. ./.env.vps
set +a
```

Jalankan Nginx sementara untuk menjawab HTTP challenge:

```bash
mkdir -p docker/certbot/www

docker run --rm -d \
  --name bismilahfarm-certbot-bootstrap \
  -p 80:80 \
  -v "$PWD/docker/certbot/www:/usr/share/nginx/html:ro" \
  nginx:alpine
```

Minta sertifikat Let's Encrypt:

```bash
sudo certbot certonly \
  --webroot \
  --webroot-path "$PWD/docker/certbot/www" \
  --domain "$DOMAIN" \
  --email "$SSL_EMAIL" \
  --agree-tos \
  --no-eff-email
```

Hentikan Nginx sementara dan periksa sertifikat:

```bash
docker stop bismilahfarm-certbot-bootstrap
sudo ls -la "/etc/letsencrypt/live/$DOMAIN/"
```

## 7. Build dan menjalankan aplikasi

```bash
docker compose --env-file .env.vps up -d --build
```

Proses startup akan:

1. membangun aset frontend;
2. memasang dependency PHP production;
3. menunggu MySQL sehat;
4. menjalankan migrasi database;
5. menjalankan seeder secara aman;
6. membuat storage link dan cache Laravel;
7. menjalankan Nginx dengan HTTPS.

Periksa container dan log:

```bash
docker compose --env-file .env.vps ps
docker compose --env-file .env.vps logs -f app nginx
```

Verifikasi aplikasi:

```bash
curl -I "https://$DOMAIN"
curl -I "https://$DOMAIN/up"
```

Login admin tersedia di:

```text
https://domain-anda.com/login
```

Gunakan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env.vps`.

## 8. Renewal SSL otomatis

Certbot menyimpan metode webroot sehingga timer bawaan bisa memperpanjang sertifikat tanpa menghentikan Nginx. Buat deploy hook agar Nginx membaca sertifikat baru:

```bash
sudo tee /etc/letsencrypt/renewal-hooks/deploy/reload-bismilahfarm-nginx >/dev/null <<'EOF'
#!/bin/sh
cd /PATH/ABSOLUT/KE/bismilahfarm
docker compose --env-file .env.vps exec -T nginx nginx -s reload
EOF

sudo chmod +x /etc/letsencrypt/renewal-hooks/deploy/reload-bismilahfarm-nginx
```

Ganti `/PATH/ABSOLUT/KE/bismilahfarm` dengan hasil perintah `pwd`, kemudian uji renewal:

```bash
sudo certbot renew --dry-run
```

## Update aplikasi

```bash
cd /path/ke/bismilahfarm
git pull
docker compose --env-file .env.vps up -d --build
```

Migrasi berjalan otomatis. Named volumes database dan gambar upload tidak dihapus.

## Perintah operasional

### Melihat log

```bash
docker compose --env-file .env.vps logs -f
docker compose --env-file .env.vps logs -f app
docker compose --env-file .env.vps logs -f nginx
docker compose --env-file .env.vps logs -f db
```

### Menjalankan Artisan

```bash
docker compose --env-file .env.vps exec app php artisan about
docker compose --env-file .env.vps exec app php artisan optimize:clear
docker compose --env-file .env.vps exec app php artisan migrate:status
```

### Restart

```bash
docker compose --env-file .env.vps restart
```

### Menghentikan aplikasi tanpa menghapus data

```bash
docker compose --env-file .env.vps down
```

## Backup dan restore database

Backup:

```bash
docker compose --env-file .env.vps exec -T db sh -c \
  'exec mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' \
  > "backup-$(date +%Y%m%d-%H%M%S).sql"
```

Restore:

```bash
docker compose --env-file .env.vps exec -T db sh -c \
  'exec mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' \
  < backup.sql
```

## Troubleshooting

### Port 80 atau 443 sudah digunakan

```bash
sudo ss -ltnp | grep -E ':80 |:443 '
docker ps --format 'table {{.Names}}\t{{.Ports}}'
```

Hentikan service/container lama yang teridentifikasi. Jangan mengubah mapping menjadi 8080 jika domain production harus memakai HTTPS normal.

### Nginx gagal menemukan sertifikat

Pastikan `DOMAIN` sama persis dengan folder sertifikat:

```bash
grep '^DOMAIN=' .env.vps
sudo ls -la /etc/letsencrypt/live/
```

### Aplikasi atau database tidak sehat

```bash
docker compose --env-file .env.vps ps
docker compose --env-file .env.vps logs --tail=200 app db
```

### Gambar upload tidak muncul

```bash
docker compose --env-file .env.vps exec app php artisan storage:link --force
docker compose --env-file .env.vps exec app php artisan optimize:clear
```

### Reset total

Perintah berikut menghapus database dan seluruh gambar upload secara permanen:

```bash
docker compose --env-file .env.vps down -v
```

Jalankan hanya jika memang ingin memulai ulang dari database kosong dan sudah memiliki backup.
