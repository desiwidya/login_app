-- Migration: Add status column to data_qc table
-- Run this script in your PostgreSQL database if the status column doesn't exist

ALTER TABLE data_qc 
ADD COLUMN status VARCHAR(20) DEFAULT 'not';

-- Status values: 'not', 'ok', 'repair', 'tindak_lanjut'
-- 'not' = NOT (Tidak Sesuai)
-- 'ok' = OK (Sesuai)
-- 'repair' = REPAIR (Perbaikan)
-- 'tindak_lanjut' = TINDAK LANJUT

COMMIT;
