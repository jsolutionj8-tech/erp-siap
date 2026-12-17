-- =====================================================================
-- SIAP: Petani / pemilik per blok
-- 1 blok (kode_pt + kode_blok) dapat memiliki banyak NPK dari master biodata.
--   landclearing.master_blok (kode_pt, kode_blok)  1 --- n  landclearing.master_blok_petani
--   payroll.master_biodata (no_npk)                1 --- n  landclearing.master_blok_petani
-- Relasi bersifat logis (tanpa FK) karena:
--   * master_blok menyimpan satu blok dalam beberapa baris (per periode tanam);
--   * tabel biodata dapat dikosongkan lewat Tool -> truncate schema.
-- Keabsahan blok & NPK dicek di aplikasi (landclear_model::blok_petani_add).
-- Jalankan sekali:  psql -U postgres -d siapdb -f 20261215_master_blok_petani.sql
-- =====================================================================
BEGIN;

CREATE TABLE IF NOT EXISTS landclearing.master_blok_petani (
    kode_pt      varchar(255) NOT NULL,
    kode_blok    varchar(255) NOT NULL,
    no_npk       varchar(15)  NOT NULL,
    keterangan   varchar(255),
    insert_date  timestamp    NOT NULL DEFAULT now(),
    user_insert  varchar(30),
    CONSTRAINT master_blok_petani_pkey PRIMARY KEY (kode_pt, kode_blok, no_npk)
);

CREATE INDEX IF NOT EXISTS master_blok_petani_npk_idx ON landclearing.master_blok_petani (no_npk);

COMMENT ON TABLE landclearing.master_blok_petani IS 'Petani / pemilik (NPK master biodata) per blok';

COMMIT;
