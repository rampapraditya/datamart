--
-- PostgreSQL database dump
--

\restrict rFzlAFqI99288jZd1nTEdKugRd79QAHJVouQvdjqMQewgcltWAyLS4pCy7hnkcm

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-11-27 10:55:14

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

DROP DATABASE datamart;
--
-- TOC entry 5246 (class 1262 OID 16388)
-- Name: datamart; Type: DATABASE; Schema: -; Owner: postgres
--

CREATE DATABASE datamart WITH TEMPLATE = template0 ENCODING = 'UTF8' LOCALE_PROVIDER = libc LOCALE = 'English_Indonesia.1252';


ALTER DATABASE datamart OWNER TO postgres;

\unrestrict rFzlAFqI99288jZd1nTEdKugRd79QAHJVouQvdjqMQewgcltWAyLS4pCy7hnkcm
\connect datamart
\restrict rFzlAFqI99288jZd1nTEdKugRd79QAHJVouQvdjqMQewgcltWAyLS4pCy7hnkcm

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 5 (class 2615 OID 24580)
-- Name: public; Type: SCHEMA; Schema: -; Owner: postgres
--

-- *not* creating schema, since initdb creates it


ALTER SCHEMA public OWNER TO postgres;

--
-- TOC entry 5247 (class 0 OID 0)
-- Dependencies: 5
-- Name: SCHEMA public; Type: COMMENT; Schema: -; Owner: postgres
--

COMMENT ON SCHEMA public IS '';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 221 (class 1259 OID 24623)
-- Name: app_settings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.app_settings (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    app_name character varying(150) DEFAULT 'Data Mart P3KM'::character varying NOT NULL,
    app_short_name character varying(50) DEFAULT 'P3KM Undika'::character varying NOT NULL,
    instansi character varying(150) DEFAULT 'Universitas Dinamika'::character varying NOT NULL,
    logo_path character varying(255) DEFAULT 'assets/img/logo-undika.png'::character varying,
    tahun_aktif character varying(15) DEFAULT '2025/2026'::character varying,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.app_settings OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 24952)
-- Name: data_quality_details; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.data_quality_details (
    id_dq_detail uuid DEFAULT gen_random_uuid() NOT NULL,
    id_dq_test uuid NOT NULL,
    dimensi_kualitas character varying(30) NOT NULL,
    nama_kolom character varying(100),
    jumlah_valid integer DEFAULT 0,
    jumlah_anomali integer DEFAULT 0,
    persentase_skor numeric(5,2) DEFAULT 0,
    contoh_temuan text
);


ALTER TABLE public.data_quality_details OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 24921)
-- Name: data_quality_tests; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.data_quality_tests (
    id_dq_test uuid DEFAULT gen_random_uuid() NOT NULL,
    kode_pengujian character varying(50) NOT NULL,
    tanggal_uji timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    id_batch uuid,
    total_record_diuji integer NOT NULL,
    skor_completeness numeric(5,2) DEFAULT 0,
    skor_consistency numeric(5,2) DEFAULT 0,
    skor_accuracy numeric(5,2) DEFAULT 0,
    skor_uniqueness numeric(5,2) DEFAULT 0,
    skor_timeliness numeric(5,2) DEFAULT 0,
    skor_validity numeric(5,2) DEFAULT 0,
    skor_rata_rata numeric(5,2) DEFAULT 0,
    kesimpulan text,
    diuji_oleh uuid
);


ALTER TABLE public.data_quality_tests OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 24800)
-- Name: dim_dosen; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dim_dosen (
    id_dim_dosen uuid DEFAULT gen_random_uuid() NOT NULL,
    nidn_nik character varying(30) NOT NULL,
    nama_dosen character varying(150) NOT NULL,
    gelar_depan character varying(30),
    gelar_belakang character varying(50),
    nama_lengkap_gelar character varying(200) NOT NULL,
    homebase_prodi character varying(100),
    status_aktif boolean DEFAULT true,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dim_dosen OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 24771)
