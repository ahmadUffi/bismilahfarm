# Deploy ke Coolify

Project ini dideploy sebagai Docker Compose stack: Nginx + PHP-FPM + MySQL.

## Konfigurasi resource

1. Push repository ke Git provider yang dapat diakses Coolify.
2. Di Coolify pilih **New Resource** lalu repository ini.
3. Pilih build pack **Docker Compose**.
4. Isi Compose file dengan `/docker-compose.coolify.yml`.
5. Pada service `nginx`, pasang domain HTTPS. Port container-nya adalah `80`.

Jangan tambahkan domain ke service `app` atau `db`; keduanya hanya boleh diakses dari network internal stack.

## Environment variables wajib

Isi nilai berikut di Coolify sebelum deploy:

```dotenv
APP_KEY=base64:HASIL_GENERATE_KEY
APP_URL=https://domain-anda.com
DB_PASSWORD=PASSWORD_DATABASE_KUAT
DB_ROOT_PASSWORD=PASSWORD_ROOT_DATABASE_KUAT
ADMIN_PASSWORD=PASSWORD_ADMIN_KUAT
```

Generate `APP_KEY` sekali saja, lalu simpan nilainya dan jangan diganti setelah aplikasi memiliki data:

```bash
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
```

Variabel opsional sudah memiliki default:

```dotenv
APP_NAME=Kandang Berkah
ADMIN_EMAIL=admin@kandangberkah.id
DB_DATABASE=kandang_berkah
DB_USERNAME=kandang
SEED_DB=false
```

Set `SEED_DB=true` hanya pada deploy pertama agar admin dan data awal dibuat. Setelah deploy pertama berhasil, ubah menjadi `false` agar perubahan data tidak ditimpa saat redeploy. Password admin yang sudah ada tidak akan di-reset oleh seeder.

## Verifikasi setelah deploy

- Buka `https://domain-anda.com/up`; respons harus `200` dan berisi `OK`.
- Buka landing page dan pastikan aset CSS/JS termuat.
- Login memakai `ADMIN_EMAIL` dan `ADMIN_PASSWORD`.
- Upload satu gambar dari admin lalu pastikan gambar tetap ada setelah redeploy.
- Pastikan ketiga service (`nginx`, `app`, dan `db`) berstatus healthy.

Database dan upload disimpan dalam named volumes. Jangan menghapus volumes saat redeploy.
