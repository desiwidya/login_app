--
-- PostgreSQL database dump
--

\restrict IAbbaFF9Bz9uXXfPmtQsqBeueTJSTuHPgaDAIA7od6j895eI9PCyfLpPjUBFIN5

-- Dumped from database version 18.1
-- Dumped by pg_dump version 18.1

-- Started on 2026-02-13 11:24:40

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

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 222 (class 1259 OID 16737)
-- Name: data_qc; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.data_qc (
    id integer NOT NULL,
    no character varying(20),
    thn character varying(10),
    bln character varying(10),
    tanggal date,
    waspang character varying(50),
    nama_aswas character varying(50),
    sto character varying(50),
    sc character varying(50),
    inet character varying(50),
    telpn character varying(50),
    nama_plgn character varying(100),
    alamat_plgn text,
    odp_wo character varying(50),
    odp_real character varying(50),
    port_odp character varying(20),
    dc character varying(50),
    redaman character varying(50),
    or_code character varying(50),
    tag_plgn character varying(50),
    crew character varying(50),
    mitra_teknisi character varying(50),
    nama_teknisi character varying(50),
    thn_kabel character varying(20),
    panjang character varying(20),
    qr_code character varying(50),
    odp_cek character varying(50),
    claim_odp character varying(50),
    lamp_hook character varying(50),
    claim_rm character varying(50),
    bentangan_rapi character varying(50),
    ikr_rapi character varying(50),
    patchcore character varying(50),
    roset character varying(50),
    otp character varying(50),
    door_kabel character varying(50),
    kesimpulan text,
    status character varying(20) DEFAULT 'not'::character varying
);


ALTER TABLE public.data_qc OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 16736)
-- Name: data_qc_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.data_qc_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.data_qc_id_seq OWNER TO postgres;

--
-- TOC entry 5037 (class 0 OID 0)
-- Dependencies: 221
-- Name: data_qc_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.data_qc_id_seq OWNED BY public.data_qc.id;


--
-- TOC entry 224 (class 1259 OID 16747)
-- Name: qc_foto; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.qc_foto (
    id integer NOT NULL,
    data_qc_id integer,
    jenis_foto character varying(100),
    ket_foto text,
    nama_file character varying(255),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.qc_foto OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 16746)
-- Name: qc_foto_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.qc_foto_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.qc_foto_id_seq OWNER TO postgres;

--
-- TOC entry 5038 (class 0 OID 0)
-- Dependencies: 223
-- Name: qc_foto_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.qc_foto_id_seq OWNED BY public.qc_foto.id;


--
-- TOC entry 220 (class 1259 OID 16713)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id integer NOT NULL,
    username character varying(50),
    password character varying(255)
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 16712)
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- TOC entry 5039 (class 0 OID 0)
-- Dependencies: 219
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- TOC entry 4867 (class 2604 OID 16740)
-- Name: data_qc id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_qc ALTER COLUMN id SET DEFAULT nextval('public.data_qc_id_seq'::regclass);


--
-- TOC entry 4869 (class 2604 OID 16750)
-- Name: qc_foto id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.qc_foto ALTER COLUMN id SET DEFAULT nextval('public.qc_foto_id_seq'::regclass);


--
-- TOC entry 4866 (class 2604 OID 16716)
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- TOC entry 5029 (class 0 OID 16737)
-- Dependencies: 222
-- Data for Name: data_qc; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.data_qc (id, no, thn, bln, tanggal, waspang, nama_aswas, sto, sc, inet, telpn, nama_plgn, alamat_plgn, odp_wo, odp_real, port_odp, dc, redaman, or_code, tag_plgn, crew, mitra_teknisi, nama_teknisi, thn_kabel, panjang, qr_code, odp_cek, claim_odp, lamp_hook, claim_rm, bentangan_rapi, ikr_rapi, patchcore, roset, otp, door_kabel, kesimpulan, status) FROM stdin;
20	5	2026	maret	2026-05-23	fff	sf	blb	dsdw	dfef	fs	afd	gg	gfg	vd	bhbh	bjbjb	bbh	bhgf	fjdf	njyg	ygfb	jgfs	njgu	bgy	fff	sesuai				ok	not	tidak ada	ada	tidak ada	ada	gggg	ok
18	1	2026	february	2026-02-06			swj	 2-2686098324	-	-	CAPOENG DIGITAL NUSANTARA	Site SMKN 9 MALANG Jl. Sampurna No.1, Cemorokandang, Kec. Kedungkandang, Kota Malang, Jawa Timur 65138	ODP-SWJ-FD/09	-	6	221	-	T3P0HBIGWNN7	-7.982531, 112.686971	20010051	TA	SYAHRU RAMADHAN	2025	127	SESUAI	SESUAI	ADA	TDK ADA	TDK ADA	OK	NOK	ADA	ADA	TDK ADA	TDK ADA	NOK	tindak_lanjut
\.


--
-- TOC entry 5031 (class 0 OID 16747)
-- Dependencies: 224
-- Data for Name: qc_foto; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.qc_foto (id, data_qc_id, jenis_foto, ket_foto, nama_file, created_at) FROM stdin;
6	20	foto depan rumah pelanggan	vgg	1770861315_0.png	2026-02-12 08:55:15.927503
9	20	barcode		1770955451_0.jpg	2026-02-13 11:04:11.355187
\.


--
-- TOC entry 5027 (class 0 OID 16713)
-- Dependencies: 220
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, username, password) FROM stdin;
1	admin	$2y$10$58pm9BxMop5dmEAMhX.sF.ElDwQihZbGKMDGnQePZGBXezZV6l/d.
\.


--
-- TOC entry 5040 (class 0 OID 0)
-- Dependencies: 221
-- Name: data_qc_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.data_qc_id_seq', 33, true);


--
-- TOC entry 5041 (class 0 OID 0)
-- Dependencies: 223
-- Name: qc_foto_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.qc_foto_id_seq', 9, true);


--
-- TOC entry 5042 (class 0 OID 0)
-- Dependencies: 219
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 1, true);


--
-- TOC entry 4876 (class 2606 OID 16745)
-- Name: data_qc data_qc_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_qc
    ADD CONSTRAINT data_qc_pkey PRIMARY KEY (id);


--
-- TOC entry 4878 (class 2606 OID 16756)
-- Name: qc_foto qc_foto_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.qc_foto
    ADD CONSTRAINT qc_foto_pkey PRIMARY KEY (id);


--
-- TOC entry 4872 (class 2606 OID 16719)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- TOC entry 4874 (class 2606 OID 16721)
-- Name: users users_username_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_username_key UNIQUE (username);


-- Completed on 2026-02-13 11:24:41

--
-- PostgreSQL database dump complete
--

\unrestrict IAbbaFF9Bz9uXXfPmtQsqBeueTJSTuHPgaDAIA7od6j895eI9PCyfLpPjUBFIN5

