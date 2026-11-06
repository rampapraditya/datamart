--
-- PostgreSQL database dump
--

\restrict 5oD0f2R2pVWDqNgo2u8Jl4FAHNfemFFKEIlVPXSv7OqYanOWVh7BbZqaYV08Q99

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-11-06 16:45:07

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
-- TOC entry 2 (class 3079 OID 16389)
-- Name: uuid-ossp; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS "uuid-ossp" WITH SCHEMA public;


--
-- TOC entry 5198 (class 0 OID 0)
-- Dependencies: 2
-- Name: EXTENSION "uuid-ossp"; Type: COMMENT; Schema: -; Owner: 
--

COMMENT ON EXTENSION "uuid-ossp" IS 'generate universally unique identifiers (UUIDs)';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 220 (class 1259 OID 16400)
-- Name: akses; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.akses (
    idakses uuid NOT NULL,
    namaakses character varying(80) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.akses OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 16603)
-- Name: arsitektur_sistem_project; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.arsitektur_sistem_project (
    id_arsitektur_sistem_project uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_penelitian_ta_kp uuid NOT NULL,
    metodologi_pengembangan character varying(100),
    framework_backend character varying(50),
    framework_frontend character varying(50),
    jenis_database character varying(50),
    arsitektur_perangkat character varying(50),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.arsitektur_sistem_project OWNER TO postgres;

--
-- TOC entry 228 (class 1259 OID 16583)
-- Name: berkas_penelitian_ta_kp; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.berkas_penelitian_ta_kp (
    id_berkas_penelitian_ta_kp uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_penelitian_ta_kp uuid NOT NULL,
    nama_file character varying(255) NOT NULL,
    file_path character varying(255) NOT NULL,
    tipe_berkas character varying(50) NOT NULL,
    ukuran_file integer NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.berkas_penelitian_ta_kp OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 16467)
-- Name: dosen; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dosen (
    id_dosen uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    nidn character varying(20) NOT NULL,
    nama_dosen character varying(150) NOT NULL,
    gelar character varying(50) NOT NULL,
    email character varying(100) NOT NULL,
    keahlian_utama character varying(100),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dosen OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 16635)
-- Name: hak_cipta_haki; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.hak_cipta_haki (
    id_hak_cipta_haki uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_penelitian_ta_kp uuid NOT NULL,
    nomor_pendaftaran character varying(100),
    status_haki character varying(50) DEFAULT 'Proses'::character varying,
    tanggal_terbit date,
    sertifikat_haki_path character varying(255),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.hak_cipta_haki OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 16411)
-- Name: identitas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.identitas (
    kode uuid NOT NULL,
    namaapp character varying(55) DEFAULT NULL::character varying,
    organisasi character varying(150) DEFAULT NULL::character varying,
    alamat character varying(255) DEFAULT NULL::character varying,
    kdpos character varying(7) DEFAULT NULL::character varying,
    tlp character varying(15) DEFAULT NULL::character varying,
    email character varying(150) DEFAULT NULL::character varying,
    logo text
);


ALTER TABLE public.identitas OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 16678)
-- Name: kegiatan_hibah_mahasiswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kegiatan_hibah_mahasiswa (
    id_kegiatan_hibah_mahasiswa uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_mahasiswa_ketua uuid NOT NULL,
    jenis_program character varying(50) NOT NULL,
    judul_proposal text NOT NULL,
    dana_disetujui numeric(15,2) DEFAULT 0.00,
    sumber_dana character varying(100) DEFAULT 'Kementerian'::character varying,
    tahun_kegiatan integer NOT NULL,
    id_dosen_pendamping uuid NOT NULL,
    status_lolos character varying(50) DEFAULT 'Lolos'::character varying,
    url_berkas_hibah character varying(255),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.kegiatan_hibah_mahasiswa OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 16708)
-- Name: log_integrasi_etl; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.log_integrasi_etl (
    id_log_etl uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    nama_sumber_unit character varying(50) NOT NULL,
    tipe_proses character varying(20) NOT NULL,
    jumlah_baris_diproses integer DEFAULT 0,
    status_proses character varying(30) NOT NULL,
    pesan_sistem text,
    eksekutor_id_dosen uuid,
    waktu_eksekusi timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.log_integrasi_etl OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 16484)
