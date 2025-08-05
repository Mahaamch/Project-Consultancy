-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2025 at 02:25 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `consultancydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(53, '2014_10_12_000000_create_users_table', 1),
(54, '2014_10_12_100000_create_password_resets_table', 1),
(55, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(56, '2019_08_19_000000_create_failed_jobs_table', 1),
(57, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(58, '2022_04_25_064636_create_sessions_table', 1),
(59, '2022_04_25_071836_create_categories_table', 1),
(60, '2022_04_25_071903_create_u_o_m_s_table', 1),
(61, '2022_04_25_072036_create_products_table', 1),
(62, '2022_04_25_074234_create_customers_table', 1),
(63, '2022_04_25_074301_create_suppliers_table', 1),
(64, '2022_04_25_095326_create_employees_table', 1),
(65, '2022_04_26_093428_create_areas_table', 1),
(66, '2022_04_26_093444_create_types_table', 1),
(69, '2022_05_12_112415_create_sales_table', 2),
(70, '2022_05_12_112434_create_sale_details_table', 2),
(72, '2022_05_13_065854_create_invoice_nos_table', 3),
(73, '2022_05_16_102014_create_client_details_table', 4),
(74, '2022_06_21_071847_create_purchases_table', 5),
(75, '2022_06_21_073603_create_purchase_details_table', 6),
(76, '2022_06_21_114354_create_cash_registers_table', 7),
(80, '2022_06_23_095400_create_customer_accounts_table', 8),
(81, '2022_06_23_095416_create_supplier_accounts_table', 8),
(82, '2022_06_23_095534_create_employee_accounts_table', 8),
(83, '2022_06_24_072331_create_cash_flows_table', 9),
(85, '2022_06_25_094922_create_cheque_infos_table', 10),
(88, '2022_07_13_115604_create_sale_returns_table', 11),
(89, '2022_07_13_115639_create_sale_return_details_table', 11),
(94, '2022_08_05_072138_create_purchase_returns_table', 12),
(95, '2022_08_05_073229_create_purchase_return_details_table', 12),
(96, '2022_08_06_073333_create_stock_movements_table', 13),
(97, '2022_09_05_125718_create_invoice_configs_table', 14),
(98, '2023_05_30_091650_create_trades_table', 15),
(99, '2023_05_30_092741_create_temp_trades_table', 16),
(100, '2023_05_31_051903_create_tradings_table', 17),
(101, '2023_05_31_052558_create_trading_details_table', 18),
(102, '2023_06_17_085342_create_tbl_cash_flows_table', 19),
(103, '2023_11_15_055110_create_tbl_productions_table', 20),
(104, '2023_12_19_053553_create_tbl_roles_table', 21),
(105, '2023_12_19_055655_create_tbl_access_controls_table', 22),
(106, '2023_12_19_060052_create_tbl_modules_table', 23),
(107, '2023_12_19_060542_create_tbl_sub_modules_table', 24),
(108, '2023_12_27_055639_create_tbl_universities_table', 25),
(109, '2023_12_28_070546_create_tbl_branches_table', 26),
(110, '2024_01_03_051856_create_tbl_super_visors_table', 27),
(111, '2024_01_09_093854_create_tbl_scholarships_table', 28),
(112, '2024_01_13_091300_create_tbl_pathways_table', 29),
(113, '2024_01_13_092223_create_tbl_undergraduates_table', 30),
(114, '2024_01_13_092832_create_tbl_postgraduates_table', 31),
(115, '2024_01_13_093857_create_tbl_undergraduates_table', 32),
(116, '2024_01_13_095452_create_tbl_deadlines_table', 33),
(117, '2024_01_13_100532_create_tbl_application_processings_table', 34),
(118, '2024_01_13_102540_create_tbl_tagging_agenttransfers_table', 35),
(119, '2024_01_13_102918_create_tbl_fee_scholarships_table', 36),
(120, '2024_01_13_103516_create_tbl_language_tests_table', 37),
(121, '2024_01_13_104835_create_tbl_pre_sessionals_table', 38),
(122, '2024_01_13_105538_create_tbl_courses_table', 39),
(123, '2024_01_13_110042_create_tbl_contact_details_table', 40),
(124, '2024_01_13_110551_create_tbl_accommodations_table', 41),
(125, '2024_01_13_112309_create_tbl_additional_infos_table', 42),
(126, '2024_01_13_112628_create_tbl_pathway_questions_table', 43),
(127, '2024_01_13_113212_create_tbl_initial_yearones_table', 44),
(128, '2024_01_13_114246_create_tbl_p_m_p_s_table', 45),
(129, '2024_01_11_113206_create_tbl_uni_features_table', 46),
(130, '2024_01_16_045917_create_tbl_uni_features_table', 47),
(131, '2024_01_19_092235_create_tbl_candidates_table', 48),
(132, '2024_01_19_103240_create_tbl_degrees_table', 49),
(133, '2024_01_19_110950_create_tbl_gaps_table', 50),
(134, '2024_01_19_111138_create_tbl_sub_gaps_table', 51),
(135, '2024_01_19_111247_create_tbl_super_sub_gaps_table', 52),
(136, '2024_01_19_111929_create_tbl_fees_table', 53),
(137, '2024_01_19_112516_create_tbl_language_requirements_table', 54),
(138, '2024_01_19_113210_create_tbl_language_sub_requirments_table', 55),
(139, '2024_01_19_113354_create_tbl_language_super_sub_requirments_table', 56),
(140, '2024_01_19_114803_create_tbl_locations_table', 57),
(141, '2024_01_20_060735_create_tbl_sub_gaps_table', 58),
(142, '2025_04_07_112807_create_tbl_university_courses_table', 59),
(143, '2025_05_24_095920_create_tbl_inters_table', 60),
(144, '2025_05_24_103836_create_tbl_foundations_table', 61),
(145, '2025_05_24_103854_create_tbl_topups_table', 62),
(146, '2025_05_28_060144_create_tbl_intakes_table', 63),
(147, '2025_06_04_113301_create_tbl_degree_levels_table', 64),
(148, '2025_06_04_122150_create_tbl_marital_statuses_table', 65),
(149, '2025_06_04_125811_create_tbl_genders_table', 66),
(150, '2025_06_14_105617_create_tbl_intake_dealines_table', 67),
(151, '2025_06_14_113510_create_tbl_moi_accepts_table', 68),
(152, '2025_06_17_103859_create_tbl_moi_accepts_table', 69),
(153, '2025_07_01_092724_create_tbl_types_table', 70),
(154, '2025_07_08_073413_create_tbl_student_documents_table', 71),
(155, '2025_07_09_044528_create_tbl_process_applications_table', 72);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6GcF4LJqewQHtIEcUm85izEOZCEBR6jw35hSTXmt', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUmk0Q1laZGpCZnVhdUxPREZ3STRhQ081ZkUyWlNieEFVMzE1a1lMSCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MjE6InBhc3N3b3JkX2hhc2hfc2FuY3R1bSI7czo2MDoiJDJ5JDEwJHdNS2xmS2VhZUk0V3F0R0UzSmdOZy41SDVtd1NmRVNnOHAvN0QweXltMkVrVHBURjZITUxtIjt9', 1747203985),
('cJs1VuBSDzakLQsL6txbaSQzZlMzYfCQliiHyviZ', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQVgzTlI1RFA1dFhCMDVzallLSlh6WTZ5eHBMOEVqQkEzWHdnejZjNCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZGRkZWciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MjE6InBhc3N3b3JkX2hhc2hfc2FuY3R1bSI7czo2MDoiJDJ5JDEwJHdNS2xmS2VhZUk0V3F0R0UzSmdOZy41SDVtd1NmRVNnOHAvN0QweXltMkVrVHBURjZITUxtIjt9', 1747742101),
('gc50b3VjV0Vhb7QAU9sBcFUCtCRRJhCoD7T4IJvm', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiT0d6d21QWlZtNm5BZ1FWR0RZSVhHVEtjVUh5QjdkRXpGZzNFM1JvVCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYXRjaGluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCR3TUtsZktlYWVJNFdxdEdFM0pnTmcuNUg1bXdTZkVTZzhwLzdEMHl5bTJFa1RwVEY2SE1MbSI7fQ==', 1748609414),
('muDOjhx2liRZDCS2ZEO5z4j7iKUkAMPQ4EsQRwBv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMTNZdnZSV2plVGtISDd5cEZBaDdldWQ4bExSdFhob0ZMeUVtOHdoZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1751950281),
('z5BCkAj9QiLT5sC1WsvjOx9AMK69UzcQiH6zB0hB', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUzJkanFrY2d5R1pIQ1RJQm0wTE9EbHZhUVROcnJldVNrSWdEa21LUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9pbmRleHN0dWRlbnQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MjE6InBhc3N3b3JkX2hhc2hfc2FuY3R1bSI7czo2MDoiJDJ5JDEwJHdNS2xmS2VhZUk0V3F0R0UzSmdOZy41SDVtd1NmRVNnOHAvN0QweXltMkVrVHBURjZITUxtIjt9', 1752063575);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_access_controls`
--

CREATE TABLE `tbl_access_controls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `acs_mod_id` int(11) DEFAULT NULL,
  `acs_smod_id` int(11) DEFAULT NULL,
  `acs_role` varchar(255) DEFAULT NULL,
  `acs_status` varchar(255) DEFAULT NULL,
  `acs_checkall` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_access_controls`
--

