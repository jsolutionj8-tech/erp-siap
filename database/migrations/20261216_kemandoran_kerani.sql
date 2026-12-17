-- Kerani panen pada setup kemandoran (NPK dari payroll.master_biodata). Opsional.
ALTER TABLE payroll.setup_mandor_heading ADD COLUMN IF NOT EXISTS npk_kerani varchar(15);
COMMENT ON COLUMN payroll.setup_mandor_heading.npk_kerani IS 'NPK kerani panen, merujuk payroll.master_biodata.no_npk';