-- Name: mahasiswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.mahasiswa (
    id_mahasiswa uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    nim character varying(20) NOT NULL,
    nama_mahasiswa character varying(150) NOT NULL,
    id_program_studi uuid NOT NULL,
    angkatan integer NOT NULL,
    email character varying(100) NOT NULL,
    no_telepon character varying(15),
    status_akademik character varying(20) DEFAULT 'Aktif'::character varying,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.mahasiswa OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 16561)
-- Name: pembimbing_ta_kp; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pembimbing_ta_kp (
    id_pembimbing_ta_kp uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_penelitian_ta_kp uuid NOT NULL,
    id_dosen uuid NOT NULL,
    urutan_pembimbing integer DEFAULT 1 NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.pembimbing_ta_kp OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 16534)
-- Name: penelitian_ta_kp; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.penelitian_ta_kp (
    id_penelitian_ta_kp uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_mahasiswa uuid NOT NULL,
    jenis_kegiatan character varying(10) NOT NULL,
    judul_tugas_akhir text NOT NULL,
    abstrak text,
    kata_kunci character varying(255),
    tahun_akademik integer NOT NULL,
    semester character varying(10) NOT NULL,
    status_penelitian character varying(50) NOT NULL,
    id_dosen_pembahas uuid,
    url_github_repository character varying(255),
    url_figma_prototype character varying(255),
    url_live_demo character varying(255),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.penelitian_ta_kp OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 16617)
-- Name: pengujian_sistem_project; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengujian_sistem_project (
    id_pengujian_sistem_project uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_penelitian_ta_kp uuid NOT NULL,
    metode_pengujian character varying(50) NOT NULL,
    jumlah_test_case integer DEFAULT 0,
    jumlah_test_pass integer DEFAULT 0,
    persentase_kelayakan numeric(5,2),
    status_pengujian character varying(30) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.pengujian_sistem_project OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 16453)
-- Name: program_studi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.program_studi (
    id_program_studi uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    kode_prodi character varying(10) NOT NULL,
    nama_prodi character varying(100) NOT NULL,
    fakultas character varying(100) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.program_studi OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 16652)
-- Name: publikasi_ilmiah; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.publikasi_ilmiah (
    id_publikasi_ilmiah uuid DEFAULT public.uuid_generate_v4() NOT NULL,
    id_dosen_utama uuid NOT NULL,
    id_mahasiswa_kolaborator uuid NOT NULL,
    judul_artikel text NOT NULL,
    nama_jurnal_seminar character varying(255) NOT NULL,
    tingkat_publikasi character varying(50),
    tahun_publikasi integer NOT NULL,
    url_publikasi character varying(255),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.publikasi_ilmiah OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 16508)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    idusers uuid NOT NULL,
    username character varying(50) NOT NULL,
    pass character varying(255) NOT NULL,
    nama character varying(50) NOT NULL,
    email character varying(100) NOT NULL,
    foto character varying(250) DEFAULT NULL::character varying,
    idakses uuid NOT NULL,
    suspend real DEFAULT 0.0 NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 5178 (class 0 OID 16400)
-- Dependencies: 220
-- Data for Name: akses; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.akses (idakses, namaakses, created_at, updated_at) FROM stdin;
55345bf0-7105-4a1f-b270-69cab578b95e	ADMINISTRATOR	2026-04-23 08:09:46	2026-04-23 08:09:46
22345bf0-7105-4a1f-b270-69cab578b95e	DOSEN P3KM	2026-04-23 08:10:00	2026-04-23 08:10:00
\.


--
-- TOC entry 5187 (class 0 OID 16603)
-- Dependencies: 229
-- Data for Name: arsitektur_sistem_project; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.arsitektur_sistem_project (id_arsitektur_sistem_project, id_penelitian_ta_kp, metodologi_pengembangan, framework_backend, framework_frontend, jenis_database, arsitektur_perangkat, created_at) FROM stdin;
\.


--
-- TOC entry 5186 (class 0 OID 16583)
-- Dependencies: 228
-- Data for Name: berkas_penelitian_ta_kp; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.berkas_penelitian_ta_kp (id_berkas_penelitian_ta_kp, id_penelitian_ta_kp, nama_file, file_path, tipe_berkas, ukuran_file, created_at) FROM stdin;
\.


