-- CargoTrace MySQL / MariaDB Export
-- Generated from database/database.sqlite for cPanel phpMyAdmin import

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS `tracking_events`;
DROP TABLE IF EXISTS `shipment_items`;
DROP TABLE IF EXISTS `shipment_exceptions`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `shipments`;
DROP TABLE IF EXISTS `locations`;
DROP TABLE IF EXISTS `carriers`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','operator','customer') NOT NULL DEFAULT 'customer',
  `phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `carriers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `transport_mode` varchar(50) NOT NULL DEFAULT 'SEA',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carriers_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'port',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_code_unique` (`code`),
  KEY `locations_city_country_index` (`city`,`country`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipment_number` varchar(255) NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `carrier_id` bigint unsigned NOT NULL,
  `origin_location_id` bigint unsigned NOT NULL,
  `destination_location_id` bigint unsigned NOT NULL,
  `cargo_type` varchar(255) NOT NULL,
  `weight_kg` decimal(12,2) DEFAULT NULL,
  `volume_cbm` decimal(12,2) DEFAULT NULL,
  `expected_departure` datetime NOT NULL,
  `expected_arrival` datetime NOT NULL,
  `estimated_arrival` datetime DEFAULT NULL,
  `current_status` enum('CREATED','BOOKED','PICKED_UP','IN_TRANSIT','DELIVERED','CANCELLED') NOT NULL DEFAULT 'CREATED',
  `is_delayed` tinyint(1) NOT NULL DEFAULT '0',
  `delay_minutes` int NOT NULL DEFAULT '0',
  `delay_severity` varchar(50) DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `transport_mode` varchar(50) NOT NULL DEFAULT 'SEA',
  `cargo_category` varchar(100) NOT NULL DEFAULT 'AUTOMOTIVE',
  `vehicle_identifier` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shipments_shipment_number_unique` (`shipment_number`),
  KEY `shipments_customer_id_index` (`customer_id`),
  KEY `shipments_carrier_id_index` (`carrier_id`),
  KEY `shipments_current_status_index` (`current_status`),
  KEY `shipments_origin_location_id_foreign` (`origin_location_id`),
  KEY `shipments_destination_location_id_foreign` (`destination_location_id`),
  KEY `shipments_created_by_foreign` (`created_by`),
  CONSTRAINT `shipments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `shipments_carrier_id_foreign` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `shipments_origin_location_id_foreign` FOREIGN KEY (`origin_location_id`) REFERENCES `locations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `shipments_destination_location_id_foreign` FOREIGN KEY (`destination_location_id`) REFERENCES `locations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `shipments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `shipment_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint unsigned NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `weight_kg` decimal(12,2) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipment_items_shipment_id_foreign` (`shipment_id`),
  CONSTRAINT `shipment_items_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tracking_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint unsigned NOT NULL,
  `status` enum('CREATED','BOOKED','PICKED_UP','IN_TRANSIT','DELIVERED','CANCELLED') DEFAULT NULL,
  `event_time` datetime NOT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `description` text,
  `is_exception` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tracking_events_shipment_id_event_time_index` (`shipment_id`,`event_time`),
  KEY `tracking_events_location_id_foreign` (`location_id`),
  KEY `tracking_events_created_by_foreign` (`created_by`),
  CONSTRAINT `tracking_events_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tracking_events_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tracking_events_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `shipment_exceptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint unsigned NOT NULL,
  `type` enum('CUSTOMS_HOLD','WEATHER_DELAY','PORT_CONGESTION','DAMAGED','MISROUTED','DOCUMENTATION_ISSUE') NOT NULL,
  `severity` enum('LOW','MEDIUM','HIGH') NOT NULL,
  `status` enum('OPEN','INVESTIGATING','RESOLVED') NOT NULL DEFAULT 'OPEN',
  `description` text,
  `detected_at` datetime NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `reported_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipment_exceptions_shipment_id_status_index` (`shipment_id`,`status`),
  KEY `shipment_exceptions_reported_by_foreign` (`reported_by`),
  CONSTRAINT `shipment_exceptions_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `shipment_exceptions_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `related_type` varchar(255) DEFAULT NULL,
  `related_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`),
  KEY `notifications_related_type_related_id_index` (`related_type`,`related_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `description` text,
  `old_values` text,
  `new_values` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `migrations` (11 rows)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_01_01_000001_create_users_table', 1),
(2, '2024_01_01_000002_create_carriers_table', 1),
(3, '2024_01_01_000003_create_locations_table', 1),
(4, '2024_01_01_000004_create_shipments_table', 1),
(5, '2024_01_01_000005_create_shipment_items_table', 1),
(6, '2024_01_01_000006_create_tracking_events_table', 1),
(7, '2024_01_01_000007_create_shipment_exceptions_table', 1),
(8, '2024_01_01_000008_create_notifications_table', 1),
(9, '2024_01_01_000009_create_audit_logs_table', 1),
(10, '2024_01_01_000010_create_personal_access_tokens_table', 1),
(11, '2026_11_25_000001_add_multimodal_fields_to_shipments_and_carriers', 2);

-- Data for table `users` (9 rows)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Sarah Johnson', 'sarah.johnson@cargotrace.test', NULL, '$2y$12$W1LkN4uxaa5tA3XZV3jRIOtIQqVfLh8J9Ncpjewn7cVtmJzUgCXIa', 'admin', NULL, 1, NULL, '2026-10-30 14:38:20', '2026-10-31 20:41:59'),
(2, 'Ava Admin', 'admin@cargotrace.test', NULL, '$2y$12$bPZihMrxl4iKEl7CzuMaOu18uYHcGlPaHE67Mn72pIo68bx60VtUO', 'admin', NULL, 1, NULL, '2026-10-30 14:38:21', '2026-10-31 20:41:59'),
(3, 'Oscar Operator', 'operator@cargotrace.test', NULL, '$2y$12$3yaTSbgIBrgaAOcqs4mjvO3n188Mg/dl8O5Dbq3tquHnuh4/.ZvSu', 'operator', NULL, 1, NULL, '2026-10-30 14:38:21', '2026-10-31 20:42:00'),
(4, 'Global Industries', 'global.industries@example.com', NULL, '$2y$12$mwvBpQ/mcYR0ZsFFbxUu1.bGwna.FKJHcwkq6.b4RCoG3T1259TH2', 'customer', NULL, 1, NULL, '2026-10-30 14:38:21', '2026-10-31 20:42:00'),
(5, 'Tech Solutions', 'tech.solutions@example.com', NULL, '$2y$12$72qQf0iVc.3qOAtrSCdG9uO9GRFtxn4OefpES6MZSGXXo522aGrIi', 'customer', NULL, 1, NULL, '2026-10-30 14:38:21', '2026-10-31 20:42:00'),
(6, 'Retail Hub', 'retail.hub@example.com', NULL, '$2y$12$acl721zOwPC3p7wLHElg4OxOPhrBq659s5dSRPGU8h0Iz5f7APxYW', 'customer', NULL, 1, NULL, '2026-10-30 14:38:22', '2026-10-31 20:42:00'),
(7, 'Alpha Manufacturing', 'alpha.mfg@example.com', NULL, '$2y$12$PmFXeyd5IKCUi18rR4GFKOpZxLFG257/dnS29hSH0cBtG2yjCX0QK', 'customer', NULL, 1, NULL, '2026-10-30 14:38:22', '2026-10-31 20:42:00'),
(8, 'Omega Retail', 'omega.retail@example.com', NULL, '$2y$12$w6LbWrU0HgoOMOsMty.8w.SmXNjauGOaO1rDh2UTj5mBNe4P8o7WO', 'customer', NULL, 1, NULL, '2026-10-30 14:38:22', '2026-10-31 20:42:01'),
(9, 'Taufiq Al Hakim', 'taufiq.250180009@mhs.unimal.ac.id', NULL, '$2y$12$UoJL8BmL/9Oicd9u66.6uuFNxI7i4kJIykzlF0o47r8Kvz2tN5Eh.', 'customer', NULL, 1, NULL, '2026-10-31 19:18:41', '2026-10-31 19:18:41');

