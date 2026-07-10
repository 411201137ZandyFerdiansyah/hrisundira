-- Tambah kolom yang belum ada (cek satu per satu)
-- Jalankan masing-masing query secara terpisah

-- Coba tambahkan device_info (mungkin belum ada)
ALTER TABLE absensi ADD COLUMN device_info VARCHAR(255) NULL AFTER approved_by;

-- Coba tambahkan ip_address (mungkin belum ada)  
ALTER TABLE absensi ADD COLUMN ip_address VARCHAR(45) NULL AFTER device_info;

-- Tambah indexes yang mungkin belum ada
ALTER TABLE absensi ADD INDEX idx_clock_in_at (clock_in_at);
ALTER TABLE absensi ADD INDEX idx_clock_out_at (clock_out_at);
ALTER TABLE absensi ADD INDEX idx_approved_at (approved_at);