--
-- TOC entry 5181 (class 0 OID 16467)
-- Dependencies: 223
-- Data for Name: dosen; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.dosen (id_dosen, nidn, nama_dosen, gelar, email, keahlian_utama, created_at, updated_at) FROM stdin;
d1111111-1111-4444-aaaa-111111111111	0723018101	Vivine Nurcahyawati	M. Kom.	vivine@dinamika.ac.id	Rekayasa Perangkat Lunak	2026-11-02 14:43:08.568057	2026-11-02 14:43:08.568057
d2222222-2222-4444-aaaa-222222222222	0722108601	Julianto Lemantara	S.Kom., M.Eng.	julianto@dinamika.ac.id	Data Warehouse & BI	2026-11-02 14:43:08.568057	2026-11-02 14:43:08.568057
d3333333-3333-4444-aaaa-333333333333	0712108701	Endra Rahmawati	M.Kom.	endra@dinamika.ac.id	Sistem Informasi Manajemen	2026-11-02 14:43:08.568057	2026-11-02 14:43:08.568057
\.


--
-- TOC entry 5189 (class 0 OID 16635)
-- Dependencies: 231
-- Data for Name: hak_cipta_haki; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.hak_cipta_haki (id_hak_cipta_haki, id_penelitian_ta_kp, nomor_pendaftaran, status_haki, tanggal_terbit, sertifikat_haki_path, created_at) FROM stdin;
\.


--
-- TOC entry 5179 (class 0 OID 16411)
-- Dependencies: 221
-- Data for Name: identitas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.identitas (kode, namaapp, organisasi, alamat, kdpos, tlp, email, logo) FROM stdin;
18796dd5-cf99-4264-9678-bf1324e4664e	Data Mart	Universitas Dinamika	Jl. Raya Kedung Baruk No.98, Kedung Baruk, Kec. Rungkut, Surabaya, Jawa Timur	60298	085731803889	official@dinamika.ac.id	UbCRD6txQyhhr4czUlpazw0n5a1DnDQ56Xb5txku.png
\.


