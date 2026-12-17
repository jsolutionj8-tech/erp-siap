-- =====================================================================
-- SIAP: kolom STATUS_BIODATA di master biodata (KARYAWAN / PETANI)
-- Jalankan sekali:  psql -U postgres -d siapdb -f 20261214_status_biodata.sql
-- Kolom ditaruh paling akhir dengan default, karena payroll_model::biodataPost
-- memakai INSERT ... VALUES tanpa daftar kolom.
-- =====================================================================
BEGIN;

ALTER TABLE payroll.master_biodata
    ADD COLUMN IF NOT EXISTS status_biodata varchar(10) NOT NULL DEFAULT 'KARYAWAN';

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'master_biodata_status_biodata_chk') THEN
        ALTER TABLE payroll.master_biodata
            ADD CONSTRAINT master_biodata_status_biodata_chk
            CHECK (status_biodata IN ('KARYAWAN', 'PETANI'));
    END IF;
END $$;

COMMENT ON COLUMN payroll.master_biodata.status_biodata IS 'Jenis biodata: KARYAWAN atau PETANI';

CREATE INDEX IF NOT EXISTS master_biodata_status_biodata_idx ON payroll.master_biodata (status_biodata);

COMMIT;
