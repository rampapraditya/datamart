-- ============================================================================
-- FULL DATABASE SCHEMA: SISTEM DATA MART P3KM UNIVERSITAS DINAMIKA
-- DBMS     : PostgreSQL
-- Database : datamart
-- Total    : 18 Tabel (Versi UUID, dim_waktu di-generate via coding Laravel)
-- ============================================================================

-- 0. BERSIHKAN SELURUH TABEL LAMA DI DATABASE DATAMART
DROP SCHEMA public CASCADE;
CREATE SCHEMA public;
GRANT ALL ON SCHEMA public TO postgres;
GRANT ALL ON SCHEMA public TO public;

-- ============================================================================
-- 1. TABEL SISTEM, PENGGUNA & PENGATURAN APLIKASI (3 TABEL)
-- ============================================================================

CREATE TABLE roles (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kode_role VARCHAR(30) UNIQUE NOT NULL,
    nama_role VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    role_id UUID NOT NULL REFERENCES roles(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    username VARCHAR(80) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    unit_kerja VARCHAR(100) DEFAULT 'P3KM',
    foto_profil VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE app_settings (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    app_name VARCHAR(150) NOT NULL DEFAULT 'Data Mart P3KM',
    app_short_name VARCHAR(50) NOT NULL DEFAULT 'P3KM Undika',
    instansi VARCHAR(150) NOT NULL DEFAULT 'Universitas Dinamika',
    logo_path VARCHAR(255) DEFAULT 'assets/img/logo-undika.png',
    tahun_aktif VARCHAR(15) DEFAULT '2025/2026',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================================
-- 2. TABEL STAGING AREA ETL (5 TABEL)
-- ============================================================================

CREATE TABLE etl_batches (
    id_batch UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kode_batch VARCHAR(50) UNIQUE NOT NULL,
    kode_sumber VARCHAR(20) NOT NULL,
    nama_file_asli VARCHAR(255) NOT NULL,
    path_file VARCHAR(255),
    total_baris INT DEFAULT 0,
    status_batch VARCHAR(30) DEFAULT 'Uploaded',
    uploaded_by UUID REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE stg_aak (
    id_stg UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_batch UUID NOT NULL REFERENCES etl_batches(id_batch) ON DELETE CASCADE,
    nim_raw VARCHAR(50),
    nama_mahasiswa_raw VARCHAR(200),
    prodi_raw VARCHAR(150),
    jenis_kegiatan_raw VARCHAR(100),
    judul_raw TEXT,
    nidn_pembimbing_raw VARCHAR(50),
    nama_pembimbing_raw VARCHAR(200),
    tanggal_pengajuan_raw VARCHAR(50),
    status_akademik_raw VARCHAR(50),
    is_valid BOOLEAN DEFAULT TRUE,
    pesan_validasi TEXT,
    is_loaded BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE stg_perpustakaan (
    id_stg UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_batch UUID NOT NULL REFERENCES etl_batches(id_batch) ON DELETE CASCADE,
    nim_raw VARCHAR(50),
    nama_mahasiswa_raw VARCHAR(200),
    prodi_raw VARCHAR(150),
    jenis_dokumen_raw VARCHAR(100),
    judul_raw TEXT,
    pembimbing_1_raw VARCHAR(200),
    pembimbing_2_raw VARCHAR(200),
    tanggal_lulus_raw VARCHAR(50),
    url_repository_raw TEXT,
    is_valid BOOLEAN DEFAULT TRUE,
    pesan_validasi TEXT,
    is_loaded BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE stg_prodi (
    id_stg UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_batch UUID NOT NULL REFERENCES etl_batches(id_batch) ON DELETE CASCADE,
    nim_raw VARCHAR(50),
    nama_mahasiswa_raw VARCHAR(200),
    nidn_dosen_raw VARCHAR(50),
    nama_dosen_raw VARCHAR(200),
    judul_publikasi_raw TEXT,
    jenis_publikasi_raw VARCHAR(100),
    nama_jurnal_prosiding_raw VARCHAR(255),
    tanggal_terbit_raw VARCHAR(50),
    link_publikasi_raw TEXT,
    is_valid BOOLEAN DEFAULT TRUE,
    pesan_validasi TEXT,
    is_loaded BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE stg_kemahasiswaan (
    id_stg UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_batch UUID NOT NULL REFERENCES etl_batches(id_batch) ON DELETE CASCADE,
    nim_ketua_raw VARCHAR(50),
    nama_ketua_raw VARCHAR(200),
    prodi_raw VARCHAR(150),
    nama_program_raw VARCHAR(100),
    judul_kegiatan_raw TEXT,
    dosen_pendamping_raw VARCHAR(200),
    nidn_pendamping_raw VARCHAR(50),
    tahun_pendanaan_raw VARCHAR(20),
    nominal_dana_raw VARCHAR(50),
    status_lolos_raw VARCHAR(50),
    is_valid BOOLEAN DEFAULT TRUE,
    pesan_validasi TEXT,
    is_loaded BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================================
-- 3. CORE DATA MART / STAR SCHEMA (7 TABEL: 6 DIMENSI + 1 FAKTA)
-- ============================================================================

CREATE TABLE dim_waktu (
    id_dim_waktu UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    tanggal DATE UNIQUE NOT NULL,
    hari INT NOT NULL,
    bulan INT NOT NULL,
    nama_bulan VARCHAR(20) NOT NULL,
    kuartal INT NOT NULL,
    tahun INT NOT NULL,
    semester VARCHAR(10) NOT NULL,
    tahun_akademik VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dim_sumber_data (
    id_dim_sumber_data UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kode_sumber VARCHAR(20) UNIQUE NOT NULL,
    nama_unit VARCHAR(100) NOT NULL,
    jenis_media VARCHAR(50) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dim_jenis_penelitian (
    id_dim_jenis_penelitian UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kode_jenis VARCHAR(20) UNIQUE NOT NULL,
    nama_jenis VARCHAR(100) NOT NULL,
    kategori_utama VARCHAR(50) NOT NULL,
    tingkat VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dim_program_studi (
    id_dim_prodi UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kode_prodi VARCHAR(20) UNIQUE NOT NULL,
    nama_prodi VARCHAR(100) NOT NULL,
    jenjang VARCHAR(10) NOT NULL,
    fakultas VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dim_dosen (
    id_dim_dosen UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    nidn_nik VARCHAR(30) UNIQUE NOT NULL,
    nama_dosen VARCHAR(150) NOT NULL,
    gelar_depan VARCHAR(30),
    gelar_belakang VARCHAR(50),
    nama_lengkap_gelar VARCHAR(200) NOT NULL,
    homebase_prodi VARCHAR(100),
    status_aktif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dim_mahasiswa (
    id_dim_mahasiswa UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama_mahasiswa VARCHAR(150) NOT NULL,
    angkatan INT NOT NULL,
    kode_prodi VARCHAR(20),
    jenis_kelamin CHAR(1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE fact_penelitian_mahasiswa (
    id_fact_penelitian UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_dim_waktu UUID NOT NULL REFERENCES dim_waktu(id_dim_waktu) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_dim_mahasiswa UUID NOT NULL REFERENCES dim_mahasiswa(id_dim_mahasiswa) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_dim_prodi UUID NOT NULL REFERENCES dim_program_studi(id_dim_prodi) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_dim_dosen UUID NOT NULL REFERENCES dim_dosen(id_dim_dosen) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_dim_jenis_penelitian UUID NOT NULL REFERENCES dim_jenis_penelitian(id_dim_jenis_penelitian) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_dim_sumber_data UUID NOT NULL REFERENCES dim_sumber_data(id_dim_sumber_data) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_batch UUID REFERENCES etl_batches(id_batch) ON DELETE SET NULL,
    judul_penelitian TEXT NOT NULL,
    peran_dosen VARCHAR(50) DEFAULT 'Pembimbing Utama',
    status_penelitian VARCHAR(30) DEFAULT 'Selesai',
    url_dokumen TEXT,
    hash_unik VARCHAR(64) UNIQUE NOT NULL,
    jumlah_penelitian INT DEFAULT 1 NOT NULL,
    jumlah_luaran INT DEFAULT 1 NOT NULL,
    dana_hibah NUMERIC(15, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_fact_waktu ON fact_penelitian_mahasiswa(id_dim_waktu);
CREATE INDEX idx_fact_prodi ON fact_penelitian_mahasiswa(id_dim_prodi);
CREATE INDEX idx_fact_jenis ON fact_penelitian_mahasiswa(id_dim_jenis_penelitian);
CREATE INDEX idx_fact_sumber ON fact_penelitian_mahasiswa(id_dim_sumber_data);
CREATE INDEX idx_fact_dosen ON fact_penelitian_mahasiswa(id_dim_dosen);

-- ============================================================================
-- 4. TABEL LOG ETL & EVALUASI KUALITAS DATA (3 TABEL)
-- ============================================================================

CREATE TABLE etl_logs (
    id_log UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_batch UUID REFERENCES etl_batches(id_batch) ON DELETE CASCADE,
    tahap_etl VARCHAR(30) NOT NULL,
    total_diproses INT DEFAULT 0,
    total_sukses INT DEFAULT 0,
    total_duplikat INT DEFAULT 0,
    total_gagal INT DEFAULT 0,
    durasi_detik NUMERIC(8, 2) DEFAULT 0,
    status_eksekusi VARCHAR(20) NOT NULL,
    detail_pesan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE data_quality_tests (
    id_dq_test UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kode_pengujian VARCHAR(50) UNIQUE NOT NULL,
    tanggal_uji TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_batch UUID REFERENCES etl_batches(id_batch) ON DELETE SET NULL,
    total_record_diuji INT NOT NULL,
    skor_completeness NUMERIC(5, 2) DEFAULT 0,
    skor_consistency NUMERIC(5, 2) DEFAULT 0,
    skor_accuracy NUMERIC(5, 2) DEFAULT 0,
    skor_uniqueness NUMERIC(5, 2) DEFAULT 0,
    skor_timeliness NUMERIC(5, 2) DEFAULT 0,
    skor_validity NUMERIC(5, 2) DEFAULT 0,
    skor_rata_rata NUMERIC(5, 2) DEFAULT 0,
    kesimpulan TEXT,
    diuji_oleh UUID REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE data_quality_details (
    id_dq_detail UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    id_dq_test UUID NOT NULL REFERENCES data_quality_tests(id_dq_test) ON DELETE CASCADE,
    dimensi_kualitas VARCHAR(30) NOT NULL,
    nama_kolom VARCHAR(100),
    jumlah_valid INT DEFAULT 0,
    jumlah_anomali INT DEFAULT 0,
    persentase_skor NUMERIC(5, 2) DEFAULT 0,
    contoh_temuan TEXT
);

-- ============================================================================
-- 5. DATA AWAL (SEEDER) UNTUK SISTEM & MASTER DIMENSI
-- ============================================================================

INSERT INTO roles (kode_role, nama_role, deskripsi) VALUES
('ADMIN_P3KM', 'Administrator P3KM', 'Akses penuh master dimensi, ETL, dan kualitas data'),
('PIMPINAN', 'Pimpinan / Kepala P3KM', 'Akses dashboard analitik dan laporan'),
('OPERATOR', 'Staf Unit Sumber Data', 'Akses unggah data mentah unit sumber');

INSERT INTO users (role_id, name, email, username, password, unit_kerja) VALUES
((SELECT id FROM roles WHERE kode_role = 'ADMIN_P3KM'), 'Insoraki Angelin Baransano', 'admin.p3km@dinamika.ac.id', 'adminp3km', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'P3KM'),
((SELECT id FROM roles WHERE kode_role = 'PIMPINAN'), 'Kepala P3KM Undika', 'kap3km@dinamika.ac.id', 'kap3km', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'P3KM');

INSERT INTO app_settings (app_name, app_short_name, instansi, tahun_aktif) VALUES
('Data Mart Penelitian Mahasiswa', 'P3KM Undika', 'Universitas Dinamika', '2025/2026');

INSERT INTO dim_sumber_data (kode_sumber, nama_unit, jenis_media, keterangan) VALUES
('SRC-AAK', 'Administrasi Akademik dan Kemahasiswaan (AAK)', 'Spreadsheet / Sistem Akademik', 'Data Tugas Akhir dan Kerja Praktik berjalan'),
('SRC-PERPUS', 'Perpustakaan Universitas Dinamika', 'Repository Institusi', 'Data Tugas Akhir dan Kerja Praktik selesai'),
('SRC-PRODI', 'Program Studi S1 Sistem Informasi', 'Spreadsheet / Email', 'Data publikasi ilmiah kolaborasi dosen dan mahasiswa'),
('SRC-MHS', 'Bagian Kemahasiswaan', 'Google Form / Spreadsheet', 'Data program kreativitas dan hibah (PKM, P2MW, PPK Ormawa)');

INSERT INTO dim_jenis_penelitian (kode_jenis, nama_jenis, kategori_utama, tingkat) VALUES
('JNS-TA', 'Tugas Akhir / Skripsi', 'Akademik', 'Internal'),
('JNS-KP', 'Kerja Praktik', 'Akademik', 'Internal'),
('JNS-JURNAL', 'Publikasi Jurnal Ilmiah', 'Publikasi', 'Nasional'),
('JNS-PROSIDING', 'Prosiding Seminar / Konferensi', 'Publikasi', 'Nasional'),
('JNS-PKM', 'Program Kreativitas Mahasiswa (PKM)', 'Hibah/Kompetisi', 'Nasional'),
('JNS-P2MW', 'Program Pembinaan Mahasiswa Wirausaha (P2MW)', 'Hibah/Kompetisi', 'Nasional'),
('JNS-PPK', 'Program Penguatan Kapasitas Ormawa (PPK Ormawa)', 'Hibah/Kompetisi', 'Nasional');

INSERT INTO dim_program_studi (kode_prodi, nama_prodi, jenjang, fakultas) VALUES
('41010', 'S1 Sistem Informasi', 'S1', 'Fakultas Teknologi dan Informatika'),
('41020', 'S1 Teknik Komputer', 'S1', 'Fakultas Teknologi dan Informatika'),
('39010', 'D3 Sistem Informasi', 'D3', 'Fakultas Teknologi dan Informatika'),
('42010', 'S1 Desain Komunikasi Visual', 'S1', 'Fakultas Desain dan Industri Kreatif'),
('42020', 'S1 Desain Produk', 'S1', 'Fakultas Desain dan Industri Kreatif'),
('51010', 'S1 Manajemen', 'S1', 'Fakultas Ekonomi dan Bisnis'),
('51020', 'S1 Akuntansi', 'S1', 'Fakultas Ekonomi dan Bisnis');
