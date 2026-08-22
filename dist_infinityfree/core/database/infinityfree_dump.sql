-- Boiyets Fitness Gym Management System v2
-- Production Database Dump for Shared Hosting / phpMyAdmin
-- Generated: 2026-08-20 23:55:58

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Table structure for `cache`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `cache_locks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `job_batches`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `failed_jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `notifications`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','trainer','client') NOT NULL DEFAULT 'client',
  `phone` varchar(255) DEFAULT NULL,
  `profile_photo_path` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `qr_code_token` varchar(64) DEFAULT NULL,
  `membership_type` varchar(255) DEFAULT NULL,
  `membership_status` enum('active','expired','none') NOT NULL DEFAULT 'none',
  `membership_expires_at` date DEFAULT NULL,
  `assigned_trainer_id` bigint(20) unsigned DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `health_conditions` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_qr_code_token_unique` (`qr_code_token`),
  KEY `users_assigned_trainer_id_foreign` (`assigned_trainer_id`),
  CONSTRAINT `users_assigned_trainer_id_foreign` FOREIGN KEY (`assigned_trainer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users`
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Boiyets Management', 'admin@gym.com', '2026-08-20 20:34:48', '$2y$12$gukgxTjNEy3LJYEVe/tjPeMgKb7SOBnnn7OhFGw0MC9MZXZR6RxbK', 'admin', '+1 (956) 561-7706', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Oswaldo Lynch', '828.616.5380', NULL, NULL, NULL, NULL, 'r0D8hFnVDw', '2026-08-20 20:34:48', '2026-08-20 20:34:48', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'Coach Alex Mercer', 'alex@gym.com', '2026-08-20 20:34:48', '$2y$12$FHrqwBk0ZMc8ceH5hrVkE.xq2av343mr5yyJS0f9kBqbSY5y8f2YC', 'trainer', '586.427.4322', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Katherine Goodwin', '559-712-3516', NULL, NULL, 'Hypertrophy & Strength Conditioning', 'Head Strength Coach with 8+ years experience in competitive bodybuilding and athletic performance.', 'QxdrehLsvH', '2026-08-20 20:34:48', '2026-08-20 20:34:48', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Coach Sarah Connor', 'sarah@gym.com', '2026-08-20 20:34:48', '$2y$12$yObETuaY3l/HXm.5FOfRpec4UJznKAjKhr4dnvA9inDiFtdGkf5hu', 'trainer', '+1-518-497-7390', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Hilma Ryan DVM', '(442) 960-9595', NULL, NULL, 'HIIT, Fat Loss & Mobility', 'Specialized in high-intensity training, cardiovascular endurance, and body recomposition.', 'IUOv51n03a', '2026-08-20 20:34:48', '2026-08-20 20:34:48', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'John Doe', 'john@gym.com', '2026-08-20 20:34:48', '$2y$12$Yd29GLxvs42Gq1xrC/nphuaOKl2eFDEHNAv7YnfgXFfPGvHh49msm', 'client', '+15209235656', NULL, 'active', 'V5fSNm8cdtOc6Kr22lRO4HjDzMlKmDuwTmwyQMnAhgHv9ydJoA1oNSGBu4eNDVDy', 'premium', 'active', '2026-11-20', '2', 'Mary Doe', '+1-555-0199', 'Mild left shoulder impingement (under management)', 'Goal: Lean bulk to 82kg while maintaining bench press strength.', NULL, NULL, 'LDiwnpMIQG', '2026-08-20 20:34:48', '2026-08-20 20:34:48', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', 'Emma Watson', 'emma@gym.com', '2026-08-20 20:34:49', '$2y$12$R8./Nkp7IB9eeT6pQgJtVeA3gP5BBWBsFIxyCGGi/xmjuOh0rIKLe', 'client', '+16262438343', NULL, 'active', '7IIr6ZMVzcY44DnCTNaQuvFnr3MaZsRs9Ako4sHjZWVMP8oNS51AvWiPM2MWJ0j8', 'vip', 'active', '2027-02-20', '2', 'Chris Watson', '+1-555-0245', 'None', 'Goal: Half-marathon training and functional posterior chain stability.', NULL, NULL, 'ZtMzjxAthW', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', 'David Miller', 'david@gym.com', '2026-08-20 20:34:49', '$2y$12$J7kuADaM.9VD5ScoyHxweeFqqmv0tBZgEUsWCcydZPfh8lVD4ax86', 'client', '+1-253-622-0662', NULL, 'active', 'aVzjPBwYhjwkL8rE2MFNuj0sWNTLmoO2cdartVUjCF9juqPpaYuOnV0FXlIrfOhx', 'standard', 'active', '2026-09-20', '3', 'Pete Murphy', '1-678-459-6782', NULL, NULL, NULL, NULL, 'f03t6fpLDU', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('7', 'Mark Spencer', 'mark@gym.com', '2026-08-20 20:34:49', '$2y$12$gd2mbhpF4s1A7RaP4sNZ5.hdx.EBIKItaU7JNsD.ZlLWDcn.K9a/q', 'client', '+1-765-833-4242', NULL, 'active', 'Y6DcKikVN9gwHBJJSlpgIfzpPJkWjfSWcYjGoLoPkqmKslOIQNjQDS9eB0UcjOCz', 'basic', 'expired', '2026-08-10', '3', 'Yoshiko Klein', '920-939-2847', NULL, NULL, NULL, NULL, 'YSpNX8uDyw', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('8', 'Ferne Hettinger', 'jolie74@example.com', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '1-248-902-3133', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Scot Metz', '216.980.5212', NULL, NULL, 'Bodybuilding', 'Accusamus vel eius itaque assumenda. Dolorum assumenda aspernatur consectetur officiis qui illum repellendus. Eum et a velit voluptas reprehenderit vel animi.', '2LaP1H6e33', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('9', 'Zane Frami', 'farrell.margaretta@example.org', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '(580) 791-9024', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Raul Gislason', '1-820-283-4910', NULL, NULL, 'Weight Loss', 'Est illum repudiandae qui et odit. Eveniet ut sint consequatur distinctio in facilis. Tenetur nihil eos voluptas deleniti vitae non et ab. Consequuntur reiciendis aliquid deserunt quia.', '2GtSf2vwZf', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('10', 'Nya Lehner', 'grimes.josue@example.com', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '+1.509.894.4392', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Dr. Olga Smitham', '985-631-8471', NULL, NULL, 'Bodybuilding', 'Sapiente mollitia et sit eius nulla fugit. Alias ducimus totam quia illo ut ea. Consequatur iste earum accusamus quas expedita.', '5TZyWtzi9w', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('11', 'Dane Ritchie', 'yadira.mante@example.net', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '1-425-551-6799', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Ms. Raina Abernathy II', '+1-734-925-4474', NULL, NULL, 'Bodybuilding', 'Dolorum ea laborum accusantium commodi voluptatum culpa aspernatur. Totam voluptatem ad provident. Repudiandae quia est incidunt quis. Est in dolor culpa tempore at.', 'pwlvoddEXk', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('12', 'Federico Kunze', 'heller.karlee@example.org', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '740-807-7943', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Leatha Weissnat', '916-963-3595', NULL, NULL, 'Strength & Conditioning', 'Natus minima alias non debitis. Adipisci autem consequatur aut voluptatem at nisi cumque. Error sint dolor architecto cum eos. Ad similique neque eum.', 'WF0wow4EQG', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('13', 'Dr. Chelsie Braun MD', 'chester.zulauf@example.com', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '1-231-904-8861', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Miss Alysha Cassin II', '(630) 568-4088', NULL, NULL, 'Yoga', 'Tempore explicabo deserunt necessitatibus et. Odio possimus omnis non quia vel. Quia eos omnis vel est sed laboriosam. Ex doloremque fuga recusandae modi nobis dolores. Numquam repudiandae aliquid id quia distinctio voluptas nemo.', 'bmpT0DpiN8', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('14', 'Zelma Johns', 'darwin06@example.com', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '+1.781.600.6889', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Gay Pollich Sr.', '(660) 993-0769', NULL, NULL, 'Strength & Conditioning', 'Error eum quia officia vero. Debitis odit quas sint ab sed possimus ab earum. Ducimus laudantium dolorem culpa ducimus vero facere et.', 'vUSryZN7s3', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('15', 'Lilla Spinka', 'barton.terence@example.net', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '1-626-563-2771', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Brant Pacocha', '352-357-2758', NULL, NULL, 'Weight Loss', 'Pariatur cumque aut perspiciatis porro consequuntur. Magni consequatur aut id. Beatae a illo omnis soluta voluptas.', 'tLsEaBDJvX', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('16', 'Bettye Halvorson', 'stewart46@example.org', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '+1 (747) 438-4412', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Mandy Durgan', '330-253-0017', NULL, NULL, 'HIIT', 'Sequi saepe fugiat dicta provident. Dolor nulla ut suscipit qui voluptatem eligendi. Voluptatibus mollitia ut repellat nesciunt et harum laboriosam.', 'U1GxIsmp4N', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `profile_photo_path`, `status`, `qr_code_token`, `membership_type`, `membership_status`, `membership_expires_at`, `assigned_trainer_id`, `emergency_contact_name`, `emergency_contact_phone`, `health_conditions`, `notes`, `specialization`, `bio`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('17', 'Mr. Curtis Hauck MD', 'wehner.norris@example.net', '2026-08-20 20:34:49', '$2y$12$OLY88wwclblkmtftUGv5WeUywzW0gndzZ0Q5gXtGUx2UrKnPc.oJ6', 'trainer', '413.552.3123', NULL, 'active', NULL, NULL, 'none', NULL, NULL, 'Antwan Koch', '+1-680-290-2745', NULL, NULL, 'Strength & Conditioning', 'Consequuntur voluptatibus quis quia impedit et. Nisi autem et qui autem reiciendis. Quis autem nostrum provident assumenda iure vitae ex.', 'nGEu9klDq3', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `products`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) NOT NULL DEFAULT 5,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_index` (`category`),
  KEY `products_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `products`
LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Gold Standard 100% Whey 2kg', 'SUP-WHEY-01', 'Supplements', '45.00', '68.00', '24', '5', 'Est et nihil et dolores quasi.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'C4 Ultimate Pre-Workout 300g', 'SUP-C4-02', 'Supplements', '24.00', '39.50', '18', '4', 'Accusamus perferendis delectus id minus.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Xtend BCAA Electrolytes 400g', 'SUP-BCAA-03', 'Supplements', '19.00', '29.99', '3', '5', 'Illum facilis magni molestias cupiditate.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'Boiyets Heavyweight Gym Towel', 'APP-TWL-01', 'Apparel', '6.00', '15.00', '40', '8', 'Omnis unde in ullam delectus.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', 'Stainless Steel Shaker 750ml', 'ACC-SHK-01', 'Accessories', '8.50', '18.00', '32', '6', 'Hic nisi ut ratione eveniet placeat.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', 'Monster Energy Ultra 500ml', 'BEV-MNST-01', 'Beverages', '1.75', '4.00', '60', '12', 'Quia placeat at omnis ut eum.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `products` (`id`, `name`, `sku`, `category`, `cost_price`, `selling_price`, `stock_quantity`, `low_stock_threshold`, `description`, `image_path`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('7', 'Quest Protein Bar 60g (Fudge)', 'NUT-BAR-01', 'Nutrition', '1.80', '3.50', '48', '10', 'Autem fugit nostrum consectetur delectus quam.', NULL, '1', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `equipment`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `equipment`;
CREATE TABLE `equipment` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `purchase_date` date DEFAULT NULL,
  `purchase_cost` decimal(10,2) DEFAULT NULL,
  `status` enum('operational','under_maintenance','out_of_order','decommissioned') NOT NULL DEFAULT 'operational',
  `last_maintenance_date` date DEFAULT NULL,
  `next_maintenance_due` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `equipment_serial_number_unique` (`serial_number`),
  KEY `equipment_status_index` (`status`),
  KEY `equipment_category_index` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `equipment`
LOCK TABLES `equipment` WRITE;
/*!40000 ALTER TABLE `equipment` DISABLE KEYS */;
INSERT INTO `equipment` (`id`, `name`, `serial_number`, `category`, `purchase_date`, `purchase_cost`, `status`, `last_maintenance_date`, `next_maintenance_due`, `location`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Matrix T7xi Commercial Treadmill', 'MX-T7-0091', 'Cardio', '2025-03-31', '4200.00', 'operational', '2026-04-15', '2026-10-26', 'Floor 1 - Free Weights', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `equipment` (`id`, `name`, `serial_number`, `category`, `purchase_date`, `purchase_cost`, `status`, `last_maintenance_date`, `next_maintenance_due`, `location`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'Matrix T7xi Commercial Treadmill', 'MX-T7-0092', 'Cardio', '2025-04-24', '4200.00', 'operational', '2026-03-30', '2026-09-22', 'Floor 1 - Free Weights', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `equipment` (`id`, `name`, `serial_number`, `category`, `purchase_date`, `purchase_cost`, `status`, `last_maintenance_date`, `next_maintenance_due`, `location`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Hammer Strength Olympic Power Rack', 'HS-PR-0104', 'Free Weights', '2024-11-01', '2400.00', 'operational', '2026-05-28', '2026-11-13', 'Floor 2 - Strength Area', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `equipment` (`id`, `name`, `serial_number`, `category`, `purchase_date`, `purchase_cost`, `status`, `last_maintenance_date`, `next_maintenance_due`, `location`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'Life Fitness 8-Stack Cable Jungle', 'LF-CJ-8821', 'Machines', '2026-06-16', '8900.00', 'under_maintenance', '2026-07-23', '2026-10-06', 'Floor 1 - Free Weights', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `equipment` (`id`, `name`, `serial_number`, `category`, `purchase_date`, `purchase_cost`, `status`, `last_maintenance_date`, `next_maintenance_due`, `location`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', 'Rogue Cast Iron Dumbbells (5kg-50kg)', 'RG-DB-SET01', 'Free Weights', '2024-09-10', '3600.00', 'operational', '2026-03-27', '2026-12-22', 'Floor 1 - Free Weights', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `equipment` (`id`, `name`, `serial_number`, `category`, `purchase_date`, `purchase_cost`, `status`, `last_maintenance_date`, `next_maintenance_due`, `location`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', 'Concept2 RowErg PM5', 'C2-ROW-4412', 'Cardio', '2026-03-04', '1100.00', 'operational', '2026-05-16', '2026-10-18', 'Floor 2 - Strength Area', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `equipment` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `facilities`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `facilities`;
CREATE TABLE `facilities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `capacity` int(10) unsigned DEFAULT NULL,
  `status` enum('open','closed','maintenance') NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `facilities`
LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` (`id`, `name`, `description`, `capacity`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Main Iron Floor', 'Olympic platforms, power racks, heavy dumbbell sector, and calibrated plates', '120', 'open', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `facilities` (`id`, `name`, `description`, `capacity`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'Cardio & Conditioning Deck', 'Treadmills, rowers, assault bikes, and turf prowler lane', '45', 'open', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `facilities` (`id`, `name`, `description`, `capacity`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Private Recovery & Assessment Suite', 'InBody body composition scanner, therapy table, and consultation desk', '5', 'open', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `expense_categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `expense_categories`;
CREATE TABLE `expense_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expense_categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `exercises`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `exercises`;
CREATE TABLE `exercises` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `equipment_needed` varchar(255) DEFAULT NULL,
  `difficulty_level` enum('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `description` text DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `created_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exercises_created_by_user_id_foreign` (`created_by_user_id`),
  KEY `exercises_category_index` (`category`),
  KEY `exercises_difficulty_level_index` (`difficulty_level`),
  CONSTRAINT `exercises_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `exercises`
LOCK TABLES `exercises` WRITE;
/*!40000 ALTER TABLE `exercises` DISABLE KEYS */;
INSERT INTO `exercises` (`id`, `name`, `category`, `equipment_needed`, `difficulty_level`, `description`, `instructions`, `video_url`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Barbell Bench Press', 'Chest', 'Barbell & Bench', 'intermediate', 'Quod et ut non molestiae nemo necessitatibus. Fuga et tempore qui sint. Tempora eum nulla est possimus corporis excepturi praesentium veniam.', 'Dolor nam fuga molestiae sequi dolor saepe et. Quisquam ullam est sit non eos. Optio voluptatem dolores qui qui voluptates et. Et enim magnam voluptates sint ullam.', NULL, '8', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `exercises` (`id`, `name`, `category`, `equipment_needed`, `difficulty_level`, `description`, `instructions`, `video_url`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'Incline Dumbbell Press', 'Upper Chest', 'Dumbbells & Incline Bench', 'beginner', 'Iure est officia nostrum aut quia. Beatae recusandae fugit iste aliquid. Nemo ducimus rerum porro sint. Est omnis omnis corrupti magnam neque.', 'Rerum fuga officiis dolorem error incidunt fuga exercitationem architecto. Dicta ipsa aut in ipsa in. Expedita recusandae quis eveniet voluptas.', NULL, '9', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `exercises` (`id`, `name`, `category`, `equipment_needed`, `difficulty_level`, `description`, `instructions`, `video_url`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Barbell Back Squat', 'Legs', 'Power Rack & Barbell', 'beginner', 'Perspiciatis velit repellendus a beatae quas in. Ea animi sed occaecati laborum eos voluptatem corrupti. Nam laboriosam error eos sunt.', 'Praesentium magni repellendus est aut beatae placeat voluptates commodi. Quos doloribus nulla est vitae enim aliquam. Ut repudiandae ut vitae amet cupiditate voluptatem. Aut perspiciatis iusto voluptatem ea et quis qui.', NULL, '10', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `exercises` (`id`, `name`, `category`, `equipment_needed`, `difficulty_level`, `description`, `instructions`, `video_url`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'Conventional Deadlift', 'Back', 'Olympic Barbell & Bumper Plates', 'intermediate', 'Tempore odit sed nihil atque ea doloremque ducimus. Eos quasi quia aut quasi sit autem id explicabo.', 'Beatae voluptatem sit blanditiis neque molestias voluptas officiis. Perspiciatis consequatur eum alias ratione. Iusto et adipisci est et ipsum cumque a. Error aut suscipit fugit deleniti recusandae porro necessitatibus.', NULL, '11', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `exercises` (`id`, `name`, `category`, `equipment_needed`, `difficulty_level`, `description`, `instructions`, `video_url`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', 'Weighted Pull-Ups', 'Lats & Back', 'Pull-Up Bar & Dip Belt', 'beginner', 'Quasi maxime autem nemo aut officiis. Facere aut voluptatem dignissimos eius et. Cum vero velit doloremque in libero iure.', 'Ratione non sit sit qui est aliquid. Commodi odio expedita ex officia expedita laborum consequatur. Illo dolore et mollitia qui inventore numquam ducimus. Nostrum iure aut eligendi ut.', NULL, '12', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `exercises` (`id`, `name`, `category`, `equipment_needed`, `difficulty_level`, `description`, `instructions`, `video_url`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', 'Overhead Barbell Press', 'Shoulders', 'Barbell', 'beginner', 'Praesentium nobis rerum sint quia laboriosam consequatur. Nisi maiores amet sed quis aspernatur at.', 'Rerum corporis sint maiores id quaerat velit est et. Occaecati exercitationem aperiam ipsam quia voluptates voluptas iusto. Minus inventore sequi molestiae excepturi qui nemo libero. Molestias aut ut vero ipsa et facilis in.', NULL, '13', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `exercises` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `meals`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `meals`;
CREATE TABLE `meals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `calories` int(10) unsigned NOT NULL,
  `protein_grams` decimal(8,2) NOT NULL DEFAULT 0.00,
  `carbs_grams` decimal(8,2) NOT NULL DEFAULT 0.00,
  `fat_grams` decimal(8,2) NOT NULL DEFAULT 0.00,
  `ingredients` text DEFAULT NULL,
  `recipe_instructions` text DEFAULT NULL,
  `created_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meals_created_by_user_id_foreign` (`created_by_user_id`),
  KEY `meals_category_index` (`category`),
  CONSTRAINT `meals_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `meals`
LOCK TABLES `meals` WRITE;
/*!40000 ALTER TABLE `meals` DISABLE KEYS */;
INSERT INTO `meals` (`id`, `name`, `category`, `calories`, `protein_grams`, `carbs_grams`, `fat_grams`, `ingredients`, `recipe_instructions`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Power Oatmeal with Whey & Blueberries', 'breakfast', '520', '42.00', '68.00', '10.00', 'Incidunt iusto ut cum omnis magni qui aperiam. Necessitatibus labore officiis commodi nihil voluptas ipsa.', 'Perferendis molestias deserunt eaque est saepe porro expedita. Quas sit expedita fuga. Sit nemo quasi dolorem hic et ipsum. Incidunt voluptatum natus dicta omnis suscipit praesentium.', '14', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `meals` (`id`, `name`, `category`, `calories`, `protein_grams`, `carbs_grams`, `fat_grams`, `ingredients`, `recipe_instructions`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'Flame-Grilled Chicken Breast, Jasmine Rice & Steamed Broccoli', 'pre_workout', '640', '58.00', '74.00', '12.00', 'Iste ad accusantium blanditiis neque quia ab. Officiis quia minima quia id ut. Ut et qui omnis nobis similique omnis velit fuga.', 'Dolorem porro debitis eius consequatur repellendus totam at. Voluptas blanditiis pariatur omnis optio repellendus perferendis est. Qui qui dolores omnis molestiae. Est cum et incidunt placeat ipsa.', '15', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `meals` (`id`, `name`, `category`, `calories`, `protein_grams`, `carbs_grams`, `fat_grams`, `ingredients`, `recipe_instructions`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Atlantic Salmon Fillet with Baked Sweet Potato & Asparagus', 'post_workout', '610', '48.00', '46.00', '24.00', 'Itaque quod aliquam deleniti repellat repudiandae. Aut veritatis vero nam ipsam. Officiis dolor esse commodi et.', 'At enim similique vel culpa voluptas. Error dolor doloremque vel dolor aperiam reiciendis et architecto. Fugit et asperiores et quasi ut totam.', '16', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `meals` (`id`, `name`, `category`, `calories`, `protein_grams`, `carbs_grams`, `fat_grams`, `ingredients`, `recipe_instructions`, `created_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'Post-Workout Anabolic Shake (Whey, Banana, Peanut Butter, Oats)', 'breakfast', '480', '45.00', '52.00', '14.00', 'Itaque amet atque dolor maiores eum ullam commodi. Sed aut nemo molestiae et magnam. Est voluptatem ab repellendus similique. Ut voluptatem laboriosam cum voluptatem dolorum est aspernatur.', 'Non est in est ut debitis laborum quia. Natus accusantium reprehenderit delectus quia est ad voluptatem deserunt. Deleniti rem vero deserunt ut doloremque et optio. Id et commodi omnis voluptas delectus.', '17', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `meals` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `user_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `user_settings`;
CREATE TABLE `user_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `dark_mode` tinyint(1) NOT NULL DEFAULT 0,
  `email_notifications` tinyint(1) NOT NULL DEFAULT 1,
  `sms_notifications` tinyint(1) NOT NULL DEFAULT 0,
  `app_notifications` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_settings_user_id_unique` (`user_id`),
  CONSTRAINT `user_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `announcements`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `announcements`;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `author_user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `target_role` enum('all','trainer','client') NOT NULL DEFAULT 'all',
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_author_user_id_foreign` (`author_user_id`),
  KEY `announcements_target_role_published_at_index` (`target_role`,`published_at`),
  KEY `announcements_is_pinned_index` (`is_pinned`),
  CONSTRAINT `announcements_author_user_id_foreign` FOREIGN KEY (`author_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `attendances`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `attendances`;
CREATE TABLE `attendances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `checked_in_at` datetime NOT NULL,
  `checked_out_at` datetime DEFAULT NULL,
  `duration_minutes` int(10) unsigned DEFAULT NULL,
  `check_in_method` enum('qr','manual') NOT NULL DEFAULT 'qr',
  `recorded_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendances_recorded_by_user_id_foreign` (`recorded_by_user_id`),
  KEY `attendances_user_id_checked_in_at_index` (`user_id`,`checked_in_at`),
  KEY `attendances_checked_out_at_index` (`checked_out_at`),
  CONSTRAINT `attendances_recorded_by_user_id_foreign` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `attendances`
LOCK TABLES `attendances` WRITE;
/*!40000 ALTER TABLE `attendances` DISABLE KEYS */;
INSERT INTO `attendances` (`id`, `user_id`, `checked_in_at`, `checked_out_at`, `duration_minutes`, `check_in_method`, `recorded_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4', '2026-08-20 19:19:49', NULL, NULL, 'qr', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `attendances` (`id`, `user_id`, `checked_in_at`, `checked_out_at`, `duration_minutes`, `check_in_method`, `recorded_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '5', '2026-08-20 17:34:49', '2026-08-20 18:54:49', '80', 'qr', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `attendances` (`id`, `user_id`, `checked_in_at`, `checked_out_at`, `duration_minutes`, `check_in_method`, `recorded_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', '6', '2026-08-19 17:30:49', '2026-08-19 18:45:49', '75', 'qr', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `attendances` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `membership_payments`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `membership_payments`;
CREATE TABLE `membership_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash') NOT NULL DEFAULT 'cash',
  `plan_type` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `received_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `membership_payments_invoice_number_unique` (`invoice_number`),
  KEY `membership_payments_received_by_user_id_foreign` (`received_by_user_id`),
  KEY `membership_payments_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `membership_payments_received_by_user_id_foreign` FOREIGN KEY (`received_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `membership_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `membership_payments`
LOCK TABLES `membership_payments` WRITE;
/*!40000 ALTER TABLE `membership_payments` DISABLE KEYS */;
INSERT INTO `membership_payments` (`id`, `user_id`, `amount`, `payment_method`, `plan_type`, `start_date`, `end_date`, `invoice_number`, `received_by_user_id`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4', '150.00', 'cash', 'premium', '2026-08-15', '2026-11-20', 'INV-MEM-2026-001', '1', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `membership_payments` (`id`, `user_id`, `amount`, `payment_method`, `plan_type`, `start_date`, `end_date`, `invoice_number`, `received_by_user_id`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '5', '280.00', 'cash', 'vip', '2026-08-17', '2027-02-20', 'INV-MEM-2026-002', '1', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `membership_payments` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `sales`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(255) NOT NULL,
  `customer_user_id` bigint(20) unsigned DEFAULT NULL,
  `cashier_user_id` bigint(20) unsigned NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash') NOT NULL DEFAULT 'cash',
  `status` enum('completed','voided','refunded') NOT NULL DEFAULT 'completed',
  `voided_at` datetime DEFAULT NULL,
  `voided_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `void_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`),
  KEY `sales_customer_user_id_foreign` (`customer_user_id`),
  KEY `sales_cashier_user_id_foreign` (`cashier_user_id`),
  KEY `sales_voided_by_user_id_foreign` (`voided_by_user_id`),
  KEY `sales_status_index` (`status`),
  KEY `sales_created_at_status_index` (`created_at`,`status`),
  CONSTRAINT `sales_cashier_user_id_foreign` FOREIGN KEY (`cashier_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `sales_customer_user_id_foreign` FOREIGN KEY (`customer_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_voided_by_user_id_foreign` FOREIGN KEY (`voided_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `sales`
LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` (`id`, `invoice_number`, `customer_user_id`, `cashier_user_id`, `subtotal`, `tax_amount`, `discount_amount`, `total_amount`, `payment_method`, `status`, `voided_at`, `voided_by_user_id`, `void_reason`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'INV-POS-2026-001', '4', '1', '107.50', '0.00', '0.00', '107.50', 'cash', 'completed', NULL, NULL, NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `sales` (`id`, `invoice_number`, `customer_user_id`, `cashier_user_id`, `subtotal`, `tax_amount`, `discount_amount`, `total_amount`, `payment_method`, `status`, `voided_at`, `voided_by_user_id`, `void_reason`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'INV-POS-2026-002', '5', '1', '19.00', '0.00', '0.00', '19.00', 'cash', 'completed', NULL, NULL, NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `expenses`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `expense_category_id` bigint(20) unsigned NOT NULL,
  `recorded_by_user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_recorded_by_user_id_foreign` (`recorded_by_user_id`),
  KEY `expenses_expense_date_index` (`expense_date`),
  KEY `expenses_expense_category_id_index` (`expense_category_id`),
  CONSTRAINT `expenses_expense_category_id_foreign` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`),
  CONSTRAINT `expenses_recorded_by_user_id_foreign` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `equipment_maintenance_logs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `equipment_maintenance_logs`;
CREATE TABLE `equipment_maintenance_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `equipment_id` bigint(20) unsigned NOT NULL,
  `performed_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `maintenance_type` enum('routine','repair','inspection','emergency') NOT NULL DEFAULT 'routine',
  `description` text NOT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `performed_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `equipment_maintenance_logs_performed_by_user_id_foreign` (`performed_by_user_id`),
  KEY `equipment_maintenance_logs_equipment_id_index` (`equipment_id`),
  KEY `equipment_maintenance_logs_performed_at_index` (`performed_at`),
  CONSTRAINT `equipment_maintenance_logs_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE,
  CONSTRAINT `equipment_maintenance_logs_performed_by_user_id_foreign` FOREIGN KEY (`performed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `equipment_maintenance_logs`
LOCK TABLES `equipment_maintenance_logs` WRITE;
/*!40000 ALTER TABLE `equipment_maintenance_logs` DISABLE KEYS */;
INSERT INTO `equipment_maintenance_logs` (`id`, `equipment_id`, `performed_by_user_id`, `maintenance_type`, `description`, `cost`, `performed_at`, `created_at`, `updated_at`) VALUES ('1', '4', '1', 'repair', 'Replaced tension steel cable and lubricated pulley assembly on station 4.', '280.00', '2026-08-18', '2026-08-20 20:34:49', '2026-08-20 20:34:49');
/*!40000 ALTER TABLE `equipment_maintenance_logs` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `trainer_bookings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `trainer_bookings`;
CREATE TABLE `trainer_bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_user_id` bigint(20) unsigned NOT NULL,
  `trainer_user_id` bigint(20) unsigned NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `session_type` varchar(255) NOT NULL DEFAULT 'personal_training',
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `cancelled_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trainer_bookings_cancelled_by_user_id_foreign` (`cancelled_by_user_id`),
  KEY `trainer_bookings_trainer_user_id_starts_at_ends_at_index` (`trainer_user_id`,`starts_at`,`ends_at`),
  KEY `trainer_bookings_client_user_id_starts_at_ends_at_index` (`client_user_id`,`starts_at`,`ends_at`),
  KEY `trainer_bookings_status_index` (`status`),
  CONSTRAINT `trainer_bookings_cancelled_by_user_id_foreign` FOREIGN KEY (`cancelled_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `trainer_bookings_client_user_id_foreign` FOREIGN KEY (`client_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `trainer_bookings_trainer_user_id_foreign` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `trainer_bookings`
LOCK TABLES `trainer_bookings` WRITE;
/*!40000 ALTER TABLE `trainer_bookings` DISABLE KEYS */;
INSERT INTO `trainer_bookings` (`id`, `client_user_id`, `trainer_user_id`, `starts_at`, `ends_at`, `session_type`, `status`, `notes`, `cancellation_reason`, `cancelled_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4', '2', '2026-08-21 10:00:00', '2026-08-21 11:00:00', 'personal_training', 'confirmed', 'Personal Training: Focus on Barbell Bench Press bar path and progressive overload.', NULL, NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `trainer_bookings` (`id`, `client_user_id`, `trainer_user_id`, `starts_at`, `ends_at`, `session_type`, `status`, `notes`, `cancellation_reason`, `cancelled_by_user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '5', '2', '2026-08-22 14:00:00', '2026-08-22 15:00:00', 'personal_training', 'pending', 'Assessment: Quarterly fitness assessment and VO2 max conditioning test.', NULL, NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `trainer_bookings` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `workout_plans`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `workout_plans`;
CREATE TABLE `workout_plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by_user_id` bigint(20) unsigned NOT NULL,
  `assigned_client_id` bigint(20) unsigned DEFAULT NULL,
  `is_template` tinyint(1) NOT NULL DEFAULT 0,
  `difficulty_level` enum('beginner','intermediate','advanced') NOT NULL DEFAULT 'intermediate',
  `days_per_week` smallint(5) unsigned NOT NULL DEFAULT 3,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `workout_plans_created_by_user_id_index` (`created_by_user_id`),
  KEY `workout_plans_assigned_client_id_index` (`assigned_client_id`),
  KEY `workout_plans_is_template_index` (`is_template`),
  CONSTRAINT `workout_plans_assigned_client_id_foreign` FOREIGN KEY (`assigned_client_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `workout_plans_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `workout_plans`
LOCK TABLES `workout_plans` WRITE;
/*!40000 ALTER TABLE `workout_plans` DISABLE KEYS */;
INSERT INTO `workout_plans` (`id`, `title`, `description`, `created_by_user_id`, `assigned_client_id`, `is_template`, `difficulty_level`, `days_per_week`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4-Day Hypertrophy & Strength Split', NULL, '2', '4', '0', 'intermediate', '4', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `workout_plans` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `workout_logs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `workout_logs`;
CREATE TABLE `workout_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `workout_plan_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `performed_at` datetime NOT NULL,
  `duration_minutes` int(10) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `workout_logs_workout_plan_id_foreign` (`workout_plan_id`),
  KEY `workout_logs_user_id_performed_at_index` (`user_id`,`performed_at`),
  CONSTRAINT `workout_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `workout_logs_workout_plan_id_foreign` FOREIGN KEY (`workout_plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `workout_logs`
LOCK TABLES `workout_logs` WRITE;
/*!40000 ALTER TABLE `workout_logs` DISABLE KEYS */;
INSERT INTO `workout_logs` (`id`, `user_id`, `workout_plan_id`, `title`, `performed_at`, `duration_minutes`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4', NULL, 'Heavy Upper Body & Press Focus', '2026-08-19 20:34:49', '65', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `workout_logs` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `meal_plans`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `meal_plans`;
CREATE TABLE `meal_plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by_user_id` bigint(20) unsigned NOT NULL,
  `assigned_client_id` bigint(20) unsigned DEFAULT NULL,
  `is_template` tinyint(1) NOT NULL DEFAULT 0,
  `target_daily_calories` int(10) unsigned DEFAULT NULL,
  `target_protein_grams` decimal(8,2) DEFAULT NULL,
  `target_carbs_grams` decimal(8,2) DEFAULT NULL,
  `target_fat_grams` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meal_plans_created_by_user_id_index` (`created_by_user_id`),
  KEY `meal_plans_assigned_client_id_index` (`assigned_client_id`),
  KEY `meal_plans_is_template_index` (`is_template`),
  CONSTRAINT `meal_plans_assigned_client_id_foreign` FOREIGN KEY (`assigned_client_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `meal_plans_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `meal_plans`
LOCK TABLES `meal_plans` WRITE;
/*!40000 ALTER TABLE `meal_plans` DISABLE KEYS */;
INSERT INTO `meal_plans` (`id`, `title`, `description`, `created_by_user_id`, `assigned_client_id`, `is_template`, `target_daily_calories`, `target_protein_grams`, `target_carbs_grams`, `target_fat_grams`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Lean Muscle Mass 2800 kcal', NULL, '2', '4', '0', '2800', '200.00', '310.00', '75.00', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `meal_plans` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `nutrition_logs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `nutrition_logs`;
CREATE TABLE `nutrition_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `meal_id` bigint(20) unsigned DEFAULT NULL,
  `meal_name` varchar(255) NOT NULL,
  `consumed_at` datetime NOT NULL,
  `calories` int(10) unsigned NOT NULL,
  `protein_grams` decimal(8,2) NOT NULL DEFAULT 0.00,
  `carbs_grams` decimal(8,2) NOT NULL DEFAULT 0.00,
  `fat_grams` decimal(8,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nutrition_logs_meal_id_foreign` (`meal_id`),
  KEY `nutrition_logs_user_id_consumed_at_index` (`user_id`,`consumed_at`),
  CONSTRAINT `nutrition_logs_meal_id_foreign` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE SET NULL,
  CONSTRAINT `nutrition_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `nutrition_logs`
LOCK TABLES `nutrition_logs` WRITE;
/*!40000 ALTER TABLE `nutrition_logs` DISABLE KEYS */;
INSERT INTO `nutrition_logs` (`id`, `user_id`, `meal_id`, `meal_name`, `consumed_at`, `calories`, `protein_grams`, `carbs_grams`, `fat_grams`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4', NULL, 'Grilled Chicken, Jasmine Rice & Avocado', '2026-08-20 16:34:49', '680', '56.00', '0.00', '0.00', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `nutrition_logs` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `body_progress_logs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `body_progress_logs`;
CREATE TABLE `body_progress_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `recorded_date` date NOT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `body_fat_percentage` decimal(4,2) DEFAULT NULL,
  `chest_cm` decimal(5,2) DEFAULT NULL,
  `waist_cm` decimal(5,2) DEFAULT NULL,
  `hips_cm` decimal(5,2) DEFAULT NULL,
  `arms_cm` decimal(5,2) DEFAULT NULL,
  `thighs_cm` decimal(5,2) DEFAULT NULL,
  `front_photo_path` varchar(255) DEFAULT NULL,
  `side_photo_path` varchar(255) DEFAULT NULL,
  `back_photo_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `body_progress_logs_user_id_recorded_date_index` (`user_id`,`recorded_date`),
  CONSTRAINT `body_progress_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `body_progress_logs`
LOCK TABLES `body_progress_logs` WRITE;
/*!40000 ALTER TABLE `body_progress_logs` DISABLE KEYS */;
INSERT INTO `body_progress_logs` (`id`, `user_id`, `recorded_date`, `weight_kg`, `body_fat_percentage`, `chest_cm`, `waist_cm`, `hips_cm`, `arms_cm`, `thighs_cm`, `front_photo_path`, `side_photo_path`, `back_photo_path`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '4', '2026-08-17', '79.80', '14.20', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `body_progress_logs` (`id`, `user_id`, `recorded_date`, `weight_kg`, `body_fat_percentage`, `chest_cm`, `waist_cm`, `hips_cm`, `arms_cm`, `thighs_cm`, `front_photo_path`, `side_photo_path`, `back_photo_path`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '4', '2026-08-20', '80.40', '13.90', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `body_progress_logs` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `chat_threads`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `chat_threads`;
CREATE TABLE `chat_threads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_one_id` bigint(20) unsigned NOT NULL,
  `user_two_id` bigint(20) unsigned NOT NULL,
  `last_message_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_threads_user_one_id_user_two_id_unique` (`user_one_id`,`user_two_id`),
  KEY `chat_threads_user_two_id_foreign` (`user_two_id`),
  KEY `chat_threads_last_message_at_index` (`last_message_at`),
  CONSTRAINT `chat_threads_user_one_id_foreign` FOREIGN KEY (`user_one_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_threads_user_two_id_foreign` FOREIGN KEY (`user_two_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `chat_threads`
LOCK TABLES `chat_threads` WRITE;
/*!40000 ALTER TABLE `chat_threads` DISABLE KEYS */;
INSERT INTO `chat_threads` (`id`, `user_one_id`, `user_two_id`, `last_message_at`, `created_at`, `updated_at`) VALUES ('1', '2', '4', '2026-08-20 20:34:49', '2026-08-20 20:34:49', '2026-08-20 20:34:49');
/*!40000 ALTER TABLE `chat_threads` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `audit_logs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `auditable_type` varchar(255) DEFAULT NULL,
  `auditable_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_user_id_index` (`user_id`),
  KEY `audit_logs_action_index` (`action`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `audit_logs`
LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('1', '1', 'user.created', 'App\\Models\\User', '1', NULL, '{\"name\":\"Boiyets Management\",\"email\":\"admin@gym.com\",\"role\":\"admin\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('2', '2', 'user.created', 'App\\Models\\User', '2', NULL, '{\"name\":\"Coach Alex Mercer\",\"email\":\"alex@gym.com\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('3', '3', 'user.created', 'App\\Models\\User', '3', NULL, '{\"name\":\"Coach Sarah Connor\",\"email\":\"sarah@gym.com\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('4', '4', 'user.created', 'App\\Models\\User', '4', NULL, '{\"name\":\"John Doe\",\"email\":\"john@gym.com\",\"role\":\"client\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('5', '5', 'user.created', 'App\\Models\\User', '5', NULL, '{\"name\":\"Emma Watson\",\"email\":\"emma@gym.com\",\"role\":\"client\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('6', '6', 'user.created', 'App\\Models\\User', '6', NULL, '{\"name\":\"David Miller\",\"email\":\"david@gym.com\",\"role\":\"client\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('7', '7', 'user.created', 'App\\Models\\User', '7', NULL, '{\"name\":\"Mark Spencer\",\"email\":\"mark@gym.com\",\"role\":\"client\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('8', '8', 'user.created', 'App\\Models\\User', '8', NULL, '{\"name\":\"Ferne Hettinger\",\"email\":\"jolie74@example.com\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('9', '9', 'user.created', 'App\\Models\\User', '9', NULL, '{\"name\":\"Zane Frami\",\"email\":\"farrell.margaretta@example.org\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('10', '10', 'user.created', 'App\\Models\\User', '10', NULL, '{\"name\":\"Nya Lehner\",\"email\":\"grimes.josue@example.com\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('11', '11', 'user.created', 'App\\Models\\User', '11', NULL, '{\"name\":\"Dane Ritchie\",\"email\":\"yadira.mante@example.net\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('12', '12', 'user.created', 'App\\Models\\User', '12', NULL, '{\"name\":\"Federico Kunze\",\"email\":\"heller.karlee@example.org\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('13', '13', 'user.created', 'App\\Models\\User', '13', NULL, '{\"name\":\"Dr. Chelsie Braun MD\",\"email\":\"chester.zulauf@example.com\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('14', '14', 'user.created', 'App\\Models\\User', '14', NULL, '{\"name\":\"Zelma Johns\",\"email\":\"darwin06@example.com\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('15', '15', 'user.created', 'App\\Models\\User', '15', NULL, '{\"name\":\"Lilla Spinka\",\"email\":\"barton.terence@example.net\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('16', '16', 'user.created', 'App\\Models\\User', '16', NULL, '{\"name\":\"Bettye Halvorson\",\"email\":\"stewart46@example.org\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('17', '17', 'user.created', 'App\\Models\\User', '17', NULL, '{\"name\":\"Mr. Curtis Hauck MD\",\"email\":\"wehner.norris@example.net\",\"role\":\"trainer\",\"status\":\"active\"}', '127.0.0.1', 'Symfony', '2026-08-20 20:34:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('18', '1', 'login', 'App\\Models\\User', '1', NULL, '{\"email\":\"admin@gym.com\",\"role\":\"admin\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-20 20:42:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('19', '1', 'login', 'App\\Models\\User', '1', NULL, '{\"email\":\"admin@gym.com\",\"role\":\"admin\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-20 20:42:23');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `feedbacks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `feedbacks`;
CREATE TABLE `feedbacks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `category` enum('general','trainer','facility','equipment','app') NOT NULL DEFAULT 'general',
  `rating` tinyint(3) unsigned DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
  `admin_response` text DEFAULT NULL,
  `responded_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `feedbacks_user_id_foreign` (`user_id`),
  KEY `feedbacks_responded_by_user_id_foreign` (`responded_by_user_id`),
  KEY `feedbacks_status_created_at_index` (`status`,`created_at`),
  KEY `feedbacks_category_index` (`category`),
  CONSTRAINT `feedbacks_responded_by_user_id_foreign` FOREIGN KEY (`responded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `sale_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_sale_id_index` (`sale_id`),
  KEY `sale_items_product_id_index` (`product_id`),
  CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `sale_items`
LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '1', '68.00', '68.00', '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES ('2', '1', '2', '1', '39.50', '39.50', '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES ('3', '2', '4', '1', '15.00', '15.00', '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES ('4', '2', '6', '1', '4.00', '4.00', '2026-08-20 20:34:49', '2026-08-20 20:34:49');
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `workout_plan_exercises`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `workout_plan_exercises`;
CREATE TABLE `workout_plan_exercises` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `workout_plan_id` bigint(20) unsigned NOT NULL,
  `exercise_id` bigint(20) unsigned NOT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL DEFAULT 'monday',
  `order` smallint(5) unsigned NOT NULL DEFAULT 1,
  `sets` smallint(5) unsigned NOT NULL DEFAULT 3,
  `reps` varchar(255) NOT NULL DEFAULT '10',
  `target_weight_kg` decimal(8,2) DEFAULT NULL,
  `rest_seconds` int(10) unsigned NOT NULL DEFAULT 60,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `workout_plan_exercises_exercise_id_foreign` (`exercise_id`),
  KEY `workout_plan_exercises_workout_plan_id_day_of_week_index` (`workout_plan_id`,`day_of_week`),
  CONSTRAINT `workout_plan_exercises_exercise_id_foreign` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`),
  CONSTRAINT `workout_plan_exercises_workout_plan_id_foreign` FOREIGN KEY (`workout_plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `workout_plan_exercises`
LOCK TABLES `workout_plan_exercises` WRITE;
/*!40000 ALTER TABLE `workout_plan_exercises` DISABLE KEYS */;
INSERT INTO `workout_plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `day_of_week`, `order`, `sets`, `reps`, `target_weight_kg`, `rest_seconds`, `notes`, `created_at`, `updated_at`) VALUES ('1', '1', '1', 'monday', '1', '4', '8-10', NULL, '90', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `workout_plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `day_of_week`, `order`, `sets`, `reps`, `target_weight_kg`, `rest_seconds`, `notes`, `created_at`, `updated_at`) VALUES ('2', '1', '2', 'monday', '2', '3', '10-12', NULL, '75', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `workout_plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `day_of_week`, `order`, `sets`, `reps`, `target_weight_kg`, `rest_seconds`, `notes`, `created_at`, `updated_at`) VALUES ('3', '1', '5', 'monday', '3', '4', '8', NULL, '90', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `workout_plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `day_of_week`, `order`, `sets`, `reps`, `target_weight_kg`, `rest_seconds`, `notes`, `created_at`, `updated_at`) VALUES ('4', '1', '3', 'tuesday', '1', '4', '6-8', NULL, '120', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `workout_plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `day_of_week`, `order`, `sets`, `reps`, `target_weight_kg`, `rest_seconds`, `notes`, `created_at`, `updated_at`) VALUES ('5', '1', '4', 'thursday', '1', '4', '5', NULL, '180', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `workout_plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `day_of_week`, `order`, `sets`, `reps`, `target_weight_kg`, `rest_seconds`, `notes`, `created_at`, `updated_at`) VALUES ('6', '1', '6', 'friday', '1', '4', '8-10', NULL, '90', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
/*!40000 ALTER TABLE `workout_plan_exercises` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `workout_log_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `workout_log_items`;
CREATE TABLE `workout_log_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `workout_log_id` bigint(20) unsigned NOT NULL,
  `exercise_id` bigint(20) unsigned NOT NULL,
  `set_number` smallint(5) unsigned NOT NULL,
  `reps_completed` smallint(5) unsigned NOT NULL,
  `weight_kg` decimal(8,2) DEFAULT NULL,
  `rpe` decimal(3,1) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `workout_log_items_exercise_id_foreign` (`exercise_id`),
  KEY `workout_log_items_workout_log_id_exercise_id_index` (`workout_log_id`,`exercise_id`),
  CONSTRAINT `workout_log_items_exercise_id_foreign` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`),
  CONSTRAINT `workout_log_items_workout_log_id_foreign` FOREIGN KEY (`workout_log_id`) REFERENCES `workout_logs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `meal_plan_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `meal_plan_items`;
CREATE TABLE `meal_plan_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `meal_plan_id` bigint(20) unsigned NOT NULL,
  `meal_id` bigint(20) unsigned NOT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL DEFAULT 'monday',
  `meal_time` enum('breakfast','lunch','dinner','snack_1','snack_2','pre_workout','post_workout') NOT NULL DEFAULT 'breakfast',
  `portion_multiplier` decimal(4,2) NOT NULL DEFAULT 1.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meal_plan_items_meal_id_foreign` (`meal_id`),
  KEY `meal_plan_items_meal_plan_id_day_of_week_index` (`meal_plan_id`,`day_of_week`),
  CONSTRAINT `meal_plan_items_meal_id_foreign` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`),
  CONSTRAINT `meal_plan_items_meal_plan_id_foreign` FOREIGN KEY (`meal_plan_id`) REFERENCES `meal_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `meal_plan_items`
LOCK TABLES `meal_plan_items` WRITE;
/*!40000 ALTER TABLE `meal_plan_items` DISABLE KEYS */;
INSERT INTO `meal_plan_items` (`id`, `meal_plan_id`, `meal_id`, `day_of_week`, `meal_time`, `portion_multiplier`, `notes`, `created_at`, `updated_at`) VALUES ('1', '1', '1', 'monday', 'breakfast', '1.00', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `meal_plan_items` (`id`, `meal_plan_id`, `meal_id`, `day_of_week`, `meal_time`, `portion_multiplier`, `notes`, `created_at`, `updated_at`) VALUES ('2', '1', '2', 'monday', 'lunch', '1.20', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `meal_plan_items` (`id`, `meal_plan_id`, `meal_id`, `day_of_week`, `meal_time`, `portion_multiplier`, `notes`, `created_at`, `updated_at`) VALUES ('3', '1', '4', 'monday', 'post_workout', '1.00', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
INSERT INTO `meal_plan_items` (`id`, `meal_plan_id`, `meal_id`, `day_of_week`, `meal_time`, `portion_multiplier`, `notes`, `created_at`, `updated_at`) VALUES ('4', '1', '3', 'monday', 'dinner', '1.00', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49');
/*!40000 ALTER TABLE `meal_plan_items` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------
-- Table structure for `chat_messages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `chat_messages`;
CREATE TABLE `chat_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `chat_thread_id` bigint(20) unsigned NOT NULL,
  `sender_user_id` bigint(20) unsigned NOT NULL,
  `message` text DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `attachment_type` varchar(255) DEFAULT NULL,
  `attachment_name` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_chat_thread_id_created_at_index` (`chat_thread_id`,`created_at`),
  KEY `chat_messages_sender_user_id_is_read_index` (`sender_user_id`,`is_read`),
  CONSTRAINT `chat_messages_chat_thread_id_foreign` FOREIGN KEY (`chat_thread_id`) REFERENCES `chat_threads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_messages_sender_user_id_foreign` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `chat_messages`
LOCK TABLES `chat_messages` WRITE;
/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` (`id`, `chat_thread_id`, `sender_user_id`, `message`, `attachment_path`, `attachment_type`, `attachment_name`, `is_read`, `read_at`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '1', '4', 'Hey Coach Alex! Ready for our 10 AM session tomorrow. Should I warm up on the rower first?', NULL, NULL, NULL, '1', '2026-08-20 18:34:49', '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
INSERT INTO `chat_messages` (`id`, `chat_thread_id`, `sender_user_id`, `message`, `attachment_path`, `attachment_type`, `attachment_name`, `is_read`, `read_at`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '1', '2', 'Hey John! Yes, 5 mins on the Concept2 rower followed by shoulder dislocates with the PVC pipe. See you on the platform!', NULL, NULL, NULL, '0', NULL, '2026-08-20 20:34:49', '2026-08-20 20:34:49', NULL);
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
UNLOCK TABLES;

SET FOREIGN_KEY_CHECKS=1;
