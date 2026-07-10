-- Tambahkan kolom untuk menyimpan lokasi kampus absen
ALTER TABLE absensi 
ADD COLUMN lokasi_kampus_absen VARCHAR(100) DEFAULT NULL AFTER jam_kerja,
ADD COLUMN geofencing_zone_id BIGINT(20) UNSIGNED DEFAULT NULL AFTER lokasi_kampus_absen,
ADD COLUMN distance_to_zone DECIMAL(8,2) DEFAULT NULL AFTER geofencing_zone_id;

-- Add index untuk performance
ALTER TABLE absensi 
ADD INDEX idx_absensi_lokasi_kampus (lokasi_kampus_absen),
ADD INDEX idx_absensi_geofencing_zone (geofencing_zone_id);

-- Add foreign key constraint
ALTER TABLE absensi 
ADD CONSTRAINT absensi_geofencing_zone_fk 
FOREIGN KEY (geofencing_zone_id) REFERENCES geofencing_zones (id) ON DELETE SET NULL;
