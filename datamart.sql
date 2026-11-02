-- =========================================================================
-- SYSTEM CONFIGURATION
-- =========================================================================
-- Mengaktifkan ekstensi untuk kebutuhan manipulasi atau pembuatan UUID otomatis jika diperlukan
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- Bersihkan tabel lama jika ada (Urutan dari yang memiliki FK terlebih dahulu agar tidak error)
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS identitas CASCADE;
DROP TABLE IF EXISTS akses CASCADE;

-- =========================================================================
-- 1. TABEL HAK AKSES
-- =========================================================================
CREATE TABLE akses (
    idakses UUID PRIMARY KEY,
    namaakses VARCHAR(80) NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================================
-- 2. TABEL IDENTITAS APLIKASI
-- =========================================================================
CREATE TABLE identitas (
    kode UUID PRIMARY KEY,
    namaapp VARCHAR(55) DEFAULT NULL,
    organisasi VARCHAR(150) DEFAULT NULL,
    alamat VARCHAR(255) DEFAULT NULL,
    kdpos VARCHAR(7) DEFAULT NULL,
    tlp VARCHAR(15) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    logo TEXT DEFAULT NULL -- Menggunakan TEXT sebagai pengganti LONGTEXT MySQL
);

-- =========================================================================
-- 3. TABEL USERS (DENGAN RELASI FOREIGN KEY TERINTEGRASI)
-- =========================================================================
CREATE TABLE users (
    idusers UUID PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    pass VARCHAR(255) NOT NULL, -- Diperlebar menjadi 255 untuk menampung Bcrypt/Hash bawaan Laravel
    nama VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL, -- Diperlebar dari 25 karena ramphapraditya@gmail.com panjangnya 23 karakter (rawan terpotong jika project membesar)
    foto VARCHAR(250) DEFAULT NULL,
    idakses UUID NOT NULL,
    id_pt UUID NOT NULL, -- UUID untuk identifikasi Perguruan Tinggi/Unit terkait
    suspend REAL NOT NULL DEFAULT 0.0, -- Menggunakan REAL sebagai pengganti FLOAT MySQL
    created_at TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    -- Membuat Relasi Foreign Key Resmi ke Tabel Akses
    CONSTRAINT fk_users_akses FOREIGN KEY (idakses) REFERENCES akses(idakses) ON DELETE RESTRICT
);

-- Membuat Index pada FK untuk mengoptimalkan performa query pencarian data saat join
CREATE INDEX idx_users_idakses ON users(idakses);
CREATE INDEX idx_users_id_pt ON users(id_pt);


-- Input Data Akses
INSERT INTO akses (idakses, namaakses, created_at, updated_at) VALUES
('55345bf0-7105-4a1f-b270-69cab578b95e'::uuid, 'ADMINISTRATOR', '2026-04-23 08:09:46', '2026-04-23 08:09:46');

-- Input Data Identitas
INSERT INTO identitas (kode, namaapp, organisasi, alamat, kdpos, tlp, email, logo) VALUES
('18796dd5-cf99-4264-9678-bf1324e4664e'::uuid, 'Data Mart', 'Universitas Dinamika', 'Jl. Raya Kedung Baruk No.98, Kedung Baruk, Kec. Rungkut, Surabaya, Jawa Timur', '60298', '085731803889', 'official@dinamika.ac.id', '1788255423_fe637725d60c334a5ec2.png');

-- Input Data Users
INSERT INTO users (idusers, username, pass, nama, email, foto, idakses, id_pt, suspend, created_at, updated_at) VALUES
('e87bfc07-bb7a-475d-ae75-3ede5f40c43f'::uuid, 'admin', 'aGtq', 'ADMINISTRATOR', 'rampapraditya@gmail.com', '1788246398_08335c68b4a2e01788bb.png', '55345bf0-7105-4a1f-b270-69cab578b95e'::uuid, '3e754e4f-0d4e-4bb7-aa1e-b430cb56040b'::uuid, 0.0, '2026-08-18 11:37:15', '2026-08-18 11:37:15');
