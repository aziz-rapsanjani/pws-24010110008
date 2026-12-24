# Tugas 1 & 2 Pemrograman Web Service — REST API Wilayah

## Identitas Mahasiswa
- **Nama**: Aziz Rapsanjani
- **NIM**: 24010110008

## Perhitungan Nomor Provinsi
Rumus: `Nomor provinsi = (dua digit terakhir NIM mod 38) + 1`

- Dua digit terakhir NIM: `08`
- Perhitungan: `(8 mod 38) + 1 = 8 + 1 = 9`
- Provinsi: **Kepulauan Bangka Belitung** (Kode Kemendagri: `19`)

## Daftar Endpoint

Semua endpoint diawali `/api` dengan header `Accept: application/json`.

### City (Kota/Kabupaten)
| Method | Endpoint | Keterangan | Status |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/cities` | Daftar kota (paginasi 10/halaman, urut `code`) | `200` |
| `GET` | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi | `200` / `404` |
| `GET` | `/api/cities/{city}` | Detail kota beserta data `province` | `200` / `404` |
| `POST` | `/api/cities` | Tambah kota baru | `201` / `422` |
| `PUT` | `/api/cities/{city}` | Ubah seluruh data kota (semua field wajib) | `200` / `422` |
| `PATCH` | `/api/cities/{city}` | Ubah sebagian data kota | `200` / `422` |
| `DELETE` | `/api/cities/{city}` | Hapus kota (soft delete; ditolak jika masih punya kecamatan) | `204` / `409` |

### District (Kecamatan)
| Method | Endpoint | Keterangan | Status |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/districts` | Daftar kecamatan (paginasi 10/halaman, urut `code`) | `200` |
| `GET` | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota | `200` / `404` |
| `GET` | `/api/districts/{district}` | Detail kecamatan beserta data `city` | `200` / `404` |
| `POST` | `/api/districts` | Tambah kecamatan baru | `201` / `422` |
| `PUT` | `/api/districts/{district}` | Ubah seluruh data kecamatan (semua field wajib) | `200` / `422` |
| `PATCH` | `/api/districts/{district}` | Ubah sebagian data kecamatan | `200` / `422` |
| `DELETE` | `/api/districts/{district}` | Hapus kecamatan (soft delete) | `204` |

## Tugas 3: JWT dan Hak Akses

### Tabel Hak Akses
| Endpoint | Tanpa Token | `user` | `operator` | `admin` |
| :--- | :---: | :---: | :---: | :---: |
| `GET` semua `provinces`, `cities`, `districts` | `401` | `200` | `200` | `200` |
| `POST`, `PUT`, `PATCH`, `DELETE /api/provinces` | `401` | `403` | `403` | Diizinkan |
| `POST`, `PUT`, `PATCH`, `DELETE /api/cities` & `/api/districts` | `401` | `403` | Diizinkan | Diizinkan |
| `POST /api/cities/{id}/restore` & `/api/districts/{id}/restore` | `401` | `403` | `403` | Diizinkan |

### Contoh Respons Restore Berhasil (`200 OK`)
```json
{
    "data": {
        "id": 5,
        "province_id": 1,
        "code": "99.99",
        "name": "Kota Uji",
        "created_at": "...",
        "updated_at": "..."
    }
}
```

## Cara Menjalankan Project
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve