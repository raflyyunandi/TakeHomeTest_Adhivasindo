# Spesifikasi Tabel & SQL

## Tabel: penerbit

| Kolom        | Tipe                 | Null | Key | Keterangan           |
|--------------|----------------------|:----:|:---:|----------------------|
| id_penerbit  | INT (auto increment) | NO   | PK  | ID penerbit          |
| nama         | VARCHAR(100)         | NO   |     | Nama penerbit        |
| tahun_terbit | INT                  | YES  |     | Tahun                |
| created_at   | TIMESTAMP            | YES  |     | Laravel timestamps   |
| updated_at   | TIMESTAMP            | YES  |     | Laravel timestamps   |

## Tabel: buku

| Kolom      | Tipe         | Null | Key | Keterangan                       |
|------------|--------------|:----:|:---:|----------------------------------|
| isbn       | VARCHAR(20)  | NO   | PK  | ISBN                              |
| judul      | VARCHAR(200) | NO   |     | Judul buku                        |
| edisi      | VARCHAR(50)  | YES  |     | Edisi                              |
| kategori   | VARCHAR(50)  | YES  |     | Kategori                           |
| harga      | DECIMAL(10,2)| YES  |     | Harga                              |
| id_penerbit| INT          | YES  | FK  | Relasi ke penerbit.id_penerbit    |
| created_at | TIMESTAMP    | YES  |     | Laravel timestamps                 |
| updated_at | TIMESTAMP    | YES  |     | Laravel timestamps                 |

## Tabel: pembaca

| Kolom        | Tipe           | Null | Key | Keterangan         |
|--------------|----------------|:----:|:---:|--------------------|
| id_pembaca   | INT (auto inc) | NO   | PK  | ID pembaca         |
| nama_depan   | VARCHAR(50)    | NO   |     | Nama depan         |
| nama_belakang| VARCHAR(50)    | YES  |     | Nama belakang      |
| email        | VARCHAR(100)   | YES  |     | Email              |
| no_telepon   | VARCHAR(20)    | YES  |     | Nomor telepon      |
| alamat       | VARCHAR(255)   | YES  |     | Alamat             |
| created_at   | TIMESTAMP      | YES  |     | Laravel timestamps |
| updated_at   | TIMESTAMP      | YES  |     | Laravel timestamps |

## Tabel: peminjaman

| Kolom          | Tipe         | Null | Key | Keterangan                      |
|----------------|--------------|:----:|:---:|---------------------------------|
| id_peminjaman  | INT (auto inc)| NO  | PK  | ID peminjaman                   |
| id_pembaca     | INT          | NO   | FK  | Relasi ke pembaca.id_pembaca    |
| isbn           | VARCHAR(20)  | NO   | FK  | Relasi ke buku.isbn             |
| tanggal_pinjam | DATE         | NO   |     | Tanggal pinjam                   |
| tanggal_kembali| DATE         | YES  |     | Tanggal kembali                  |
| created_at     | TIMESTAMP    | YES  |     | Laravel timestamps               |
| updated_at     | TIMESTAMP    | YES  |     | Laravel timestamps               |

---

## SQL (MySQL) – Contoh Pembuatan Tabel

```sql
CREATE TABLE penerbit (
  id_penerbit INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  tahun_terbit INT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE buku (
  isbn VARCHAR(20) PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  edisi VARCHAR(50) NULL,
  kategori VARCHAR(50) NULL,
  harga DECIMAL(10,2) NULL,
  id_penerbit INT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_buku_penerbit FOREIGN KEY (id_penerbit) REFERENCES penerbit(id_penerbit) ON DELETE SET NULL
);

CREATE TABLE pembaca (
  id_pembaca INT AUTO_INCREMENT PRIMARY KEY,
  nama_depan VARCHAR(50) NOT NULL,
  nama_belakang VARCHAR(50) NULL,
  email VARCHAR(100) NULL,
  no_telepon VARCHAR(20) NULL,
  alamat VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE staf (
  id_staf INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE peminjaman (
  id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
  id_pembaca INT NOT NULL,
  isbn VARCHAR(20) NOT NULL,
  tanggal_pinjam DATE NOT NULL,
  tanggal_kembali DATE NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_peminjaman_pembaca FOREIGN KEY (id_pembaca) REFERENCES pembaca(id_pembaca) ON DELETE CASCADE,
  CONSTRAINT fk_peminjaman_buku FOREIGN KEY (isbn) REFERENCES buku(isbn) ON DELETE CASCADE
);
```