INSERT INTO `tbl_access_controls` (`id`, `acs_mod_id`, `acs_smod_id`, `acs_role`, `acs_status`, `acs_checkall`, `created_at`, `updated_at`) VALUES
(1120, 1, 6, NULL, 'Active', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1121, 2, 8, NULL, 'Active', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1122, 3, 9, NULL, 'Active', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1123, 3, 10, NULL, 'Active', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1124, 4, 11, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1125, 4, 12, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1126, 4, 13, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1127, 4, 14, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1128, 5, 15, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1129, 5, 16, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1130, 5, 17, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1131, 6, 18, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1132, 6, 19, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1133, 6, 20, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1134, 6, 21, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1135, 6, 22, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1136, 6, 23, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1137, 7, 24, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1138, 7, 25, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1139, 7, 26, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1140, 7, 27, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1141, 8, 28, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1142, 8, 29, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1143, 9, 30, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1144, 9, 31, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1145, 9, 32, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1146, 9, 33, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1147, 9, 34, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1148, 10, 35, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1149, 10, 36, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1150, 10, 37, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1151, 10, 38, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1152, 10, 39, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1153, 10, 40, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1154, 10, 41, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1155, 10, 42, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1156, 10, 43, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1157, 10, 44, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1158, 10, 45, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1159, 10, 46, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1160, 10, 47, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1161, 10, 48, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1162, 10, 49, NULL, 'Inactive', 'check all', '2025-04-21 04:44:02', '2025-04-21 04:44:03'),
(1163, 11, 50, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1164, 11, 51, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1165, 12, 57, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1166, 12, 60, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1167, 12, 62, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1168, 12, 64, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1169, 12, 66, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1170, 12, 68, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1171, 12, 70, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1172, 12, 72, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1173, 12, 76, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1174, 12, 77, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1175, 12, 78, NULL, 'Active', 'check all', '2025-04-21 04:44:03', '2025-04-21 04:44:03'),
(1519, 1, 6, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1520, 1, 7, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1521, 2, 8, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1522, 1, 9, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1523, 12, 10, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1524, 4, 11, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1525, 4, 12, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1526, 4, 13, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1527, 4, 14, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1528, 4, 15, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1529, 4, 16, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1530, 5, 17, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1531, 5, 18, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1532, 2, 19, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1533, 6, 20, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1534, 6, 21, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1535, 6, 22, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1536, 6, 23, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1537, 7, 24, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1538, 7, 25, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1539, 7, 26, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1540, 7, 27, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1541, 8, 28, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1542, 8, 29, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1543, 9, 30, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1544, 9, 31, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1545, 9, 32, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1546, 9, 33, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1547, 9, 34, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1548, 10, 35, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1549, 10, 36, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1550, 10, 37, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1551, 10, 38, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1552, 10, 39, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1553, 10, 40, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1554, 10, 41, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1555, 10, 42, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1556, 10, 43, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1557, 10, 44, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1558, 10, 45, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1559, 10, 46, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1560, 10, 47, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1561, 10, 48, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1562, 10, 49, 'Admin', 'Inactive', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1563, 11, 50, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1564, 11, 51, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1565, 12, 57, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1566, 12, 60, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1567, 2, 62, 'Admin', 'Active', 'check all', '2025-04-26 07:08:51', '2025-04-26 07:08:52'),
(1568, 12, 64, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1569, 12, 66, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1570, 12, 68, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1571, 12, 70, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1572, 2, 72, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1573, 2, 76, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1574, 2, 77, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1575, 2, 78, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52'),
(1576, 12, 79, 'Admin', 'Active', 'check all', '2025-04-26 07:08:52', '2025-04-26 07:08:52');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_accommodations`
--

CREATE TABLE `tbl_accommodations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `acmo_uni_id` int(11) DEFAULT NULL,
  `acmo_residnce` varchar(255) DEFAULT NULL,
  `acmo_contact` varchar(255) DEFAULT NULL,
  `acmo_cost_rng` varchar(255) DEFAULT NULL,
  `acmo_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_additional_infos`
--

CREATE TABLE `tbl_additional_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `addinfo_uni_id` int(11) DEFAULT NULL,
  `addinfo_emp_rate` varchar(255) DEFAULT NULL,
  `addinfo_further_feature` varchar(255) DEFAULT NULL,
  `addinfo_selng_feature` varchar(255) DEFAULT NULL,
  `addinfo_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_application_processings`
--

CREATE TABLE `tbl_application_processings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `app_uni_id` int(11) DEFAULT NULL,
  `app_stu_ofr` varchar(255) DEFAULT NULL,
  `app_cnfrm_pro` varchar(255) DEFAULT NULL,
  `app_crdblty` varchar(255) DEFAULT NULL,
  `app_intrvw_pro` varchar(255) DEFAULT NULL,
  `app_intrvw_cndct` varchar(255) DEFAULT NULL,
  `app_intrvw_no` varchar(255) DEFAULT NULL,
  `app_intrvw_attmpts` varchar(255) DEFAULT NULL,
  `app_intrvw_outcms` varchar(255) DEFAULT NULL,
  `app_cas_pro` varchar(255) DEFAULT NULL,
  `app_amndmnt_pro` varchar(255) DEFAULT NULL,
  `app_bnk_stmnt` varchar(255) DEFAULT NULL,
  `app_visa_undrpro` varchar(255) DEFAULT NULL,
  `app_doc_cas_issue` varchar(255) DEFAULT NULL,
  `app_cas_pro_time` varchar(255) DEFAULT NULL,
  `app_pro_time` varchar(255) DEFAULT NULL,
  `app_ug` varchar(255) DEFAULT NULL,
  `app_methd` varchar(255) DEFAULT NULL,
  `app_sop` varchar(255) DEFAULT NULL,
  `app_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_banks`
--

CREATE TABLE `tbl_banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_user_id` int(100) DEFAULT NULL,
  `bank_reg_no` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_short_name` varchar(255) DEFAULT NULL,
  `bank_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bank_accounts`
--

CREATE TABLE `tbl_bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bankac_user_id` int(100) DEFAULT NULL,
  `bankac_branch_id` int(100) DEFAULT NULL,
  `bankac_invoice_no` varchar(100) DEFAULT NULL,
  `bankac_bankprf_id` int(11) DEFAULT NULL,
  `bankac_total_bill_amount` varchar(255) DEFAULT NULL,
  `bankac_paid_amount` varchar(255) DEFAULT NULL,
  `bankac_payment_type` varchar(255) DEFAULT NULL,
  `bankac_payment_method` varchar(255) DEFAULT NULL,
  `bankac_balance` varchar(255) DEFAULT NULL,
  `bankac_date` varchar(255) DEFAULT NULL,
  `bankac_description` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bank_profiles`
--

CREATE TABLE `tbl_bank_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bankprf_user_id` int(100) DEFAULT NULL,
  `bankprf_bank_name` varchar(50) DEFAULT NULL,
  `bankprf_act_name` varchar(255) DEFAULT NULL,
  `bankprf_person_name` varchar(50) DEFAULT NULL,
  `bankprf_address` varchar(255) DEFAULT NULL,
  `bankprf_contact` varchar(255) DEFAULT NULL,
  `bankprf_sec_contact` varchar(255) DEFAULT NULL,
  `bankprf_cnic` varchar(255) DEFAULT NULL,
  `bankprf_short_name` varchar(255) DEFAULT NULL,
  `bankprf_district` varchar(255) DEFAULT NULL,
  `bankprf_sales_tax` varchar(255) DEFAULT NULL,
  `bankprf_bussiness_name` varchar(255) DEFAULT NULL,
  `bankprf_tehsile` varchar(255) DEFAULT NULL,
  `bankprf_email` varchar(255) DEFAULT NULL,
  `bankprf_registeration_no` varchar(255) DEFAULT NULL,
  `bankprf_ptcl_no1` varchar(255) DEFAULT NULL,
  `bankprf_ptcl_no2` varchar(255) DEFAULT NULL,
  `bankprf_ntn` varchar(255) DEFAULT NULL,
  `bankprf_reg_date` varchar(255) DEFAULT NULL,
  `bankprf_ref_note` varchar(255) DEFAULT NULL,
  `bankprf_fbr_status` varchar(255) DEFAULT NULL,
  `bankprf_opening_balance` varchar(100) DEFAULT NULL,
  `bankprf_payment_type` varchar(100) DEFAULT NULL,
  `bankprf_transaction_type` varchar(100) DEFAULT NULL,
  `bankprf_status` varchar(255) DEFAULT NULL,
  `bankprf_active_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branches`
--

CREATE TABLE `tbl_branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_uni_id` int(11) DEFAULT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `branch_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_business_details`
--

CREATE TABLE `tbl_business_details` (
  `id` int(255) NOT NULL,
  `Bus_Name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Logo_Invoice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Logo_Header` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Watermark_Report` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Name_Ur` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Address` varchar(800) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Address_Ur` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Contact1` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Contact2` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Contact3` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_site` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Vat_Reg` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Bus_Language` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'English',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_business_details`
--

INSERT INTO `tbl_business_details` (`id`, `Bus_Name`, `Bus_Logo_Invoice`, `Bus_Logo_Header`, `Bus_Watermark_Report`, `Bus_Name_Ur`, `Bus_Address`, `Bus_Address_Ur`, `Bus_Contact1`, `Bus_Contact2`, `Bus_Contact3`, `Bus_email`, `Bus_site`, `Bus_Vat_Reg`, `Bus_Language`, `created_at`, `updated_at`) VALUES
(1, 'Educatia Overseas Education Consultancy', NULL, NULL, NULL, 'Educatia Overseas Education Consultancy', 'Mumaz market  Gujranwala', 'Mumaz market  Gujranwala', '0303-0000000', '0303-0000000', NULL, 'educatia@gmail.com', NULL, NULL, 'English', '2025-05-16 05:09:07', '2025-05-16 00:09:07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_calendars`
--

CREATE TABLE `tbl_calendars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cal_user_id` int(11) DEFAULT NULL,
  `cal_branch_id` int(11) DEFAULT NULL,
  `cal_year` varchar(255) DEFAULT NULL,
  `cal_month` varchar(255) DEFAULT NULL,
  `cal_salary_status` varchar(255) DEFAULT NULL,
  `cal_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_candidates`
--

CREATE TABLE `tbl_candidates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cand_form` varchar(225) DEFAULT NULL,
  `cand_so_id` varchar(255) DEFAULT NULL,
  `cand_name` varchar(255) DEFAULT NULL,
  `cand_gender_id` int(11) DEFAULT NULL,
  `cand_pic` varchar(255) DEFAULT NULL,
  `cand_dob` varchar(255) DEFAULT NULL,
  `cand_age` varchar(255) DEFAULT NULL,
  `cand_marital_id` int(11) DEFAULT NULL,
  `cand_take_dep` varchar(255) DEFAULT NULL,
  `cand_bform` varchar(255) DEFAULT NULL,
  `cand_address` varchar(255) DEFAULT NULL,
  `cand_mobile` varchar(255) DEFAULT NULL,
  `cand_email` varchar(255) DEFAULT NULL,
  `cand_dep` varchar(255) DEFAULT NULL,
  `cand_gap` varchar(255) DEFAULT NULL,
  `cand_passport` varchar(255) DEFAULT NULL,
  `cand_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cash_accounts`
--

CREATE TABLE `tbl_cash_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cashac_user_id` int(100) DEFAULT NULL,
  `cashac_branch_id` int(100) DEFAULT NULL,
  `cashac_invoice_no` varchar(100) DEFAULT NULL,
  `cashac_total_bill_amount` varchar(255) DEFAULT NULL,
  `cashac_paid_amount` varchar(255) DEFAULT NULL,
  `cashac_payment_type` varchar(255) DEFAULT NULL,
  `cashac_cashprf_id` int(11) DEFAULT NULL,
  `cashac_payment_method` varchar(255) DEFAULT NULL,
  `cashac_balance` varchar(255) DEFAULT NULL,
  `cashac_date` varchar(255) DEFAULT NULL,
  `cashac_description` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cash_account_profiles`
--

CREATE TABLE `tbl_cash_account_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cashprf_user_id` int(100) DEFAULT NULL,
  `cashprf_branch_id` int(100) DEFAULT NULL,
  `cashprf_store_id` int(100) DEFAULT NULL,
  `cashprf_account_type` varchar(100) DEFAULT 'Cash Account',
  `cashprf_name` varchar(255) DEFAULT NULL,
  `cashprf_address` varchar(255) DEFAULT NULL,
  `cashprf_contact` varchar(255) DEFAULT NULL,
  `cashprf_sec_contact` varchar(255) DEFAULT NULL,
  `cashprf_cnic` varchar(255) DEFAULT NULL,
  `cashprf_short_name` varchar(255) DEFAULT NULL,
  `cashprf_district` varchar(255) DEFAULT NULL,
  `cashprf_sales_tax` varchar(255) DEFAULT NULL,
  `cashprf_bussiness_name` varchar(255) DEFAULT NULL,
  `cashprf_tehsile` varchar(255) DEFAULT NULL,
  `cashprf_email` varchar(255) DEFAULT NULL,
  `cashprf_area_id` varchar(255) DEFAULT NULL,
  `cashprf_registeration_no` varchar(255) DEFAULT NULL,
  `cashprf_ptcl_no1` varchar(255) DEFAULT NULL,
  `cashprf_ptcl_no2` varchar(255) DEFAULT NULL,
  `cashprf_ntn` varchar(255) DEFAULT NULL,
  `cashprf_reg_date` varchar(255) DEFAULT NULL,
  `cashprf_ref_note` varchar(255) DEFAULT NULL,
  `cashprf_fbr_status` varchar(255) DEFAULT NULL,
  `cashprf_status` varchar(255) DEFAULT NULL,
  `cashprf_active_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_cash_account_profiles`
--

INSERT INTO `tbl_cash_account_profiles` (`id`, `cashprf_user_id`, `cashprf_branch_id`, `cashprf_store_id`, `cashprf_account_type`, `cashprf_name`, `cashprf_address`, `cashprf_contact`, `cashprf_sec_contact`, `cashprf_cnic`, `cashprf_short_name`, `cashprf_district`, `cashprf_sales_tax`, `cashprf_bussiness_name`, `cashprf_tehsile`, `cashprf_email`, `cashprf_area_id`, `cashprf_registeration_no`, `cashprf_ptcl_no1`, `cashprf_ptcl_no2`, `cashprf_ntn`, `cashprf_reg_date`, `cashprf_ref_note`, `cashprf_fbr_status`, `cashprf_status`, `cashprf_active_status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 'Cash Account', 'Daily Cash Account\n', 'Delta road street no 1', '0300-0000000', NULL, NULL, NULL, NULL, NULL, 'Daily Cash', NULL, NULL, NULL, 'CASH-1', NULL, NULL, NULL, '2025-03-24', NULL, NULL, 'Y', 'Active', '2025-03-24 01:42:59', '2025-03-24 01:42:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cash_adjustments`
--

CREATE TABLE `tbl_cash_adjustments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `invoice_no` varchar(100) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `transaction_type` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cash_flows`
--

CREATE TABLE `tbl_cash_flows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cf_date` varchar(255) DEFAULT NULL,
  `cf_invoice_no` varchar(255) DEFAULT NULL,
  `cf_party` varchar(255) DEFAULT NULL,
  `cf_type` varchar(255) DEFAULT NULL,
  `cf_total` varchar(255) DEFAULT NULL,
  `cf_cash_in` varchar(255) DEFAULT NULL,
  `cf_cash_out` varchar(255) DEFAULT NULL,
  `cf_balance` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_categories`
--

CREATE TABLE `tbl_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_name` varchar(255) NOT NULL,
  `cat_status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cities`
--

CREATE TABLE `tbl_cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ct_con_id` int(11) DEFAULT NULL,
  `ct_state_id` int(11) DEFAULT NULL,
  `ct_name` varchar(255) DEFAULT NULL,
  `ct_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_companies`
--

CREATE TABLE `tbl_companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `comp_name` varchar(255) NOT NULL,
  `comp_email` varchar(255) NOT NULL,
  `comp_contact` varchar(255) NOT NULL,
  `comp_address` varchar(255) NOT NULL,
  `comp_status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_configure_salaries`
--

CREATE TABLE `tbl_configure_salaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cnfgsal_branch_id` int(11) DEFAULT NULL,
  `cnfgsal_user_id` int(11) DEFAULT NULL,
  `cnfgsal_emp_id` int(11) DEFAULT NULL,
  `cnfgsal_emp_type` varchar(255) DEFAULT NULL,
  `cnfgsal_monthly_salary` varchar(255) DEFAULT NULL,
  `cnfgsal_allowance_amount` varchar(255) DEFAULT NULL,
  `cnfgsal_total_amount` varchar(255) DEFAULT NULL,
  `cnfgsal_attendance_basesalary` varchar(100) DEFAULT NULL,
  `cnfgsal_wef_date` varchar(255) DEFAULT NULL,
  `cnfgsal_wef_status` varchar(100) NOT NULL DEFAULT 'Y',
  `cnfgsal_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_details`
--

CREATE TABLE `tbl_contact_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cont_uni_id` int(11) DEFAULT NULL,
  `cont_con_mngr` varchar(255) DEFAULT NULL,
  `cont_whtsapp` varchar(255) DEFAULT NULL,
  `cont_admsn_team` varchar(255) DEFAULT NULL,
  `cont_fince_dprt` varchar(255) DEFAULT NULL,
  `cont_cmplnce_dprt` varchar(255) DEFAULT NULL,
  `cont_app_tag` varchar(255) DEFAULT NULL,
  `cont_mrkt_team` varchar(255) DEFAULT NULL,
  `cont_brdcst` varchar(255) DEFAULT NULL,
  `cont_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_countries`
--

CREATE TABLE `tbl_countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `con_name` varchar(255) DEFAULT NULL,
  `con_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_courses`
--

CREATE TABLE `tbl_courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `crs_uni_id` int(11) DEFAULT NULL,
  `crs_hot` varchar(255) DEFAULT NULL,
  `crs_pre_mstr` varchar(255) DEFAULT NULL,
  `crs_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customers`
--

CREATE TABLE `tbl_customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cust_name` varchar(255) DEFAULT NULL,
  `cust_address` varchar(255) DEFAULT NULL,
  `cust_contact` varchar(255) DEFAULT NULL,
  `cust_contact_person_one` varchar(100) DEFAULT NULL,
  `cust_contact_person_two` varchar(100) DEFAULT NULL,
  `cust_sec_contact` varchar(225) DEFAULT NULL,
  `cust_third_contact` varchar(225) DEFAULT NULL,
  `cust_cnic` varchar(255) DEFAULT NULL,
  `cust_email` varchar(255) DEFAULT NULL,
  `cust_image` varchar(255) DEFAULT NULL,
  `cust_fathername` varchar(255) DEFAULT NULL,
  `cust_area_id` bigint(255) DEFAULT NULL,
  `cust_status` varchar(255) DEFAULT NULL,
  `cust_type_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_customers`
--

INSERT INTO `tbl_customers` (`id`, `cust_name`, `cust_address`, `cust_contact`, `cust_contact_person_one`, `cust_contact_person_two`, `cust_sec_contact`, `cust_third_contact`, `cust_cnic`, `cust_email`, `cust_image`, `cust_fathername`, `cust_area_id`, `cust_status`, `cust_type_id`, `created_at`, `updated_at`) VALUES
(1, 'walk_in_customer', 'Nill', '0300-0000000', NULL, NULL, NULL, NULL, '00000-0000000-0', NULL, '1658914793.webp', 'Nill', NULL, 'Y', NULL, '2022-07-27 02:39:53', '2022-10-24 07:52:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_accounts`
--

CREATE TABLE `tbl_customer_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `custac_total_bill_amount` varchar(100) DEFAULT NULL,
  `custac_paid_amount` char(100) DEFAULT NULL,
  `custac_payment_type` varchar(255) DEFAULT NULL,
  `custac_invoice_no` varchar(255) DEFAULT NULL,
  `custac_cust_id` int(11) DEFAULT NULL,
  `custac_payment_method` varchar(255) DEFAULT NULL,
  `custac_balance` varchar(100) DEFAULT NULL,
  `custac_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_deadlines`
--

CREATE TABLE `tbl_deadlines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dl_uni_id` int(11) DEFAULT NULL,
  `dl_pw` varchar(255) DEFAULT NULL,
  `dl_ug` varchar(255) DEFAULT NULL,
  `dl_pg` varchar(255) DEFAULT NULL,
  `dl_defrl` varchar(255) DEFAULT NULL,
  `dl_offer_acc` varchar(255) DEFAULT NULL,
  `dl_meetcon` varchar(255) DEFAULT NULL,
  `dl_kira` varchar(255) DEFAULT NULL,
  `dl_agntportal` varchar(255) DEFAULT NULL,
  `dl_compliance` varchar(255) DEFAULT NULL,
  `dl_fee_dep` varchar(255) DEFAULT NULL,
  `dl_credible` varchar(255) DEFAULT NULL,
  `dl_cas_req` varchar(255) DEFAULT NULL,
  `dl_welcom` varchar(255) DEFAULT NULL,
  `dl_cas_issue` varchar(255) DEFAULT NULL,
  `dl_cas_ready` varchar(255) DEFAULT NULL,
  `dl_enroll` varchar(255) DEFAULT NULL,
  `dl_orient` varchar(255) DEFAULT NULL,
  `dl_strt_teach` varchar(255) DEFAULT NULL,
  `dl_lst_arivl` varchar(255) DEFAULT NULL,
  `dl_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_degrees`
--

CREATE TABLE `tbl_degrees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `deg_cand_id` varchar(255) DEFAULT NULL,
  `deg_uni_id` varchar(225) DEFAULT NULL,
  `deg_name` varchar(255) DEFAULT NULL,
  `deg_deglvl_id` int(11) DEFAULT NULL,
  `deg_deglvl_apply_id` int(11) DEFAULT NULL,
  `deg_uni_apply_id` varchar(255) DEFAULT NULL,
  `deg_crs_apply_id` varchar(255) DEFAULT NULL,
  `deg_institute` varchar(255) DEFAULT NULL,
  `deg_comp_year` varchar(255) DEFAULT NULL,
  `deg_intake` varchar(255) DEFAULT NULL,
  `deg_gap_year` varchar(255) DEFAULT NULL,
  `deg_previous` varchar(255) DEFAULT NULL,
  `deg_chkbox` varchar(225) DEFAULT NULL,
  `deg_last` varchar(255) DEFAULT NULL,
  `deg_gap` varchar(255) DEFAULT NULL,
  `deg_pre_percentage` varchar(255) DEFAULT NULL,
  `deg_marks` varchar(255) DEFAULT NULL,
  `deg_totalmarks` varchar(255) DEFAULT NULL,
  `deg_crs` varchar(255) DEFAULT NULL,
  `deg_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_degree_levels`
--

CREATE TABLE `tbl_degree_levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `deglvl_name` varchar(255) DEFAULT NULL,
  `deglvl_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_designations`
--

CREATE TABLE `tbl_designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `des_name` varchar(255) DEFAULT NULL,
  `des_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employees`
--

CREATE TABLE `tbl_employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `emp_des_id` int(11) DEFAULT NULL,
  `emp_name` varchar(255) DEFAULT NULL,
  `emp_address` varchar(255) DEFAULT NULL,
  `emp_contact` varchar(255) DEFAULT NULL,
  `emp_cnic` varchar(255) DEFAULT NULL,
  `emp_email` varchar(255) DEFAULT NULL,
  `emp_fathername` varchar(225) DEFAULT NULL,
  `emp_sec_contact` varchar(225) DEFAULT NULL,
  `emp_third_contact` varchar(225) DEFAULT NULL,
  `emp_contact_person_one` varchar(225) DEFAULT NULL,
  `emp_contact_person_two` varchar(225) DEFAULT NULL,
  `emp_status` varchar(255) DEFAULT NULL,
  `emp_image` varchar(255) DEFAULT NULL,
  `emp_type` varchar(255) DEFAULT NULL,
  `emp_login` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_accounts`
--

CREATE TABLE `tbl_employee_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `empac_emp_id` int(11) DEFAULT NULL,
  `empac_user_id` int(11) DEFAULT NULL,
  `empac_branch_id` int(100) DEFAULT NULL,
  `empac_withdrawl` varchar(255) DEFAULT NULL,
  `empac_income` varchar(255) DEFAULT NULL,
  `empac_payment_type` varchar(100) DEFAULT NULL,
  `empac_note` varchar(255) DEFAULT NULL,
  `empac_invoice_no` varchar(255) DEFAULT NULL,
  `empac_processed_by` varchar(255) DEFAULT NULL,
  `empac_balance` varchar(100) DEFAULT NULL,
  `empac_date` date DEFAULT NULL,
  `empac_salary_status` varchar(255) DEFAULT NULL,
  `empac_description` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_attendances`
--

CREATE TABLE `tbl_employee_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `empatt_emp_id` varchar(255) DEFAULT NULL,
  `empatt_date` varchar(255) DEFAULT NULL,
  `empatt_clockin` varchar(255) DEFAULT NULL,
  `empatt_clockout` varchar(255) DEFAULT NULL,
  `empatt_att_status` varchar(255) DEFAULT NULL,
  `empatt_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_loans`
--

CREATE TABLE `tbl_employee_loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `loan_amount` varchar(255) NOT NULL,
  `loan_back` varchar(100) DEFAULT NULL,
  `remaining_loan` varchar(100) DEFAULT '0',
  `monthlydeduction_amount` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_withdraws`
--

CREATE TABLE `tbl_employee_withdraws` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `withdraw_user_id` int(11) DEFAULT NULL,
  `withdraw_branch_id` int(11) DEFAULT NULL,
  `withdraw_emp_id` int(11) DEFAULT NULL,
  `withdraw_date` varchar(255) DEFAULT NULL,
  `withdraw_reason` varchar(255) DEFAULT NULL,
  `withdraw_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expenditures`
--

CREATE TABLE `tbl_expenditures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expd_account_type` varchar(100) DEFAULT 'Petty Cash Account',
  `expd_user_id` int(100) DEFAULT NULL,
  `expd_title` varchar(255) DEFAULT NULL,
  `expd_address` varchar(255) DEFAULT NULL,
  `expd_contact` varchar(255) DEFAULT NULL,
  `expd_sec_contact` varchar(255) DEFAULT NULL,
  `expd_cnic` varchar(255) DEFAULT NULL,
  `expd_short_name` varchar(255) DEFAULT NULL,
  `expd_district` varchar(255) DEFAULT NULL,
  `expd_sales_tax` varchar(255) DEFAULT NULL,
  `expd_bussiness_name` varchar(255) DEFAULT NULL,
  `expd_tehsile` varchar(255) DEFAULT NULL,
  `expd_email` varchar(255) DEFAULT NULL,
  `expd_area_id` varchar(255) DEFAULT NULL,
  `expd_column_14` varchar(255) DEFAULT NULL,
  `expd_registeration_no` varchar(255) DEFAULT NULL,
  `expd_ptcl_no1` varchar(255) DEFAULT NULL,
  `expd_ptcl_no2` varchar(255) DEFAULT NULL,
  `expd_ntn` varchar(255) DEFAULT NULL,
  `expd_reg_date` varchar(255) DEFAULT NULL,
  `expd_fbr_status` varchar(255) DEFAULT NULL,
  `expd_active_status` varchar(255) DEFAULT NULL,
  `expd_ref_note` text DEFAULT NULL,
  `expd_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_expenditures`
--

INSERT INTO `tbl_expenditures` (`id`, `expd_account_type`, `expd_user_id`, `expd_title`, `expd_address`, `expd_contact`, `expd_sec_contact`, `expd_cnic`, `expd_short_name`, `expd_district`, `expd_sales_tax`, `expd_bussiness_name`, `expd_tehsile`, `expd_email`, `expd_area_id`, `expd_column_14`, `expd_registeration_no`, `expd_ptcl_no1`, `expd_ptcl_no2`, `expd_ntn`, `expd_reg_date`, `expd_fbr_status`, `expd_active_status`, `expd_ref_note`, `expd_status`, `created_at`, `updated_at`) VALUES
(1, 'Expense Account', 2, 'Purchase Account', 'NILL', '0310-0000000', NULL, NULL, 'Purchase Account', 'NILL', NULL, 'Purchase Account', 'NILL', NULL, '1', NULL, 'EXP-5', NULL, NULL, NULL, '2023-10-18', NULL, 'Active', NULL, 'Y', '2023-10-18 05:19:53', '2023-10-18 05:19:53'),
(2, 'Expense Account', 2, 'Labour Account', 'NILL', '0310-0000000', NULL, NULL, 'Labour Account', 'NILL', NULL, 'Labour Account', 'NILL', NULL, '1', NULL, 'EXP-6', NULL, NULL, NULL, '2023-10-18', NULL, 'Active', NULL, 'Y', '2023-10-18 05:20:53', '2023-10-18 05:20:53'),
(3, 'Expense Account', 2, 'Freight Account', 'NILL', '0310-0000000', NULL, NULL, 'Freight Account', 'NILL', NULL, 'Freight Account', 'NILL', NULL, '1', NULL, 'EXP-7', NULL, NULL, NULL, NULL, NULL, 'Active', NULL, 'Y', '2023-10-18 05:21:42', '2023-10-18 05:21:42'),
(4, 'Expense Account', 2, 'Admin Expense Account', 'NILL', '0310-0000000', NULL, NULL, 'Admin Expense Account', 'NILL', NULL, 'Admin Expense Account', 'NILL', NULL, '1\n', NULL, 'EXP-8', NULL, NULL, NULL, NULL, NULL, 'Active', NULL, 'Y', '2023-10-18 05:22:39', '2023-10-18 05:22:39');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expenses`
--

CREATE TABLE `tbl_expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exp_expcat_id` int(11) DEFAULT NULL,
  `exp_amount` varchar(255) DEFAULT NULL,
  `exp_addedby` varchar(255) DEFAULT NULL,
  `exp_desc` varchar(1000) DEFAULT NULL,
  `exp_date` varchar(255) DEFAULT NULL,
  `exp_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expense_accounts`
--

CREATE TABLE `tbl_expense_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expac_user_id` int(100) DEFAULT NULL,
  `expac_branch_id` int(100) DEFAULT NULL,
  `expac_expd_id` int(11) DEFAULT NULL,
  `expac_total_amount` varchar(255) DEFAULT NULL,
  `expac_paid_amount` varchar(255) DEFAULT NULL,
  `expac_balance_amount` varchar(255) DEFAULT NULL,
  `expac_invoice_no` varchar(100) DEFAULT NULL,
  `expac_payment_type` varchar(100) DEFAULT NULL,
  `expac_date` varchar(100) DEFAULT NULL,
  `expac_description` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expense_categories`
--

CREATE TABLE `tbl_expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expcat_name` varchar(255) DEFAULT NULL,
  `expcat_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expense_details`
--

CREATE TABLE `tbl_expense_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `expense_id` int(11) DEFAULT NULL,
  `account_id` int(100) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `invoice_no` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fees`
--

CREATE TABLE `tbl_fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fee_cand_id` varchar(255) DEFAULT NULL,
  `fee_ini_deposit` varchar(255) DEFAULT NULL,
  `fee_total` varchar(255) DEFAULT NULL,
  `fee_enroll` varchar(255) DEFAULT NULL,
  `fee_tillcas` varchar(255) DEFAULT NULL,
  `fee_install_plan` varchar(255) DEFAULT NULL,
  `fee_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fee_scholarships`
--

CREATE TABLE `tbl_fee_scholarships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `feeschlr_uni_id` int(11) DEFAULT NULL,
  `feeschlr_ini_depst` varchar(255) DEFAULT NULL,
  `feeschlr_pymnt` varchar(255) DEFAULT NULL,
  `feeschlr_crs` varchar(255) DEFAULT NULL,
  `feeschlr_finan_term` varchar(255) DEFAULT NULL,
  `feeschlr_ug_crs` varchar(255) DEFAULT NULL,
  `feeschlr_pg_crs` varchar(255) DEFAULT NULL,
  `feeschlr_pak_stu` varchar(255) DEFAULT NULL,
  `feeschlr_pak_mthd` varchar(255) DEFAULT NULL,
  `feeschlr_intslmnt` varchar(255) DEFAULT NULL,
  `feeschlr_refnd` varchar(255) DEFAULT NULL,
  `feeschlr_ackndgmnt` varchar(255) DEFAULT NULL,
  `feeschlr_placment` varchar(255) DEFAULT NULL,
  `feeschlr_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_foundations`
--

CREATE TABLE `tbl_foundations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fd_uni_id` varchar(255) DEFAULT NULL,
  `fd_pro` varchar(255) DEFAULT NULL,
  `fd_ug_pro` varchar(255) DEFAULT NULL,
  `fd_marks` varchar(255) DEFAULT NULL,
  `fd_pre_mstr` varchar(255) DEFAULT NULL,
  `fd_pg_pro` varchar(255) DEFAULT NULL,
  `fd_adppre_mstr` varchar(255) DEFAULT NULL,
  `fd_daepro` varchar(255) DEFAULT NULL,
  `fd_gap` varchar(255) DEFAULT NULL,
  `fd_type` varchar(255) DEFAULT NULL,
  `fd_comexp` varchar(255) DEFAULT NULL,
  `fd_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gaps`
--

CREATE TABLE `tbl_gaps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gap_cand_id` varchar(255) DEFAULT NULL,
  `gap_deg_id` int(11) DEFAULT NULL,
  `gap_lvl` varchar(255) DEFAULT NULL,
  `gap_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_genders`
--

CREATE TABLE `tbl_genders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gender_name` varchar(255) DEFAULT NULL,
  `gender_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_general_ledgers`
--

CREATE TABLE `tbl_general_ledgers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `branch_id` int(100) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `invoice_no` varchar(255) DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `transaction_type` varchar(100) DEFAULT NULL,
  `freight` varchar(255) DEFAULT NULL,
  `debit` varchar(255) DEFAULT NULL,
  `credit` varchar(255) DEFAULT NULL,
  `balance` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_initial_yearones`
--

CREATE TABLE `tbl_initial_yearones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `iy_uni_id` int(11) DEFAULT NULL,
  `iy_acd_req` varchar(255) DEFAULT NULL,
  `iy_min_eng_req` varchar(255) DEFAULT NULL,
  `iy_two_yrs_bach` varchar(255) DEFAULT NULL,
  `iy_acc_two_yrs_bach` varchar(255) DEFAULT NULL,
  `iy_acc_gap` varchar(255) DEFAULT NULL,
  `iy_age_lim` varchar(255) DEFAULT NULL,
  `iy_crs` varchar(255) DEFAULT NULL,
  `iy_pro_crs` varchar(255) DEFAULT NULL,
  `iy_fee_schlr` varchar(255) DEFAULT NULL,
  `iy_a_lvl_entry` varchar(255) DEFAULT NULL,
  `iy_dis_lrng` varchar(255) DEFAULT NULL,
  `iy_acc_dae` varchar(255) DEFAULT NULL,
  `iy_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_intakes`
--

CREATE TABLE `tbl_intakes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `intake_name` varchar(255) DEFAULT NULL,
  `intake_active` varchar(255) DEFAULT NULL,
  `intake_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_intake_dealines`
--

CREATE TABLE `tbl_intake_dealines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ddl_month` varchar(255) DEFAULT NULL,
  `ddl_date` varchar(255) DEFAULT NULL,
  `ddl_uni_id` int(11) DEFAULT NULL,
  `ddl_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inters`
--

CREATE TABLE `tbl_inters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inter_uni_id` varchar(255) DEFAULT NULL,
  `inter_placment` varchar(255) DEFAULT NULL,
  `inter_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_invoice_configs`
--

CREATE TABLE `tbl_invoice_configs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_inv_language` varchar(255) NOT NULL DEFAULT 'English',
  `sale_inv_logo` varchar(255) DEFAULT NULL,
  `size` varchar(100) DEFAULT NULL,
  `price_pos` varchar(225) DEFAULT NULL,
  `qty_pos` varchar(225) DEFAULT NULL,
  `uom_pos` varchar(225) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_invoice_nos`
--

CREATE TABLE `tbl_invoice_nos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inv_stu_form_no` int(11) DEFAULT NULL,
  `inv_uni_form_no` int(11) DEFAULT NULL,
  `inv_invoice_no` int(255) NOT NULL DEFAULT 0,
  `inv_purchase_invoice_no` int(255) NOT NULL DEFAULT 0,
  `inv_order_no` int(11) DEFAULT NULL,
  `inv_custac_invoice_no` int(255) NOT NULL DEFAULT 0,
  `inv_supp_acc_invoice_no` int(255) NOT NULL DEFAULT 0,
  `inv_empac_invoice_no` int(255) NOT NULL DEFAULT 0,
  `inv_sale_return_invoice` int(255) DEFAULT 0,
  `inv_purch_return_invoice` int(255) DEFAULT 0,
  `inv_trading_no` varchar(100) DEFAULT NULL,
  `inv_dispatch_no` varchar(100) DEFAULT NULL,
  `inv_labour_acc_invoice_no` int(100) DEFAULT 0,
  `inv_trans_acc_invoice_no` int(100) DEFAULT 0,
  `inv_cash_reg_no` int(11) DEFAULT NULL,
  `inv_bank_reg_no` int(11) DEFAULT NULL,
  `inv_jv_no` int(11) DEFAULT NULL,
  `inv_expd_reg_no` int(11) DEFAULT NULL,
  `inv_cashreceived_no` int(11) DEFAULT NULL,
  `inv_cashpaid_no` int(11) DEFAULT NULL,
  `inv_bankreceived_no` int(11) DEFAULT NULL,
  `inv_bankpaid_no` int(11) DEFAULT NULL,
  `inv_cashadjustment_no` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_invoice_nos`
--

INSERT INTO `tbl_invoice_nos` (`id`, `inv_stu_form_no`, `inv_uni_form_no`, `inv_invoice_no`, `inv_purchase_invoice_no`, `inv_order_no`, `inv_custac_invoice_no`, `inv_supp_acc_invoice_no`, `inv_empac_invoice_no`, `inv_sale_return_invoice`, `inv_purch_return_invoice`, `inv_trading_no`, `inv_dispatch_no`, `inv_labour_acc_invoice_no`, `inv_trans_acc_invoice_no`, `inv_cash_reg_no`, `inv_bank_reg_no`, `inv_jv_no`, `inv_expd_reg_no`, `inv_cashreceived_no`, `inv_cashpaid_no`, `inv_bankreceived_no`, `inv_bankpaid_no`, `inv_cashadjustment_no`, `created_at`, `updated_at`) VALUES
(1, 45, NULL, 0, 0, NULL, 0, 0, 6, 0, 0, NULL, NULL, 0, 0, 3, 4, 12, 7, NULL, NULL, NULL, NULL, 6, '2025-04-23 06:09:58', '2025-07-08 06:14:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_journal_vouchers`
--

CREATE TABLE `tbl_journal_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jv_invoice_no` varchar(100) DEFAULT NULL,
  `jv_deb_id` int(100) DEFAULT NULL,
  `jv_cred_id` int(100) DEFAULT NULL,
  `jv_deb_role` varchar(100) DEFAULT NULL,
  `jv_cred_role` varchar(100) DEFAULT NULL,
  `jv_date` varchar(255) DEFAULT NULL,
  `jv_transaction_type` varchar(100) DEFAULT NULL,
  `jv_debiter` varchar(100) DEFAULT NULL,
  `jv_crediter` varchar(100) DEFAULT NULL,
  `jv_cash_type` varchar(100) DEFAULT NULL,
  `jv_payment_type` varchar(100) DEFAULT NULL,
  `jv_paymentinstrumentno` varchar(100) DEFAULT NULL,
  `jv_bank` varchar(100) DEFAULT NULL,
  `jv_dep_name` varchar(225) DEFAULT NULL,
  `jv_dep_cnic` varchar(225) DEFAULT NULL,
  `jv_depositer_contact` varchar(100) DEFAULT NULL,
  `jv_branchcode` varchar(100) DEFAULT NULL,
  `jv_description` text DEFAULT NULL,
  `jv_amount` varchar(255) DEFAULT NULL,
  `jv_status` varchar(255) DEFAULT NULL,
  `jv_approval` varchar(100) NOT NULL DEFAULT 'N',
  `jv_expense_status` varchar(100) DEFAULT 'N',
  `jv_user_id` int(11) DEFAULT NULL,
  `jv_branch_id` int(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_language_requirements`
--

CREATE TABLE `tbl_language_requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lang_cand_id` varchar(255) DEFAULT NULL,
  `lang_gap_id` int(11) DEFAULT NULL,
  `lang_type` varchar(255) DEFAULT NULL,
  `lang_ielts` varchar(255) DEFAULT NULL,
  `lang_ieltsRadio` varchar(255) DEFAULT NULL,
  `lang_ieltsBandsInput` varchar(255) DEFAULT NULL,
  `lang_pte` varchar(255) DEFAULT NULL,
  `lang_pteRadio` varchar(255) DEFAULT NULL,
  `lang_pteScoreInput` varchar(255) DEFAULT NULL,
  `lang_oxford` varchar(255) DEFAULT NULL,
  `lang_oxfordRadio` varchar(255) DEFAULT NULL,
  `lang_oxfordScoreInput` varchar(255) DEFAULT NULL,
  `lang_langcert` varchar(255) DEFAULT NULL,
  `lang_langcertRadio` varchar(255) DEFAULT NULL,
  `lang_langcertScoreInput` varchar(255) DEFAULT NULL,
  `lang_othertest` varchar(255) DEFAULT NULL,
  `lang_otherRadio` varchar(255) DEFAULT NULL,
  `lang_otherTestName` varchar(255) DEFAULT NULL,
  `lang_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_language_sub_requirments`
--

CREATE TABLE `tbl_language_sub_requirments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sublang_cand_id` varchar(255) DEFAULT NULL,
  `sublang_lang_id` varchar(255) DEFAULT NULL,
  `sublang_crs` varchar(255) DEFAULT NULL,
  `sublang_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_language_super_sub_requirments`
--

CREATE TABLE `tbl_language_super_sub_requirments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supsublang_cand_id` varchar(255) DEFAULT NULL,
  `supsublang_lang_id` varchar(255) DEFAULT NULL,
  `supsublang_sublang_id` varchar(255) DEFAULT NULL,
  `supsublang_crs` varchar(255) DEFAULT NULL,
  `supsublang_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_language_tests`
--

CREATE TABLE `tbl_language_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `engtst_uni_id` int(11) DEFAULT NULL,
  `engtst_ielts` varchar(255) DEFAULT NULL,
  `engtst_pte` varchar(255) DEFAULT NULL,
  `engtst_ieltsRadio` varchar(255) DEFAULT NULL,
  `engtst_ieltsBandsInput` varchar(255) DEFAULT NULL,
  `engtst_pteRadio` varchar(255) DEFAULT NULL,
  `engtst_pteScoreInput` varchar(255) DEFAULT NULL,
  `engtst_oxford` varchar(255) DEFAULT NULL,
  `engtst_oxfordRadio` varchar(255) DEFAULT NULL,
  `engtst_oxfordScoreInput` varchar(255) DEFAULT NULL,
  `engtst_langcert` varchar(255) DEFAULT NULL,
  `engtst_langcertRadio` varchar(255) DEFAULT NULL,
  `engtst_langcertScoreInput` varchar(255) DEFAULT NULL,
  `engtst_othertest` varchar(255) DEFAULT NULL,
  `engtst_otherRadio` varchar(255) DEFAULT NULL,
  `engtst_otherTestName` varchar(255) DEFAULT NULL,
  `engtst_type` varchar(255) DEFAULT NULL,
  `engtst_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_locations`
--

CREATE TABLE `tbl_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loc_cand_id` varchar(255) DEFAULT NULL,
  `loc_con_id` varchar(255) DEFAULT NULL,
  `loc_state_id` varchar(255) DEFAULT NULL,
  `loc_city_id` varchar(255) DEFAULT NULL,
  `loc_town_id` varchar(255) DEFAULT NULL,
  `loc_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_marital_statuses`
--

CREATE TABLE `tbl_marital_statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `marital_name` varchar(255) DEFAULT NULL,
  `marital_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_modules`
--

CREATE TABLE `tbl_modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mod_name` varchar(255) DEFAULT NULL,
  `mod_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_modules`
--

INSERT INTO `tbl_modules` (`id`, `mod_name`, `mod_status`, `created_at`, `updated_at`) VALUES
(0, 'Search Institute', 'Active', '2024-01-23 05:36:03', '2024-01-23 05:36:03'),
(1, 'Profile', 'Active', '2023-12-19 06:02:28', '2023-12-19 06:02:28'),
(2, 'Institutions', 'Active', '2023-12-19 06:02:28', '2023-12-19 06:02:28'),
(4, 'Payroll', 'Active', '2025-04-22 11:37:54', '2025-04-22 11:37:54'),
(5, 'Attendance', 'Active', '2025-04-26 05:42:47', '2025-04-26 05:42:47'),
(6, 'Human Resource', 'Active', '2025-05-20 10:48:54', '2025-05-20 10:48:54'),
(7, 'Settings', 'Active', '2025-05-20 10:48:54', '2025-05-20 10:48:54'),
(8, 'Expenses', 'Active', '2025-04-22 06:41:05', '2025-04-22 06:41:05'),
(9, 'Accounts', 'Active', '2025-04-22 05:30:33', '2025-04-22 05:30:33'),
(10, 'Reports', 'Active', '2025-05-20 10:52:23', '2025-05-20 10:52:23'),
(11, 'System Users', 'Active', '2023-12-19 06:02:28', '2023-12-19 06:02:28'),
(12, 'Configurations', 'Active', '2023-12-19 06:02:28', '2023-12-19 06:02:28');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_moi_accepts`
--

CREATE TABLE `tbl_moi_accepts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `moi_uni_id` int(11) DEFAULT NULL,
  `moi_type` varchar(255) DEFAULT NULL,
  `moi_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pathways`
--

CREATE TABLE `tbl_pathways` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pw_uni_id` int(11) DEFAULT NULL,
  `pw_pro` varchar(255) DEFAULT NULL,
  `pw_ug_pro` varchar(255) DEFAULT NULL,
  `pw_marks` varchar(255) DEFAULT NULL,
  `pw_pre_mstr` varchar(255) DEFAULT NULL,
  `pw_pg_pro` varchar(255) DEFAULT NULL,
  `pw_adppre_mstr` varchar(255) DEFAULT NULL,
  `pw_daepro` varchar(255) DEFAULT NULL,
  `pw_gap` varchar(255) DEFAULT NULL,
  `pw_comexp` varchar(255) DEFAULT NULL,
  `pw_type` varchar(255) DEFAULT NULL,
  `pw_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pathway_questions`
--

CREATE TABLE `tbl_pathway_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pwqstn_uni_id` int(11) DEFAULT NULL,
  `pwqstn_ify` varchar(255) DEFAULT NULL,
  `pwqstn_acdmc_requirment` varchar(255) DEFAULT NULL,
  `pwqstn_min_req` varchar(255) DEFAULT NULL,
  `pwqstn_acdmc_req_ify` varchar(255) DEFAULT NULL,
  `pwqstn_acdmc_req` varchar(255) DEFAULT NULL,
  `pwqstn_gap_ify` varchar(255) DEFAULT NULL,
  `pwqstn_age_ify` varchar(255) DEFAULT NULL,
  `pwqstn_crs_ify` varchar(255) DEFAULT NULL,
  `pwqstn_pro_crs` varchar(255) DEFAULT NULL,
  `pwqstn_fee_schlr_ify` varchar(255) DEFAULT NULL,
  `pwqstn_accpt_dae` varchar(255) DEFAULT NULL,
  `pwqstn_entry_ify` varchar(255) DEFAULT NULL,
  `pwqstn_distnce_learning` varchar(255) DEFAULT NULL,
  `pwqstn_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment_types`
--

CREATE TABLE `tbl_payment_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(100) DEFAULT NULL,
  `reg_no` varchar(255) NOT NULL,
  `type_name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_postgraduates`
--

CREATE TABLE `tbl_postgraduates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pg_uni_id` int(11) DEFAULT NULL,
  `pg_lvl_six` varchar(255) DEFAULT NULL,
  `pg_lvl_five` varchar(255) DEFAULT NULL,
  `pg_bachmas_pro` varchar(255) DEFAULT NULL,
  `pg_gap` varchar(255) DEFAULT NULL,
  `pg_dis_learn` varchar(255) DEFAULT NULL,
  `pg_placment` varchar(255) DEFAULT NULL,
  `pg_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pre_sessionals`
--

CREATE TABLE `tbl_pre_sessionals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `presess_uni_id` int(11) DEFAULT NULL,
  `presess_ug_pg` varchar(255) DEFAULT NULL,
  `presess_non_selt` varchar(255) DEFAULT NULL,
  `presess_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_process_applications`
--

CREATE TABLE `tbl_process_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `process_cand_id` int(11) NOT NULL,
  `process_con_id` int(11) DEFAULT NULL,
  `process_uni_id` int(11) DEFAULT NULL,
  `process_crs_id` int(11) DEFAULT NULL,
  `process_status` varchar(255) DEFAULT NULL,
  `process_notes` varchar(255) DEFAULT NULL,
  `process_date` date DEFAULT NULL,
  `process_by` varchar(225) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_p_m_p_s`
--

CREATE TABLE `tbl_p_m_p_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pmp_uni_id` int(11) DEFAULT NULL,
  `pmp_ofr_sngl` varchar(255) DEFAULT NULL,
  `pmp_acdm_req` varchar(255) DEFAULT NULL,
  `pmp_two_yrs_bach_mstr` varchar(255) DEFAULT NULL,
  `pmp_min_req` varchar(255) DEFAULT NULL,
  `pmp_age_lim` varchar(255) DEFAULT NULL,
  `pmp_gap_lim` varchar(255) DEFAULT NULL,
  `pmp_eng_tst` varchar(255) DEFAULT NULL,
  `pmp_svn_lvl_diploma` varchar(255) DEFAULT NULL,
  `pmp_five_lvl_diploma` varchar(225) DEFAULT NULL,
  `pmp_dis_lrng` varchar(255) DEFAULT NULL,
  `pmp_fee_schlr` varchar(255) DEFAULT NULL,
  `pmp_crs` varchar(255) DEFAULT NULL,
  `pmp_pro_crs` varchar(255) DEFAULT NULL,
  `pmp_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_roles`
--

CREATE TABLE `tbl_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(255) DEFAULT NULL,
  `role_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_roles`
--

INSERT INTO `tbl_roles` (`id`, `role_name`, `role_status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'Y', '2023-12-19 00:50:31', '2023-12-19 00:50:31'),
(2, 'Admin', 'Y', '2023-12-27 00:39:00', '2023-12-27 00:39:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_scholarships`
--

CREATE TABLE `tbl_scholarships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `schlr_uni_id` int(100) DEFAULT NULL,
  `schlr_name` varchar(255) DEFAULT NULL,
  `schlr_type` varchar(255) DEFAULT NULL,
  `schlr_amount` varchar(255) DEFAULT NULL,
  `schlr_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_states`
--

CREATE TABLE `tbl_states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `st_con_id` int(11) DEFAULT NULL,
  `st_name` varchar(255) DEFAULT NULL,
  `st_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student_documents`
--

CREATE TABLE `tbl_student_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doc_cand_id` int(11) DEFAULT NULL,
  `doc_name1` varchar(255) DEFAULT NULL,
  `doc_file1` varchar(255) DEFAULT NULL,
  `doc_name2` varchar(255) DEFAULT NULL,
  `doc_file2` varchar(255) DEFAULT NULL,
  `doc_name3` varchar(255) DEFAULT NULL,
  `doc_file3` varchar(255) DEFAULT NULL,
  `doc_name4` varchar(255) DEFAULT NULL,
  `doc_file4` varchar(255) DEFAULT NULL,
  `doc_name5` varchar(255) DEFAULT NULL,
  `doc_file5` varchar(255) DEFAULT NULL,
  `doc_name6` varchar(255) DEFAULT NULL,
  `doc_file6` varchar(255) DEFAULT NULL,
  `doc_name7` varchar(255) DEFAULT NULL,
  `doc_file7` varchar(255) DEFAULT NULL,
  `doc_name8` varchar(255) DEFAULT NULL,
  `doc_file8` varchar(255) DEFAULT NULL,
  `doc_name9` varchar(255) DEFAULT NULL,
  `doc_file9` varchar(255) DEFAULT NULL,
  `doc_name10` varchar(255) DEFAULT NULL,
  `doc_file10` varchar(255) DEFAULT NULL,
  `doc_name11` varchar(255) DEFAULT NULL,
  `doc_file11` varchar(255) DEFAULT NULL,
  `doc_name12` varchar(255) DEFAULT NULL,
  `doc_file12` varchar(255) DEFAULT NULL,
  `doc_name13` varchar(255) DEFAULT NULL,
  `doc_file13` varchar(255) DEFAULT NULL,
  `doc_name14` varchar(255) DEFAULT NULL,
  `doc_file14` varchar(255) DEFAULT NULL,
  `doc_name15` varchar(255) DEFAULT NULL,
  `doc_file15` varchar(255) DEFAULT NULL,
  `doc_name16` varchar(255) DEFAULT NULL,
  `doc_file16` varchar(255) DEFAULT NULL,
  `doc_name17` varchar(255) DEFAULT NULL,
  `doc_file17` varchar(255) DEFAULT NULL,
  `doc_name18` varchar(255) DEFAULT NULL,
  `doc_file18` varchar(255) DEFAULT NULL,
  `doc_name19` varchar(255) DEFAULT NULL,
  `doc_file19` varchar(255) DEFAULT NULL,
  `doc_name20` varchar(255) DEFAULT NULL,
  `doc_file20` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sub_gaps`
--

CREATE TABLE `tbl_sub_gaps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subgap_cand_id` varchar(255) DEFAULT NULL,
  `subgap_gap_id` varchar(255) DEFAULT NULL,
  `subgap_lvl` varchar(255) DEFAULT NULL,
  `subgap_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sub_modules`
--

CREATE TABLE `tbl_sub_modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `smod_mod_id` int(11) DEFAULT NULL,
  `smod_name` varchar(255) DEFAULT NULL,
  `smod_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_sub_modules`
--

INSERT INTO `tbl_sub_modules` (`id`, `smod_mod_id`, `smod_name`, `smod_status`, `created_at`, `updated_at`) VALUES
(6, 1, 'Students', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(7, 6, 'Employees', 'Active', '2025-04-23 05:37:59', '2025-04-23 05:37:59'),
(8, NULL, 'University Features', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(9, 1, 'Expense Account', 'Active', '2024-01-24 07:12:16', '2024-01-24 07:12:16'),
(10, 12, 'Business Variables', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(11, 4, 'Configure Salary', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(14, 4, 'Calendar', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(15, 4, 'Salary Cycle', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(16, 6, 'Employee Withdraw', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(17, 5, 'All Employee Attendance', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(18, 5, 'Employee Attendance List', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(19, 2, 'Search Institutions', 'Active', '0000-00-00 00:00:00', '2023-12-19 06:07:32'),
(20, 2, 'Degree Programs', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(21, 9, 'Approved Payments', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(22, NULL, 'Sale Return List', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(23, NULL, 'Cash Close', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(24, NULL, 'Purchase/Add Stock', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(25, NULL, 'Purchase List', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(26, NULL, 'Purchase Return', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(27, NULL, 'Purchase Return List', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(28, 8, 'Expense Categories', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(29, 8, 'Manage Expenses', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(30, 9, 'Student Account', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(31, 9, 'Employee Account', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(32, 9, 'Cash Account', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(33, 9, 'Bank Account', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(34, 9, 'Payment', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(35, 9, 'Payments List', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(36, 9, 'Cancelled Payments', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(37, 1, 'Cash Account', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(38, 1, 'Bank Account', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(42, 10, 'Business Capital', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(43, 10, 'Student Balances', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(44, 10, 'Profit Loss Report', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(45, 10, 'Profile', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(46, 10, 'Expense Report', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(47, 10, 'General Ledger', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(48, 7, 'Edit Profile', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(49, NULL, 'Day Book', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(50, 11, 'Users', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(51, 11, 'Roles', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(57, 7, 'Password Reset', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(60, 12, 'Access Control', 'Active', '2023-12-19 06:07:32', '2023-12-19 06:07:32'),
(62, 2, 'Institutes', 'Active', NULL, NULL),
(64, 12, 'Country', 'Active', '2023-12-28 07:57:07', '2023-12-28 07:57:07'),
(66, 12, 'State', 'Active', '2023-12-30 04:50:06', '2023-12-30 04:50:06'),
(68, 12, 'City', 'Active', '2023-12-30 05:27:51', '2023-12-30 05:27:51'),
(70, 12, 'Town', 'Active', '2024-01-01 11:36:13', '2024-01-01 11:36:13'),
(72, 2, 'Branch', 'Active', '2024-01-02 07:33:52', '2024-01-02 07:33:52'),
(76, 2, 'Scholarship', 'Active', '2024-01-09 10:50:14', '2024-01-09 10:50:14'),
(77, 2, 'Degree', 'Active', '2025-04-07 09:08:55', '2025-04-07 09:53:24'),
(78, 2, 'Course', 'Active', '2025-04-09 05:14:48', '2025-04-09 05:14:48'),
(79, 12, 'Designation', 'Active', '2025-04-24 10:52:14', '2025-04-24 10:52:14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_super_sub_gaps`
--

CREATE TABLE `tbl_super_sub_gaps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supsubgap_cand_id` varchar(255) DEFAULT NULL,
  `supsubgap_gap_id` varchar(255) DEFAULT NULL,
  `supsubgap_subgap_id` varchar(255) DEFAULT NULL,
  `supsubgap_lvl` varchar(255) DEFAULT NULL,
  `supsubgap_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_super_visors`
--

CREATE TABLE `tbl_super_visors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sup_name` varchar(255) DEFAULT NULL,
  `sup_cnic` varchar(255) DEFAULT NULL,
  `sup_address` varchar(255) DEFAULT NULL,
  `sup_contact` varchar(255) DEFAULT NULL,
  `sup_email` varchar(255) DEFAULT NULL,
  `sup_contact_person_one` varchar(255) DEFAULT NULL,
  `sup_contact_person_two` varchar(255) DEFAULT NULL,
  `sup_sec_contact` varchar(255) DEFAULT NULL,
  `sup_third_contact` varchar(255) DEFAULT NULL,
  `sup_image` varchar(255) DEFAULT NULL,
  `sup_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tagging_agenttransfers`
--

CREATE TABLE `tbl_tagging_agenttransfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_uni_id` int(11) DEFAULT NULL,
  `tag_trans` varchar(255) DEFAULT NULL,
  `tag_agnt_trans` varchar(255) DEFAULT NULL,
  `tag_trans_frm` varchar(255) DEFAULT NULL,
  `tag_trans_gudlne` varchar(255) DEFAULT NULL,
  `tag_trans_dlne` varchar(255) DEFAULT NULL,
  `tag_trans_time` varchar(255) DEFAULT NULL,
  `tag_prsnl_email` varchar(255) DEFAULT NULL,
  `tag_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_temp_expense_details`
--

CREATE TABLE `tbl_temp_expense_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tempexpd_user_id` int(11) DEFAULT NULL,
  `tempexpd_branch_id` int(11) DEFAULT NULL,
  `tempexpd_exp_id` int(11) DEFAULT NULL,
  `tempexpd_acc_id` int(100) DEFAULT NULL,
  `tempexpd_role` varchar(100) DEFAULT NULL,
  `tempexpd_invoice_no` varchar(255) DEFAULT NULL,
  `tempexpd_description` varchar(255) DEFAULT NULL,
  `tempexpd_amount` varchar(255) DEFAULT NULL,
  `tempexpd_status` varchar(255) DEFAULT NULL,
  `tempexpd_approval` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_temp_journal_vouchers`
--

CREATE TABLE `tbl_temp_journal_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tempjv_invoice_no` varchar(255) DEFAULT NULL,
  `tempjv_date` varchar(255) DEFAULT NULL,
  `tempjv_transaction_type` varchar(255) DEFAULT NULL,
  `tempjv_debiter` varchar(255) DEFAULT NULL,
  `tempjv_crediter` varchar(255) DEFAULT NULL,
  `tempjv_deb_id` int(11) DEFAULT NULL,
  `tempjv_cred_id` int(11) DEFAULT NULL,
  `tempjv_cash_type` varchar(255) DEFAULT NULL,
  `tempjv_payment_type` varchar(255) DEFAULT NULL,
  `tempjv_deb_role` varchar(255) DEFAULT NULL,
  `tempjv_cred_role` varchar(255) DEFAULT NULL,
  `tempjv_paymentinstrumentno` varchar(255) DEFAULT NULL,
  `tempjv_bank` varchar(255) DEFAULT NULL,
  `tempjv_dep_name` varchar(255) DEFAULT NULL,
  `tempjv_dep_cnic` varchar(255) DEFAULT NULL,
  `tempjv_depositer_contact` varchar(255) DEFAULT NULL,
  `tempjv_branchcode` varchar(255) DEFAULT NULL,
  `tempjv_description` varchar(255) DEFAULT NULL,
  `tempjv_amount` varchar(255) DEFAULT NULL,
  `tempjv_status` varchar(255) DEFAULT NULL,
  `tempjv_user_id` int(11) DEFAULT NULL,
  `tempjv_branch_id` int(100) DEFAULT NULL,
  `tempjv_approval` varchar(255) NOT NULL DEFAULT 'N',
  `tempjv_cancel_status` varchar(255) DEFAULT 'N',
  `tempjv_cancel_reason` varchar(255) DEFAULT NULL,
  `tempjv_cancel_date` varchar(255) DEFAULT NULL,
  `tempjv_cancel_user_id` int(100) DEFAULT NULL,
  `tempjv_expense_status` varchar(100) DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_topups`
--

CREATE TABLE `tbl_topups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topup_uni_id` varchar(255) DEFAULT NULL,
  `topup_pro` varchar(255) DEFAULT NULL,
  `topup_ug_pro` varchar(255) DEFAULT NULL,
  `topup_marks` varchar(255) DEFAULT NULL,
  `topup_pre_mstr` varchar(255) DEFAULT NULL,
  `topup_pg_pro` varchar(255) DEFAULT NULL,
  `topup_adppre_mstr` varchar(255) DEFAULT NULL,
  `topup_daepro` varchar(255) DEFAULT NULL,
  `topup_gap` varchar(255) DEFAULT NULL,
  `topup_type` varchar(255) DEFAULT NULL,
  `topup_comexp` varchar(255) DEFAULT NULL,
  `topup_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_towns`
--

CREATE TABLE `tbl_towns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `town_con_id` int(11) DEFAULT NULL,
  `town_state_id` int(11) DEFAULT NULL,
  `town_city_id` int(11) DEFAULT NULL,
  `town_name` varchar(255) DEFAULT NULL,
  `town_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_types`
--

CREATE TABLE `tbl_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_name` varchar(255) DEFAULT NULL,
  `type_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_undergraduates`
--

CREATE TABLE `tbl_undergraduates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ug_uni_id` int(11) DEFAULT NULL,
  `ug_hssc` varchar(255) DEFAULT NULL,
  `ug_marks` varchar(255) DEFAULT NULL,
  `ug_bach_deg` varchar(255) DEFAULT NULL,
  `ug_dis_learn` varchar(255) DEFAULT NULL,
  `ug_gap` varchar(255) DEFAULT NULL,
  `ug_dae` varchar(255) DEFAULT NULL,
  `ug_credit_trans` varchar(255) DEFAULT NULL,
  `ug_topup` varchar(255) DEFAULT NULL,
  `ug_topup_req` varchar(255) DEFAULT NULL,
  `ug_placment` varchar(255) DEFAULT NULL,
  `ug_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_universities`
--

CREATE TABLE `tbl_universities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uni_con_id` int(11) DEFAULT NULL,
  `uni_state_id` int(11) DEFAULT NULL,
  `uni_city_id` int(11) DEFAULT NULL,
  `uni_town_id` int(11) DEFAULT NULL,
  `uni_name` varchar(255) DEFAULT NULL,
  `uni_address` varchar(255) DEFAULT NULL,
  `uni_rej_points` varchar(255) DEFAULT NULL,
  `uni_branch_camp` varchar(255) DEFAULT NULL,
  `uni_haveCampus` varchar(255) DEFAULT NULL,
  `uni_main_camp` varchar(255) DEFAULT NULL,
  `uni_intake` varchar(255) DEFAULT NULL,
  `uni_rank` varchar(255) DEFAULT NULL,
  `uni_jan_courses` varchar(255) DEFAULT NULL,
  `uni_agent_portal` varchar(255) DEFAULT NULL,
  `uni_comp_exp` varchar(255) DEFAULT NULL,
  `uni_def_process` varchar(255) DEFAULT NULL,
  `uni_pg_deg` varchar(255) DEFAULT NULL,
  `uni_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_university_courses`
--

CREATE TABLE `tbl_university_courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `crs_uni_id` varchar(255) DEFAULT NULL,
  `crs_type_id` int(11) DEFAULT NULL,
  `crs_deglvl_id` int(11) DEFAULT NULL,
  `crs_name` varchar(255) DEFAULT NULL,
  `crs_fee` varchar(255) DEFAULT NULL,
  `crs_duration` varchar(255) DEFAULT NULL,
  `crs_intake_id` int(11) DEFAULT NULL,
  `crs_topup` varchar(255) DEFAULT NULL,
  `crs_foundation` varchar(255) DEFAULT NULL,
  `crs_if_ug` varchar(255) DEFAULT NULL,
  `crs_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_uni_features`
--

CREATE TABLE `tbl_uni_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uni_type_id` int(11) DEFAULT NULL,
  `uni_criteria` varchar(255) DEFAULT NULL,
  `uni_branch_camp` varchar(255) DEFAULT NULL,
  `uni_main_camp` varchar(255) DEFAULT NULL,
  `uni_intake` varchar(255) DEFAULT NULL,
  `uni_rank` varchar(255) DEFAULT NULL,
  `uni_jan_courses` varchar(255) DEFAULT NULL,
  `uni_agent_portal` varchar(255) DEFAULT NULL,
  `uni_comp_exp` varchar(255) DEFAULT NULL,
  `uni_def_process` varchar(255) DEFAULT NULL,
  `uni_pg_deg` varchar(255) DEFAULT NULL,
  `uni_crs_id` varchar(255) DEFAULT NULL,
  `uni_schlr_id` int(255) DEFAULT NULL,
  `uni_crs_deg_id` varchar(255) DEFAULT NULL,
  `uni_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_profiles`
--

CREATE TABLE `tbl_user_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usrprf_account_type` varchar(100) DEFAULT NULL,
  `usrprf_user_id` int(100) DEFAULT NULL,
  `usrprf_type_id` int(11) DEFAULT NULL,
  `usrprf_name` varchar(255) DEFAULT NULL,
  `usrprf_contact` varchar(255) DEFAULT NULL,
  `usrprf_cnic` varchar(255) DEFAULT NULL,
  `usrprf_user_status` varchar(255) DEFAULT NULL,
  `usrprf_role` varchar(255) DEFAULT NULL,
  `usrprf_active_status` varchar(100) DEFAULT 'Y',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_user_profiles`
--

INSERT INTO `tbl_user_profiles` (`id`, `usrprf_account_type`, `usrprf_user_id`, `usrprf_type_id`, `usrprf_name`, `usrprf_contact`, `usrprf_cnic`, `usrprf_user_status`, `usrprf_role`, `usrprf_active_status`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 1, 'walk_in_customer', '00000000000', '0000-0000000-0', 'Hybrid', 'Customer', 'N', NULL, NULL),
(2, 'Expense Account', NULL, 1, 'Purchase Account', '0310-0000000', NULL, 'Hybrid', 'Expense Account', 'Y', '2024-02-06 07:45:55', '2024-02-06 07:45:55'),
(3, 'Expense Account', NULL, 2, 'Labour Account', '0310-0000000', NULL, 'Hybrid', 'Expense Account', 'Y', '2024-02-06 07:50:47', '2024-02-06 07:50:47'),
(4, 'Expense Account', NULL, 3, 'Freight Account', '0310-0000000', NULL, 'Hybrid', 'Expense Account', 'Y', '2024-02-06 07:52:24', '2024-02-06 07:52:24'),
(5, 'Expense Account', NULL, 4, 'Admin Expense Account', '0310-0000000', NULL, 'Hybrid', 'Expense Account', 'Y', '2024-02-06 07:54:31', '2024-02-06 07:54:31'),
(6, 'Cash Account', NULL, 1, 'Daily Cash', NULL, NULL, 'Hybrid', 'Cash Account', 'Y', '2024-02-06 23:28:06', '2024-02-06 23:28:06'),
(7, NULL, NULL, 1, 'Counter Sale', NULL, NULL, 'Hybrid', 'Revenue Account', 'N', '2024-02-06 23:33:57', '2024-02-06 23:33:57'),
(8, NULL, NULL, 2, 'Sales', NULL, NULL, 'Hybrid', 'Revenue Account', 'N', '2024-02-06 23:37:21', '2024-02-06 23:37:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `area` varchar(50) DEFAULT NULL,
  `cnic` varchar(100) DEFAULT NULL,
  `pic` varchar(100) DEFAULT NULL,
  `user_status` varchar(100) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contact`, `area`, `cnic`, `pic`, `user_status`, `role`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(2, 'Technic Mentors', 'admin@gmail.com', '0300-0000000', NULL, '00000-0000000-0', '1657783643.png', 'Y', 'Admin', NULL, '$2y$10$wMKlfKeaeI4WqtGE3JgNg.5H5mwSfESg8p/7D0yym2EkTpTF6HMLm', NULL, NULL, NULL, NULL, NULL, NULL, '2022-08-11 22:03:42', '2025-05-09 06:47:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tbl_access_controls`
--
ALTER TABLE `tbl_access_controls`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_accommodations`
--
ALTER TABLE `tbl_accommodations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_additional_infos`
--
ALTER TABLE `tbl_additional_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_application_processings`
--
ALTER TABLE `tbl_application_processings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_banks`
--
ALTER TABLE `tbl_banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_bank_accounts`
--
ALTER TABLE `tbl_bank_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_bank_profiles`
--
ALTER TABLE `tbl_bank_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_branches`
--
ALTER TABLE `tbl_branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_business_details`
--
ALTER TABLE `tbl_business_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_calendars`
--
ALTER TABLE `tbl_calendars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_candidates`
--
ALTER TABLE `tbl_candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cash_accounts`
--
ALTER TABLE `tbl_cash_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cash_account_profiles`
--
ALTER TABLE `tbl_cash_account_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cash_adjustments`
--
ALTER TABLE `tbl_cash_adjustments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cash_flows`
--
ALTER TABLE `tbl_cash_flows`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_categories`
--
ALTER TABLE `tbl_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cities`
--
ALTER TABLE `tbl_cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_companies`
--
ALTER TABLE `tbl_companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_configure_salaries`
--
ALTER TABLE `tbl_configure_salaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact_details`
--
ALTER TABLE `tbl_contact_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_countries`
--
ALTER TABLE `tbl_countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_courses`
--
ALTER TABLE `tbl_courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_customers`
--
ALTER TABLE `tbl_customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_customer_accounts`
--
ALTER TABLE `tbl_customer_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_deadlines`
--
ALTER TABLE `tbl_deadlines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_degrees`
--
ALTER TABLE `tbl_degrees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_degree_levels`
--
ALTER TABLE `tbl_degree_levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_designations`
--
ALTER TABLE `tbl_designations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_employees`
--
ALTER TABLE `tbl_employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_employee_accounts`
--
ALTER TABLE `tbl_employee_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_employee_attendances`
--
ALTER TABLE `tbl_employee_attendances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_employee_loans`
--
ALTER TABLE `tbl_employee_loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_employee_withdraws`
--
ALTER TABLE `tbl_employee_withdraws`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expenditures`
--
ALTER TABLE `tbl_expenditures`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expenses`
--
ALTER TABLE `tbl_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expense_accounts`
--
ALTER TABLE `tbl_expense_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expense_categories`
--
ALTER TABLE `tbl_expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expense_details`
--
ALTER TABLE `tbl_expense_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_fees`
--
ALTER TABLE `tbl_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_fee_scholarships`
--
ALTER TABLE `tbl_fee_scholarships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_foundations`
--
ALTER TABLE `tbl_foundations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_gaps`
--
ALTER TABLE `tbl_gaps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_genders`
--
ALTER TABLE `tbl_genders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_general_ledgers`
--
ALTER TABLE `tbl_general_ledgers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_initial_yearones`
--
ALTER TABLE `tbl_initial_yearones`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_intakes`
--
ALTER TABLE `tbl_intakes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_intake_dealines`
--
ALTER TABLE `tbl_intake_dealines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_inters`
--
ALTER TABLE `tbl_inters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_invoice_configs`
--
ALTER TABLE `tbl_invoice_configs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_invoice_nos`
--
ALTER TABLE `tbl_invoice_nos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_journal_vouchers`
--
ALTER TABLE `tbl_journal_vouchers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_language_requirements`
--
ALTER TABLE `tbl_language_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_language_sub_requirments`
--
ALTER TABLE `tbl_language_sub_requirments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_language_super_sub_requirments`
--
ALTER TABLE `tbl_language_super_sub_requirments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_language_tests`
--
ALTER TABLE `tbl_language_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_locations`
--
ALTER TABLE `tbl_locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_marital_statuses`
--
ALTER TABLE `tbl_marital_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_modules`
--
ALTER TABLE `tbl_modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_moi_accepts`
--
ALTER TABLE `tbl_moi_accepts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pathways`
--
ALTER TABLE `tbl_pathways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pathway_questions`
--
ALTER TABLE `tbl_pathway_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_payment_types`
--
ALTER TABLE `tbl_payment_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_postgraduates`
--
ALTER TABLE `tbl_postgraduates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pre_sessionals`
--
ALTER TABLE `tbl_pre_sessionals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_process_applications`
--
ALTER TABLE `tbl_process_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_p_m_p_s`
--
ALTER TABLE `tbl_p_m_p_s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_scholarships`
--
ALTER TABLE `tbl_scholarships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_states`
--
ALTER TABLE `tbl_states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_student_documents`
--
ALTER TABLE `tbl_student_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sub_gaps`
--
ALTER TABLE `tbl_sub_gaps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sub_modules`
--
ALTER TABLE `tbl_sub_modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_super_sub_gaps`
--
ALTER TABLE `tbl_super_sub_gaps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_super_visors`
--
ALTER TABLE `tbl_super_visors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_tagging_agenttransfers`
--
ALTER TABLE `tbl_tagging_agenttransfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_temp_expense_details`
--
ALTER TABLE `tbl_temp_expense_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_temp_journal_vouchers`
--
ALTER TABLE `tbl_temp_journal_vouchers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_topups`
--
ALTER TABLE `tbl_topups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_towns`
--
ALTER TABLE `tbl_towns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_types`
--
ALTER TABLE `tbl_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_undergraduates`
--
ALTER TABLE `tbl_undergraduates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_universities`
--
ALTER TABLE `tbl_universities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_university_courses`
--
ALTER TABLE `tbl_university_courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_uni_features`
--
ALTER TABLE `tbl_uni_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user_profiles`
--
ALTER TABLE `tbl_user_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_access_controls`
--
ALTER TABLE `tbl_access_controls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1630;

--
-- AUTO_INCREMENT for table `tbl_accommodations`
--
ALTER TABLE `tbl_accommodations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_additional_infos`
--
ALTER TABLE `tbl_additional_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_application_processings`
--
ALTER TABLE `tbl_application_processings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_banks`
--
ALTER TABLE `tbl_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_bank_accounts`
--
ALTER TABLE `tbl_bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_bank_profiles`
--
ALTER TABLE `tbl_bank_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_branches`
--
ALTER TABLE `tbl_branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_business_details`
--
ALTER TABLE `tbl_business_details`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_calendars`
--
ALTER TABLE `tbl_calendars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_candidates`
--
ALTER TABLE `tbl_candidates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cash_accounts`
--
ALTER TABLE `tbl_cash_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cash_account_profiles`
--
ALTER TABLE `tbl_cash_account_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_cash_adjustments`
--
ALTER TABLE `tbl_cash_adjustments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cash_flows`
--
ALTER TABLE `tbl_cash_flows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_categories`
--
ALTER TABLE `tbl_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cities`
--
ALTER TABLE `tbl_cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_companies`
--
ALTER TABLE `tbl_companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_configure_salaries`
--
ALTER TABLE `tbl_configure_salaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_contact_details`
--
ALTER TABLE `tbl_contact_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_countries`
--
ALTER TABLE `tbl_countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_courses`
--
ALTER TABLE `tbl_courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_customers`
--
ALTER TABLE `tbl_customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=960;

--
-- AUTO_INCREMENT for table `tbl_customer_accounts`
--
ALTER TABLE `tbl_customer_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_deadlines`
--
ALTER TABLE `tbl_deadlines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_degrees`
--
ALTER TABLE `tbl_degrees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_degree_levels`
--
ALTER TABLE `tbl_degree_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_designations`
--
ALTER TABLE `tbl_designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_employees`
--
ALTER TABLE `tbl_employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_employee_accounts`
--
ALTER TABLE `tbl_employee_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_employee_attendances`
--
ALTER TABLE `tbl_employee_attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_employee_loans`
--
ALTER TABLE `tbl_employee_loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_employee_withdraws`
--
ALTER TABLE `tbl_employee_withdraws`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_expenditures`
--
ALTER TABLE `tbl_expenditures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `tbl_expenses`
--
ALTER TABLE `tbl_expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_expense_accounts`
--
ALTER TABLE `tbl_expense_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_expense_categories`
--
ALTER TABLE `tbl_expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_expense_details`
--
ALTER TABLE `tbl_expense_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_fees`
--
ALTER TABLE `tbl_fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_fee_scholarships`
--
ALTER TABLE `tbl_fee_scholarships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_foundations`
--
ALTER TABLE `tbl_foundations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_gaps`
--
ALTER TABLE `tbl_gaps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_genders`
--
ALTER TABLE `tbl_genders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_general_ledgers`
--
ALTER TABLE `tbl_general_ledgers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_initial_yearones`
--
ALTER TABLE `tbl_initial_yearones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_intakes`
--
ALTER TABLE `tbl_intakes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_intake_dealines`
--
ALTER TABLE `tbl_intake_dealines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_inters`
--
ALTER TABLE `tbl_inters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_invoice_configs`
--
ALTER TABLE `tbl_invoice_configs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_invoice_nos`
--
ALTER TABLE `tbl_invoice_nos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_journal_vouchers`
--
ALTER TABLE `tbl_journal_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_language_requirements`
--
ALTER TABLE `tbl_language_requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_language_sub_requirments`
--
ALTER TABLE `tbl_language_sub_requirments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_language_super_sub_requirments`
--
ALTER TABLE `tbl_language_super_sub_requirments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_language_tests`
--
ALTER TABLE `tbl_language_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_locations`
--
ALTER TABLE `tbl_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_marital_statuses`
--
ALTER TABLE `tbl_marital_statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_modules`
--
ALTER TABLE `tbl_modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_moi_accepts`
--
ALTER TABLE `tbl_moi_accepts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_pathways`
--
ALTER TABLE `tbl_pathways`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_pathway_questions`
--
ALTER TABLE `tbl_pathway_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payment_types`
--
ALTER TABLE `tbl_payment_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_postgraduates`
--
ALTER TABLE `tbl_postgraduates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_pre_sessionals`
--
ALTER TABLE `tbl_pre_sessionals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_process_applications`
--
ALTER TABLE `tbl_process_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_p_m_p_s`
--
ALTER TABLE `tbl_p_m_p_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_scholarships`
--
ALTER TABLE `tbl_scholarships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_states`
--
ALTER TABLE `tbl_states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_student_documents`
--
ALTER TABLE `tbl_student_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sub_gaps`
--
ALTER TABLE `tbl_sub_gaps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sub_modules`
--
ALTER TABLE `tbl_sub_modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `tbl_super_sub_gaps`
--
ALTER TABLE `tbl_super_sub_gaps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_super_visors`
--
ALTER TABLE `tbl_super_visors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_tagging_agenttransfers`
--
ALTER TABLE `tbl_tagging_agenttransfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_temp_expense_details`
--
ALTER TABLE `tbl_temp_expense_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_temp_journal_vouchers`
--
ALTER TABLE `tbl_temp_journal_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_topups`
--
ALTER TABLE `tbl_topups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_towns`
--
ALTER TABLE `tbl_towns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_types`
--
ALTER TABLE `tbl_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_undergraduates`
--
ALTER TABLE `tbl_undergraduates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_universities`
--
ALTER TABLE `tbl_universities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_university_courses`
--
ALTER TABLE `tbl_university_courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_uni_features`
--
ALTER TABLE `tbl_uni_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_profiles`
--
ALTER TABLE `tbl_user_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1545;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
