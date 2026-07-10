-- Jalankan SQL ini di database hr-system untuk membuat tabel geofencing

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
  KEY `lokasi_kantor_latitude_longitude_index` (`latitude`, `longitude`),
  KEY `lokasi_kantor_is_active_index` (`is_active`)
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
  KEY `geofencing_zones_lokasi_kantor_id_is_active_index` (`lokasi_kantor_id`, `is_active`),
  KEY `geofencing_zones_lokasi_kantor_id_foreign` (`lokasi_kantor_id`),
  CONSTRAINT `geofencing_zones_lokasi_kantor_id_foreign` FOREIGN KEY (`lokasi_kantor_id`) REFERENCES `lokasi_kantor` (`id`) ON DELETE CASCADE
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
  UNIQUE KEY `geofencing_assignments_karyawan_id_tanggal_mulai_unique` (`karyawan_id`, `tanggal_mulai`),
  KEY `geofencing_assignments_karyawan_id_status_assignment_index` (`karyawan_id`, `status_assignment`),
  KEY `geofencing_assignments_lokasi_kantor_id_status_assignment_index` (`lokasi_kantor_id`, `status_assignment`),
  KEY `geofencing_assignments_karyawan_id_foreign` (`karyawan_id`),
  KEY `geofencing_assignments_lokasi_kantor_id_foreign` (`lokasi_kantor_id`),
  KEY `geofencing_assignments_approved_by_foreign` (`approved_by`),
  CONSTRAINT `geofencing_assignments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `geofencing_assignments_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `geofencing_assignments_lokasi_kantor_id_foreign` FOREIGN KEY (`lokasi_kantor_id`) REFERENCES `lokasi_kantor` (`id`) ON DELETE CASCADE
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
  KEY `geofencing_assignment_history_karyawan_id_tanggal_efektif_index` (`karyawan_id`, `tanggal_efektif`),
  KEY `geofencing_assignment_history_lokasi_kantor_lama_lokasi_kantor_baru_index` (`lokasi_kantor_lama`, `lokasi_kantor_baru`),
  KEY `geofencing_assignment_history_geofencing_assignment_id_foreign` (`geofencing_assignment_id`),
  KEY `geofencing_assignment_history_karyawan_id_foreign` (`karyawan_id`),
  KEY `geofencing_assignment_history_lokasi_kantor_lama_foreign` (`lokasi_kantor_lama`),
  KEY `geofencing_assignment_history_lokasi_kantor_baru_foreign` (`lokasi_kantor_baru`),
  KEY `geofencing_assignment_history_changed_by_foreign` (`changed_by`),
  CONSTRAINT `geofencing_assignment_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `geofencing_assignment_history_geofencing_assignment_id_foreign` FOREIGN KEY (`geofencing_assignment_id`) REFERENCES `geofencing_assignments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `geofencing_assignment_history_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `geofencing_assignment_history_lokasi_kantor_baru_foreign` FOREIGN KEY (`lokasi_kantor_baru`) REFERENCES `lokasi_kantor` (`id`) ON DELETE CASCADE,
  CONSTRAINT `geofencing_assignment_history_lokasi_kantor_lama_foreign` FOREIGN KEY (`lokasi_kantor_lama`) REFERENCES `lokasi_kantor` (`id`) ON DELETE SET NULL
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
  KEY `setup_kerja_fleksibel_karyawan_id_tipe_kerja_index` (`karyawan_id`, `tipe_kerja`),
  KEY `setup_kerja_fleksibel_tanggal_mulai_tanggal_selesai_index` (`tanggal_mulai`, `tanggal_selesai`),
  KEY `setup_kerja_fleksibel_karyawan_id_foreign` (`karyawan_id`),
  KEY `setup_kerja_fleksibel_approved_by_foreign` (`approved_by`),
  CONSTRAINT `setup_kerja_fleksibel_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `setup_kerja_fleksibel_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE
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
  KEY `geofencing_logs_karyawan_id_waktu_validasi_index` (`karyawan_id`, `waktu_validasi`),
  KEY `geofencing_logs_status_waktu_validasi_index` (`status`, `waktu_validasi`),
  KEY `geofencing_logs_absensi_id_foreign` (`absensi_id`),
  KEY `geofencing_logs_karyawan_id_foreign` (`karyawan_id`),
  KEY `geofencing_logs_geofencing_zone_id_foreign` (`geofencing_zone_id`),
  CONSTRAINT `geofencing_logs_absensi_id_foreign` FOREIGN KEY (`absensi_id`) REFERENCES `absensi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `geofencing_logs_geofencing_zone_id_foreign` FOREIGN KEY (`geofencing_zone_id`) REFERENCES `geofencing_zones` (`id`) ON DELETE SET NULL,
  CONSTRAINT `geofencing_logs_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
