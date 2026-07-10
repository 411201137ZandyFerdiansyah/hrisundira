-- Jalankan SQL ini di database hr-system untuk menambahkan kolom timestamp
-- Versi fixed: pisahkan penambahan kolom dan constraint

-- Step 1: Tambah semua kolom baru
ALTER TABLE absensi 
ADD COLUMN clock_in_at DATETIME NULL AFTER jam_masuk,
ADD COLUMN clock_out_at DATETIME NULL AFTER jam_keluar,
ADD COLUMN approved_at DATETIME NULL AFTER keterangan,
ADD COLUMN approved_by INT NULL AFTER approved_at,
ADD COLUMN device_info VARCHAR(255) NULL AFTER approved_by,
ADD COLUMN ip_address VARCHAR(45) NULL AFTER device_info;

-- Step 2: Add indexes untuk performance
ALTER TABLE absensi 
ADD INDEX idx_clock_in_at (clock_in_at),
ADD INDEX idx_clock_out_at (clock_out_at),
ADD INDEX idx_approved_at (approved_at);

-- Step 3: Add foreign key untuk approved_by (setelah kolom ada)
ALTER TABLE absensi 
ADD CONSTRAINT fk_absensi_approved_by 
FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL;
