# Deploy Kandang Berkah — Panduan Lengkap

Panduan ini untuk deploy aplikasi Laravel **Kandang Berkah** ke server menggunakan Docker Compose.  
Satu perintah sudah cukup untuk menjalankan seluruh stack: **Nginx + PHP-FPM + MySQL**.

---

## Prasyarat

Pastikan server sudah terinstal:

| Software | Versi minimal |
|---|---|
| Docker | 24.x |
| Docker Compose | v2 (`docker compose`, bukan `docker-compose`) |
| Git | — |

Cek dengan:
```bash
docker --version
docker compose version
```

---

## 1. Clone Repositori

```bash
git clone <url-repo> kandang-berkah
cd kandang-berkah
```

---

## 2. Generate APP_KEY

Buat kunci enkripsi Laravel yang unik untuk deployment ini:

```bash
# Jalankan di mesin lokal (butuh PHP 8) atau pakai online generator
php -r "echo 'base64:' . base64_encode(random_bytes(32)) . PHP_EOL;"
```

Salin hasilnya — format: `base64:xxxx...` (44 karakter base64).

---

## 3. Edit Konfigurasi di `docker-compose.yml`

Buka `docker-compose.yml` dan ganti nilai berikut:

```yaml
# Bagian service 'app':
APP_KEY:   "base64:ISI_KEY_YANG_SUDAH_DIGENERATE"
APP_URL:   "http://IP_SERVER_ATAU_DOMAIN_ANDA"
DB_PASSWORD: "GantiPasswordIni"      # ← pilih password kuat

# Bagian service 'db':
MYSQL_PASSWORD:      "GantiPasswordIni"  # ← harus sama dengan DB_PASSWORD
MYSQL_ROOT_PASSWORD: "PasswordRootKuat"
```

> **Untuk deploy pertama kali**, set juga:
> ```yaml
> SEED_DB: "true"
> ```
> Ini akan mengisi database dengan data awal (6 kambing contoh + settings).  
> Setelah deploy pertama **kembalikan ke `"false"`** agar tidak terduplikasi saat restart.

---

## 4. Deploy — Satu Perintah

```bash
docker compose up -d --build
```

Proses ini akan:
1. Build image Node.js → compile Vite assets (JS/CSS)
2. Build image PHP-FPM → install Composer, copy source
3. Build image Nginx → static files baked-in
4. Start MySQL → tunggu healthcheck
5. Start App → jalankan migrasi, seeding (jika `SEED_DB=true`), cache
6. Start Nginx → siap menerima request

Pantau progres:
```bash
docker compose logs -f app
```

Tunggu sampai muncul:
```
► Menjalankan PHP-FPM...
```

---

## 5. Verifikasi

```bash
# Cek semua container berjalan
docker compose ps

# Buka di browser
curl -I http://localhost
# Atau buka http://IP_SERVER di browser
```

Login admin: `http://IP_SERVER/login`
- Email: `admin@kandangberkah.id`
- Password: `password` ← **ganti segera setelah login!**

---

## 6. Setelah Login Pertama

1. Pergi ke **Profil** → ganti password
2. Pergi ke **Pengaturan** → isi nomor WhatsApp, Instagram, Facebook

---

## Perintah Berguna

### Melihat log
```bash
docker compose logs -f          # semua service
docker compose logs -f app      # hanya PHP/Laravel
docker compose logs -f nginx    # hanya Nginx
docker compose logs -f db       # hanya MySQL
```

### Masuk ke container
```bash
docker compose exec app sh      # shell PHP-FPM
docker compose exec db mysql -ukandang -p kandang_berkah  # MySQL CLI
```

### Artisan commands
```bash
docker compose exec app php artisan tinker
docker compose exec app php artisan queue:work
docker compose exec app php artisan cache:clear
```

### Backup database
```bash
docker compose exec db mysqldump \
    -ukandang -pRahasiaDB_2024 kandang_berkah \
    > backup_$(date +%Y%m%d).sql
```

### Restore database
```bash
cat backup_2024xxxx.sql | docker compose exec -T db \
    mysql -ukandang -pRahasiaDB_2024 kandang_berkah
```

---

## Update Aplikasi (Redeployment)

Saat ada update kode:

```bash
git pull

# Rebuild dan restart (tanpa menghapus data)
docker compose up -d --build
```

Data MySQL dan gambar yang di-upload **tetap aman** (tersimpan di named volumes).

---

## Hapus Semua (Reset Total)

> ⚠️ Ini menghapus semua data termasuk database dan gambar!

```bash
docker compose down -v
```

---

## Deploy di VM yang Sama dengan Project Lain (Shared VM)

