-- Migrasi bertahap tabel users dari Praktikum 10 ke Praktikum 11
-- Nama: Alleizandro Lim | NIM: 312510395 | Kelas: I252A
-- Hash dihasilkan menggunakan PHP password_hash(..., PASSWORD_DEFAULT)

USE latihan_oop;

-- Tahap 1: Tambah kolom password_hash sebagai nullable untuk tabel yang sudah memiliki baris
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER email;

-- Tahap 2: Isi hash bcrypt untuk akun lama dan normalisasi nilai role menjadi admin / user
UPDATE users
SET password_hash = '$2y$12$v9vlZ6MXB0OKH.v528LLiuJ6IZVHGS/ebsXRI38iORKwDaCrJvKp.',
    role = 'admin'
WHERE email = 'alleizandro@kampus.ac.id';

UPDATE users
SET password_hash = '$2y$12$eQeXRSkexV6/MwtipMOrlOHyIY/qHdVjczvKMnpTgmpv7yEsg7LU2',
    role = 'user'
WHERE email = 'nadia.editor@kampus.ac.id';

UPDATE users
SET password_hash = '$2y$12$josxdmGT0sBnRj0PHrF04eVxacwBvOYmXDWu8kWMapaZETSdCCy8W',
    role = 'user'
WHERE email = 'dimas.gudang@kampus.ac.id';

UPDATE users
SET password_hash = '$2y$12$josxdmGT0sBnRj0PHrF04eVxacwBvOYmXDWu8kWMapaZETSdCCy8W',
    role = 'user'
WHERE password_hash IS NULL OR password_hash = '';

-- Tahap 3: Kunci password_hash menjadi NOT NULL dan sesuaikan panjang serta default role
ALTER TABLE users
    MODIFY COLUMN password_hash VARCHAR(255) NOT NULL,
    MODIFY COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
