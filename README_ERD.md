# ERD

Diagram relasi entitas untuk aplikasi Pinjam Buku.

```mermaid
erDiagram
    Penerbit ||--o{ Buku : menerbitkan
    Pembaca ||--o{ Peminjaman : meminjam
    Buku ||--o{ Peminjaman : dipinjam_dalam

    Penerbit {
        INT id_penerbit PK
        VARCHAR nama
        INT tahun_terbit
    }

    Buku {
        VARCHAR isbn PK
        VARCHAR judul
        VARCHAR edisi
        VARCHAR kategori
        DECIMAL harga
        INT id_penerbit FK
    }

    Pembaca {
        INT id_pembaca PK
        VARCHAR nama_depan
        VARCHAR nama_belakang
        VARCHAR email
        VARCHAR no_telepon
        VARCHAR alamat
    }

    Peminjaman {
        INT id_peminjaman PK
        INT id_pembaca FK
        VARCHAR isbn FK
        DATE tanggal_pinjam
        DATE tanggal_kembali
    }
```
