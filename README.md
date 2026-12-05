# SIAP — Sistem Informasi Aplikasi Perkebunan

ERP web untuk perkebunan kelapa sawit (HC & Payroll, Accounting, Inventory, Pabrik, Teknik, SPK, Sales, GRL).

Dokumentasi lengkap (panduan pengguna, admin, teknis, changelog): `D:\MY DATA\PROJECT WEB\SIAP-ERP\dokumentasi-siap.html`

## Kebutuhan
- PHP **7.4** (CodeIgniter 2.2.1 tidak jalan di PHP 8) dengan `pgsql`, `pdo_pgsql`, `gd`, `mbstring`, `zip`
- PostgreSQL (database `siapdb`)
- Apache dengan `AllowOverride All` (dipakai `.htaccess` pengaman)

## Menjalankan lokal (Laragon)
```bash
psql -U postgres -c "CREATE DATABASE siapdb ENCODING 'UTF8' TEMPLATE template0;"
pg_restore -U postgres -d siapdb -j 6 --no-owner siap-001.backup
# WAJIB: aplikasi mengirim tanggal dd/mm/yyyy
psql -U postgres -d siapdb -c "ALTER DATABASE siapdb SET datestyle = 'ISO, DMY';"
```
Restart Apache setelahnya (koneksi DB persisten).
Atur koneksi di `application/config/database.php`, lalu buka `http://localhost/siap`.

## File penting
| File | Isi |
|---|---|
| `application/hooks/authenticate.php` | Autentikasi, sesi tunggal (token), hak akses per menu, route publik/admin/blokir |
| `application/models/user.php` | Login (bcrypt + migrasi MD5), manajemen user |
| `application/helpers/siap_helper.php` | `siap_safe_filename()`, `siap_upload_types()`, `e()` |
| `application/views/mainmenu.php` | Layout utama |
| `css/siap-theme.css`, `js/siap-ui.js` | Tema & perilaku responsif |

## Aturan kode
- Query: selalu parameter binding `$this->db->query($sql, array(...))`.
- Output teks di view: `<?php echo e($value); ?>`.
- Upload: `siap_safe_filename()` + whitelist ekstensi.
- Endpoint tanpa login baru: tambahkan ke `$public` di hook.
- Setelah ubah CSS/JS: naikkan `?v=` di `mainmenu.php`.
