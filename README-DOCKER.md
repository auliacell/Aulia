# Setup Laravel dengan Docker

## Cara Menjalankan

1. **Build dan jalankan container:**
   ```bash
   docker-compose up -d --build
   ```

2. **Jalankan migrasi database:**
   ```bash
   docker-compose exec app php artisan migrate
   ```

3. **Seed database dengan user default:**
   ```bash
   docker-compose exec app php artisan db:seed
   ```

4. **Akses aplikasi:**
   - URL: http://localhost:8009
   - Login: http://localhost:8009/login
   - phpMyAdmin: http://localhost:8088

## Kredensial Login

### Aplikasi Laravel
- **Email:** admin@example.com
- **Password:** password

### phpMyAdmin
- **Server:** db
- **Username:** user
- **Password:** password
- (atau gunakan root/123// untuk akses penuh)

## Perintah Berguna

- **Stop container:**
  ```bash
  docker-compose down
  ```

- **Lihat logs:**
  ```bash
  docker-compose logs -f
  ```

- **Masuk ke container app:**
  ```bash
  docker-compose exec app bash
  ```

- **Clear cache:**
  ```bash
  docker-compose exec app php artisan cache:clear
  docker-compose exec app php artisan config:clear
  ```

## Struktur Volume

**App container:**
- Bind mount: `./app`, `./bootstrap`, `./config`, `./database`, `./public`, `./resources`, `./routes`, `./storage`, `./tests`
- File: `artisan`, `composer.json`, `composer.lock`, `.env`
- Vendor: Dari Docker image (tidak di-mount)

**Nginx container:**
- Bind mount: `./public` (cukup public aja)

**MySQL:** Named volume `mysql_data` (data di Docker, tidak di host)

**Konsep:**
- Composer install dijalankan saat build image (Dockerfile)
- Folder vendor ada di dalam image, TIDAK di-mount dari host
- Folder lain di-mount dari host untuk development yang lebih cepat

**Urutan Eksekusi:**
1. Build Image (Dockerfile) → Install dependencies ke /var/www/vendor
2. Run Container → Jalankan container dari image
3. Mount Volume → Folder host di-mount, tapi vendor tetap pakai dari image

## Database Configuration

- **Host:** db
- **Port:** 3300 (host) / 3306 (container)
- **Database:** simple_db
- **Username:** user
- **Password:** password
- **Root Password:** 123//
