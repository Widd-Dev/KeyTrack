-- Migration: 2026-06-28 - Add `keperluan` to `peminjaman` and ensure column types
-- Run this in phpMyAdmin (SQL tab) or via MySQL CLI while database `keytrack_unugha` is selected.

USE `keytrack_unugha`;

-- Add column `keperluan` if it does not exist
SET @cnt = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'peminjaman'
              AND COLUMN_NAME = 'keperluan');
SET @sql = IF(@cnt = 0,
    'ALTER TABLE peminjaman ADD COLUMN keperluan TEXT AFTER batas_pengembalian;',
    'SELECT "keperluan_already_exists";');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Ensure tanggal_pinjam is DATETIME
SET @cnt = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'peminjaman'
              AND COLUMN_NAME = 'tanggal_pinjam'
              AND DATA_TYPE = 'datetime');
SET @sql = IF(@cnt = 0,
    'ALTER TABLE peminjaman MODIFY COLUMN tanggal_pinjam DATETIME;',
    'SELECT "tanggal_pinjam_ok";');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Ensure batas_pengembalian is DATETIME
SET @cnt = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'peminjaman'
              AND COLUMN_NAME = 'batas_pengembalian'
              AND DATA_TYPE = 'datetime');
SET @sql = IF(@cnt = 0,
    'ALTER TABLE peminjaman MODIFY COLUMN batas_pengembalian DATETIME;',
    'SELECT "batas_ok";');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Ensure nama_peminjam is VARCHAR(255)
SET @cnt = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'peminjaman'
              AND COLUMN_NAME = 'nama_peminjam'
              AND DATA_TYPE = 'varchar'
              AND COALESCE(CHARACTER_MAXIMUM_LENGTH,0) >= 255);
SET @sql = IF(@cnt = 0,
    'ALTER TABLE peminjaman MODIFY COLUMN nama_peminjam VARCHAR(255);',
    'SELECT "nama_ok";');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Ensure nim_nip is VARCHAR(100)
SET @cnt = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'peminjaman'
              AND COLUMN_NAME = 'nim_nip'
              AND DATA_TYPE = 'varchar'
              AND COALESCE(CHARACTER_MAXIMUM_LENGTH,0) >= 100);
SET @sql = IF(@cnt = 0,
    'ALTER TABLE peminjaman MODIFY COLUMN nim_nip VARCHAR(100);',
    'SELECT "nim_ok";');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Ensure status is VARCHAR(50)
SET @cnt = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'peminjaman'
              AND COLUMN_NAME = 'status'
              AND DATA_TYPE = 'varchar'
              AND COALESCE(CHARACTER_MAXIMUM_LENGTH,0) >= 50);
SET @sql = IF(@cnt = 0,
    'ALTER TABLE peminjaman MODIFY COLUMN status VARCHAR(50);',
    'SELECT "status_ok";');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Done
SELECT 'MIGRATION_COMPLETE' as result;
