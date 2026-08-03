# Deploy langsung ke VPS dengan Nginx dan Certbot

Stack Docker menjalankan Nginx, Laravel PHP-FPM, dan MySQL. HTTPS ditangani Nginx menggunakan sertifikat Let's Encrypt dari Certbot di host VPS. Database dan gambar upload disimpan dalam Docker named volumes.

## 1. DNS dan port

- Arahkan DNS record `A` domain ke IP publik VPS.
- Buka port `80` dan `443` pada firewall VPS/provider.
- Pastikan tidak ada Coolify, Caddy, Apache, atau Nginx lama yang memakai port tersebut.

Cek pemakai port:

```bash
sudo ss -ltnp | grep -E ':80 |:443 '
docker ps --format 'table {{.Names}}\t{{.Ports}}'
```

Untuk menghentikan dan menghapus container inti Coolify agar port 80/443 bebas:

```bash
sudo docker stop -t 0 coolify coolify-realtime coolify-db coolify-redis coolify-proxy coolify-sentinel || true
sudo docker rm coolify coolify-realtime coolify-db coolify-redis coolify-proxy coolify-sentinel || true
```

Perintah tersebut belum menghapus volumes database Coolify. Backup dahulu jika ada aplikasi/data lama yang masih dibutuhkan. Penghapusan permanen volumes dan `/data/coolify` harus dilakukan terpisah setelah data dipastikan aman.

## 2. Konfigurasi aplikasi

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

Masukkan hasilnya masing-masing ke `APP_KEY`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, dan `ADMIN_PASSWORD`. Jangan commit `.env.vps`.

## 3. Install Certbot

Ubuntu/Debian:

```bash
sudo apt update
sudo apt install -y certbot
```

## 4. Buat sertifikat pertama

Ganti `domain-anda.com` dan email di bawah. Perintah container sementara hanya digunakan untuk melayani challenge HTTP Certbot.

```bash
mkdir -p docker/certbot/www
docker run --rm -d --name bismilahfarm-certbot-bootstrap \
  -p 80:80 \
  -v "$PWD/docker/certbot/www:/usr/share/nginx/html:ro" \
  nginx:alpine

sudo certbot certonly --webroot \
  --webroot-path "$PWD/docker/certbot/www" \
  --domain domain-anda.com \
  --email admin@domain-anda.com \
  --agree-tos \
  --no-eff-email

docker stop bismilahfarm-certbot-bootstrap
```

Pastikan sertifikat tersedia:

```bash
sudo ls /etc/letsencrypt/live/domain-anda.com/
```

## 5. Build dan jalankan

```bash
docker compose --env-file .env.vps up -d --build
docker compose --env-file .env.vps ps
docker compose --env-file .env.vps logs -f app nginx
```

Situs tersedia di `https://domain-anda.com` dan login admin di `/login`.

## 6. Renewal otomatis

Certbot menyimpan metode webroot sehingga timer bawaan dapat memperpanjang sertifikat tanpa menghentikan Nginx. Buat deploy hook agar Nginx membaca sertifikat baru:

```bash
sudo tee /etc/letsencrypt/renewal-hooks/deploy/reload-bismilahfarm-nginx >/dev/null <<'EOF'
#!/bin/sh
cd /PATH/ABSOLUT/KE/PROJECT
docker compose --env-file .env.vps exec -T nginx nginx -s reload
EOF

sudo chmod +x /etc/letsencrypt/renewal-hooks/deploy/reload-bismilahfarm-nginx
sudo certbot renew --dry-run
```

Ganti `/PATH/ABSOLUT/KE/PROJECT` dengan lokasi repository di VPS.

## Update aplikasi

```bash
git pull
docker compose --env-file .env.vps up -d --build
```

Migrasi berjalan otomatis dan seeder tidak menimpa admin maupun produk yang telah ada.
