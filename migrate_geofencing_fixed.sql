-- Jalankan SQL ini di database hr-system untuk membuat tabel geofencing (FIXED)

-- Tabel lokasi kantor (multi-kampus support)
CREATE TABLE IF NOT EXISTS `lokasi_kantor` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_lokasi` varchar(100) NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lokasi_lat_lng_idx` (`latitude`, `longitude`),
  KEY `lokasi_active_idx` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel geofencing zones
CREATE TABLE IF NOT EXISTS `geofencing_zones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_kantor_id` bigint(20) unsigned NOT NULL,
  `nama_zone` varchar(100) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `radius_meter` int(11) NOT NULL,
  `tipe_zone` enum('office','parking','entrance','special') NOT NULL DEFAULT 'office',
  `jam_mulai_berlaku` time DEFAULT NULL,
  `jam_selesai_berlaku` time DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `zone_lokasi_active_idx` (`lokasi_kantor_id`, `is_active`),
  KEY `zone_lokasi_fk` (`lokasi_kantor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel assignment karyawan ke lokasi
CREATE TABLE IF NOT EXISTS `geofencing_assignments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `karyawan_id` bigint(20) unsigned NOT NULL,
  `lokasi_kantor_id` bigint(20) unsigned NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status_assignment` enum('active','transferred','ended') NOT NULL DEFAULT 'active',
  `alasan_perpindahan` text DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `assign_karyawan_tgl_unique` (`karyawan_id`, `tanggal_mulai`),
  KEY `assign_karyawan_status_idx` (`karyawan_id`, `status_assignment`),
  KEY `assign_lokasi_status_idx` (`lokasi_kantor_id`, `status_assignment`),
  KEY `assign_karyawan_fk` (`karyawan_id`),
  KEY `assign_lokasi_fk` (`lokasi_kantor_id`),
  KEY `assign_approved_fk` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel riwayat perubahan lokasi (audit trail)
CREATE TABLE IF NOT EXISTS `geofencing_assignment_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `geofencing_assignment_id` bigint(20) unsigned NOT NULL,
  `karyawan_id` bigint(20) unsigned NOT NULL,
  `lokasi_kantor_lama` bigint(20) unsigned DEFAULT NULL,
  `lokasi_kantor_baru` bigint(20) unsigned NOT NULL,
  `tanggal_efektif` date NOT NULL,
  `tipe_perubahan` enum('assignment','transfer','promotion','demotion','other') NOT NULL DEFAULT 'transfer',
  `alasan_perubahan` text NOT NULL,
  `changed_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `history_karyawan_tgl_idx` (`karyawan_id`, `tanggal_efektif`),
  KEY `history_lokasi_idx` (`lokasi_kantor_lama`, `lokasi_kantor_baru`),
  KEY `history_assign_fk` (`geofencing_assignment_id`),
  KEY `history_karyawan_fk` (`karyawan_id`),
  KEY `history_lokasi_lama_fk` (`lokasi_kantor_lama`),
  KEY `history_lokasi_baru_fk` (`lokasi_kantor_baru`),
  KEY `history_changed_fk` (`changed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel setup WFH/WFA/Dinas Luar
CREATE TABLE IF NOT EXISTS `setup_kerja_fleksibel` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `karyawan_id` bigint(20) unsigned NOT NULL,
  `tipe_kerja` enum('wfo','wfh','wfa','dinas_luar') NOT NULL DEFAULT 'wfo',
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `lokasi_khusus` text DEFAULT NULL,
  `latitude_khusus` decimal(10,8) DEFAULT NULL,
  `longitude_khusus` decimal(11,8) DEFAULT NULL,
  `radius_khusus` int(11) DEFAULT NULL,
  `geofencing_disabled` tinyint(1) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fleksibel_karyawan_tipe_idx` (`karyawan_id`, `tipe_kerja`),
  KEY `fleksibel_tgl_idx` (`tanggal_mulai`, `tanggal_selesai`),
  KEY `fleksibel_karyawan_fk` (`karyawan_id`),
  KEY `fleksibel_approved_fk` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel log geofencing untuk audit
CREATE TABLE IF NOT EXISTS `geofencing_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `absensi_id` bigint(20) unsigned DEFAULT NULL,
  `karyawan_id` bigint(20) unsigned NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `tipe_validasi` enum('check_in','check_out') NOT NULL,
  `status` enum('inside_zone','outside_zone','no_geofencing','wfh_wfa','error') NOT NULL,
  `distance_to_zone` decimal(8,2) DEFAULT NULL,
  `geofencing_zone_id` bigint(20) unsigned DEFAULT NULL,
  `pesan_validasi` text DEFAULT NULL,
  `waktu_validasi` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `logs_karyawan_waktu_idx` (`karyawan_id`, `waktu_validasi`),
  KEY `logs_status_waktu_idx` (`status`, `waktu_validasi`),
  KEY `logs_absensi_fk` (`absensi_id`),
  KEY `logs_karyawan_fk` (`karyawan_id`),
  KEY `logs_zone_fk` (`geofencing_zone_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambahkan foreign key constraints setelah semua tabel dibuat
ALTER TABLE `geofencing_zones` ADD CONSTRAINT `zone_lokasi_fk_cons` FOREIGN KEY (`lokasi_kantor_id`) REFERENCES `lokasi_kantor` (`id`) ON DELETE CASCADE;

ALTER TABLE `geofencing_assignments` ADD CONSTRAINT `assign_karyawan_fk_cons` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE;
ALTER TABLE `geofencing_assignments` ADD CONSTRAINT `assign_lokasi_fk_cons` FOREIGN KEY (`lokasi_kantor_id`) REFERENCES `lokasi_kantor` (`id`) ON DELETE CASCADE;
ALTER TABLE `geofencing_assignments` ADD CONSTRAINT `assign_approved_fk_cons` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `geofencing_assignment_history` ADD CONSTRAINT `history_assign_fk_cons` FOREIGN KEY (`geofencing_assignment_id`) REFERENCES `geofencing_assignments` (`id`) ON DELETE CASCADE;
ALTER TABLE `geofencing_assignment_history` ADD CONSTRAINT `history_karyawan_fk_cons` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE;
ALTER TABLE `geofencing_assignment_history` ADD CONSTRAINT `history_lokasi_lama_fk_cons` FOREIGN KEY (`lokasi_kantor_lama`) REFERENCES `lokasi_kantor` (`id`) ON DELETE SET NULL;
ALTER TABLE `geofencing_assignment_history` ADD CONSTRAINT `history_lokasi_baru_fk_cons` FOREIGN KEY (`lokasi_kantor_baru`) REFERENCES `lokasi_kantor` (`id`) ON DELETE CASCADE;
ALTER TABLE `geofencing_assignment_history` ADD CONSTRAINT `history_changed_fk_cons` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `setup_kerja_fleksibel` ADD CONSTRAINT `fleksibel_karyawan_fk_cons` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE;
ALTER TABLE `setup_kerja_fleksibel` ADD CONSTRAINT `fleksibel_approved_fk_cons` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `geofencing_logs` ADD CONSTRAINT `logs_absensi_fk_cons` FOREIGN KEY (`absensi_id`) REFERENCES `absensi` (`id`) ON DELETE SET NULL;
ALTER TABLE `geofencing_logs` ADD CONSTRAINT `logs_karyawan_fk_cons` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE;
ALTER TABLE `geofencing_logs` ADD CONSTRAINT `logs_zone_fk_cons` FOREIGN KEY (`geofencing_zone_id`) REFERENCES `geofencing_zones` (`id`) ON DELETE SET NULL;