-- Name: dim_jenis_penelitian; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dim_jenis_penelitian (
    id_dim_jenis_penelitian uuid DEFAULT gen_random_uuid() NOT NULL,
    kode_jenis character varying(20) NOT NULL,
    nama_jenis character varying(100) NOT NULL,
    kategori_utama character varying(50) NOT NULL,
    tingkat character varying(30),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dim_jenis_penelitian OWNER TO postgres;

--
-- TOC entry 228 (class 1259 OID 24817)
-- Name: dim_mahasiswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dim_mahasiswa (
    id_dim_mahasiswa uuid DEFAULT gen_random_uuid() NOT NULL,
    nim character varying(20) NOT NULL,
    nama_mahasiswa character varying(150) NOT NULL,
    angkatan integer NOT NULL,
    kode_prodi character varying(20),
    jenis_kelamin character(1),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dim_mahasiswa OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 24785)
-- Name: dim_program_studi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dim_program_studi (
    id_dim_prodi uuid DEFAULT gen_random_uuid() NOT NULL,
    kode_prodi character varying(20) NOT NULL,
    nama_prodi character varying(100) NOT NULL,
    jenjang character varying(10) NOT NULL,
    fakultas character varying(100) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dim_program_studi OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 24755)
-- Name: dim_sumber_data; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dim_sumber_data (
    id_dim_sumber_data uuid DEFAULT gen_random_uuid() NOT NULL,
    kode_sumber character varying(20) NOT NULL,
    nama_unit character varying(100) NOT NULL,
    jenis_media character varying(50) NOT NULL,
    keterangan text,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dim_sumber_data OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 24736)
-- Name: dim_waktu; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dim_waktu (
    id_dim_waktu uuid DEFAULT gen_random_uuid() NOT NULL,
    tanggal date NOT NULL,
    hari integer NOT NULL,
    bulan integer NOT NULL,
    nama_bulan character varying(20) NOT NULL,
    kuartal integer NOT NULL,
    tahun integer NOT NULL,
    semester character varying(10) NOT NULL,
    tahun_akademik character varying(15) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dim_waktu OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 24641)
-- Name: etl_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.etl_batches (
    id_batch uuid DEFAULT gen_random_uuid() NOT NULL,
    kode_batch character varying(50) NOT NULL,
    kode_sumber character varying(20) NOT NULL,
    nama_file_asli character varying(255) NOT NULL,
    path_file character varying(255),
    total_baris integer DEFAULT 0,
    status_batch character varying(30) DEFAULT 'Uploaded'::character varying,
    uploaded_by uuid,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.etl_batches OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 24899)
-- Name: etl_logs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.etl_logs (
    id_log uuid DEFAULT gen_random_uuid() NOT NULL,
    id_batch uuid,
    tahap_etl character varying(30) NOT NULL,
    total_diproses integer DEFAULT 0,
    total_sukses integer DEFAULT 0,
    total_duplikat integer DEFAULT 0,
    total_gagal integer DEFAULT 0,
    durasi_detik numeric(8,2) DEFAULT 0,
    status_eksekusi character varying(20) NOT NULL,
    detail_pesan text,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.etl_logs OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 24831)
-- Name: fact_penelitian_mahasiswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.fact_penelitian_mahasiswa (
    id_fact_penelitian uuid DEFAULT gen_random_uuid() NOT NULL,
    id_dim_waktu uuid NOT NULL,
    id_dim_mahasiswa uuid NOT NULL,
    id_dim_prodi uuid NOT NULL,
    id_dim_dosen uuid NOT NULL,
    id_dim_jenis_penelitian uuid NOT NULL,
    id_dim_sumber_data uuid NOT NULL,
    id_batch uuid,
    judul_penelitian text NOT NULL,
    peran_dosen character varying(50) DEFAULT 'Pembimbing Utama'::character varying,
    status_penelitian character varying(30) DEFAULT 'Selesai'::character varying,
    url_dokumen text,
    hash_unik character varying(64) NOT NULL,
    jumlah_penelitian integer DEFAULT 1 NOT NULL,
    jumlah_luaran integer DEFAULT 1 NOT NULL,
    dana_hibah numeric(15,2) DEFAULT 0,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.fact_penelitian_mahasiswa OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 32772)
-- Name: kemahasiswaan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kemahasiswaan (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    batch_id uuid,
    nama_kegiatan character varying(255),
    tgl_kegiatan character varying(100),
    penyelenggara character varying(255),
    prestasi character varying(100),
    jenis_prestasi character varying(100),
    skala character varying(100),
    peserta character varying(255),
    prodi character varying(100),
    status_etl character varying(20) DEFAULT 'pending'::character varying,
    catatan_error text,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


ALTER TABLE public.kemahasiswaan OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 32803)
-- Name: ppkp; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ppkp (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    batch_id uuid,
    nim character varying(50),
    nama character varying(255),
    judul text,
    tempat_kp character varying(255),
    pembimbing character varying(255),
    file_laporan_kp character varying(255),
    status_etl character varying(20) DEFAULT 'pending'::character varying,
    catatan_error text,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


ALTER TABLE public.ppkp OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 32792)
-- Name: ppta; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ppta (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    batch_id uuid,
    tahap character varying(20) NOT NULL,
    nim character varying(50),
    nama character varying(255),
    judul text,
    judul_inggris text,
    file_proposal character varying(255),
    bukti_bimbingan character varying(255),
    file_laporan_ta character varying(255),
    file_jurnal character varying(255),
    bukti_seminar character varying(255),
    poster_ta character varying(255),
    bukti_originalitas character varying(255),
    bukti_upload_jurnal character varying(255),
    pernyataan_keaslian character varying(255),
    status_etl character varying(20) DEFAULT 'pending'::character varying,
    catatan_error text,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


ALTER TABLE public.ppta OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 32782)
-- Name: prodi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.prodi (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    batch_id uuid,
    tahun_publikasi character varying(50),
    nama_dosen character varying(255),
    status_keanggotaan character varying(100),
    judul_publikasi text,
    jenis_publikasi character varying(100),
    detail_jurnal text,
    sumber_dana character varying(150),
    jumlah_dana character varying(100),
    nama_mahasiswa character varying(255),
    status_etl character varying(20) DEFAULT 'pending'::character varying,
    catatan_error text,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


ALTER TABLE public.prodi OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 24581)
-- Name: roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.roles (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    kode_role character varying(30) NOT NULL,
    nama_role character varying(100) NOT NULL,
    deskripsi text,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.roles OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 24596)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    role_id uuid NOT NULL,
    name character varying(150) NOT NULL,
    email character varying(150) NOT NULL,
    username character varying(80) NOT NULL,
    password character varying(255) NOT NULL,
    unit_kerja character varying(100) DEFAULT 'P3KM'::character varying,
    foto_profil character varying(255),
    is_active boolean DEFAULT true,
    remember_token character varying(100),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 5225 (class 0 OID 24623)
-- Dependencies: 221
-- Data for Name: app_settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.app_settings VALUES ('73099d08-111f-4ae3-9cef-6975514fff8d', 'Data Mart', 'P3KM Undika', 'Universitas Dinamika', 'uploads/eYXMLnemmnz917VicKjRGuwcNLnioEqjW3TQIqAd.png', '2025/2026', '2026-11-17 10:01:50.787953');


--
-- TOC entry 5236 (class 0 OID 24952)
-- Dependencies: 232
-- Data for Name: data_quality_details; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- TOC entry 5235 (class 0 OID 24921)
-- Dependencies: 231
-- Data for Name: data_quality_tests; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- TOC entry 5231 (class 0 OID 24800)
-- Dependencies: 227
-- Data for Name: dim_dosen; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.dim_dosen VALUES ('01a1e7e2-22e7-7149-ab1f-71eac48a4e22', '0715088201', 'M.J. Dewiyani Sunarto', 'Dr.', 'M.Pd.', 'Dr. M.J. Dewiyani Sunarto, M.Pd.', 'S1 Sistem Informasi', true, '2026-11-17 05:01:59', '2026-11-17 05:01:59');
INSERT INTO public.dim_dosen VALUES ('01a1e7e2-b94b-7348-b8a1-66f1cb5427ff', '0721048502', 'Julianto Lemantara', NULL, 'S.Kom., M.Eng.', 'Julianto Lemantara, S.Kom., M.Eng.', 'S1 Sistem Informasi', true, '2026-11-17 05:02:37', '2026-11-17 05:02:43');
INSERT INTO public.dim_dosen VALUES ('01a1e7e7-4a23-720d-97ae-b59397bdac3f', '0708028404', 'Pauladie Susanto', NULL, 'S.Kom., M.T.', 'Pauladie Susanto, S.Kom., M.T.', 'S1 Teknik Komputer', true, '2026-11-17 05:07:37', '2026-11-17 05:07:37');


--
-- TOC entry 5229 (class 0 OID 24771)
-- Dependencies: 225
-- Data for Name: dim_jenis_penelitian; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.dim_jenis_penelitian VALUES ('73a1a881-3bd9-4585-adec-53c48f539d71', 'JNS-TA', 'Tugas Akhir / Skripsi', 'Akademik', 'Internal', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');
INSERT INTO public.dim_jenis_penelitian VALUES ('1efc0036-e4c4-44c1-857f-14f06b1e2240', 'JNS-KP', 'Kerja Praktik', 'Akademik', 'Internal', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');
INSERT INTO public.dim_jenis_penelitian VALUES ('64168f34-5727-46d5-b320-b3d733aab7d4', 'JNS-JURNAL', 'Publikasi Jurnal Ilmiah', 'Publikasi', 'Nasional', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');
INSERT INTO public.dim_jenis_penelitian VALUES ('a145b3fe-4c01-475b-8585-9d72fadf8f08', 'JNS-PROSIDING', 'Prosiding Seminar / Konferensi', 'Publikasi', 'Nasional', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');
INSERT INTO public.dim_jenis_penelitian VALUES ('7eb69551-e87a-449f-a979-f856fc7a780f', 'JNS-PKM', 'Program Kreativitas Mahasiswa (PKM)', 'Hibah/Kompetisi', 'Nasional', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');
INSERT INTO public.dim_jenis_penelitian VALUES ('415b2b6e-bffd-4715-aef6-0780febbafe2', 'JNS-P2MW', 'Program Pembinaan Mahasiswa Wirausaha (P2MW)', 'Hibah/Kompetisi', 'Nasional', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');
INSERT INTO public.dim_jenis_penelitian VALUES ('b55be9fc-a1c0-4670-ab44-782fa0ba77b7', 'JNS-PPK', 'Program Penguatan Kapasitas Ormawa (PPK Ormawa)', 'Hibah/Kompetisi', 'Nasional', '2026-11-17 10:01:50.792449', '2026-11-17 10:01:50.792449');


--
-- TOC entry 5232 (class 0 OID 24817)
-- Dependencies: 228
-- Data for Name: dim_mahasiswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.dim_mahasiswa VALUES ('01a1e820-23b0-718f-8a9b-399e5c0d5ea5', '22410100076', 'Insoraki Angelin Baransano', 2022, '41010', 'P', '2026-11-17 06:09:42', '2026-11-17 06:09:42');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e820-7d09-71dd-8f09-f46165da10cd', '22410100014', 'Muhammad Rizky Pratama', 2022, '41010', 'L', '2026-11-17 06:10:05', '2026-11-17 06:10:05');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e822-cfe5-7108-8be1-dc1017433c57', '22410100042', 'Nabila Putri Maharani', 2022, '41010', 'P', '2026-11-17 06:12:37', '2026-11-17 06:12:37');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e823-16b5-72b6-9abf-f3237fa0ee5b', '21410100089', 'Dimas Aditya Nugroho', 2021, '41010', 'L', '2026-11-17 06:12:56', '2026-11-17 06:12:56');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e823-5b36-7063-9e0b-931f5046f082', '23410100031', 'Aisyah Rahmadani', 2023, '41010', 'P', '2026-11-17 06:13:13', '2026-11-17 06:13:13');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e823-94e3-70d7-a626-f19897f6dd86', '22410200019', 'Kevin Jonathan Wijaya', 2022, '41020', 'L', '2026-11-17 06:13:28', '2026-11-17 06:13:28');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e823-cc2d-7025-834f-8f5f6b859774', '22390100011', 'Siti Nurhaliza', 2022, '39010', 'P', '2026-11-17 06:13:42', '2026-11-17 06:13:42');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e824-2aee-737d-b109-9d682d6b7491', '22420100025', 'Bima Sakti Putra', 2022, '42010', 'L', '2026-11-17 06:14:06', '2026-11-17 06:14:06');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e824-6ad6-715f-b93c-801d25a867a5', '23510100050', 'Clara Angelina', 2023, '51010', 'P', '2026-11-17 06:14:23', '2026-11-17 06:14:23');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e824-a39f-73ce-9fdb-04c9baeb38e1', '21510200018', 'Fajar Ramadhan', 2021, '51020', 'L', '2026-11-17 06:14:37', '2026-11-17 06:14:37');
INSERT INTO public.dim_mahasiswa VALUES ('01a1e824-ecab-73a5-b028-b9a64f8396e0', '07410100036', 'Rampa Praditya', 2007, '41010', 'L', '2026-11-17 06:14:56', '2026-11-17 06:14:56');


--
-- TOC entry 5230 (class 0 OID 24785)
-- Dependencies: 226
-- Data for Name: dim_program_studi; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.dim_program_studi VALUES ('b158f0a6-de76-4b81-874d-8460a4b1e49c', '41010', 'S1 Sistem Informasi', 'S1', 'Fakultas Teknologi dan Informatika', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');
INSERT INTO public.dim_program_studi VALUES ('839a979a-e68d-42b6-b6a0-cf221a730086', '41020', 'S1 Teknik Komputer', 'S1', 'Fakultas Teknologi dan Informatika', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');
INSERT INTO public.dim_program_studi VALUES ('490a1698-5129-4b7f-9b17-9b0ae03c19db', '39010', 'D3 Sistem Informasi', 'D3', 'Fakultas Teknologi dan Informatika', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');
INSERT INTO public.dim_program_studi VALUES ('206388c1-e011-4984-8d6b-dfdddb7c0361', '42010', 'S1 Desain Komunikasi Visual', 'S1', 'Fakultas Desain dan Industri Kreatif', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');
INSERT INTO public.dim_program_studi VALUES ('db67f10e-0791-45fd-9b57-b4ab429777d1', '42020', 'S1 Desain Produk', 'S1', 'Fakultas Desain dan Industri Kreatif', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');
INSERT INTO public.dim_program_studi VALUES ('b49806d7-d1a2-4dc6-86d2-53a8d9e14425', '51010', 'S1 Manajemen', 'S1', 'Fakultas Ekonomi dan Bisnis', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');
INSERT INTO public.dim_program_studi VALUES ('d6e54158-a000-4faf-8aba-71e8894d052e', '51020', 'S1 Akuntansi', 'S1', 'Fakultas Ekonomi dan Bisnis', '2026-11-17 10:01:50.794946', '2026-11-17 10:01:50.794946');


--
-- TOC entry 5228 (class 0 OID 24755)
-- Dependencies: 224
-- Data for Name: dim_sumber_data; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.dim_sumber_data VALUES ('d04ff554-9658-4637-8761-01dd08bc08d3', 'SRC-AAK', 'Administrasi Akademik dan Kemahasiswaan (AAK)', 'Spreadsheet / Sistem Akademik', 'Data Tugas Akhir dan Kerja Praktik berjalan', '2026-11-17 10:01:50.789626', '2026-11-17 10:01:50.789626');
INSERT INTO public.dim_sumber_data VALUES ('97e31a3f-5de4-48fb-b187-5cde8dcfa840', 'SRC-PERPUS', 'Perpustakaan Universitas Dinamika', 'Repository Institusi', 'Data Tugas Akhir dan Kerja Praktik selesai', '2026-11-17 10:01:50.789626', '2026-11-17 10:01:50.789626');
INSERT INTO public.dim_sumber_data VALUES ('dd0a23a3-2e43-4182-8258-c45f9ef825a6', 'SRC-PRODI', 'Program Studi S1 Sistem Informasi', 'Spreadsheet / Email', 'Data publikasi ilmiah kolaborasi dosen dan mahasiswa', '2026-11-17 10:01:50.789626', '2026-11-17 10:01:50.789626');
INSERT INTO public.dim_sumber_data VALUES ('462be6dc-2f89-4151-bf77-395bd0ae1aaa', 'SRC-MHS', 'Bagian Kemahasiswaan', 'Google Form / Spreadsheet', 'Data program kreativitas dan hibah (PKM, P2MW, PPK Ormawa)', '2026-11-17 10:01:50.789626', '2026-11-17 10:01:50.789626');


--
-- TOC entry 5227 (class 0 OID 24736)
-- Dependencies: 223
-- Data for Name: dim_waktu; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- TOC entry 5226 (class 0 OID 24641)
-- Dependencies: 222
-- Data for Name: etl_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- TOC entry 5234 (class 0 OID 24899)
-- Dependencies: 230
-- Data for Name: etl_logs; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- TOC entry 5233 (class 0 OID 24831)
-- Dependencies: 229
-- Data for Name: fact_penelitian_mahasiswa; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- TOC entry 5237 (class 0 OID 32772)
-- Dependencies: 233
-- Data for Name: kemahasiswaan; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.kemahasiswaan VALUES ('01a21b10-214b-72fb-86d9-56b0d87593cf', NULL, 'Lomba Karya Tulis Ilmiah Nasional (LKTIN) Teknologi Tepat Guna', '2025-05-14', 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi', 'Juara 2', 'Akademik', 'Nasional', 'Nabila Putri - 21410100055', 'S1 SI', 'pending', NULL, '2026-11-27 03:32:51', '2026-11-27 03:32:51');


--
-- TOC entry 5240 (class 0 OID 32803)
-- Dependencies: 236
-- Data for Name: ppkp; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.ppkp VALUES ('01a21b20-fc15-7040-8f31-29dfdb83c871', NULL, '22420100018', 'Raka Pratama', 'Perancangan Desain UI/UX Aplikasi Layanan Publik Berbasis Mobile', 'Dinas Komunikasi dan Informatika Kota Surabaya', 'Karsam, MA., Ph.D.', 'laporan_kp_22420100018.pdf', 'pending', NULL, '2026-11-27 03:51:16', '2026-11-27 03:51:16');


--
-- TOC entry 5239 (class 0 OID 32792)
-- Dependencies: 235
-- Data for Name: ppta; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.ppta VALUES ('01a21b12-a959-731d-8d7f-a321ad7de74c', NULL, 'proposal', '21410100045', 'Budi Santoso', 'Rancang Bangun Data Mart Penelitian Mahasiswa Menggunakan Metode CRISP-DM', NULL, 'proposal_ta_21410100045.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, '2026-11-27 03:35:37', '2026-11-27 03:35:37');
INSERT INTO public.ppta VALUES ('01a21b13-7922-7306-8d2b-d6bd05a26a2d', NULL, 'laporan', '21410100045', 'BUDI SANTOSO', 'Rancang Bangun Data Mart Penelitian Mahasiswa Menggunakan Metode CRISP-DM', 'Design and Development of Student Research Data Mart Using CRISP-DM Method', NULL, 'Ada', 'laporan_ta_21410100045.pdf', 'artikel_jurnal_21410100045.pdf', 'Ada', 'Ada', 'Ada', 'Ada', 'Ada', 'pending', NULL, '2026-11-27 03:36:30', '2026-11-27 03:36:30');


--
-- TOC entry 5238 (class 0 OID 32782)
-- Dependencies: 234
-- Data for Name: prodi; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.prodi VALUES ('01a21b11-9612-72b1-b7a0-a48b95b5c110', NULL, '2025', 'Dr. Anjik Sukmaaji, S.Kom., M.Eng.', 'Anggota Peneliti', 'Implementasi IoT untuk Monitoring Kualitas Air Tambak Udang Berbasis LoRa', 'Jurnal Nasional Terakreditasi', 'Jurnal JSIKA, Vol. 14 No. 2, Hal. 45-53, https://dinamika.ac.id', 'Hibah Internal Undika', '7500000', 'Nabila Putri', 'pending', NULL, '2026-11-27 03:34:27', '2026-11-27 03:34:27');


--
-- TOC entry 5223 (class 0 OID 24581)
-- Dependencies: 219
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.roles VALUES ('81229186-4482-474f-8a0a-5e306e57c36d', 'ADMIN_P3KM', 'Administrator P3KM', 'Akses penuh master dimensi, ETL, dan kualitas data', '2026-11-17 10:01:50.780459', '2026-11-17 10:01:50.780459');
INSERT INTO public.roles VALUES ('79bc959c-f6d0-480d-8aac-e7b5f7f9b0bf', 'PIMPINAN', 'Pimpinan / Kepala P3KM', 'Akses dashboard analitik dan laporan', '2026-11-17 10:01:50.780459', '2026-11-17 10:01:50.780459');
INSERT INTO public.roles VALUES ('9c1434bf-5aea-43de-8629-428e2de82255', 'OPERATOR', 'Staf Unit Sumber Data', 'Akses unggah data mentah unit sumber.', '2026-11-17 10:01:50.780459', '2026-11-27 01:03:43');


--
-- TOC entry 5224 (class 0 OID 24596)
-- Dependencies: 220
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.users VALUES ('cc93f10b-477f-4db4-ab4d-f68a11d3a8cd', '81229186-4482-474f-8a0a-5e306e57c36d', 'Insoraki Angelin Baransano', 'admin.p3km@dinamika.ac.id', 'adminp3km', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'P3KM', NULL, true, NULL, '2026-11-17 10:01:50.783856', '2026-11-17 10:01:50.783856');
INSERT INTO public.users VALUES ('16de46dd-e0b3-4979-b01a-b4ed087ca680', '79bc959c-f6d0-480d-8aac-e7b5f7f9b0bf', 'Kepala P3KM Undika', 'kap3km@dinamika.ac.id', 'kap3km', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'P3KM', NULL, true, NULL, '2026-11-17 10:01:50.783856', '2026-11-17 10:01:50.783856');


--
-- TOC entry 5009 (class 2606 OID 24640)
-- Name: app_settings app_settings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.app_settings
    ADD CONSTRAINT app_settings_pkey PRIMARY KEY (id);


--
-- TOC entry 5054 (class 2606 OID 24965)
-- Name: data_quality_details data_quality_details_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_quality_details
    ADD CONSTRAINT data_quality_details_pkey PRIMARY KEY (id_dq_detail);


--
-- TOC entry 5050 (class 2606 OID 24941)
-- Name: data_quality_tests data_quality_tests_kode_pengujian_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_quality_tests
    ADD CONSTRAINT data_quality_tests_kode_pengujian_key UNIQUE (kode_pengujian);


--
-- TOC entry 5052 (class 2606 OID 24939)
-- Name: data_quality_tests data_quality_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_quality_tests
    ADD CONSTRAINT data_quality_tests_pkey PRIMARY KEY (id_dq_test);


--
-- TOC entry 5031 (class 2606 OID 24816)
-- Name: dim_dosen dim_dosen_nidn_nik_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_dosen
    ADD CONSTRAINT dim_dosen_nidn_nik_key UNIQUE (nidn_nik);


--
-- TOC entry 5033 (class 2606 OID 24814)
-- Name: dim_dosen dim_dosen_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_dosen
    ADD CONSTRAINT dim_dosen_pkey PRIMARY KEY (id_dim_dosen);


--
-- TOC entry 5023 (class 2606 OID 24784)
-- Name: dim_jenis_penelitian dim_jenis_penelitian_kode_jenis_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_jenis_penelitian
    ADD CONSTRAINT dim_jenis_penelitian_kode_jenis_key UNIQUE (kode_jenis);


--
-- TOC entry 5025 (class 2606 OID 24782)
-- Name: dim_jenis_penelitian dim_jenis_penelitian_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_jenis_penelitian
    ADD CONSTRAINT dim_jenis_penelitian_pkey PRIMARY KEY (id_dim_jenis_penelitian);


--
-- TOC entry 5035 (class 2606 OID 24830)
-- Name: dim_mahasiswa dim_mahasiswa_nim_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_mahasiswa
    ADD CONSTRAINT dim_mahasiswa_nim_key UNIQUE (nim);


--
-- TOC entry 5037 (class 2606 OID 24828)
-- Name: dim_mahasiswa dim_mahasiswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_mahasiswa
    ADD CONSTRAINT dim_mahasiswa_pkey PRIMARY KEY (id_dim_mahasiswa);


--
-- TOC entry 5027 (class 2606 OID 24799)
-- Name: dim_program_studi dim_program_studi_kode_prodi_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_program_studi
    ADD CONSTRAINT dim_program_studi_kode_prodi_key UNIQUE (kode_prodi);


--
-- TOC entry 5029 (class 2606 OID 24797)
-- Name: dim_program_studi dim_program_studi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_program_studi
    ADD CONSTRAINT dim_program_studi_pkey PRIMARY KEY (id_dim_prodi);


--
-- TOC entry 5019 (class 2606 OID 24770)
-- Name: dim_sumber_data dim_sumber_data_kode_sumber_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_sumber_data
    ADD CONSTRAINT dim_sumber_data_kode_sumber_key UNIQUE (kode_sumber);


--
-- TOC entry 5021 (class 2606 OID 24768)
-- Name: dim_sumber_data dim_sumber_data_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_sumber_data
    ADD CONSTRAINT dim_sumber_data_pkey PRIMARY KEY (id_dim_sumber_data);


--
-- TOC entry 5015 (class 2606 OID 24752)
-- Name: dim_waktu dim_waktu_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_waktu
    ADD CONSTRAINT dim_waktu_pkey PRIMARY KEY (id_dim_waktu);


--
-- TOC entry 5017 (class 2606 OID 24754)
-- Name: dim_waktu dim_waktu_tanggal_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dim_waktu
    ADD CONSTRAINT dim_waktu_tanggal_key UNIQUE (tanggal);


--
-- TOC entry 5011 (class 2606 OID 24658)
-- Name: etl_batches etl_batches_kode_batch_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etl_batches
    ADD CONSTRAINT etl_batches_kode_batch_key UNIQUE (kode_batch);


--
-- TOC entry 5013 (class 2606 OID 24656)
-- Name: etl_batches etl_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etl_batches
    ADD CONSTRAINT etl_batches_pkey PRIMARY KEY (id_batch);


--
-- TOC entry 5048 (class 2606 OID 24915)
-- Name: etl_logs etl_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etl_logs
    ADD CONSTRAINT etl_logs_pkey PRIMARY KEY (id_log);


--
-- TOC entry 5039 (class 2606 OID 24858)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_hash_unik_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_hash_unik_key UNIQUE (hash_unik);


--
-- TOC entry 5041 (class 2606 OID 24856)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_pkey PRIMARY KEY (id_fact_penelitian);


--
-- TOC entry 5056 (class 2606 OID 32781)
-- Name: kemahasiswaan kemahasiswaan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kemahasiswaan
    ADD CONSTRAINT kemahasiswaan_pkey PRIMARY KEY (id);


--
-- TOC entry 5062 (class 2606 OID 32812)
-- Name: ppkp ppkp_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ppkp
    ADD CONSTRAINT ppkp_pkey PRIMARY KEY (id);


--
-- TOC entry 5060 (class 2606 OID 32802)
-- Name: ppta ppta_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ppta
    ADD CONSTRAINT ppta_pkey PRIMARY KEY (id);


--
-- TOC entry 5058 (class 2606 OID 32791)
-- Name: prodi prodi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.prodi
    ADD CONSTRAINT prodi_pkey PRIMARY KEY (id);


--
-- TOC entry 4999 (class 2606 OID 24595)
-- Name: roles roles_kode_role_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_kode_role_key UNIQUE (kode_role);


--
-- TOC entry 5001 (class 2606 OID 24593)
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- TOC entry 5003 (class 2606 OID 24615)
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- TOC entry 5005 (class 2606 OID 24613)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- TOC entry 5007 (class 2606 OID 24617)
-- Name: users users_username_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_username_key UNIQUE (username);


--
-- TOC entry 5042 (class 1259 OID 24898)
-- Name: idx_fact_dosen; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_fact_dosen ON public.fact_penelitian_mahasiswa USING btree (id_dim_dosen);


--
-- TOC entry 5043 (class 1259 OID 24896)
-- Name: idx_fact_jenis; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_fact_jenis ON public.fact_penelitian_mahasiswa USING btree (id_dim_jenis_penelitian);


--
-- TOC entry 5044 (class 1259 OID 24895)
-- Name: idx_fact_prodi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_fact_prodi ON public.fact_penelitian_mahasiswa USING btree (id_dim_prodi);


--
-- TOC entry 5045 (class 1259 OID 24897)
-- Name: idx_fact_sumber; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_fact_sumber ON public.fact_penelitian_mahasiswa USING btree (id_dim_sumber_data);


--
-- TOC entry 5046 (class 1259 OID 24894)
-- Name: idx_fact_waktu; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_fact_waktu ON public.fact_penelitian_mahasiswa USING btree (id_dim_waktu);


--
-- TOC entry 5075 (class 2606 OID 24966)
-- Name: data_quality_details data_quality_details_id_dq_test_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_quality_details
    ADD CONSTRAINT data_quality_details_id_dq_test_fkey FOREIGN KEY (id_dq_test) REFERENCES public.data_quality_tests(id_dq_test) ON DELETE CASCADE;


--
-- TOC entry 5073 (class 2606 OID 24947)
-- Name: data_quality_tests data_quality_tests_diuji_oleh_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_quality_tests
    ADD CONSTRAINT data_quality_tests_diuji_oleh_fkey FOREIGN KEY (diuji_oleh) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 5074 (class 2606 OID 24942)
-- Name: data_quality_tests data_quality_tests_id_batch_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_quality_tests
    ADD CONSTRAINT data_quality_tests_id_batch_fkey FOREIGN KEY (id_batch) REFERENCES public.etl_batches(id_batch) ON DELETE SET NULL;


--
-- TOC entry 5064 (class 2606 OID 24659)
-- Name: etl_batches etl_batches_uploaded_by_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etl_batches
    ADD CONSTRAINT etl_batches_uploaded_by_fkey FOREIGN KEY (uploaded_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 5072 (class 2606 OID 24916)
-- Name: etl_logs etl_logs_id_batch_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.etl_logs
    ADD CONSTRAINT etl_logs_id_batch_fkey FOREIGN KEY (id_batch) REFERENCES public.etl_batches(id_batch) ON DELETE CASCADE;


--
-- TOC entry 5065 (class 2606 OID 24889)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_batch_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_batch_fkey FOREIGN KEY (id_batch) REFERENCES public.etl_batches(id_batch) ON DELETE SET NULL;


--
-- TOC entry 5066 (class 2606 OID 24874)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_dim_dosen_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_dim_dosen_fkey FOREIGN KEY (id_dim_dosen) REFERENCES public.dim_dosen(id_dim_dosen) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5067 (class 2606 OID 24879)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_dim_jenis_penelitian_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_dim_jenis_penelitian_fkey FOREIGN KEY (id_dim_jenis_penelitian) REFERENCES public.dim_jenis_penelitian(id_dim_jenis_penelitian) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5068 (class 2606 OID 24864)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_dim_mahasiswa_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_dim_mahasiswa_fkey FOREIGN KEY (id_dim_mahasiswa) REFERENCES public.dim_mahasiswa(id_dim_mahasiswa) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5069 (class 2606 OID 24869)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_dim_prodi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_dim_prodi_fkey FOREIGN KEY (id_dim_prodi) REFERENCES public.dim_program_studi(id_dim_prodi) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5070 (class 2606 OID 24884)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_dim_sumber_data_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_dim_sumber_data_fkey FOREIGN KEY (id_dim_sumber_data) REFERENCES public.dim_sumber_data(id_dim_sumber_data) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5071 (class 2606 OID 24859)
-- Name: fact_penelitian_mahasiswa fact_penelitian_mahasiswa_id_dim_waktu_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fact_penelitian_mahasiswa
    ADD CONSTRAINT fact_penelitian_mahasiswa_id_dim_waktu_fkey FOREIGN KEY (id_dim_waktu) REFERENCES public.dim_waktu(id_dim_waktu) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5063 (class 2606 OID 24618)
-- Name: users users_role_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_role_id_fkey FOREIGN KEY (role_id) REFERENCES public.roles(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 5248 (class 0 OID 0)
-- Dependencies: 5
-- Name: SCHEMA public; Type: ACL; Schema: -; Owner: postgres
--

REVOKE USAGE ON SCHEMA public FROM PUBLIC;
GRANT ALL ON SCHEMA public TO PUBLIC;


-- Completed on 2026-11-27 10:55:15

--
-- PostgreSQL database dump complete
--

\unrestrict rFzlAFqI99288jZd1nTEdKugRd79QAHJVouQvdjqMQewgcltWAyLS4pCy7hnkcm