Kalau 1 VM untuk banyak project Laravel, **jangan jalankan Nginx dan MySQL per-project**.  
Setup yang benar: 1 Nginx Proxy Manager + 1 MySQL shared → semua project connect ke sini.

### Gambaran arsitektur

```
Internet (port 80/443)
       │
       ▼
 [Nginx Proxy Manager]   ← 1x selamanya di VM, atur domain & SSL
       │         │
       ▼         ▼
 [kandang-berkah] [project-lain]   ← masing-masing hanya PHP-FPM
   kb_app          app_lain
       │         │
       └────┬────┘
            ▼
      [infra_db MySQL]   ← 1x selamanya, banyak database
      kandang_berkah
      database_project_lain
```

---

### Langkah A — Setup Infrastruktur Shared (1x saja di VM)

```bash
# Clone / copy folder infra ke VM
cd infra
docker compose up -d
```

Tunggu semua container jalan:
```bash
docker compose ps
```

**Buat database + user untuk project ini di MySQL shared:**
```bash
docker exec -it infra_db mysql -uroot -pGantiRootPasswordKuat
```
```sql
CREATE DATABASE kandang_berkah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kandang_user'@'%' IDENTIFIED BY 'PasswordProjectIni';
GRANT ALL PRIVILEGES ON kandang_berkah.* TO 'kandang_user'@'%';
FLUSH PRIVILEGES;
EXIT;
```

**Login ke Nginx Proxy Manager UI:**
- Buka `http://IP_VM:81`
- Login: `admin@example.com` / `changeme` → **ganti segera**

---

### Langkah B — Deploy Project (pakai file shared)

Edit `docker-compose.shared.yml`:
- Isi `APP_KEY`, `APP_URL`, `DB_PASSWORD` (sesuai user yang dibuat di atas)
- Set `SEED_DB: "true"` untuk deploy pertama

```bash
# Di folder project kandang-berkah
docker compose -f docker-compose.shared.yml up -d --build
```

---

### Langkah C — Daftarkan Domain di Nginx Proxy Manager

1. Buka `http://IP_VM:81` → **Proxy Hosts** → **Add Proxy Host**
2. Isi:
   - **Domain Names**: `kandangberkah.com` (atau domain/subdomain Anda)
   - **Scheme**: `http`
   - **Forward Hostname**: `kb_app` (nama container)
   - **Forward Port**: `9000`
   - ✅ Enable Websockets Support
3. Tab **SSL** → Request Let's Encrypt certificate (gratis HTTPS otomatis)
4. Save

---

### Menambah Project Baru ke VM yang Sama

1. Buat database baru di `infra_db` (SQL seperti di atas)
2. Clone project baru, buat `docker-compose.shared.yml`-nya
3. `docker compose -f docker-compose.shared.yml up -d --build`
4. Daftarkan domain baru di Nginx Proxy Manager UI

Tidak perlu restart atau ubah apapun di project lain. ✓

---

## Konfigurasi Domain & HTTPS (Opsional)

Untuk domain + SSL dengan Let's Encrypt, tambahkan Nginx Proxy Manager atau Caddy di depan stack ini. Atau ganti service `nginx` dengan konfigurasi SSL:

1. Tambahkan sertifikat ke `docker/nginx/`
2. Tambahkan server block port 443 di `default.conf`
3. Update `APP_URL` ke `https://domain.com`

---

## Struktur File Docker

```
bismilahfarm/
├── Dockerfile              # Multi-stage: Node → PHP-FPM → Nginx
├── docker-compose.yml      # Orkestrasi 3 service
├── .dockerignore           # File yang dikecualikan dari build
└── docker/
    ├── entrypoint.sh       # Script startup Laravel (migrate, seed, cache)
    ├── nginx/
    │   └── default.conf    # Konfigurasi Nginx
    └── php/
        └── php.ini         # Konfigurasi PHP production
```

---

## Troubleshooting

### Container `app` langsung exit
```bash
docker compose logs app
```
Biasanya karena `APP_KEY` kosong atau DB belum siap. Pastikan `APP_KEY` sudah diisi.

### Error "SQLSTATE: Access denied"
Password di `DB_PASSWORD` (service app) dan `MYSQL_PASSWORD` (service db) tidak cocok.

### Gambar yang di-upload tidak muncul
```bash
docker compose exec app php artisan storage:link --force
```

### Port 80 sudah dipakai
Ganti port di `docker-compose.yml`:
```yaml
nginx:
  ports:
    - "8080:80"   # akses via http://IP:8080
```

### Reset cache Laravel
```bash
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan optimize
```