-- Data for table `carriers` (9 rows)
INSERT INTO `carriers` (`id`, `name`, `code`, `contact_email`, `contact_phone`, `is_active`, `created_at`, `updated_at`, `transport_mode`) VALUES
(1, 'FastShip Ocean Express', 'FASTSHIP', 'ops@fastship.example', NULL, 1, '2026-10-30 14:38:22', '2026-11-25 14:56:04', 'SEA'),
(2, 'CargoPro Multi-Modal Logistics', 'CARGOPRO', 'ops@cargopro.example', NULL, 1, '2026-10-30 14:38:22', '2026-11-25 14:56:04', 'MULTI_MODAL'),
(3, 'Logistics Partners Highway Haul', 'LOGPARTNERS', 'support@logisticspartners.example', NULL, 1, '2026-10-30 14:38:22', '2026-11-25 14:56:04', 'ROAD'),
(4, 'Maersk Line Intercontinental', 'MAERSK', 'ops@maersk.example', NULL, 1, '2026-10-30 14:38:22', '2026-11-25 14:56:04', 'SEA'),
(5, 'Evergreen Marine Ocean Ro-Ro', 'EVERGREEN', 'ops@evergreen.example', NULL, 1, '2026-10-30 14:38:22', '2026-11-25 14:56:04', 'SEA'),
(6, 'DHL Global Forwarding Air & Road', 'DHL', 'ops@dhl.example', NULL, 1, '2026-10-30 14:38:22', '2026-11-25 14:56:04', 'AIR'),
(7, 'Garuda Indonesia Cargo (Air Freight)', 'GARUDACARGO', 'cargo@garuda-indonesia.example', NULL, 1, '2026-11-25 18:43:48', '2026-11-25 18:43:48', 'AIR'),
(8, 'FedEx Express Air Logistics', 'FEDEX', 'air@fedex.example', NULL, 1, '2026-11-25 18:43:48', '2026-11-25 18:43:48', 'AIR'),
(9, 'Isuzu Giga Automotive Trucking', 'ISUZU_TRUCK', 'dispatch@isuzulogistics.example', NULL, 1, '2026-11-25 18:43:48', '2026-11-25 18:43:48', 'ROAD');

