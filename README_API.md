# API Dokumentasi

## Autentikasi

### Register (role=user)
- `POST /api/auth/register`

Body:
```json
{
  "name": "User",
  "email": "user@mail.com",
  "password": "password123"
}
```

Response (201):
```json
{
  "token": "xxxxx.yyyyy.zzzzz",
  "access_token": "xxxxx.yyyyy.zzzzz",
  "token_type": "Bearer",
  "user": { "id": 1, "name": "User", "email": "user@mail.com", "role": "user" }
}
```

### Login
- Admin: `POST /api/auth/login-admin`
- User: `POST /api/auth/login-user`

Body:
```json
{ "email": "user@mail.com", "password": "password123" }
```

Response (200): sama seperti register (mengembalikan `token` dan `access_token`).

### JWT Header
Tambahkan header pada endpoint protected:
```
Authorization: Bearer <token>
```

### Me
- `GET /api/me`

Response:
```json
{ "data": { "id": 1, "name": "User", "email": "user@mail.com", "role": "user" } }
```

## Role & Akses
- Kolom `users.role` default `user`.
- Register selalu membuat `role=user`.
- Promosikan admin via SQL:
```sql
UPDATE users SET role='admin' WHERE email='admin@mail.com';
```

Matrix akses:
- Umum: `GET /api/me`
- Khusus User:
  - `GET /api/user/publishers`
  - `GET /api/user/books`
  - `GET /api/user/loans`
  - `POST /api/user/borrow`
- Khusus Admin (middleware `admin`):
  - CRUD `penerbit`, `buku`, `pembaca`, `peminjaman`

Guard:
- Semua protected memakai guard `auth:api` (JWT).
- Admin route menambah middleware `admin`.

## Endpoint User

### Daftar Penerbit (filter)
- `GET /api/user/publishers?per_page=100`

### Daftar Buku (search + filter + paginate)
- `GET /api/user/books?q=laravel&kategori=novel&id_penerbit=1&per_page=10`
Response menyertakan field `available` untuk status ketersediaan.

### Daftar Pinjaman User
- `GET /api/user/loans?per_page=50`

### Buat Peminjaman
- `POST /api/user/borrow`

Body:
```json
{
  "isbn": "978-123",
  "tanggal_pinjam": "2026-03-13",
  "tanggal_kembali": "2026-03-20"
}
```

## Endpoint Admin (CRUD)

### Penerbit
- `GET /api/penerbit?q=gramedia&per_page=10`
- `POST /api/penerbit`
- `GET /api/penerbit/{id_penerbit}`
- `PUT /api/penerbit/{id_penerbit}`
- `DELETE /api/penerbit/{id_penerbit}`

Body:
```json
{ "nama": "Gramedia", "tahun_terbit": 2020 }
```

### Buku
- `GET /api/buku?q=java&per_page=10`
- `POST /api/buku`
- `GET /api/buku/{isbn}`
- `PUT /api/buku/{isbn}`
- `DELETE /api/buku/{isbn}`

Body:
```json
{
  "isbn": "978-123",
  "judul": "Pemrograman Laravel",
  "edisi": "1",
  "kategori": "Programming",
  "harga": 120000,
  "id_penerbit": 1
}
```

### Pembaca
- `GET /api/pembaca?q=rafly&per_page=10`
- `POST /api/pembaca`
- `GET /api/pembaca/{id_pembaca}`
- `PUT /api/pembaca/{id_pembaca}`
- `DELETE /api/pembaca/{id_pembaca}`

### Peminjaman
- `GET /api/peminjaman?per_page=10`
- `GET /api/peminjaman?id_pembaca=1&isbn=978-123`
- `POST /api/peminjaman`
- `GET /api/peminjaman/{id_peminjaman}`
- `PUT /api/peminjaman/{id_peminjaman}`
- `DELETE /api/peminjaman/{id_peminjaman}`

## Contoh cURL

Login Admin:
```bash
curl -X POST http://localhost:8000/api/auth/login-admin \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@mail.com","password":"password123"}'
```

Login User:
```bash
curl -X POST http://localhost:8000/api/auth/login-user \
  -H "Content-Type: application/json" \
  -d '{"email":"user@mail.com","password":"password123"}'
```

Daftar Penerbit (JWT):
```bash
curl http://localhost:8000/api/user/publishers?per_page=100 \
  -H "Authorization: Bearer <token>"
```

Pinjam Buku (JWT user):
```bash
curl -X POST http://localhost:8000/api/user/borrow \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <token>" \
  -d '{"isbn":"978-123","tanggal_pinjam":"2026-03-13","tanggal_kembali":"2026-03-20"}'
```