--
-- TOC entry 5191 (class 0 OID 16678)
-- Dependencies: 233
-- Data for Name: kegiatan_hibah_mahasiswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.kegiatan_hibah_mahasiswa (id_kegiatan_hibah_mahasiswa, id_mahasiswa_ketua, jenis_program, judul_proposal, dana_disetujui, sumber_dana, tahun_kegiatan, id_dosen_pendamping, status_lolos, url_berkas_hibah, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5192 (class 0 OID 16708)
-- Dependencies: 234
-- Data for Name: log_integrasi_etl; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.log_integrasi_etl (id_log_etl, nama_sumber_unit, tipe_proses, jumlah_baris_diproses, status_proses, pesan_sistem, eksekutor_id_dosen, waktu_eksekusi) FROM stdin;
\.


--
-- TOC entry 5182 (class 0 OID 16484)
-- Dependencies: 224
-- Data for Name: mahasiswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.mahasiswa (id_mahasiswa, nim, nama_mahasiswa, id_program_studi, angkatan, email, no_telepon, status_akademik, created_at, updated_at) FROM stdin;
a1111111-1111-4444-aaaa-111111111111	22410100076	Insoraki Angelin Baransano	b2a1a1a1-1111-4a1f-b270-69cab578b95e	2022	22410100076@student.dinamika.ac.id	081234567890	Aktif	2026-11-02 14:43:15.699483	2026-11-02 14:43:15.699483
a2222222-2222-4444-aaaa-222222222222	22410100099	Rampa Praditya	b2a1a1a1-1111-4a1f-b270-69cab578b95e	2022	rampapraditya@gmail.com	085731803889	Aktif	2026-11-02 14:43:15.699483	2026-11-02 14:43:15.699483
\.


--
-- TOC entry 5185 (class 0 OID 16561)
-- Dependencies: 227
-- Data for Name: pembimbing_ta_kp; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pembimbing_ta_kp (id_pembimbing_ta_kp, id_penelitian_ta_kp, id_dosen, urutan_pembimbing, created_at) FROM stdin;
\.


--
-- TOC entry 5184 (class 0 OID 16534)
-- Dependencies: 226
-- Data for Name: penelitian_ta_kp; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.penelitian_ta_kp (id_penelitian_ta_kp, id_mahasiswa, jenis_kegiatan, judul_tugas_akhir, abstrak, kata_kunci, tahun_akademik, semester, status_penelitian, id_dosen_pembahas, url_github_repository, url_figma_prototype, url_live_demo, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5188 (class 0 OID 16617)
-- Dependencies: 230
-- Data for Name: pengujian_sistem_project; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pengujian_sistem_project (id_pengujian_sistem_project, id_penelitian_ta_kp, metode_pengujian, jumlah_test_case, jumlah_test_pass, persentase_kelayakan, status_pengujian, created_at) FROM stdin;
\.


--
-- TOC entry 5180 (class 0 OID 16453)
-- Dependencies: 222
-- Data for Name: program_studi; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.program_studi (id_program_studi, kode_prodi, nama_prodi, fakultas, created_at, updated_at) FROM stdin;
b2a1a1a1-1111-4a1f-b270-69cab578b95e	SI-S1	S1 Sistem Informasi	Fakultas Teknologi & Informatika	2026-11-02 14:42:43.699916	2026-11-02 14:42:43.699916
c3b2b2b2-2222-4a1f-b270-69cab578b95e	S1-DKV	S1 Desain Komunikasi Visual	Fakultas Desain & Industri Kreatif	2026-11-02 14:42:43.699916	2026-11-02 14:42:43.699916
\.


--
-- TOC entry 5190 (class 0 OID 16652)
-- Dependencies: 232
-- Data for Name: publikasi_ilmiah; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.publikasi_ilmiah (id_publikasi_ilmiah, id_dosen_utama, id_mahasiswa_kolaborator, judul_artikel, nama_jurnal_seminar, tingkat_publikasi, tahun_publikasi, url_publikasi, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5183 (class 0 OID 16508)
-- Dependencies: 225
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (idusers, username, pass, nama, email, foto, idakses, suspend, created_at, updated_at) FROM stdin;
f98ced07-bb7a-475d-ae75-3ede5f40c43f	vivine_p3km	password123	Vivine Nurcahyawati	vivine@dinamika.ac.id	vivine.png	22345bf0-7105-4a1f-b270-69cab578b95e	0	2026-08-18 11:37:15	2026-08-18 11:37:15
e87bfc07-bb7a-475d-ae75-3ede5f40c43f	admin	aGtq	ADMINISTRATOR	admin@gmail.com	1lXxzvnGcYnt0iIyProgEbWufijL7g95A9B0PRAw.png	55345bf0-7105-4a1f-b270-69cab578b95e	0	2026-08-18 11:37:15	2026-11-06 07:22:19
\.


--
-- TOC entry 4974 (class 2606 OID 16410)
-- Name: akses akses_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.akses
    ADD CONSTRAINT akses_pkey PRIMARY KEY (idakses);


--
-- TOC entry 5003 (class 2606 OID 16611)
-- Name: arsitektur_sistem_project arsitektur_sistem_project_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.arsitektur_sistem_project
    ADD CONSTRAINT arsitektur_sistem_project_pkey PRIMARY KEY (id_arsitektur_sistem_project);


--
-- TOC entry 5001 (class 2606 OID 16597)
-- Name: berkas_penelitian_ta_kp berkas_penelitian_ta_kp_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.berkas_penelitian_ta_kp
    ADD CONSTRAINT berkas_penelitian_ta_kp_pkey PRIMARY KEY (id_berkas_penelitian_ta_kp);


--
-- TOC entry 4982 (class 2606 OID 16483)
-- Name: dosen dosen_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dosen
    ADD CONSTRAINT dosen_email_key UNIQUE (email);


--
-- TOC entry 4984 (class 2606 OID 16481)
-- Name: dosen dosen_nidn_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dosen
    ADD CONSTRAINT dosen_nidn_key UNIQUE (nidn);


--
-- TOC entry 4986 (class 2606 OID 16479)
-- Name: dosen dosen_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dosen
    ADD CONSTRAINT dosen_pkey PRIMARY KEY (id_dosen);


--
-- TOC entry 5007 (class 2606 OID 16646)
-- Name: hak_cipta_haki hak_cipta_haki_nomor_pendaftaran_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.hak_cipta_haki
    ADD CONSTRAINT hak_cipta_haki_nomor_pendaftaran_key UNIQUE (nomor_pendaftaran);


--
-- TOC entry 5009 (class 2606 OID 16644)
-- Name: hak_cipta_haki hak_cipta_haki_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.hak_cipta_haki
    ADD CONSTRAINT hak_cipta_haki_pkey PRIMARY KEY (id_hak_cipta_haki);


--
-- TOC entry 4976 (class 2606 OID 16424)
-- Name: identitas identitas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.identitas
    ADD CONSTRAINT identitas_pkey PRIMARY KEY (kode);


--
-- TOC entry 5013 (class 2606 OID 16696)
-- Name: kegiatan_hibah_mahasiswa kegiatan_hibah_mahasiswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan_hibah_mahasiswa
    ADD CONSTRAINT kegiatan_hibah_mahasiswa_pkey PRIMARY KEY (id_kegiatan_hibah_mahasiswa);


--
-- TOC entry 5015 (class 2606 OID 16721)
-- Name: log_integrasi_etl log_integrasi_etl_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.log_integrasi_etl
    ADD CONSTRAINT log_integrasi_etl_pkey PRIMARY KEY (id_log_etl);


--
-- TOC entry 4988 (class 2606 OID 16502)
-- Name: mahasiswa mahasiswa_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa
    ADD CONSTRAINT mahasiswa_email_key UNIQUE (email);


--
-- TOC entry 4990 (class 2606 OID 16500)
-- Name: mahasiswa mahasiswa_nim_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa
    ADD CONSTRAINT mahasiswa_nim_key UNIQUE (nim);


--
-- TOC entry 4992 (class 2606 OID 16498)
-- Name: mahasiswa mahasiswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa
    ADD CONSTRAINT mahasiswa_pkey PRIMARY KEY (id_mahasiswa);


--
-- TOC entry 4999 (class 2606 OID 16572)
-- Name: pembimbing_ta_kp pembimbing_ta_kp_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembimbing_ta_kp
    ADD CONSTRAINT pembimbing_ta_kp_pkey PRIMARY KEY (id_pembimbing_ta_kp);


--
-- TOC entry 4997 (class 2606 OID 16550)
-- Name: penelitian_ta_kp penelitian_ta_kp_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penelitian_ta_kp
    ADD CONSTRAINT penelitian_ta_kp_pkey PRIMARY KEY (id_penelitian_ta_kp);


--
-- TOC entry 5005 (class 2606 OID 16629)
-- Name: pengujian_sistem_project pengujian_sistem_project_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengujian_sistem_project
    ADD CONSTRAINT pengujian_sistem_project_pkey PRIMARY KEY (id_pengujian_sistem_project);


--
-- TOC entry 4978 (class 2606 OID 16466)
-- Name: program_studi program_studi_kode_prodi_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.program_studi
    ADD CONSTRAINT program_studi_kode_prodi_key UNIQUE (kode_prodi);


--
-- TOC entry 4980 (class 2606 OID 16464)
-- Name: program_studi program_studi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.program_studi
    ADD CONSTRAINT program_studi_pkey PRIMARY KEY (id_program_studi);


--
-- TOC entry 5011 (class 2606 OID 16667)
-- Name: publikasi_ilmiah publikasi_ilmiah_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.publikasi_ilmiah
    ADD CONSTRAINT publikasi_ilmiah_pkey PRIMARY KEY (id_publikasi_ilmiah);


--
-- TOC entry 4995 (class 2606 OID 16527)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (idusers);


--
-- TOC entry 4993 (class 1259 OID 16533)
-- Name: idx_users_idakses; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_users_idakses ON public.users USING btree (idakses);


--
-- TOC entry 5023 (class 2606 OID 16612)
-- Name: arsitektur_sistem_project fk_arsitektur_penelitian; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.arsitektur_sistem_project
    ADD CONSTRAINT fk_arsitektur_penelitian FOREIGN KEY (id_penelitian_ta_kp) REFERENCES public.penelitian_ta_kp(id_penelitian_ta_kp) ON DELETE CASCADE;


--
-- TOC entry 5022 (class 2606 OID 16598)
-- Name: berkas_penelitian_ta_kp fk_berkas_penelitian; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.berkas_penelitian_ta_kp
    ADD CONSTRAINT fk_berkas_penelitian FOREIGN KEY (id_penelitian_ta_kp) REFERENCES public.penelitian_ta_kp(id_penelitian_ta_kp) ON DELETE CASCADE;


--
-- TOC entry 5025 (class 2606 OID 16647)
-- Name: hak_cipta_haki fk_haki_penelitian; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.hak_cipta_haki
    ADD CONSTRAINT fk_haki_penelitian FOREIGN KEY (id_penelitian_ta_kp) REFERENCES public.penelitian_ta_kp(id_penelitian_ta_kp) ON DELETE CASCADE;


--
-- TOC entry 5028 (class 2606 OID 16702)
-- Name: kegiatan_hibah_mahasiswa fk_hibah_dosen; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan_hibah_mahasiswa
    ADD CONSTRAINT fk_hibah_dosen FOREIGN KEY (id_dosen_pendamping) REFERENCES public.dosen(id_dosen) ON DELETE RESTRICT;


--
-- TOC entry 5029 (class 2606 OID 16697)
-- Name: kegiatan_hibah_mahasiswa fk_hibah_mahasiswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan_hibah_mahasiswa
    ADD CONSTRAINT fk_hibah_mahasiswa FOREIGN KEY (id_mahasiswa_ketua) REFERENCES public.mahasiswa(id_mahasiswa) ON DELETE CASCADE;


--
-- TOC entry 5030 (class 2606 OID 16722)
-- Name: log_integrasi_etl fk_log_dosen; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.log_integrasi_etl
    ADD CONSTRAINT fk_log_dosen FOREIGN KEY (eksekutor_id_dosen) REFERENCES public.dosen(id_dosen) ON DELETE SET NULL;


--
-- TOC entry 5016 (class 2606 OID 16503)
-- Name: mahasiswa fk_mahasiswa_prodi; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa
    ADD CONSTRAINT fk_mahasiswa_prodi FOREIGN KEY (id_program_studi) REFERENCES public.program_studi(id_program_studi) ON DELETE RESTRICT;


--
-- TOC entry 5020 (class 2606 OID 16578)
-- Name: pembimbing_ta_kp fk_pembimbing_dosen; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembimbing_ta_kp
    ADD CONSTRAINT fk_pembimbing_dosen FOREIGN KEY (id_dosen) REFERENCES public.dosen(id_dosen) ON DELETE RESTRICT;


--
-- TOC entry 5021 (class 2606 OID 16573)
-- Name: pembimbing_ta_kp fk_pembimbing_penelitian; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembimbing_ta_kp
    ADD CONSTRAINT fk_pembimbing_penelitian FOREIGN KEY (id_penelitian_ta_kp) REFERENCES public.penelitian_ta_kp(id_penelitian_ta_kp) ON DELETE CASCADE;


--
-- TOC entry 5024 (class 2606 OID 16630)
-- Name: pengujian_sistem_project fk_pengujian_penelitian; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengujian_sistem_project
    ADD CONSTRAINT fk_pengujian_penelitian FOREIGN KEY (id_penelitian_ta_kp) REFERENCES public.penelitian_ta_kp(id_penelitian_ta_kp) ON DELETE CASCADE;


--
-- TOC entry 5026 (class 2606 OID 16668)
-- Name: publikasi_ilmiah fk_pub_dosen; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.publikasi_ilmiah
    ADD CONSTRAINT fk_pub_dosen FOREIGN KEY (id_dosen_utama) REFERENCES public.dosen(id_dosen) ON DELETE RESTRICT;


--
-- TOC entry 5027 (class 2606 OID 16673)
-- Name: publikasi_ilmiah fk_pub_mahasiswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.publikasi_ilmiah
    ADD CONSTRAINT fk_pub_mahasiswa FOREIGN KEY (id_mahasiswa_kolaborator) REFERENCES public.mahasiswa(id_mahasiswa) ON DELETE CASCADE;


--
-- TOC entry 5018 (class 2606 OID 16551)
-- Name: penelitian_ta_kp fk_ta_mahasiswa; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penelitian_ta_kp
    ADD CONSTRAINT fk_ta_mahasiswa FOREIGN KEY (id_mahasiswa) REFERENCES public.mahasiswa(id_mahasiswa) ON DELETE CASCADE;


--
-- TOC entry 5019 (class 2606 OID 16556)
-- Name: penelitian_ta_kp fk_ta_pembahas; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penelitian_ta_kp
    ADD CONSTRAINT fk_ta_pembahas FOREIGN KEY (id_dosen_pembahas) REFERENCES public.dosen(id_dosen) ON DELETE SET NULL;


--
-- TOC entry 5017 (class 2606 OID 16528)
-- Name: users fk_users_akses; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT fk_users_akses FOREIGN KEY (idakses) REFERENCES public.akses(idakses) ON DELETE RESTRICT;


-- Completed on 2026-11-06 16:45:07

--
-- PostgreSQL database dump complete
--

\unrestrict 5oD0f2R2pVWDqNgo2u8Jl4FAHNfemFFKEIlVPXSv7OqYanOWVh7BbZqaYV08Q99

