# Inventory Nibras

Aplikasi inventory berbasis Laravel untuk tiga service:

- `pencatatan`: pencatatan barang dan mutasi stok.
- `cetak-laporan`: ringkasan, laporan stok, dan laporan mutasi yang bisa dicetak dari browser.
- `pembayaran`: pembuatan checkout dan pemantauan status pembayaran DOKU.
- `notifikasi-chat`: notifikasi stok minimum dan chat internal gudang.

## Menyiapkan Neon Postgres

1. Buat database di Neon.
2. Salin connection string atau isi kredensial ke `.env`.
3. Pastikan SSL aktif dengan `DB_SSLMODE=require`.

```bash
cp .env.example .env
```

Isi minimal:

```dotenv
APP_KEY=base64:isi_dengan_hasil_key_generate
DATABASE_URL=postgresql://user:password@host/dbname?sslmode=require
```

## Menjalankan dengan Docker Compose

```bash
docker compose build
docker compose run --rm pencatatan php artisan key:generate
docker compose run --rm pencatatan php artisan migrate
docker compose up -d
```

URL lokal utama:

- Pencatatan: http://localhost/pencatatan
- Cetak laporan: http://localhost/cetak-laporan
- Pembayaran: http://localhost/pembayaran
- Notifikasi & chat: http://localhost/notifikasi-chat
- Dashboard Traefik: http://localhost:8080

URL berbasis host Traefik juga tersedia jika environment lokal mendukung subdomain `.localhost`:

- Pencatatan: http://pencatatan.localhost/pencatatan
- Cetak laporan: http://laporan.localhost/cetak-laporan
- Pembayaran: http://pembayaran.localhost/pembayaran
- Notifikasi & chat: http://chat.localhost/notifikasi-chat

Untuk Google OAuth lokal, buka aplikasi lewat `http://localhost/pencatatan` dan pakai redirect URI berikut di `.env` serta Google Cloud Console:

```dotenv
GOOGLE_REDIRECT_URI=http://localhost/pencatatan/auth/google/callback
```

Ketiga service Laravel memakai database Neon yang sama, sehingga data stok, laporan, notifikasi, dan chat tetap tersinkron.