-- Data for table `locations` (105 rows)
INSERT INTO `locations` (`id`, `name`, `code`, `city`, `country`, `latitude`, `longitude`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Port of Los Angeles', 'USLAX', 'Los Angeles, CA', 'United States', '33.7432', '-118.2673', 'port', '2026-10-30 14:38:22', '2026-11-02 19:34:28'),
(2, 'Chicago Intermodal Logistics Hub', 'USCHI', 'Chicago, IL', 'United States', '41.8781', '-87.6298', 'warehouse', '2026-10-30 14:38:22', '2026-10-31 20:42:01'),
(3, 'San Francisco Bay Facility', 'USSFO', 'San Francisco, CA', 'United States', '37.7749', '-122.4194', 'port', '2026-10-30 14:38:22', '2026-10-30 14:38:22'),
(4, 'Dallas Freight Terminal', 'USDFW', 'Dallas, TX', 'United States', '32.7767', '-96.797', 'warehouse', '2026-10-30 14:38:22', '2026-10-30 14:38:22'),
(5, 'Port of New York & New Jersey', 'USNYC', 'New York, NY', 'United States', '40.6722', '-74.1287', 'port', '2026-10-30 14:38:22', '2026-10-31 20:42:01'),
(6, 'Miami Coastal Port', 'USMIA', 'Miami, FL', 'United States', '25.7617', '-80.1918', 'port', '2026-10-30 14:38:22', '2026-10-30 14:38:22'),
(7, 'Detroit Inland Distribution', 'USDET', 'Detroit, MI', 'United States', '42.3314', '-83.0458', 'warehouse', '2026-10-30 14:38:22', '2026-10-30 14:38:22'),
(8, 'Port of Seattle / Tacoma', 'USSEA', 'Seattle, WA', 'United States', '47.6062', '-122.3321', 'port', '2026-10-30 14:38:22', '2026-11-02 19:34:28'),
(9, 'Austin Distribution Center', 'USAUS', 'Austin, TX', 'United States', '30.2672', '-97.7431', 'warehouse', '2026-10-30 14:38:23', '2026-10-30 14:38:23'),
(10, 'Denaly / Denver Logistics Point', 'USDEN', 'Denaly, CO', 'United States', '39.7392', '-104.9903', 'warehouse', '2026-10-30 14:38:23', '2026-10-30 14:38:23'),
(11, 'Tanjung Priok Port', 'IDTPP', 'Jakarta', 'Indonesia', '-6.1045', '106.88', 'port', '2026-10-30 14:38:23', '2026-10-30 14:38:23'),
(12, 'Port of Singapore Maritime Hub', 'SGSIN', 'Singapore', 'Singapore', '1.2644', '103.82', 'port', '2026-10-30 14:38:23', '2026-11-02 19:34:27'),
(13, 'Port of Rotterdam Main Hub', 'NLRTM', 'Rotterdam', 'Netherlands', '51.9496', '4.1428', 'port', '2026-10-30 14:38:23', '2026-10-31 20:42:01'),
(14, 'Port of Hamburg Terminal', 'DEHAM', 'Hamburg', 'Germany', '53.5459', '9.9681', 'port', '2026-10-30 14:38:23', '2026-10-31 20:42:01'),
(15, 'Port of Shanghai (Yangshan Deepwater)', 'CNSHA', 'Shanghai', 'China', '31.2304', '121.4737', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:27'),
(16, 'Port of Tokyo Gateway', 'JPTYO', 'Tokyo', 'Japan', '35.6197', '139.7788', 'port', '2026-10-31 20:42:01', '2026-10-31 20:42:01'),
(17, 'Hong Kong International Terminal', 'HKHKG', 'Hong Kong', 'Hong Kong', '22.3193', '114.1694', 'port', '2026-10-31 20:42:01', '2026-10-31 20:42:01'),
(18, 'Jawaharlal Nehru Port (Nhava Sheva)', 'INBOM', 'Mumbai', 'India', '18.9498', '72.9511', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:27'),
(19, 'Jebel Ali Port (DP World)', 'AEDXB', 'Dubai', 'United Arab Emirates', '25.0113', '55.0612', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:27'),
(20, 'Port of Cape Town', 'ZACPT', 'Cape Town', 'South Africa', '-33.9188', '18.4233', 'port', '2026-10-31 20:42:01', '2026-10-31 20:42:01'),
(21, 'Suez Canal / Port Said Gateway', 'EGALY', 'Port Said', 'Egypt', '31.2653', '32.3019', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:27'),
(22, 'Port of Felixstowe / London', 'GBLON', 'Felixstowe / London', 'United Kingdom', '51.9567', '1.306', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:27'),
(23, 'Port of Antwerp-Bruges', 'BEANR', 'Antwerp', 'Belgium', '51.2721', '4.3858', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:27'),
(24, 'Panama Canal Gateway (Balboa)', 'PAPTY', 'Panama City', 'Panama', '8.9536', '-79.5665', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:28'),
(25, 'Port of Santos Logistics Hub', 'BRSSZ', 'Santos, SP', 'Brazil', '-23.9675', '-46.3311', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:28'),
(26, 'Port of Buenos Aires', 'ARBUE', 'Buenos Aires', 'Argentina', '-34.5875', '-58.3712', 'port', '2026-10-31 20:42:01', '2026-10-31 20:42:01'),
(27, 'Port Botany Sydney Terminal', 'AUSYD', 'Sydney, NSW', 'Australia', '-33.9744', '151.2173', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:28'),
(28, 'Port of Melbourne Hub', 'AUMEL', 'Melbourne, VIC', 'Australia', '-37.8283', '144.9126', 'port', '2026-10-31 20:42:01', '2026-11-02 19:34:28'),
(29, 'Tanjung Perak Port', 'IDSUB', 'Surabaya', 'Indonesia', '-7.1982', '112.7328', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(30, 'Belawan International Port', 'IDBLW', 'Medan', 'Indonesia', '3.7844', '98.6875', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(31, 'Port of Makassar (Soekarno-Hatta)', 'IDMAK', 'Makassar', 'Indonesia', '-5.1189', '119.4128', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(32, 'Tanjung Emas Port', 'IDSRG', 'Semarang', 'Indonesia', '-6.9536', '110.4247', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(33, 'Port Klang Gateway', 'MYPKG', 'Klang', 'Malaysia', '2.9998', '101.3928', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(34, 'Port of Tanjung Pelepas', 'MYTPP', 'Johor', 'Malaysia', '1.3622', '103.5489', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(35, 'Port of Laem Chabang', 'THBKK', 'Chonburi / Bangkok', 'Thailand', '13.0827', '100.8833', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(36, 'Saigon Port (Cat Lai Terminal)', 'VNSGN', 'Ho Chi Minh City', 'Vietnam', '10.7672', '106.7936', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(37, 'Port of Manila International', 'PHMNL', 'Manila', 'Philippines', '14.5889', '120.9656', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(38, 'Ningbo-Zhoushan Port', 'CNNGB', 'Ningbo', 'China', '29.8683', '121.544', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(39, 'Port of Shenzhen (Yantian)', 'CNSZX', 'Shenzhen', 'China', '22.5033', '113.8824', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(40, 'Port of Qingdao', 'CNQDG', 'Qingdao', 'China', '36.0671', '120.3826', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(41, 'Port of Busan', 'KRPUS', 'Busan', 'South Korea', '35.1028', '129.0403', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(42, 'Port of Yokohama', 'JPYOK', 'Yokohama', 'Japan', '35.4437', '139.638', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(43, 'Port of Kaohsiung', 'TWKHH', 'Kaohsiung', 'Taiwan', '22.6158', '120.2811', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(44, 'Chennai International Port', 'INMAA', 'Chennai', 'India', '13.0827', '80.2707', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(45, 'Port of Colombo Transshipment Hub', 'LKCMB', 'Colombo', 'Sri Lanka', '6.9497', '79.8428', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(46, 'Jeddah Islamic Port', 'SAJED', 'Jeddah', 'Saudi Arabia', '21.4858', '39.1925', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(47, 'Port of Sohar', 'OMSOH', 'Sohar', 'Oman', '24.4988', '56.6347', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(48, 'Bremerhaven Container Terminal', 'DEBRV', 'Bremerhaven', 'Germany', '53.5469', '8.5833', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(49, 'Port of Southampton', 'GBSOU', 'Southampton', 'United Kingdom', '50.9097', '-1.4044', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(50, 'Port of Le Havre (HAROPA)', 'FRLEH', 'Le Havre', 'France', '49.4944', '0.1079', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27');
INSERT INTO `locations` (`id`, `name`, `code`, `city`, `country`, `latitude`, `longitude`, `type`, `created_at`, `updated_at`) VALUES
(51, 'Port of Valencia', 'ESVLC', 'Valencia', 'Spain', '39.4542', '-0.3276', 'port', '2026-11-02 19:34:27', '2026-11-02 19:34:27'),
(52, 'Port of Algeciras', 'ESALG', 'Algeciras', 'Spain', '36.1408', '-5.4562', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(53, 'Port of Barcelona', 'ESBCN', 'Barcelona', 'Spain', '41.354', '2.1645', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(54, 'Port of Genoa', 'ITGOA', 'Genoa', 'Italy', '44.4056', '8.9463', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(55, 'Port of Piraeus', 'GRPIR', 'Athens / Piraeus', 'Greece', '37.9475', '23.6372', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(56, 'Port of Long Beach', 'USLGB', 'Long Beach, CA', 'United States', '33.7701', '-118.1937', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(57, 'Port of Savannah (Garden City)', 'USSAV', 'Savannah, GA', 'United States', '32.0809', '-81.0912', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(58, 'Port of Houston (Bayport)', 'USHOU', 'Houston, TX', 'United States', '29.7604', '-95.3698', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(59, 'Port of Vancouver', 'CAVAN', 'Vancouver, BC', 'Canada', '49.2827', '-123.1207', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(60, 'Port of Valparaiso', 'CLVAP', 'Valparaiso', 'Chile', '-33.0472', '-71.6127', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(61, 'Port of Cartagena (Contecar)', 'COCTG', 'Cartagena', 'Colombia', '10.391', '-75.4794', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(62, 'Port of Durban (Pier 2)', 'ZADUR', 'Durban', 'South Africa', '-29.8587', '31.0218', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(63, 'Tanger Med Port Complex', 'MAPTM', 'Tangier', 'Morocco', '35.8864', '-5.5033', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(64, 'Port of Apapa / Lagos Terminal', 'NGAPP', 'Lagos', 'Nigeria', '6.4474', '3.359', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(65, 'Port of Mombasa', 'KEMBA', 'Mombasa', 'Kenya', '-4.0435', '39.6682', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(66, 'Port of Brisbane Gateway', 'AUBNE', 'Brisbane, QLD', 'Australia', '-27.382', '153.1706', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(67, 'Ports of Auckland', 'NZAKL', 'Auckland', 'New Zealand', '-36.8485', '174.7633', 'port', '2026-11-02 19:34:28', '2026-11-02 19:34:28'),
(68, 'Soekarno-Hatta International Cargo Airport', 'CGK', 'Jakarta / Tangerang', 'Indonesia', '-6.1275', '106.6537', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(69, 'Juanda International Air Cargo', 'SUB', 'Surabaya', 'Indonesia', '-7.3798', '112.7868', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(70, 'Singapore Changi Airfreight Centre', 'SIN', 'Singapore', 'Singapore', '1.3644', '103.9915', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(71, 'Kuala Lumpur International Air Cargo (KLIA)', 'KUL', 'Sepang / Kuala Lumpur', 'Malaysia', '2.7456', '101.7099', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(72, 'Tokyo Haneda Air Cargo Hub', 'HND', 'Tokyo', 'Japan', '35.5494', '139.7798', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(73, 'Narita International Air Cargo', 'NRT', 'Chiba / Tokyo', 'Japan', '35.7647', '140.3863', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(74, 'Incheon International Air Logistics Hub', 'ICN', 'Incheon / Seoul', 'South Korea', '37.4602', '126.4407', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(75, 'Shanghai Pudong Air Cargo Terminal', 'PVG', 'Shanghai', 'China', '31.1443', '121.8083', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(76, 'Hong Kong International Air Cargo (SuperTerminal 1)', 'HKG', 'Hong Kong', 'Hong Kong', '22.308', '113.9185', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(77, 'Shenzhen Bao\'an Electronics Air Hub', 'SZX', 'Shenzhen', 'China', '22.6393', '113.8107', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(78, 'Taiwan Taoyuan Semiconductor Air Cargo', 'TPE', 'Taipei', 'Taiwan', '25.0797', '121.2342', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(79, 'Indira Gandhi International Cargo', 'DEL', 'New Delhi', 'India', '28.5562', '77.1', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(80, 'Dubai World Central / DXB Air Cargo', 'DXB', 'Dubai', 'United Arab Emirates', '25.2532', '55.3657', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(81, 'Frankfurt CargoCity International', 'FRA', 'Frankfurt', 'Germany', '50.0379', '8.5622', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(82, 'Amsterdam Schiphol Cargo Hub', 'AMS', 'Amsterdam', 'Netherlands', '52.3105', '4.7683', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(83, 'London Heathrow World Cargo', 'LHR', 'London', 'United Kingdom', '51.47', '-0.4543', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(84, 'Los Angeles International Air Cargo', 'LAX', 'Los Angeles', 'United States', '33.9416', '-118.4085', 'airport', '2026-11-27 13:56:53', '2026-11-27 13:56:53'),
(85, 'Chicago O\'Hare Automotive Air Cargo', 'ORD', 'Chicago', 'United States', '41.9742', '-87.9073', 'airport', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(86, 'Sao Paulo Guarulhos Air Cargo', 'GRU', 'Sao Paulo', 'Brazil', '-23.4356', '-46.4731', 'airport', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(87, 'Sydney Kingsford Smith Air Freight', 'SYD', 'Sydney', 'Australia', '-33.9399', '151.1753', 'airport', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(88, 'Cikarang-Karawang KIIC Automotive Trucking Hub', 'IDCKR', 'Karawang / Cikarang', 'Indonesia', '-6.3421', '107.2891', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(89, 'Surabaya SIER Industrial Freight Terminal', 'IDSRB', 'Surabaya / Sidoarjo', 'Indonesia', '-7.3305', '112.7568', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(90, 'Semarang Kendal Industrial Logistics Park', 'IDSMG', 'Semarang', 'Indonesia', '-6.9732', '110.3204', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(91, 'Tuas Mega Trucking & Cross-Border Link', 'SGTUAS', 'Singapore', 'Singapore', '1.32', '103.635', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(92, 'Shah Alam Automotive Highway Depot', 'MYSHA', 'Shah Alam / Klang', 'Malaysia', '3.0738', '101.5183', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(93, 'Rayong Eastern Economic Corridor Auto Hub', 'THEEC', 'Rayong / Chonburi', 'Thailand', '12.9461', '101.1444', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(94, 'Toyota City Aichi Automotive & Robotics Hub', 'JPTYO-IND', 'Toyota / Nagoya', 'Japan', '35.0848', '137.1559', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(95, 'Shenzhen High-Tech Electronics Road Terminal', 'CNSZ-IND', 'Shenzhen', 'China', '22.5431', '114.0579', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(96, 'Ulsan EV & Heavy Automotive Highway Hub', 'KRULN', 'Ulsan', 'South Korea', '35.5384', '129.3114', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(97, 'Chennai Sriperumbudur Automotive Cluster', 'INCHN', 'Chennai', 'India', '12.9675', '79.9419', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(98, 'Stuttgart-Sindelfingen Precision Trucking Hub', 'DESTG', 'Stuttgart', 'Germany', '48.7093', '9.0044', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(99, 'Rotterdam Maasvlakte Intermodal Truck Gate', 'NLRTM-TRK', 'Rotterdam', 'Netherlands', '51.9585', '4.0294', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(100, 'Midlands Coventry Automotive Freight Hub', 'GBMID', 'Coventry / Birmingham', 'United Kingdom', '52.4068', '-1.5197', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54');
INSERT INTO `locations` (`id`, `name`, `code`, `city`, `country`, `latitude`, `longitude`, `type`, `created_at`, `updated_at`) VALUES
(101, 'Detroit Metro Automotive Highway Corridor', 'US_DET', 'Detroit, MI', 'United States', '42.3314', '-83.0458', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(102, 'Silicon Valley Fremont EV Gigafactory Hub', 'USSV-IND', 'Fremont / San Jose', 'United States', '37.5485', '-121.9886', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(103, 'Sao Bernardo ABC Automotive Trucking Hub', 'BRABC', 'Sao Paulo', 'Brazil', '-23.6914', '-46.5646', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(104, 'Jebel Ali Free Zone Heavy Trucking Terminal', 'AEJAF', 'Dubai', 'United Arab Emirates', '24.9857', '55.0933', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54'),
(105, 'Western Sydney Intermodal Logistics Terminal', 'AUWSY', 'Sydney', 'Australia', '-33.835', '150.855', 'industrial_hub', '2026-11-27 13:56:54', '2026-11-27 13:56:54');

-- Data for table `shipments` (128 rows)
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_location_id`, `destination_location_id`, `cargo_type`, `weight_kg`, `volume_cbm`, `expected_departure`, `expected_arrival`, `estimated_arrival`, `current_status`, `is_delayed`, `delay_minutes`, `delay_severity`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `transport_mode`, `cargo_category`, `vehicle_identifier`) VALUES
(513, 'SHP-2026-001284', 4, 1, 16, 1, 'Industrial Robotics & Precision Machinery', 14500, '52.4', '2026-10-29 08:00:00', '2026-11-04 17:00:00', '2026-11-06 10:00:00', 'IN_TRANSIT', 1, 2460, 'HIGH', 1, '2026-11-02 20:41:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(514, 'SHP-2026-00123', 9, 6, 68, 71, 'Consumer Electronics & Display Panels', 6200, 28, '2026-10-30 09:00:00', '2026-11-05 14:00:00', '2026-11-05 14:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 20:31:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(515, 'SHP-2026-00122', 6, 3, 88, 90, 'Semiconductor Wafers & Microchips', 4300, '19.5', '2026-10-29 12:00:00', '2026-11-06 18:00:00', '2026-11-06 18:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 20:16:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(516, 'SHP-2026-001281', 7, 2, 22, 27, 'Aerospace Structural Components', 9800, '41.2', '2026-10-28 07:00:00', '2026-11-07 16:00:00', '2026-11-07 16:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 20:01:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(517, 'SHP-2026-001280', 8, 2, 11, 19, 'Retail Merchandising & Textiles', 3100, '14.8', '2026-10-31 10:00:00', '2026-11-04 12:00:00', '2026-11-04 12:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 19:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(518, 'SHP-2026-001001', 5, 6, 69, 72, 'Medical Supplies', 10270, 65, '2026-10-31 11:00:00', '2026-11-05 12:00:00', '2026-11-06 22:00:00', 'IN_TRANSIT', 1, 2040, 'HIGH', 1, '2026-11-02 17:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(519, 'SHP-2026-001002', 6, 3, 89, 91, 'Automotive Components', 23252, 75, '2026-10-30 11:00:00', '2026-11-10 06:00:00', '2026-11-10 23:00:00', 'IN_TRANSIT', 1, 1020, 'HIGH', 1, '2026-11-02 16:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(520, 'SHP-2026-001003', 7, 2, 4, 7, 'Perishable Foodstuffs', 1777, 26, '2026-10-31 08:00:00', '2026-11-05 06:00:00', '2026-11-05 16:00:00', 'IN_TRANSIT', 1, 600, 'MEDIUM', 1, '2026-11-02 15:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(521, 'SHP-2026-001004', 8, 2, 5, 8, 'Precision Instruments', 7071, 19, '2026-10-30 10:00:00', '2026-11-10 17:00:00', '2026-11-11 14:00:00', 'IN_TRANSIT', 1, 1260, 'HIGH', 1, '2026-11-02 14:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(522, 'SHP-2026-001005', 4, 6, 70, 73, 'Apparel & Footwear', 3436, 60, '2026-11-01 07:00:00', '2026-11-08 13:00:00', '2026-11-09 20:00:00', 'IN_TRANSIT', 1, 1860, 'HIGH', 1, '2026-11-02 13:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(523, 'SHP-2026-001006', 5, 3, 90, 92, 'Industrial Heavy Machinery', 12836, 69, '2026-10-28 08:00:00', '2026-11-07 09:00:00', '2026-11-08 10:00:00', 'IN_TRANSIT', 1, 1500, 'HIGH', 1, '2026-11-02 12:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(524, 'SHP-2026-001007', 9, 2, 8, 11, 'Chemical Reagents', 9607, 58, '2026-10-28 12:00:00', '2026-11-09 17:00:00', '2026-11-10 04:00:00', 'IN_TRANSIT', 1, 660, 'MEDIUM', 1, '2026-11-02 11:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(525, 'SHP-2026-001008', 7, 3, 9, 12, 'Renewable Energy Equipment', 10989, 58, '2026-11-01 06:00:00', '2026-11-05 06:00:00', '2026-11-06 09:00:00', 'IN_TRANSIT', 1, 1620, 'HIGH', 1, '2026-11-02 10:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(526, 'SHP-2026-001009', 8, 6, 71, 74, 'Consumer Electronics', 9087, 48, '2026-10-30 17:00:00', '2026-11-09 18:00:00', '2026-11-10 22:00:00', 'IN_TRANSIT', 1, 1680, 'HIGH', 1, '2026-11-02 09:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(527, 'SHP-2026-001010', 4, 3, 91, 93, 'Medical Supplies', 3469, 25, '2026-10-29 13:00:00', '2026-11-08 10:00:00', '2026-11-09 05:00:00', 'IN_TRANSIT', 1, 1140, 'HIGH', 1, '2026-11-02 08:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(528, 'SHP-2026-001011', 5, 2, 12, 15, 'Automotive Components', 22614, 70, '2026-11-01 15:00:00', '2026-11-08 09:00:00', '2026-11-08 22:00:00', 'IN_TRANSIT', 1, 780, 'HIGH', 1, '2026-11-02 07:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(529, 'SHP-2026-001012', 6, 1, 13, 16, 'Perishable Foodstuffs', 8365, 38, '2026-10-31 10:00:00', '2026-11-07 08:00:00', '2026-11-07 08:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 06:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(530, 'SHP-2026-001013', 7, 6, 72, 75, 'Precision Instruments', 13410, 66, '2026-10-31 11:00:00', '2026-11-06 16:00:00', '2026-11-06 16:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 05:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(531, 'SHP-2026-001014', 8, 3, 92, 94, 'Apparel & Footwear', 23962, 32, '2026-10-30 09:00:00', '2026-11-07 18:00:00', '2026-11-07 18:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 04:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(532, 'SHP-2026-001015', 9, 2, 16, 19, 'Industrial Heavy Machinery', 9903, 12, '2026-10-28 17:00:00', '2026-11-06 09:00:00', '2026-11-06 09:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 03:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(533, 'SHP-2026-001016', 5, 2, 17, 20, 'Chemical Reagents', 10319, 42, '2026-11-01 18:00:00', '2026-11-10 13:00:00', '2026-11-10 13:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 02:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(534, 'SHP-2026-001017', 6, 6, 73, 76, 'Renewable Energy Equipment', 14709, 70, '2026-10-29 12:00:00', '2026-11-04 14:00:00', '2026-11-04 14:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 01:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(535, 'SHP-2026-001018', 7, 3, 93, 95, 'Consumer Electronics', 19895, 75, '2026-10-29 14:00:00', '2026-11-11 11:00:00', '2026-11-11 11:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-02 00:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(536, 'SHP-2026-001019', 8, 2, 20, 23, 'Medical Supplies', 2420, 45, '2026-10-31 08:00:00', '2026-11-06 10:00:00', '2026-11-06 10:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 23:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(537, 'SHP-2026-001020', 4, 3, 21, 24, 'Automotive Components', 18395, 39, '2026-10-29 07:00:00', '2026-11-04 18:00:00', '2026-11-04 18:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 22:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(538, 'SHP-2026-001021', 5, 6, 74, 77, 'Perishable Foodstuffs', 20015, 82, '2026-10-28 15:00:00', '2026-11-08 16:00:00', '2026-11-08 16:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 21:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(539, 'SHP-2026-001022', 6, 3, 94, 96, 'Precision Instruments', 7936, 73, '2026-11-01 13:00:00', '2026-11-05 08:00:00', '2026-11-05 08:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 20:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(540, 'SHP-2026-001023', 7, 2, 24, 27, 'Apparel & Footwear', 2048, 47, '2026-10-30 16:00:00', '2026-11-08 06:00:00', '2026-11-08 06:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 19:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(541, 'SHP-2026-001024', 8, 1, 25, 28, 'Industrial Heavy Machinery', 17290, 72, '2026-11-01 13:00:00', '2026-11-07 07:00:00', '2026-11-07 07:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 18:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(542, 'SHP-2026-001025', 4, 6, 75, 78, 'Chemical Reagents', 13244, 52, '2026-10-30 09:00:00', '2026-11-08 14:00:00', '2026-11-08 14:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 17:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(543, 'SHP-2026-001026', 5, 3, 95, 97, 'Renewable Energy Equipment', 8406, 51, '2026-10-30 09:00:00', '2026-11-08 18:00:00', '2026-11-08 18:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 16:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(544, 'SHP-2026-001027', 9, 2, 28, 31, 'Consumer Electronics', 14627, 30, '2026-10-28 08:00:00', '2026-11-10 12:00:00', '2026-11-10 12:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 15:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(545, 'SHP-2026-001028', 7, 2, 29, 32, 'Medical Supplies', 2294, 21, '2026-11-01 12:00:00', '2026-11-05 11:00:00', '2026-11-05 11:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 14:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(546, 'SHP-2026-001029', 9, 6, 76, 79, 'Automotive Components', 2199, 55, '2026-10-28 09:00:00', '2026-11-04 10:00:00', '2026-11-04 10:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 13:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(547, 'SHP-2026-001030', 4, 3, 96, 98, 'Perishable Foodstuffs', 21325, 46, '2026-10-29 13:00:00', '2026-11-11 14:00:00', '2026-11-11 14:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 12:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(548, 'SHP-2026-001031', 5, 2, 32, 35, 'Precision Instruments', 10480, 28, '2026-10-28 06:00:00', '2026-11-06 13:00:00', '2026-11-06 13:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 11:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(549, 'SHP-2026-001032', 6, 3, 33, 36, 'Apparel & Footwear', 11016, 56, '2026-10-28 15:00:00', '2026-11-07 09:00:00', '2026-11-07 09:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 10:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(550, 'SHP-2026-001033', 7, 6, 77, 80, 'Industrial Heavy Machinery', 14848, 41, '2026-10-31 18:00:00', '2026-11-04 12:00:00', '2026-11-04 12:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 09:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(551, 'SHP-2026-001034', 8, 3, 97, 99, 'Chemical Reagents', 3146, 28, '2026-10-30 14:00:00', '2026-11-09 15:00:00', '2026-11-09 15:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 08:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(552, 'SHP-2026-001035', 4, 2, 36, 39, 'Renewable Energy Equipment', 20481, 14, '2026-11-01 16:00:00', '2026-11-05 06:00:00', '2026-11-05 06:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 07:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(553, 'SHP-2026-001036', 5, 1, 37, 40, 'Consumer Electronics', 22847, 29, '2026-10-30 14:00:00', '2026-11-09 06:00:00', '2026-11-09 06:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 06:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(554, 'SHP-2026-001037', 6, 6, 78, 81, 'Medical Supplies', 10401, 74, '2026-10-30 13:00:00', '2026-11-04 08:00:00', '2026-11-04 08:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 05:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(555, 'SHP-2026-001038', 7, 3, 98, 100, 'Automotive Components', 23912, 29, '2026-10-29 17:00:00', '2026-11-09 11:00:00', '2026-11-09 11:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 04:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(556, 'SHP-2026-001039', 8, 2, 40, 43, 'Perishable Foodstuffs', 6533, 49, '2026-10-29 18:00:00', '2026-11-10 13:00:00', '2026-11-10 13:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 03:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(557, 'SHP-2026-001040', 4, 2, 41, 44, 'Precision Instruments', 9853, 21, '2026-10-31 09:00:00', '2026-11-07 13:00:00', '2026-11-07 13:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 02:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(558, 'SHP-2026-001041', 5, 6, 79, 82, 'Apparel & Footwear', 23512, 47, '2026-10-28 17:00:00', '2026-11-06 08:00:00', '2026-11-06 08:00:00', 'IN_TRANSIT', 0, 0, NULL, 1, '2026-11-01 01:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(559, 'SHP-2026-001042', 6, 3, 99, 101, 'Industrial Heavy Machinery', 13561, 31, '2026-10-13 10:00:00', '2026-10-27 06:00:00', '2026-10-27 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-11-01 00:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(560, 'SHP-2026-001043', 7, 2, 44, 47, 'Chemical Reagents', 12848, 56, '2026-10-09 15:00:00', '2026-10-31 13:00:00', '2026-10-31 13:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 23:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(561, 'SHP-2026-001044', 8, 3, 45, 48, 'Renewable Energy Equipment', 21792, 50, '2026-10-19 11:00:00', '2026-10-28 13:00:00', '2026-10-28 13:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 22:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(562, 'SHP-2026-001045', 4, 6, 80, 83, 'Consumer Electronics', 16088, 31, '2026-10-04 17:00:00', '2026-10-31 15:00:00', '2026-10-31 15:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 21:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_location_id`, `destination_location_id`, `cargo_type`, `weight_kg`, `volume_cbm`, `expected_departure`, `expected_arrival`, `estimated_arrival`, `current_status`, `is_delayed`, `delay_minutes`, `delay_severity`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `transport_mode`, `cargo_category`, `vehicle_identifier`) VALUES
(563, 'SHP-2026-001046', 5, 3, 100, 102, 'Medical Supplies', 6385, 56, '2026-10-15 15:00:00', '2026-10-31 14:00:00', '2026-10-31 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 20:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(564, 'SHP-2026-001047', 6, 2, 48, 51, 'Automotive Components', 17207, 50, '2026-10-12 07:00:00', '2026-10-29 10:00:00', '2026-10-29 10:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 19:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(565, 'SHP-2026-001048', 7, 1, 49, 52, 'Perishable Foodstuffs', 4558, 19, '2026-10-18 08:00:00', '2026-10-30 14:00:00', '2026-10-30 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 18:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(566, 'SHP-2026-001049', 8, 6, 81, 84, 'Precision Instruments', 18968, 79, '2026-10-19 09:00:00', '2026-10-28 12:00:00', '2026-10-28 12:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 17:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(567, 'SHP-2026-001050', 9, 3, 101, 103, 'Apparel & Footwear', 15182, 43, '2026-10-03 06:00:00', '2026-10-28 17:00:00', '2026-10-28 17:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 16:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(568, 'SHP-2026-001051', 5, 2, 52, 55, 'Industrial Heavy Machinery', 10990, 78, '2026-10-09 17:00:00', '2026-11-01 08:00:00', '2026-11-01 08:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 15:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(569, 'SHP-2026-001052', 6, 2, 53, 56, 'Chemical Reagents', 7775, 72, '2026-10-07 08:00:00', '2026-10-25 16:00:00', '2026-10-25 16:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 14:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(570, 'SHP-2026-001053', 7, 6, 82, 85, 'Renewable Energy Equipment', 12773, 76, '2026-10-19 07:00:00', '2026-10-29 09:00:00', '2026-10-29 09:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 13:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(571, 'SHP-2026-001054', 8, 3, 102, 104, 'Consumer Electronics', 5615, 52, '2026-10-15 09:00:00', '2026-10-30 14:00:00', '2026-10-30 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 12:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(572, 'SHP-2026-001055', 4, 2, 56, 59, 'Medical Supplies', 4823, 62, '2026-10-03 14:00:00', '2026-10-29 10:00:00', '2026-10-29 10:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 11:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(573, 'SHP-2026-001056', 5, 3, 57, 60, 'Automotive Components', 20653, 84, '2026-10-08 06:00:00', '2026-10-26 17:00:00', '2026-10-26 17:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 10:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(574, 'SHP-2026-001057', 6, 6, 83, 86, 'Perishable Foodstuffs', 15777, 25, '2026-10-21 13:00:00', '2026-10-26 06:00:00', '2026-10-26 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 09:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(575, 'SHP-2026-001058', 9, 3, 103, 105, 'Precision Instruments', 17783, 56, '2026-10-05 12:00:00', '2026-10-29 09:00:00', '2026-10-29 09:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 08:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(576, 'SHP-2026-001059', 8, 2, 60, 63, 'Apparel & Footwear', 7681, 74, '2026-10-05 18:00:00', '2026-10-30 08:00:00', '2026-10-30 08:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 07:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(577, 'SHP-2026-001060', 4, 1, 61, 64, 'Industrial Heavy Machinery', 18425, 68, '2026-10-09 13:00:00', '2026-10-27 17:00:00', '2026-10-27 17:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 06:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(578, 'SHP-2026-001061', 9, 6, 84, 87, 'Chemical Reagents', 8259, 34, '2026-10-19 12:00:00', '2026-10-28 07:00:00', '2026-10-28 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 05:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(579, 'SHP-2026-001062', 6, 3, 104, 88, 'Renewable Energy Equipment', 6681, 59, '2026-10-15 17:00:00', '2026-10-28 18:00:00', '2026-10-28 18:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 04:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(580, 'SHP-2026-001063', 7, 2, 64, 67, 'Consumer Electronics', 1541, 52, '2026-10-17 12:00:00', '2026-10-27 06:00:00', '2026-10-27 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 03:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(581, 'SHP-2026-001064', 8, 2, 65, 1, 'Medical Supplies', 15609, 48, '2026-10-03 06:00:00', '2026-10-31 14:00:00', '2026-10-31 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 02:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(582, 'SHP-2026-001065', 4, 6, 85, 68, 'Automotive Components', 8016, 26, '2026-10-14 06:00:00', '2026-10-27 08:00:00', '2026-10-27 08:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 01:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(583, 'SHP-2026-001066', 9, 3, 105, 89, 'Perishable Foodstuffs', 14567, 83, '2026-10-12 06:00:00', '2026-11-01 07:00:00', '2026-11-01 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-31 00:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(584, 'SHP-2026-001067', 9, 2, 1, 4, 'Precision Instruments', 16280, 48, '2026-10-10 11:00:00', '2026-10-28 17:00:00', '2026-10-28 17:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 23:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(585, 'SHP-2026-001068', 9, 3, 2, 5, 'Apparel & Footwear', 23678, 66, '2026-10-19 14:00:00', '2026-11-01 11:00:00', '2026-11-01 11:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 22:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(586, 'SHP-2026-001069', 8, 6, 86, 69, 'Industrial Heavy Machinery', 5582, 30, '2026-10-15 17:00:00', '2026-10-26 14:00:00', '2026-10-26 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 21:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(587, 'SHP-2026-001070', 4, 3, 88, 90, 'Chemical Reagents', 21419, 10, '2026-10-19 06:00:00', '2026-10-30 14:00:00', '2026-10-30 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 20:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(588, 'SHP-2026-001071', 5, 2, 5, 8, 'Renewable Energy Equipment', 19626, 38, '2026-10-10 06:00:00', '2026-10-25 12:00:00', '2026-10-25 12:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 19:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(589, 'SHP-2026-001072', 6, 1, 6, 9, 'Consumer Electronics', 7735, 30, '2026-10-13 16:00:00', '2026-11-01 14:00:00', '2026-11-01 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 18:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(590, 'SHP-2026-001073', 7, 6, 87, 70, 'Medical Supplies', 23225, 33, '2026-10-14 18:00:00', '2026-10-27 15:00:00', '2026-10-27 15:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 17:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(591, 'SHP-2026-001074', 8, 3, 89, 91, 'Automotive Components', 1827, 30, '2026-10-13 15:00:00', '2026-11-01 06:00:00', '2026-11-01 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 16:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(592, 'SHP-2026-001075', 4, 2, 9, 12, 'Perishable Foodstuffs', 6419, 73, '2026-10-21 08:00:00', '2026-10-29 16:00:00', '2026-10-29 16:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 15:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(593, 'SHP-2026-001076', 5, 2, 10, 13, 'Precision Instruments', 17385, 41, '2026-10-20 09:00:00', '2026-10-26 07:00:00', '2026-10-26 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 14:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(594, 'SHP-2026-001077', 6, 6, 68, 71, 'Apparel & Footwear', 10278, 77, '2026-10-18 16:00:00', '2026-11-01 07:00:00', '2026-11-01 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 13:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(595, 'SHP-2026-001078', 7, 3, 90, 92, 'Industrial Heavy Machinery', 21907, 72, '2026-10-21 15:00:00', '2026-10-26 18:00:00', '2026-10-26 18:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 12:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(596, 'SHP-2026-001079', 8, 2, 13, 16, 'Chemical Reagents', 12317, 22, '2026-10-13 11:00:00', '2026-10-27 10:00:00', '2026-10-27 10:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 11:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(597, 'SHP-2026-001080', 4, 3, 14, 17, 'Renewable Energy Equipment', 22743, 67, '2026-10-20 09:00:00', '2026-10-25 07:00:00', '2026-10-25 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 10:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(598, 'SHP-2026-001081', 9, 6, 69, 72, 'Consumer Electronics', 5958, 23, '2026-10-07 16:00:00', '2026-10-30 06:00:00', '2026-10-30 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 09:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(599, 'SHP-2026-001082', 6, 3, 91, 93, 'Medical Supplies', 4381, 30, '2026-10-21 15:00:00', '2026-10-31 08:00:00', '2026-10-31 08:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 08:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(600, 'SHP-2026-001083', 7, 2, 17, 20, 'Automotive Components', 14046, 30, '2026-10-20 15:00:00', '2026-10-29 10:00:00', '2026-10-29 10:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 07:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(601, 'SHP-2026-001084', 8, 1, 18, 21, 'Perishable Foodstuffs', 22450, 19, '2026-10-16 18:00:00', '2026-10-29 08:00:00', '2026-10-29 08:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 06:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(602, 'SHP-2026-001085', 4, 6, 70, 73, 'Precision Instruments', 12390, 52, '2026-10-09 13:00:00', '2026-10-26 11:00:00', '2026-10-26 11:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 05:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(603, 'SHP-2026-001086', 5, 3, 92, 94, 'Apparel & Footwear', 18348, 25, '2026-10-05 10:00:00', '2026-10-25 06:00:00', '2026-10-25 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 04:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(604, 'SHP-2026-001087', 6, 2, 21, 24, 'Industrial Heavy Machinery', 22098, 17, '2026-10-04 10:00:00', '2026-10-26 16:00:00', '2026-10-26 16:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 03:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(605, 'SHP-2026-001088', 7, 2, 22, 25, 'Chemical Reagents', 4432, 21, '2026-10-21 06:00:00', '2026-10-28 13:00:00', '2026-10-28 13:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 02:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(606, 'SHP-2026-001089', 9, 6, 71, 74, 'Renewable Energy Equipment', 11869, 85, '2026-10-09 12:00:00', '2026-10-25 07:00:00', '2026-10-25 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 01:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(607, 'SHP-2026-001090', 9, 3, 93, 95, 'Consumer Electronics', 8808, 53, '2026-10-18 15:00:00', '2026-10-28 15:00:00', '2026-10-28 15:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-30 00:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(608, 'SHP-2026-001091', 5, 2, 25, 28, 'Medical Supplies', 10359, 32, '2026-10-21 18:00:00', '2026-10-28 08:00:00', '2026-10-28 08:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 23:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(609, 'SHP-2026-001092', 6, 3, 26, 29, 'Automotive Components', 15855, 21, '2026-10-14 10:00:00', '2026-10-26 17:00:00', '2026-10-26 17:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 22:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(610, 'SHP-2026-001093', 7, 6, 72, 75, 'Perishable Foodstuffs', 4223, 41, '2026-10-07 11:00:00', '2026-10-28 17:00:00', '2026-10-28 17:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 21:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(611, 'SHP-2026-001094', 8, 3, 94, 96, 'Precision Instruments', 4066, 20, '2026-10-08 09:00:00', '2026-10-26 14:00:00', '2026-10-26 14:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 20:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(612, 'SHP-2026-001095', 4, 2, 29, 32, 'Apparel & Footwear', 2202, 81, '2026-10-14 08:00:00', '2026-10-30 10:00:00', '2026-10-30 10:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 19:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_location_id`, `destination_location_id`, `cargo_type`, `weight_kg`, `volume_cbm`, `expected_departure`, `expected_arrival`, `estimated_arrival`, `current_status`, `is_delayed`, `delay_minutes`, `delay_severity`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `transport_mode`, `cargo_category`, `vehicle_identifier`) VALUES
(613, 'SHP-2026-001096', 5, 1, 30, 33, 'Industrial Heavy Machinery', 21839, 23, '2026-10-09 08:00:00', '2026-10-29 18:00:00', '2026-10-29 18:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 18:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(614, 'SHP-2026-001097', 6, 6, 73, 76, 'Chemical Reagents', 6597, 46, '2026-10-13 10:00:00', '2026-10-30 18:00:00', '2026-10-30 18:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 17:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(615, 'SHP-2026-001098', 7, 3, 95, 97, 'Renewable Energy Equipment', 15156, 78, '2026-10-07 08:00:00', '2026-10-28 07:00:00', '2026-10-28 07:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 16:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(616, 'SHP-2026-001099', 8, 2, 33, 36, 'Consumer Electronics', 13813, 11, '2026-10-15 10:00:00', '2026-10-25 18:00:00', '2026-10-25 18:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 15:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(617, 'SHP-2026-001100', 4, 2, 34, 37, 'Medical Supplies', 16991, 66, '2026-10-04 14:00:00', '2026-10-30 16:00:00', '2026-10-30 16:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 14:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(618, 'SHP-2026-001101', 5, 6, 74, 77, 'Automotive Components', 3165, 45, '2026-10-05 10:00:00', '2026-10-28 06:00:00', '2026-10-28 06:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 13:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(619, 'SHP-2026-001102', 6, 3, 96, 98, 'Perishable Foodstuffs', 2250, 60, '2026-10-09 15:00:00', '2026-10-26 09:00:00', '2026-10-26 09:00:00', 'DELIVERED', 0, 0, NULL, 1, '2026-10-29 12:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(620, 'SHP-2026-001103', 7, 2, 37, 40, 'Precision Instruments', 13058, 44, '2026-11-06 14:00:00', '2026-11-17 18:00:00', '2026-11-17 18:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 11:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(621, 'SHP-2026-001104', 8, 3, 38, 41, 'Apparel & Footwear', 23260, 76, '2026-11-03 15:00:00', '2026-11-10 12:00:00', '2026-11-10 12:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 10:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(622, 'SHP-2026-001105', 4, 6, 75, 78, 'Industrial Heavy Machinery', 7707, 69, '2026-11-08 09:00:00', '2026-11-13 13:00:00', '2026-11-13 13:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 09:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(623, 'SHP-2026-001106', 5, 3, 97, 99, 'Chemical Reagents', 23803, 40, '2026-11-07 17:00:00', '2026-11-17 08:00:00', '2026-11-17 08:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 08:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(624, 'SHP-2026-001107', 6, 2, 41, 44, 'Renewable Energy Equipment', 9950, 63, '2026-11-08 18:00:00', '2026-11-14 18:00:00', '2026-11-14 18:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 07:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(625, 'SHP-2026-001108', 7, 1, 42, 45, 'Consumer Electronics', 15167, 39, '2026-11-05 14:00:00', '2026-11-15 13:00:00', '2026-11-15 13:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 06:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(626, 'SHP-2026-001109', 8, 6, 76, 79, 'Medical Supplies', 9450, 20, '2026-11-04 10:00:00', '2026-11-08 08:00:00', '2026-11-08 08:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 05:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(627, 'SHP-2026-001110', 4, 3, 98, 100, 'Automotive Components', 22724, 37, '2026-11-04 09:00:00', '2026-11-09 12:00:00', '2026-11-09 12:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 04:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(628, 'SHP-2026-001111', 5, 2, 45, 48, 'Perishable Foodstuffs', 11886, 47, '2026-11-05 12:00:00', '2026-11-09 18:00:00', '2026-11-09 18:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 03:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(629, 'SHP-2026-001112', 6, 2, 46, 49, 'Precision Instruments', 17672, 33, '2026-11-08 10:00:00', '2026-11-16 09:00:00', '2026-11-16 09:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 02:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'CMA CGM Jacques Saade'),
(630, 'SHP-2026-001113', 7, 6, 77, 80, 'Apparel & Footwear', 8832, 21, '2026-11-05 07:00:00', '2026-11-16 12:00:00', '2026-11-16 12:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 01:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 777-F #PK-CRG'),
(631, 'SHP-2026-001114', 8, 3, 99, 101, 'Industrial Heavy Machinery', 12472, 43, '2026-11-07 11:00:00', '2026-11-19 08:00:00', '2026-11-19 08:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-29 00:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Volvo FH16 Multi-Axle Carrier'),
(632, 'SHP-2026-001115', 9, 2, 49, 52, 'Chemical Reagents', 16258, 57, '2026-11-04 07:00:00', '2026-11-16 16:00:00', '2026-11-16 16:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-28 23:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(633, 'SHP-2026-001116', 5, 3, 50, 53, 'Renewable Energy Equipment', 18196, 45, '2026-11-07 13:00:00', '2026-11-15 09:00:00', '2026-11-15 09:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-28 22:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Ever Forward (Containership)'),
(634, 'SHP-2026-001117', 6, 6, 78, 81, 'Consumer Electronics', 19807, 66, '2026-11-07 09:00:00', '2026-11-15 15:00:00', '2026-11-15 15:00:00', 'BOOKED', 0, 0, NULL, 1, '2026-10-28 21:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Airbus A330-200F #JA-804F'),
(635, 'SHP-2026-001118', 7, 3, 100, 102, 'Medical Supplies', 16308, 81, '2026-11-06 13:00:00', '2026-11-18 12:00:00', '2026-11-18 12:00:00', 'CREATED', 0, 0, NULL, 1, '2026-10-28 20:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Isuzu Giga Box High-Cube'),
(636, 'SHP-2026-001119', 8, 2, 53, 56, 'Automotive Components', 8733, 80, '2026-11-07 15:00:00', '2026-11-16 08:00:00', '2026-11-16 08:00:00', 'CREATED', 0, 0, NULL, 1, '2026-10-28 19:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42'),
(637, 'SHP-2026-001120', 4, 1, 54, 57, 'Perishable Foodstuffs', 16367, 35, '2026-11-03 18:00:00', '2026-11-11 17:00:00', '2026-11-11 17:00:00', 'CREATED', 0, 0, NULL, 1, '2026-10-28 18:46:59', '2026-11-25 14:56:38', NULL, 'SEA', 'AUTOMOTIVE', 'MV Toyofuji Maru (Ro-Ro Carrier)'),
(638, 'SHP-2026-001121', 5, 6, 79, 82, 'Precision Instruments', 17696, 49, '2026-11-05 10:00:00', '2026-11-16 11:00:00', '2026-11-16 11:00:00', 'CREATED', 0, 0, NULL, 1, '2026-10-28 17:46:59', '2026-11-27 13:56:54', NULL, 'AIR', 'ELECTRONICS', 'Boeing 747-8F #N856GT'),
(639, 'SHP-2026-001122', 6, 3, 101, 103, 'Apparel & Footwear', 17142, 27, '2026-11-06 12:00:00', '2026-11-12 12:00:00', '2026-11-12 12:00:00', 'CREATED', 0, 0, NULL, 1, '2026-10-28 16:46:59', '2026-11-27 13:56:54', NULL, 'ROAD', 'EV_BATTERY', 'Scania R500 Heavy Hauler (B 9102 CKR)'),
(640, 'SHP-2026-001123', 7, 2, 57, 60, 'Industrial Heavy Machinery', 18147, 68, '2026-11-08 11:00:00', '2026-11-19 17:00:00', '2026-11-19 17:00:00', 'CREATED', 0, 0, NULL, 1, '2026-10-28 15:46:59', '2026-11-25 16:12:08', NULL, 'MULTI_MODAL', 'PRECISION_TECH', 'Express Air-Truck Interlink #AT-42');

-- Data for table `shipment_exceptions` (9 rows)
INSERT INTO `shipment_exceptions` (`id`, `shipment_id`, `type`, `severity`, `status`, `description`, `detected_at`, `resolved_at`, `reported_by`, `created_at`, `updated_at`) VALUES
(37, 513, 'CUSTOMS_HOLD', 'HIGH', 'OPEN', 'Documentation review hold at regional customs hub (Delay > 12h threshold).', '2026-11-02 02:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(38, 518, 'WEATHER_DELAY', 'HIGH', 'OPEN', 'Active operational notification flagged by tracking hub.', '2026-11-01 21:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(39, 519, 'CUSTOMS_HOLD', 'HIGH', 'OPEN', 'Active operational notification flagged by tracking hub.', '2026-11-02 06:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(40, 520, 'DOCUMENTATION_ISSUE', 'MEDIUM', 'OPEN', 'Active operational notification flagged by tracking hub.', '2026-11-01 15:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(41, 521, 'PORT_CONGESTION', 'HIGH', 'OPEN', 'Active operational notification flagged by tracking hub.', '2026-11-02 06:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(42, 522, 'WEATHER_DELAY', 'HIGH', 'OPEN', 'Active operational notification flagged by tracking hub.', '2026-11-02 02:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(43, 523, 'CUSTOMS_HOLD', 'HIGH', 'RESOLVED', 'Active operational notification flagged by tracking hub.', '2026-11-02 14:46:59', '2026-11-09 11:01:31', 1, '2026-11-02 20:46:59', '2026-11-09 11:01:31'),
(44, 524, 'DOCUMENTATION_ISSUE', 'MEDIUM', 'OPEN', 'Active operational notification flagged by tracking hub.', '2026-11-01 16:46:59', NULL, 1, '2026-11-02 20:46:59', '2026-11-02 20:46:59'),
(45, 525, 'PORT_CONGESTION', 'HIGH', 'RESOLVED', 'Active operational notification flagged by tracking hub.', '2026-11-02 10:46:59', '2026-11-09 11:22:10', 1, '2026-11-02 20:46:59', '2026-11-09 11:22:10');

-- Data for table `notifications` (14 rows)
INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `is_read`, `related_type`, `related_id`, `created_at`, `updated_at`) VALUES
(7, 1, 'EXCEPTION_OPENED', 'Customs Hold Alert', 'Shipment SHP-2026-001284 detained by customs at Port of Los Angeles. Expected delay exceeds 12h threshold.', 1, 'App\\Models\\Shipment', 513, '2026-11-02 20:32:59', '2026-11-10 08:13:40'),
(8, 1, 'DELAY_WARNING', 'High Delay Severity Warning', 'Shipment SHP-2026-001284 estimated arrival pushed back by 15 hours due to customs inspection backlog.', 1, 'App\\Models\\Shipment', 513, '2026-11-02 18:46:59', '2026-11-10 08:13:40'),
(9, 1, 'DELIVERY_COMPLETED', 'Successful Delivery', 'Shipment SHP-2026-001285 has safely arrived and discharged cargo at Port of Rotterdam (NLRTM).', 1, 'App\\Models\\Shipment', 514, '2026-11-02 15:46:59', '2026-11-10 08:13:40'),
(10, 1, 'WEATHER_WARNING', 'Maritime Weather Advisory', 'Rough sea swell advisory issued near English Channel lanes. Monitor vessels with pending arrivals.', 1, NULL, NULL, '2026-11-02 08:46:59', '2026-11-02 08:46:59'),
(11, 5, 'EXCEPTION_RESOLVED', 'Shipment exception resolved', 'The CUSTOMS_HOLD exception for shipment SHP-2026-001006 has been resolved.', 0, 'App\\Models\\Shipment', 523, '2026-11-09 11:01:31', '2026-11-09 11:01:31'),
(12, 7, 'EXCEPTION_RESOLVED', 'Shipment exception resolved', 'The PORT_CONGESTION exception for shipment SHP-2026-001008 has been resolved.', 0, 'App\\Models\\Shipment', 525, '2026-11-09 11:22:10', '2026-11-09 11:22:10'),
(13, 2, 'EXCEPTION_OPENED', 'Kendala Bea Cukai (Customs Hold)', 'Pengiriman SHP-2026-001284 tertahan pemeriksaan bea cukai. Perkiraan keterlambatan melebihi batas 12 jam.', 0, 'App\\Models\\Shipment', 513, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(14, 2, 'DELAY_WARNING', 'Peringatan Keterlambatan Tinggi', 'Estimasi tiba pengiriman SHP-2026-001284 mundur 15 jam akibat antrean pemeriksaan pelabuhan.', 0, 'App\\Models\\Shipment', 513, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(15, 2, 'DELIVERY_COMPLETED', 'Pengiriman Selesai', 'Kargo SHP-2026-00123 telah tiba dengan aman dan selesai bongkar muat di tujuan.', 0, 'App\\Models\\Shipment', 514, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(16, 2, 'WEATHER_WARNING', 'Info Cuaca Jalur Pengiriman', 'Gelombang laut meningkat di jalur Selat Inggris dan angin kencang di koridor udara Asia-Pasifik. Pantau pengiriman aktif (SHP-2026-00123).', 1, 'App\\Models\\Shipment', 514, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(17, 3, 'EXCEPTION_OPENED', 'Kendala Bea Cukai (Customs Hold)', 'Pengiriman SHP-2026-001284 tertahan pemeriksaan bea cukai. Perkiraan keterlambatan melebihi batas 12 jam.', 0, 'App\\Models\\Shipment', 513, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(18, 3, 'DELAY_WARNING', 'Peringatan Keterlambatan Tinggi', 'Estimasi tiba pengiriman SHP-2026-001284 mundur 15 jam akibat antrean pemeriksaan pelabuhan.', 0, 'App\\Models\\Shipment', 513, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(19, 3, 'DELIVERY_COMPLETED', 'Pengiriman Selesai', 'Kargo SHP-2026-00123 telah tiba dengan aman dan selesai bongkar muat di tujuan.', 0, 'App\\Models\\Shipment', 514, '2026-11-27 14:02:42', '2026-11-27 14:02:42'),
(20, 3, 'WEATHER_WARNING', 'Info Cuaca Jalur Pengiriman', 'Gelombang laut meningkat di jalur Selat Inggris dan angin kencang di koridor udara Asia-Pasifik. Pantau pengiriman aktif (SHP-2026-00123).', 1, 'App\\Models\\Shipment', 514, '2026-11-27 14:02:42', '2026-11-27 14:02:42');

-- Data for table `audit_logs` (9 rows)
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `old_values`, `new_values`, `ip_address`, `created_at`, `updated_at`) VALUES
(7, 1, 'STATUS_CHANGE', 'Shipment', 513, 'Status changed from PICKED_UP to IN_TRANSIT by Port Dispatcher.', '{\"current_status\":\"PICKED_UP\"}', '{\"current_status\":\"IN_TRANSIT\"}', '192.168.1.104', '2026-11-02 12:46:59', '2026-11-02 12:46:59'),
(8, 1, 'CREATE', 'ShipmentException', 1, 'Reported CUSTOMS_HOLD exception with HIGH severity for shipment SHP-2026-001284.', NULL, '{\"type\":\"CUSTOMS_HOLD\",\"severity\":\"HIGH\",\"status\":\"OPEN\"}', '192.168.1.104', '2026-11-02 16:46:59', '2026-11-02 16:46:59'),
(9, 1, 'CREATE', 'TrackingEvent', 1, 'Recorded ocean lane waypoint tracking event near coordinates (24.5000, -170.2000).', NULL, '{\"status\":\"IN_TRANSIT\",\"latitude\":24.5,\"longitude\":-170.2}', '10.0.4.15', '2026-11-02 17:46:59', '2026-11-02 17:46:59'),
(10, 1, 'STATUS_CHANGE', 'Shipment', 514, 'Shipment marked as DELIVERED after terminal container discharge at Rotterdam.', '{\"current_status\":\"IN_TRANSIT\"}', '{\"current_status\":\"DELIVERED\"}', '192.168.1.104', '2026-11-02 15:46:59', '2026-11-02 15:46:59'),
(11, 1, 'CREATE', 'Shipment', 513, 'Created shipment SHP-2026-001284 (Tokyo to Los Angeles) for Global Industries Ltd.', NULL, '{\"shipment_number\":\"SHP-2026-001284\",\"cargo_type\":\"Industrial Robotics\"}', '192.168.1.104', '2026-10-31 20:46:59', '2026-10-31 20:46:59'),
(12, 1, 'UPDATE', 'Shipment', 513, 'Updated delay flag and recalculation: delay_minutes=900, severity=HIGH (threshold=12h).', '{\"is_delayed\":false,\"delay_minutes\":0}', '{\"is_delayed\":true,\"delay_minutes\":900,\"delay_severity\":\"HIGH\"}', '127.0.0.1', '2026-11-02 18:46:59', '2026-11-02 18:46:59'),
(13, 1, 'UPDATE', 'ShipmentException', 43, 'Exception status changed from OPEN to RESOLVED.', '{\"status\":\"OPEN\"}', '{\"status\":\"RESOLVED\"}', '127.0.0.1', '2026-11-09 11:01:31', '2026-11-09 11:01:31'),
(14, 1, 'UPDATE', 'ShipmentException', 45, 'Exception status changed from OPEN to INVESTIGATING.', '{\"status\":\"OPEN\"}', '{\"status\":\"INVESTIGATING\"}', '127.0.0.1', '2026-11-09 11:21:55', '2026-11-09 11:21:55'),
(15, 1, 'UPDATE', 'ShipmentException', 45, 'Exception status changed from INVESTIGATING to RESOLVED.', '{\"status\":\"INVESTIGATING\"}', '{\"status\":\"RESOLVED\"}', '127.0.0.1', '2026-11-09 11:22:10', '2026-11-09 11:22:10');

SET FOREIGN_KEY_CHECKS = 1;
