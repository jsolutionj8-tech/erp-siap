-- =====================================================================
-- SIAP: BKM Traksi & Aktivitas Kendaraan
-- 1 BKM = 1 BKMNO:  payroll.bkmhdr (1)  ->  payroll.bkmupahdtl (n)
--                                       ->  payroll.bkmvehicledtl (n)
-- Jalankan sekali:  psql -U postgres -d siapdb -f 20261204_bkm_traksi.sql
-- =====================================================================
BEGIN;

-- ---------------------------------------------------------------------
-- HEADER
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payroll.bkmhdr (
    bkmno                   varchar(30)  NOT NULL,
    bkmdate                 date         NOT NULL,
    sectioncode             varchar(10),            -- bagian/dept (public.setup_lokasi.kode_lokasi)
    gangcode                varchar(15),            -- kemandoran = NPK mandor (payroll.setup_mandor_heading.npk_mandor)
    supervisi1              varchar(15),            -- NPK pengawas/asisten
    createdate              timestamp    NOT NULL DEFAULT now(),
    lastupdate              timestamp,
    fcentry                 varchar(30),            -- NPK pembuat
    fcedit                  varchar(30),            -- NPK pengubah terakhir
    fcip                    varchar(45),            -- IP komputer
    fcba                    varchar(10)  NOT NULL,  -- business area = kode PT (accounting.tperusahaan.kode_pt)
    postingflg              char(1)      NOT NULL DEFAULT '0',   -- 0 draft, 1 posting
    rowstate                char(1)      NOT NULL DEFAULT 'A',   -- A aktif, D dihapus
    document_classification varchar(20)  NOT NULL DEFAULT 'TRAKSI',
    vehiclecode             varchar(30),            -- kendaraan utama (inventory.master_barang_asset.kode_barcode)
    CONSTRAINT bkmhdr_pkey PRIMARY KEY (bkmno),
    CONSTRAINT bkmhdr_postingflg_chk CHECK (postingflg IN ('0', '1')),
    CONSTRAINT bkmhdr_rowstate_chk CHECK (rowstate IN ('A', 'D'))
);
CREATE INDEX IF NOT EXISTS bkmhdr_fcba_date_idx ON payroll.bkmhdr (fcba, bkmdate);

-- ---------------------------------------------------------------------
-- DETAIL UPAH KARYAWAN
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payroll.bkmupahdtl (
    bkmno          varchar(30)   NOT NULL,
    employeecode   varchar(15)   NOT NULL,          -- payroll.master_biodata.no_npk
    attendance     varchar(2),                      -- payroll.master_kode_absen.kode_absen
    actcode        varchar(9),                      -- accounting.setup_kode_activity.kode_activity
    locationcode   varchar(30),                     -- kode blok / lokasi
    mandays        numeric(6,2)  NOT NULL DEFAULT 0,   -- HK
    unit           varchar(10),                     -- satuan hasil kerja
    output         numeric(14,2) NOT NULL DEFAULT 0,
    chargeunit     varchar(30),                     -- unit pembebanan biaya (default kendaraan header)
    in_fin         time,                            -- jam masuk (finger)
    out_fin        time,                            -- jam keluar (finger)
    allowance_code varchar(20),                     -- kode tunjangan/premi
    allowance_amt  numeric(15,2) NOT NULL DEFAULT 0,
    linenokey      integer       NOT NULL,
    remarks        varchar(255),
    createdate     timestamp     NOT NULL DEFAULT now(),
    lastupdate     timestamp,
    fcentry        varchar(30),
    fcedit         varchar(30),
    fcip           varchar(45),
    fcba           varchar(10)   NOT NULL,
    CONSTRAINT bkmupahdtl_pkey PRIMARY KEY (bkmno, linenokey),
    CONSTRAINT bkmupahdtl_bkmno_fkey FOREIGN KEY (bkmno)
        REFERENCES payroll.bkmhdr (bkmno) ON UPDATE CASCADE ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS bkmupahdtl_emp_idx ON payroll.bkmupahdtl (fcba, employeecode);

-- ---------------------------------------------------------------------
-- DETAIL AKTIVITAS KENDARAAN
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payroll.bkmvehicledtl (
    bkmno             varchar(30)   NOT NULL,
    employeecode      varchar(15),                  -- NPK pengemudi/operator
    vehiclecode       varchar(30)   NOT NULL,       -- inventory.master_barang_asset.kode_barcode
    actcode           varchar(9),
    locationcode      varchar(30),
    categorytransport varchar(20),                  -- TBS, MATERIAL, PUPUK, KARYAWAN, BIBIT, AIR, LAINNYA
    "time"            varchar(20),                  -- jam kerja, mis. 07:00-11:30
    hours             numeric(6,2)  NOT NULL DEFAULT 0,  -- lama kerja (jam)
    unit              varchar(10),
    output            numeric(14,2) NOT NULL DEFAULT 0,
    trip              integer       NOT NULL DEFAULT 0,
    chargeunit        varchar(30),                  -- unit pembebanan biaya (blok/aktivitas tujuan)
    remarks           varchar(255),
    createdate        timestamp     NOT NULL DEFAULT now(),
    lastupdate        timestamp,
    fcentry           varchar(30),
    fcedit            varchar(30),
    fcip              varchar(45),
    fcba              varchar(10)   NOT NULL,
    linenokey         integer       NOT NULL,
    helpercode        varchar(15),                  -- NPK kernet/helper
    CONSTRAINT bkmvehicledtl_pkey PRIMARY KEY (bkmno, linenokey),
    CONSTRAINT bkmvehicledtl_bkmno_fkey FOREIGN KEY (bkmno)
        REFERENCES payroll.bkmhdr (bkmno) ON UPDATE CASCADE ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS bkmvehicledtl_veh_idx ON payroll.bkmvehicledtl (fcba, vehiclecode);

-- ---------------------------------------------------------------------
-- MENU: HC & Payroll -> Transaksi -> BKM Traksi dan Aktivitas Kendaraan
-- (sama seperti Setup Modul: baris di tabel modul + kolom hak di hak_akses)
-- ---------------------------------------------------------------------
INSERT INTO modul (nama, inisial, jenis_modul, nama_modul, no_urut, no_urut_modul, controller, flag, insert_date, tabel)
SELECT 'BKM Traksi dan Aktivitas Kendaraan', 'is_pay_trans19', '2', 'payroll',
       19, (SELECT max(no_urut_modul) FROM modul WHERE trim(nama_modul) = 'payroll'),
       'payroll/trans_bkm_traksi', '2', now(), 'payroll.bkmhdr'
WHERE NOT EXISTS (SELECT 1 FROM modul WHERE trim(inisial) = 'is_pay_trans19');

ALTER TABLE hak_akses ADD COLUMN IF NOT EXISTS is_pay_trans19 boolean DEFAULT false;
-- Administrator langsung mendapat akses; user lain diberi lewat Setup -> Informasi Pengguna
UPDATE hak_akses SET is_pay_trans19 = true WHERE is_admin = true;

COMMIT;
