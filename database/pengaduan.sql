-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for pengaduan
CREATE DATABASE IF NOT EXISTS `pengaduan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `pengaduan`;

-- Dumping structure for table pengaduan.audit_log
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint unsigned DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_id` bigint unsigned DEFAULT NULL,
  `meta` json DEFAULT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_log_actor_id_foreign` (`actor_id`),
  KEY `audit_log_target_type_target_id_index` (`target_type`,`target_id`),
  KEY `audit_log_action_index` (`action`),
  KEY `audit_log_created_at_index` (`created_at`),
  CONSTRAINT `audit_log_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.audit_log: ~112 rows (approximately)
INSERT INTO `audit_log` (`id`, `actor_id`, `action`, `target_type`, `target_id`, `meta`, `ip`, `created_at`) VALUES
	(1, NULL, 'admin_created', 'App\\Models\\User', 4, '{"via": "artisan_cli", "email": "dolfradja@gmail.com"}', '127.0.0.1', '2026-12-08 21:00:42'),
	(2, 4, 'login_success', 'App\\Models\\User', 4, '{"role": "admin"}', '127.0.0.1', '2026-12-09 06:38:59'),
	(3, 4, 'logout', 'App\\Models\\User', 4, '[]', '127.0.0.1', '2026-12-09 06:59:40'),
	(4, NULL, 'admin_promoted_cli', 'App\\Models\\User', 3, '{"email": "mohammedluthfi170805@gmail.com"}', '127.0.0.1', '2026-12-09 07:03:15'),
	(5, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-09 07:11:28'),
	(6, 3, 'two_factor_enabled', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 07:22:16'),
	(7, 3, 'admin_other_sessions_revoked', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 07:24:57'),
	(8, 3, 'user_deactivated', 'App\\Models\\User', 4, '{"target_role": "admin"}', '127.0.0.1', '2026-12-09 07:25:33'),
	(9, 3, 'user_activated', 'App\\Models\\User', 4, '{"target_role": "admin"}', '127.0.0.1', '2026-12-09 07:25:37'),
	(10, 3, 'user_deactivated', 'App\\Models\\User', 4, '{"target_role": "admin"}', '127.0.0.1', '2026-12-09 07:25:40'),
	(11, 3, 'user_activated', 'App\\Models\\User', 4, '{"target_role": "admin"}', '127.0.0.1', '2026-12-09 07:25:44'),
	(12, 3, 'logout', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 07:31:53'),
	(13, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-09 07:37:02'),
	(14, 3, 'two_factor_verified', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 07:37:21'),
	(15, 3, 'logout', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 07:37:28'),
	(16, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-09 07:37:31'),
	(17, 3, 'two_factor_verified', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 07:37:37'),
	(18, NULL, 'user_registered', 'App\\Models\\User', 5, '{"role": "pemohon", "consent_recorded": true}', '127.0.0.1', '2026-12-09 07:40:21'),
	(19, NULL, 'logout', 'App\\Models\\User', 5, '[]', '127.0.0.1', '2026-12-09 07:40:31'),
	(20, NULL, 'user_registered', 'App\\Models\\User', 6, '{"role": "pemohon", "consent_recorded": true}', '127.0.0.1', '2026-12-09 07:43:05'),
	(21, NULL, 'logout', 'App\\Models\\User', 6, '[]', '127.0.0.1', '2026-12-09 07:50:22'),
	(22, 3, 'admin_session_expired', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 08:13:31'),
	(23, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-09 08:13:50'),
	(24, 3, 'two_factor_verified', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 08:14:09'),
	(25, 3, 'pemohon_deleted_by_admin', NULL, NULL, '{"email": "user1@gmail.com", "deleted_user_id": 5}', '127.0.0.1', '2026-12-09 08:14:38'),
	(26, 3, 'pemohon_deleted_by_admin', NULL, NULL, '{"email": "beanburstcoffeeofficial@gmail.com", "deleted_user_id": 6}', '127.0.0.1', '2026-12-09 08:14:43'),
	(27, 3, 'admin_session_expired', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 08:32:56'),
	(28, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-09 08:33:00'),
	(29, 3, 'two_factor_verified', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 08:33:14'),
	(30, NULL, 'user_registered', 'App\\Models\\User', 7, '{"role": "pemohon", "consent_recorded": true}', '127.0.0.1', '2026-12-09 08:33:43'),
	(31, NULL, 'whatsapp_otp_sent', 'App\\Models\\User', 7, '[]', '127.0.0.1', '2026-12-09 08:34:25'),
	(32, NULL, 'whatsapp_otp_sent', 'App\\Models\\User', 7, '[]', '127.0.0.1', '2026-12-09 08:39:09'),
	(33, 3, 'pemohon_deleted_by_admin', NULL, NULL, '{"email": "beanburstcoffeeofficial@gmail.com", "deleted_user_id": 7}', '127.0.0.1', '2026-12-09 08:43:35'),
	(34, 8, 'user_registered', 'App\\Models\\User', 8, '{"role": "pemohon", "consent_recorded": true}', '127.0.0.1', '2026-12-09 08:44:34'),
	(35, 8, 'email_verified_via_code', 'App\\Models\\User', 8, '[]', '127.0.0.1', '2026-12-09 08:45:04'),
	(36, 8, 'berkas_uploaded', 'App\\Models\\Berkas', 1, '{"size": 2048678, "jenis": "surat_tidak_terdaftar_tilang", "sha256": "7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36", "pengajuan_id": 1}', '127.0.0.1', '2026-12-09 08:46:58'),
	(37, 8, 'berkas_uploaded', 'App\\Models\\Berkas', 2, '{"size": 2048678, "jenis": "foto_bpkb", "sha256": "7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36", "pengajuan_id": 1}', '127.0.0.1', '2026-12-09 08:46:58'),
	(38, 8, 'berkas_uploaded', 'App\\Models\\Berkas', 3, '{"size": 2048678, "jenis": "foto_ktp", "sha256": "7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36", "pengajuan_id": 1}', '127.0.0.1', '2026-12-09 08:46:58'),
	(39, 8, 'berkas_uploaded', 'App\\Models\\Berkas', 4, '{"size": 2048678, "jenis": "foto_kk", "sha256": "7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36", "pengajuan_id": 1}', '127.0.0.1', '2026-12-09 08:46:58'),
	(40, 8, 'pengajuan_created', 'App\\Models\\Pengajuan', 1, '{"status": "diajukan", "nomor_pengajuan": "REG-20261209-MGV33Q"}', '127.0.0.1', '2026-12-09 08:46:58'),
	(41, 3, 'workflow_start_verification', 'App\\Models\\Pengajuan', 1, '{"to_status": "dalam_verifikasi", "from_status": "diajukan"}', '127.0.0.1', '2026-12-09 08:47:44'),
	(42, 3, 'workflow_register_tidak_terdaftar', 'App\\Models\\Pengajuan', 1, '{"hasil": "tidak_terdaftar", "to_status": "siap_terbit", "from_status": "dalam_verifikasi", "sistem_diperiksa": "irsms", "pemeriksaan_register_id": 1}', '127.0.0.1', '2026-12-09 08:48:10'),
	(43, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 1, '{"nrp": "87878787", "nama": "Muhammad Luthfi", "signature_image_sha256": "7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278"}', '127.0.0.1', '2026-12-09 08:49:39'),
	(44, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 08:49:42'),
	(45, 3, 'workflow_issue_letter', 'App\\Models\\Pengajuan', 1, '{"surat_id": 1, "to_status": "diterbitkan", "from_status": "siap_terbit", "nomor_surat": "B/975/XII/2026/Lantas"}', '127.0.0.1', '2026-12-09 08:50:11'),
	(46, 3, 'signature_image_used', 'App\\Models\\Surat', 1, '{"surat_id": 1, "signer_profile_id": 1, "signature_image_sha256": "7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278"}', '127.0.0.1', '2026-12-09 08:50:11'),
	(47, 3, 'surat_issued', 'App\\Models\\Surat', 1, '{"pdf_sha256": "6b478e74d6960aab844e950f9ebe94b4a3b363c157b46ca6615287917f660ace", "nomor_surat": "B/975/XII/2026/Lantas", "pengajuan_id": 1}', '127.0.0.1', '2026-12-09 08:50:11'),
	(48, 3, 'surat_downloaded', 'App\\Models\\Surat', 1, '{"nomor_surat": "B/975/XII/2026/Lantas"}', '127.0.0.1', '2026-12-09 08:50:17'),
	(49, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 08:51:45'),
	(50, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 2, '{"nrp": "89898989", "nama": "dolf", "signature_image_sha256": "8ecff38959ab5534656a8739198df697346ce8652e7e74a9400d806d07af3af8"}', '127.0.0.1', '2026-12-09 08:52:45'),
	(51, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 1, '{"nrp": "87878787", "nama": "Muhammad Luthfi", "signature_image_sha256": "7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278"}', '127.0.0.1', '2026-12-09 09:06:09'),
	(52, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 2, '{"nrp": "89898989", "nama": "dolf", "signature_image_sha256": "8ecff38959ab5534656a8739198df697346ce8652e7e74a9400d806d07af3af8"}', '127.0.0.1', '2026-12-09 09:06:21'),
	(53, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 1, '{"nrp": "87878787", "nama": "Muhammad Luthfi", "signature_image_sha256": "7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278"}', '127.0.0.1', '2026-12-09 09:13:24'),
	(54, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 2, '{"nrp": "89898989", "nama": "dolf", "signature_image_sha256": "8ecff38959ab5534656a8739198df697346ce8652e7e74a9400d806d07af3af8"}', '127.0.0.1', '2026-12-09 09:13:40'),
	(55, 3, 'signer_profile_activated', 'App\\Models\\Penandatangan', 1, '{"nrp": "87878787", "nama": "Muhammad Luthfi", "signature_image_sha256": "7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278"}', '127.0.0.1', '2026-12-09 09:13:46'),
	(56, 3, 'signer_profile_deleted', 'App\\Models\\Penandatangan', 2, '{"nrp": "89898989", "nama": "dolf"}', '127.0.0.1', '2026-12-09 09:13:50'),
	(57, NULL, 'login_failed', 'App\\Models\\User', 3, '{"email_hash": "bc03c46a272fa7d2879d758ff43f52246b5cd23ea5a7f701f5ee131a15839f78"}', '127.0.0.1', '2026-12-09 20:10:38'),
	(58, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-09 20:11:20'),
	(59, 3, 'two_factor_verified', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-09 20:11:34'),
	(60, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 20:11:51'),
	(61, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 20:11:56'),
	(62, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 20:12:02'),
	(63, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 20:12:09'),
	(64, 3, 'signer_profile_updated', 'App\\Models\\Penandatangan', 1, '{"nrp": "87878787", "nama": "Muhammad Luthfi", "signature_replaced": true}', '127.0.0.1', '2026-12-09 20:12:30'),
	(65, 3, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-09 20:12:34'),
	(66, 3, 'surat_downloaded', 'App\\Models\\Surat', 1, '{"nomor_surat": "B/975/XII/2026/Lantas"}', '127.0.0.1', '2026-12-09 20:15:36'),
	(67, 4, 'login_success', 'App\\Models\\User', 4, '{"role": "admin"}', '127.0.0.1', '2026-12-11 00:00:38'),
	(68, 4, 'two_factor_enabled', 'App\\Models\\User', 4, '[]', '127.0.0.1', '2026-12-11 00:01:17'),
	(69, NULL, 'user_registered', 'App\\Models\\User', 9, '{"role": "pemohon", "consent_recorded": true}', '127.0.0.1', '2026-12-11 00:05:22'),
	(70, NULL, 'email_verified_via_code', 'App\\Models\\User', 9, '[]', '127.0.0.1', '2026-12-11 00:06:05'),
	(71, NULL, 'logout', 'App\\Models\\User', 9, '[]', '127.0.0.1', '2026-12-11 00:06:32'),
	(72, 4, 'user_deactivated', 'App\\Models\\User', 9, '{"target_role": "pemohon"}', '127.0.0.1', '2026-12-11 00:07:02'),
	(73, 4, 'user_deactivated', 'App\\Models\\User', 8, '{"target_role": "pemohon"}', '127.0.0.1', '2026-12-11 00:07:05'),
	(74, 4, 'pemohon_deleted_by_admin', NULL, NULL, '{"email": "globalizationtrendy@gmail.com", "deleted_user_id": 9}', '127.0.0.1', '2026-12-11 00:07:09'),
	(75, 4, 'user_activated', 'App\\Models\\User', 8, '{"target_role": "pemohon"}', '127.0.0.1', '2026-12-11 00:07:30'),
	(76, 4, 'user_deactivated', 'App\\Models\\User', 8, '{"target_role": "pemohon"}', '127.0.0.1', '2026-12-11 00:07:34'),
	(77, 4, 'user_activated', 'App\\Models\\User', 8, '{"target_role": "pemohon"}', '127.0.0.1', '2026-12-11 00:07:57'),
	(78, 10, 'user_registered', 'App\\Models\\User', 10, '{"role": "pemohon", "consent_recorded": true}', '127.0.0.1', '2026-12-11 00:09:01'),
	(79, 10, 'email_verified_via_code', 'App\\Models\\User', 10, '[]', '127.0.0.1', '2026-12-11 00:09:24'),
	(80, 10, 'berkas_uploaded', 'App\\Models\\Berkas', 5, '{"size": 1311365, "jenis": "surat_tidak_terdaftar_tilang", "sha256": "ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67", "pengajuan_id": 2}', '127.0.0.1', '2026-12-11 00:14:18'),
	(81, 10, 'berkas_uploaded', 'App\\Models\\Berkas', 6, '{"size": 1311365, "jenis": "foto_bpkb", "sha256": "ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67", "pengajuan_id": 2}', '127.0.0.1', '2026-12-11 00:14:18'),
	(82, 10, 'berkas_uploaded', 'App\\Models\\Berkas', 7, '{"size": 1311365, "jenis": "foto_ktp", "sha256": "ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67", "pengajuan_id": 2}', '127.0.0.1', '2026-12-11 00:14:18'),
	(83, 10, 'berkas_uploaded', 'App\\Models\\Berkas', 8, '{"size": 1311365, "jenis": "foto_kk", "sha256": "ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67", "pengajuan_id": 2}', '127.0.0.1', '2026-12-11 00:14:18'),
	(84, 10, 'pengajuan_created', 'App\\Models\\Pengajuan', 2, '{"status": "diajukan", "nomor_pengajuan": "REG-20261211-HSPLLX"}', '127.0.0.1', '2026-12-11 00:14:18'),
	(85, 4, 'berkas_accessed', 'App\\Models\\Berkas', 5, '{"jenis": "surat_tidak_terdaftar_tilang", "pengajuan_id": 2}', '127.0.0.1', '2026-12-11 00:14:50'),
	(86, 4, 'workflow_start_verification', 'App\\Models\\Pengajuan', 2, '{"to_status": "dalam_verifikasi", "from_status": "diajukan"}', '127.0.0.1', '2026-12-11 00:15:32'),
	(87, 4, 'workflow_register_tidak_terdaftar', 'App\\Models\\Pengajuan', 2, '{"hasil": "tidak_terdaftar", "to_status": "siap_terbit", "from_status": "dalam_verifikasi", "sistem_diperiksa": "IRSMS", "pemeriksaan_register_id": 2}', '127.0.0.1', '2026-12-11 00:16:12'),
	(88, 4, 'signature_image_viewed', 'App\\Models\\Penandatangan', 1, '[]', '127.0.0.1', '2026-12-11 00:17:02'),
	(89, 4, 'signer_profile_activated', 'App\\Models\\Penandatangan', 3, '{"nrp": "065123211", "nama": "Alfin", "signature_image_sha256": "87062b197a528f8788da5e21118f99d67b262d05d170ed0d13941938ad8960a8"}', '127.0.0.1', '2026-12-11 00:19:25'),
	(90, 4, 'signer_profile_activated', 'App\\Models\\Penandatangan', 1, '{"nrp": "87878787", "nama": "Muhammad Luthfi", "signature_image_sha256": "3ea5f3088b5ac315e33d5c5ed0e4d1767760298a5d3a442fccc2fc35ab7adea6"}', '127.0.0.1', '2026-12-11 00:19:38'),
	(91, 4, 'signer_profile_activated', 'App\\Models\\Penandatangan', 3, '{"nrp": "065123211", "nama": "Alfin", "signature_image_sha256": "87062b197a528f8788da5e21118f99d67b262d05d170ed0d13941938ad8960a8"}', '127.0.0.1', '2026-12-11 00:19:54'),
	(92, 4, 'signature_image_viewed', 'App\\Models\\Penandatangan', 3, '[]', '127.0.0.1', '2026-12-11 00:20:09'),
	(93, 4, 'signature_image_viewed', 'App\\Models\\Penandatangan', 3, '[]', '127.0.0.1', '2026-12-11 00:20:22'),
	(94, 4, 'pengajuan_corrected_before_issue', 'App\\Models\\Pengajuan', 2, '{"changes": {"tahun": {"to": 2016, "from": 2007}}}', '127.0.0.1', '2026-12-11 00:21:02'),
	(95, 4, 'workflow_issue_letter', 'App\\Models\\Pengajuan', 2, '{"surat_id": 2, "to_status": "diterbitkan", "from_status": "siap_terbit", "nomor_surat": "B/976/XII/2026/Lantas"}', '127.0.0.1', '2026-12-11 00:21:09'),
	(96, 4, 'signature_image_used', 'App\\Models\\Surat', 2, '{"surat_id": 2, "signer_profile_id": 3, "signature_image_sha256": "87062b197a528f8788da5e21118f99d67b262d05d170ed0d13941938ad8960a8"}', '127.0.0.1', '2026-12-11 00:21:09'),
	(97, 4, 'surat_issued', 'App\\Models\\Surat', 2, '{"pdf_sha256": "7418a7f76b9dc86e64bfabfe684baa17f797ab8bef85f3e4216d0b313b8d9255", "nomor_surat": "B/976/XII/2026/Lantas", "pengajuan_id": 2}', '127.0.0.1', '2026-12-11 00:21:09'),
	(98, 4, 'surat_downloaded', 'App\\Models\\Surat', 2, '{"nomor_surat": "B/976/XII/2026/Lantas"}', '127.0.0.1', '2026-12-11 00:21:19'),
	(99, 4, 'logout', 'App\\Models\\User', 4, '[]', '127.0.0.1', '2026-12-11 00:24:41'),
	(100, 10, 'logout', 'App\\Models\\User', 10, '[]', '127.0.0.1', '2026-12-11 00:25:36'),
	(101, 4, 'login_success', 'App\\Models\\User', 4, '{"role": "admin"}', '127.0.0.1', '2026-12-11 00:38:17'),
	(102, 4, 'two_factor_verified', 'App\\Models\\User', 4, '[]', '127.0.0.1', '2026-12-11 00:38:42'),
	(103, NULL, 'login_failed', 'App\\Models\\User', 10, '{"email_hash": "aac43d6363eb3bf4a087ff0e9fb41b3e6e6f93f093aa587c14718a3bd2942bda"}', '127.0.0.1', '2026-12-11 00:40:43'),
	(104, 10, 'login_success', 'App\\Models\\User', 10, '{"role": "pemohon"}', '127.0.0.1', '2026-12-11 00:41:19'),
	(105, 10, 'logout', 'App\\Models\\User', 10, '[]', '127.0.0.1', '2026-12-11 00:42:15'),
	(106, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-12 04:13:51'),
	(107, 3, 'logout', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-12 04:15:27'),
	(108, 3, 'login_success', 'App\\Models\\User', 3, '{"role": "admin"}', '127.0.0.1', '2026-12-12 04:20:13'),
	(109, 3, 'two_factor_failed', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-12 04:20:22'),
	(110, 3, 'two_factor_verified', 'App\\Models\\User', 3, '[]', '127.0.0.1', '2026-12-12 04:20:36'),
	(111, 8, 'login_success', 'App\\Models\\User', 8, '{"role": "pemohon"}', '127.0.0.1', '2026-12-12 04:38:04'),
	(112, 8, 'logout', 'App\\Models\\User', 8, '[]', '127.0.0.1', '2026-12-12 04:46:42');

-- Dumping structure for table pengaduan.berkas
CREATE TABLE IF NOT EXISTS `berkas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengajuan_id` bigint unsigned NOT NULL,
  `jenis` enum('surat_tidak_terdaftar_tilang','foto_bpkb','foto_ktp','foto_kk') COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` bigint unsigned NOT NULL,
  `uploaded_at` timestamp NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `berkas_pengajuan_id_jenis_unique` (`pengajuan_id`,`jenis`),
  CONSTRAINT `berkas_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.berkas: ~8 rows (approximately)
INSERT INTO `berkas` (`id`, `pengajuan_id`, `jenis`, `path`, `original_name`, `mime_type`, `sha256`, `size`, `uploaded_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 'surat_tidak_terdaftar_tilang', 'pengajuan/1/f37d15f4-d62e-4b59-8442-effd0db81297.jpg', 'IMG_3606.JPG', 'image/jpeg', '7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36', 2048678, '2026-12-09 08:46:58', NULL, '2026-12-09 08:46:58', '2026-12-09 08:46:58'),
	(2, 1, 'foto_bpkb', 'pengajuan/1/6025d965-ec46-49f4-b25f-187120917a38.jpg', 'IMG_3606.JPG', 'image/jpeg', '7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36', 2048678, '2026-12-09 08:46:58', NULL, '2026-12-09 08:46:58', '2026-12-09 08:46:58'),
	(3, 1, 'foto_ktp', 'pengajuan/1/3276218a-0197-4dd1-9be7-a22eb19af69e.jpg', 'IMG_3606.JPG', 'image/jpeg', '7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36', 2048678, '2026-12-09 08:46:58', NULL, '2026-12-09 08:46:58', '2026-12-09 08:46:58'),
	(4, 1, 'foto_kk', 'pengajuan/1/30b717d2-6591-41d9-9a4a-b499b3fcafe9.jpg', 'IMG_3606.JPG', 'image/jpeg', '7bbde06a2e556b8e0464733acabd91f9e4d9b7e1f1d3b8de52c557dd77fd7a36', 2048678, '2026-12-09 08:46:58', NULL, '2026-12-09 08:46:58', '2026-12-09 08:46:58'),
	(5, 2, 'surat_tidak_terdaftar_tilang', 'pengajuan/2/c4f3e039-bc7b-477e-8c04-3f3188afee6d.jpg', '_MG_3579.JPG', 'image/jpeg', 'ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67', 1311365, '2026-12-11 00:14:18', NULL, '2026-12-11 00:14:18', '2026-12-11 00:14:18'),
	(6, 2, 'foto_bpkb', 'pengajuan/2/a57776d4-4203-43d0-8d45-2726b297ca08.jpg', '_MG_3579.JPG', 'image/jpeg', 'ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67', 1311365, '2026-12-11 00:14:18', NULL, '2026-12-11 00:14:18', '2026-12-11 00:14:18'),
	(7, 2, 'foto_ktp', 'pengajuan/2/db308842-c226-46ad-ad9c-18733287e3d4.jpg', '_MG_3579.JPG', 'image/jpeg', 'ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67', 1311365, '2026-12-11 00:14:18', NULL, '2026-12-11 00:14:18', '2026-12-11 00:14:18'),
	(8, 2, 'foto_kk', 'pengajuan/2/eb0dbe4a-91da-4259-b034-0625dcca041e.jpg', '_MG_3579.JPG', 'image/jpeg', 'ee5a98c0ef5ebae80732b1521947b7d5c1fefc6e799bc3d33883256c379ccf67', 1311365, '2026-12-11 00:14:18', NULL, '2026-12-11 00:14:18', '2026-12-11 00:14:18');

-- Dumping structure for table pengaduan.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.cache: ~17 rows (approximately)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897', 'i:1;', 1796972825),
	('laravel-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897:timer', 'i:1796972825;', 1796972825),
	('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:1;', 1796974782),
	('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1796974782;', 1796974782),
	('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797075544),
	('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797075544;', 1797075544),
	('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:2;', 1797074482),
	('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1797074482;', 1797074482),
	('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda', 'i:1;', 1796830808),
	('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda:timer', 'i:1796830808;', 1796830808),
	('laravel-cache-b1d5781111d84f7b3fe45a0852e59758cd7a87e5', 'i:1;', 1796973317),
	('laravel-cache-b1d5781111d84f7b3fe45a0852e59758cd7a87e5:timer', 'i:1796973317;', 1796973317),
	('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278', 'i:1;', 1796827498),
	('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278:timer', 'i:1796827498;', 1796827498),
	('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f', 'i:1;', 1796831278),
	('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f:timer', 'i:1796831278;', 1796831278),
	('laravel-cache-wa_verify_otp:7', 'a:2:{s:4:"hash";s:97:"$argon2id$v=19$m=19456,t=2,p=1$WWlJOExIZ1RwQ2pZRnRjVw$6uJAijMuGdmDimOHR2P8FLteaGh8B+6SKPJRMgKDYxc";s:8:"attempts";i:0;}', 1796831649);

-- Dumping structure for table pengaduan.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.cache_locks: ~0 rows (approximately)

-- Dumping structure for table pengaduan.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table pengaduan.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.jobs: ~0 rows (approximately)

-- Dumping structure for table pengaduan.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.job_batches: ~0 rows (approximately)

-- Dumping structure for table pengaduan.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.migrations: ~16 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000001_create_pengaduan_stnks_table', 1),
	(4, '0001_01_01_000002_create_jobs_table', 1),
	(5, '0001_01_01_000002_create_pengaduan_kecelakaans_table', 1),
	(6, '0001_01_01_000003_create_kecelakaan_messages_table', 1),
	(7, '2026_09_14_000001_create_stnk_persyaratan_berkas_table', 1),
	(8, '2026_09_14_000002_add_dokumen_akhir_to_pengaduan_stnks_table', 1),
	(9, '2026_09_14_000003_add_nama_lokasi_to_kecelakaan_tables', 1),
	(10, '2026_09_14_000004_add_detail_identitas_dan_kendaraan_to_pengaduan_stnks_table', 1),
	(11, '2026_12_08_000001_drop_kecelakaan_tables', 2),
	(12, '2026_12_09_000001_update_users_table_for_rbac_and_security', 2),
	(13, '2026_12_09_000002_create_audit_log_table', 2),
	(14, '2026_12_09_000003_create_pengajuan_and_berkas_tables', 2),
	(15, '2026_12_09_000004_create_pemeriksaan_register_table', 2),
	(16, '2026_12_09_000005_create_surat_and_penandatangan_tables', 2);

-- Dumping structure for table pengaduan.nomor_surat_urut
CREATE TABLE IF NOT EXISTS `nomor_surat_urut` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `last_number` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.nomor_surat_urut: ~1 rows (approximately)
INSERT INTO `nomor_surat_urut` (`id`, `last_number`, `created_at`, `updated_at`) VALUES
	(1, 976, '2026-12-09 08:50:11', '2026-12-11 00:21:02');

-- Dumping structure for table pengaduan.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table pengaduan.pemeriksaan_register
CREATE TABLE IF NOT EXISTS `pemeriksaan_register` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengajuan_id` bigint unsigned NOT NULL,
  `hasil` enum('terdaftar','tidak_terdaftar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sistem_diperiksa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `checked_by` bigint unsigned NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `bukti_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemeriksaan_register_pengajuan_id_foreign` (`pengajuan_id`),
  KEY `pemeriksaan_register_checked_by_foreign` (`checked_by`),
  CONSTRAINT `pemeriksaan_register_checked_by_foreign` FOREIGN KEY (`checked_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pemeriksaan_register_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.pemeriksaan_register: ~2 rows (approximately)
INSERT INTO `pemeriksaan_register` (`id`, `pengajuan_id`, `hasil`, `sistem_diperiksa`, `tanggal_pemeriksaan`, `checked_by`, `catatan`, `bukti_path`, `created_at`, `updated_at`) VALUES
	(1, 1, 'tidak_terdaftar', 'irsms', '2026-12-09', 3, NULL, NULL, '2026-12-09 08:48:10', '2026-12-09 08:48:10'),
	(2, 2, 'tidak_terdaftar', 'IRSMS', '2026-12-11', 4, NULL, NULL, '2026-12-11 00:16:12', '2026-12-11 00:16:12');

-- Dumping structure for table pengaduan.penandatangan
CREATE TABLE IF NOT EXISTS `penandatangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pangkat` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nrp` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_blok` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `signature_image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `signature_image_sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valid_from` date NOT NULL,
  `valid_to` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `active_guard` tinyint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penandatangan_active_guard_unique` (`active_guard`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.penandatangan: ~2 rows (approximately)
INSERT INTO `penandatangan` (`id`, `nama`, `pangkat`, `nrp`, `jabatan_blok`, `signature_image_path`, `signature_image_sha256`, `valid_from`, `valid_to`, `is_active`, `active_guard`, `created_at`, `updated_at`) VALUES
	(1, 'Muhammad Luthfi', 'AIPTU', '87878787', 'a.n. KASAT LANTAS POLRES BOGOR\r\nKANIT GAKKUM\r\nu.b.\r\nBAMIN GAKKUM', 'signatures/55b16662-ce72-435e-a05c-596f3c758b2f.png', '3ea5f3088b5ac315e33d5c5ed0e4d1767760298a5d3a442fccc2fc35ab7adea6', '2026-12-09', '2026-12-26', 0, NULL, '2026-12-09 08:49:39', '2026-12-11 00:19:54'),
	(3, 'Alfin', 'BRIPDA', '065123211', 'a.n. KASAT LANTAS POLRES BOGOR\r\nKANIT GAKKUM\r\nu.b.\r\nBAMIN GAKKUM', 'signatures/1686452a-7e7d-4337-afc0-68bd5d606272.png', '87062b197a528f8788da5e21118f99d67b262d05d170ed0d13941938ad8960a8', '2026-12-11', '2026-12-25', 1, 1, '2026-12-11 00:19:25', '2026-12-11 00:19:54');

-- Dumping structure for table pengaduan.pengajuan
CREATE TABLE IF NOT EXISTS `pengajuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_pengajuan` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_pol` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('R2','R4','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `merk` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` smallint unsigned NOT NULL,
  `warna` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_rangka` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_mesin` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_bpkb` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('diajukan','perbaikan_berkas','dalam_verifikasi','ditolak','siap_terbit','diterbitkan','dicabut') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `catatan_perbaikan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengajuan_nomor_pengajuan_unique` (`nomor_pengajuan`),
  KEY `pengajuan_user_id_foreign` (`user_id`),
  KEY `pengajuan_nik_hash_index` (`nik_hash`),
  KEY `pengajuan_no_pol_index` (`no_pol`),
  KEY `pengajuan_nomor_rangka_index` (`nomor_rangka`),
  KEY `pengajuan_nomor_mesin_index` (`nomor_mesin`),
  KEY `pengajuan_status_index` (`status`),
  CONSTRAINT `pengajuan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.pengajuan: ~2 rows (approximately)
INSERT INTO `pengajuan` (`id`, `nomor_pengajuan`, `user_id`, `nama_pemilik`, `nik`, `nik_hash`, `alamat`, `no_hp`, `email`, `no_pol`, `jenis`, `merk`, `tipe`, `tahun`, `warna`, `nomor_rangka`, `nomor_mesin`, `nomor_bpkb`, `status`, `catatan_perbaikan`, `created_at`, `updated_at`) VALUES
	(1, 'REG-20261209-MGV33Q', 8, 'muhammad luthfi', 'eyJpdiI6IlA4YWhkUEVpU3ovcXc2VFFrV3ZyR0E9PSIsInZhbHVlIjoiM2tsT0NUeERzdDB5Nm8zMkNPcGpEekhJN2pHWEJYcDAvcXdjUTJzTjdXRT0iLCJtYWMiOiIzYjdmNWI4NDZjMjA2NTdhNTlkZDA2NzkwYzI3MmIwN2E4MzQ5M2U4MmRiMjczYzhmNjBlNjdmMGFlNGE0YjIwIiwidGFnIjoiIn0=', '5fb3ffef1fb762a071685ab744968731273eea5a15e799c86daf47bf55c55f80', 'cijujung permai blok v 06 rt 06/rw 11 sukaraja bogor jawa barat', '0895611813850', 'beanburstcoffeeofficial@gmail.com', 'F222FAU', 'R2', 'HONDA', 'BEAT FI', 2016, 'PUTIH', 'HAHAHAHAHA', 'HAHAHA', NULL, 'diterbitkan', NULL, '2026-12-09 08:46:58', '2026-12-09 08:50:11'),
	(2, 'REG-20261211-HSPLLX', 10, 'alfan', 'eyJpdiI6IlY1a29UYVA4em1mZzhWcTFIOFBua2c9PSIsInZhbHVlIjoiTWMzWWtINmlTeGJEMnBOcnN2RlNiYW1BeUgxNVRRUlpOQ2FoR0kzeDZ1dz0iLCJtYWMiOiJmMTUyYTI2ODNiNmRiYWQ5NzNmMWRmNGUzNDg5ZWUzYTcxM2RjZTUxNDBlOGQ5NmVmMDc0M2E0MzEyYmNmNjdlIiwidGFnIjoiIn0=', '530600e6cbd6ee7a4945bb73532b5ba05b1bc4eae62cb64fd4bc817bf54344fc', 'PERUM PURI ISKA RESIDENCE B7 NO. 7 RT.003/009 NANGGERANG, CICURUG, SUKABUMI, JAWA BARAT , RT. 3 / RW. 9', '0895611813850', 'globalizationtrendy@gmail.com', 'F1234FAU', 'R2', 'HONDA', 'BEAT FI', 2016, 'Putih', 'BLABLA', 'BLABLA', 'BLABLA', 'diterbitkan', NULL, '2026-12-11 00:14:17', '2026-12-11 00:21:09');

-- Dumping structure for table pengaduan.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.sessions: ~3 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('1TmjelMl5OU4orMGgk3euHwKeiRS6EZelAjuVvos', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalZaV1hweFpESXpiVWhLV1c5elNsSjFWamRGVDFFOVBTSXNJblpoYkhWbElqb2lhRWxQTlUxQ1VVMVlhVTA1VjJWVksyMXpZbG95YjFCb0wzVnhVRWt4UXpoRFZXRTNOVlJuVmtWV1kzSnhlVXB1TUVJeFFWSjVhRkJzTkVzdmIxZFNkR2x6VGpKb1dsazFURUU1U1RoamEwTlRiRE55WjFKUmFFWjNNWFZzVGxGc1pqTm5ibm92VEhkSWRGRkZhM0V2WW1SSVJuWkhaRGxRY2pWamRqVm5TM3BSU205RWJFTjZPWGxCYkUxMGVrWTVRV00xV0dsUldTOWFXbTVoYW1ORlVqaGhVRUZWWmxKU00xTk9lVWxsYWtjM00ySlNTMWg0U0ROcGNreG1ja3d3V1VNeVdXSmlNMVZNYlZjck16Sk9UVE4xTjA1bWNuVk9jamRSUmxsWFJ6VnBOMGMzTHpCbU1uVXpVMnN4TTNBNVRFVnNSV2xCTDNSeU1qUXhiSEJQY1hWVGRXczJhRWx4YzFacWVHeEVNM2MwZWpBeU1HNWFVV296VW1Wclp6TkpTazFyT0daMWEzSkpaRlpvWmt0clpEaHNZV2xsUlZOdmJ5OUtiV3RrWVRGTFNuSXhia1JsVUc4MlMyeHZXbEUwTldKU1VEaFVNbVZ4T1ZsQlFUTlVXbFJZZFhGTlMwSkhNbXRQYlRSRlNDc3pLMnBrVWtnMVpXMWhVa2dyUm5CdlNrTkVRVW92UjJzd1RrY3hhV3hMTkhGbFExaE5aM2x2TmxOUE1sbzJWRlpMU0M5RU4yVm5lRkE1U25oeWFXeGhkMmRRWkRVM04wRXpZMlZPT1VwTmFHcFpka0ZxVEVKeVkyWnVSbk4zTjNFeFl6Sk9TM2xKTnpWTmNucFFkMnQyU1RCcVZIb3JTbEZQTkZsU2NXNUVTRmxWY1dsbE16Wk5TWHBVVm1sSmRHNVFPVXQ0UjFSRkt5dHdjV1V3WVRkalJUTTFZVzV6ZVhKTmN6WlRibkpKWjB0S1IwSmhNelJsYUVsRmVrdElhMm8xTlVoMlREUXZOVE5hV1UxbVMwVldORk5HUW5FeFFWZFNaVWQ2V2pWbWVEUldabGhXWnowOUlpd2liV0ZqSWpvaVpESXhaVFEwT0RVNU1ERmtPVEF6TUdZeU1XTTBPRFV4TUdKa1pEQXlNalkzTlRka00yVmhZelZrWXpOalkyUm1NekJtT0RSbU5UTmlNRE0wTTJGaE9TSXNJblJoWnlJNklpSjk=', 1797074422),
	('c9wtovmB8p42xPhXZo8t1mS7QuUyxBcl4TI44vX6', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbUpSY0ZaWEwyOHdiRWd5VjFKSGFVMVBTR3N5V25jOVBTSXNJblpoYkhWbElqb2liazkyVkRCdWVUQnZjazFQVm5SbWNtRTRNSHBNY1VwWlRIaFJUR0pIT1ZBNVRYaFRlbkEwWW1ZNFZGWm9RWE5xVlc5Sk9YUkRjRTQwYzBVMmNYVk5UbUZrVFhobmVHMTBZamgxTWt0bEswOTZNelptVkdkbGRqUlJTMHR0U25WWE9WTkpUamx3TVVnd2NVbG9hV1I0VVd4bFZWYzBkV05SVGpWV2NsUnpibVUxVUM5b016Wk9RVVUxWlc5b1ZVdFBSVXhpTlRaU1lXWlhZM296Y1Zwb1RrcDFaemxvVkcxSWNHcGhkMUJ1UWtWWWQyUTRNVlYyUW5aSU1FRXliRE0yTUd0ck5pOXBhRWw1UkVVdmRpdEpZa0Z6WTI5eFRGVnFVbmhyUjI1UFIxQklWa2t2WXpSR2JGRnFPRlJDTTBoYWIwOUNaSFp6THpWcVJYRXhaMXBhWXpnMUx6UTFiMDV2VWxSMldtY3pabVJDTnpsMGNsSjFTa3BKYzFCYVNsVnpOVUo1VFUxT1FUZFZkRFEzUTBwdFRESTVhbWRzUXpOSlJHbFFNMWt6YW05cFNsQkljME42YjIxb1luZ3JhV1ZyY0ZkTVJ6VmxhbVJ4U2xJeFVGUnRWSGd5Y2twMFJuSnBlV3hyVkZNd1ZFNXJiMVpETW5kMFNXRTFRVUkyWlVWQ2IzazJORlpRYVcxV1RrcGxkMHB2YVhaTVVsRkNORnAyYlRSUVFWRkRibll3ZVVsTlIyWkNaVWhsYmsxQ2FYVmlaRUZMVURCSlJtY3dURlJVSzB4bE5YSTRUVU0wT0c4d2FETnlSMk56T1hWSmEyZDVhRzF1ZUV0SFdDc3pTWG95VEdsbE9FUnlWRkp5U0ZrMUsycHpla3BaV0dWeU4ydFhZbmswV0ZkdWRUTnhhWE5JVVZWV1RETkZUVEZzTVZabWNrSTRVVmN4TVdKeU5rcFBkVWRoZUVWMFdFMWhVV2RSWm01d1UwdzFhbFYwUnpSR1pVc3dXVWRWSzBkM0x6VXpLMlF6YzI1Q2MyaGFZemcxWTJwTWRucHlhbk55TnpoSkwxcFVaRk40VlhFMWEyRlViamhXVjNCaWF6MGlMQ0p0WVdNaU9pSXdOak0wTURCa01UZzFNRGRqTURVNFkySmhOV1EyWmpGbU1UVmpOMkV6TkdFelpUTm1PR1EyTkRjNVpUUmpNVGMwT0RZM05qSTFNR1JoTm1Ka01EQTRJaXdpZEdGbklqb2lJbjA9', 1797076084),
	('SSZ9TewDNg3575gCbPvkSTg7WtIgKbX3hPrhvJio', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJa0p6VG1kM1VVeE9jazF3UTBGQ1NqUlZjMDh2TTJjOVBTSXNJblpoYkhWbElqb2ljVkl3WlZSNmRYUktZbE5zU0doSGREUkhNVm8zTld4dWVHbzBkaXR2T1dwWmFDdFRPSFZSUmtGemVXZGliRzVsUjFwNUt6aGxORkZFVjFGWVduaGxhRVppYTNOcFozazVOMDVWTDA1R1owbHZiMkoxZGpGcU1tOUtTMjF4UzFsd2NVWlRVbVZFVjA1REwwWnZRa2d4ZG5oQ1dWVndZVGxtY2tWRVp6VXdhMUZLWm1kS1FuSXhSMDl0TWxseFlsWXJWMDVtZW1aWlIyRnFka2htYzFSVk5VTm1Tbmc1VUZjNWFHOUJjSGdyZVVSTU5VUlFXbGhRUlRRMFdHVmFiV2xrTlUwMVRXZFhhMlIwUW1seldVRkdWWHBrUm1neE9YTkhVVlkyY2pSTlFYTnpSbTRyWWxSV1lWVklaRVJQVUZoc05HTkNkV0Z6Y1RWSmJUTmhWa2xUV2xkQllqWTNVRkpHUmtGNGFHZElkRGRHY1dwNFNWTklja01yYWs5T2FsWkJhSFpLWjFCR1Z6VlRkRlU5SWl3aWJXRmpJam9pWVRkbFkyWTFNV1UwT1RVNE5Ua3pPR05qTlRrelpEY3dNRFkxWmpFNFlqaG1ZelEzTkdSak16STRaalJsWWpRNVlqUTBaRFF5WlRjMFkyTm1PRGd5TlNJc0luUmhaeUk2SWlKOQ==', 1797076196);

-- Dumping structure for table pengaduan.surat
CREATE TABLE IF NOT EXISTS `surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengajuan_id` bigint unsigned NOT NULL,
  `nomor_surat` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_terbit` timestamp NOT NULL,
  `penandatangan_snapshot` json NOT NULL,
  `signature_image_sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pdf_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pdf_sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('aktif','dicabut') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `revoke_reason` text COLLATE utf8mb4_unicode_ci,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_pengajuan_id_unique` (`pengajuan_id`),
  UNIQUE KEY `surat_nomor_surat_unique` (`nomor_surat`),
  UNIQUE KEY `surat_qr_token_unique` (`qr_token`),
  KEY `surat_status_index` (`status`),
  CONSTRAINT `surat_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.surat: ~2 rows (approximately)
INSERT INTO `surat` (`id`, `pengajuan_id`, `nomor_surat`, `tanggal_surat`, `tanggal_terbit`, `penandatangan_snapshot`, `signature_image_sha256`, `pdf_path`, `pdf_sha256`, `qr_token`, `status`, `revoke_reason`, `revoked_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 'B/975/XII/2026/Lantas', '2026-12-09', '2026-12-09 08:50:11', '{"id": 1, "nrp": "87878787", "nama": "Muhammad Luthfi", "pangkat": "AIPTU", "jabatan_blok": "a.n. KASAT LANTAS POLRES BOGOR\\r\\nKANIT GAKKUM\\r\\nu.b.\\r\\nBAMIN GAKKUM", "signature_image_path": "signatures/f84889cc-c46b-40e4-a134-b02552a1ca90.jpg", "signature_image_sha256": "7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278"}', '7804fb2aefd3e075b61cbf84ef101bf0a8cccbc2d10c11f8f8e49ea95146f278', 'surat/2026/40a6dde2-1ec9-47c3-b888-b9ebe0c4f274.pdf', '6b478e74d6960aab844e950f9ebe94b4a3b363c157b46ca6615287917f660ace', '400c29ed31eb59157d200a1faaf300c463659f4fec8ff647e7148a0ac56933ae', 'aktif', NULL, NULL, '2026-12-09 08:50:11', '2026-12-09 08:50:11'),
	(2, 2, 'B/976/XII/2026/Lantas', '2026-12-11', '2026-12-11 00:21:09', '{"id": 3, "nrp": "065123211", "nama": "Alfin", "pangkat": "BRIPDA", "jabatan_blok": "a.n. KASAT LANTAS POLRES BOGOR\\r\\nKANIT GAKKUM\\r\\nu.b.\\r\\nBAMIN GAKKUM", "signature_image_path": "signatures/1686452a-7e7d-4337-afc0-68bd5d606272.png", "signature_image_sha256": "87062b197a528f8788da5e21118f99d67b262d05d170ed0d13941938ad8960a8"}', '87062b197a528f8788da5e21118f99d67b262d05d170ed0d13941938ad8960a8', 'surat/2026/bf5967f6-20f4-4374-a122-18cf27a4d1da.pdf', '7418a7f76b9dc86e64bfabfe684baa17f797ab8bef85f3e4216d0b313b8d9255', '152358cafb6daf8dc8f90cb89bb1e4aba31dde8af42a69bfc3c74b4d9740e968', 'aktif', NULL, NULL, '2026-12-11 00:21:09', '2026-12-11 00:21:09');

-- Dumping structure for table pengaduan.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `consent_at` timestamp NULL DEFAULT NULL,
  `failed_login_attempts` int unsigned NOT NULL DEFAULT '0',
  `locked_until` timestamp NULL DEFAULT NULL,
  `role` enum('admin','pemohon') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pemohon',
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pengaduan.users: ~4 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_confirmed_at`, `consent_at`, `failed_login_attempts`, `locked_until`, `role`, `no_hp`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
	(3, 'muhammad luthfi', 'mohammedluthfi170805@gmail.com', '2026-12-09 07:03:15', '$argon2id$v=19$m=65536,t=4,p=1$ZU9QSllleHYzNENsR3N2WQ$YlK2EbMPaNkkJkW3bxwkghqSBmDdatn3A9h+Mpv5N4o', 'eyJpdiI6IjdYb2JiUkZ3MEpZSm5QS05WS2lpMUE9PSIsInZhbHVlIjoiTWlMWE9rdzhGOEJFcHAveWU4U0FZcnVZQjNReVNJYXkwQjN3a3FlYm5mWHVOUkUvRGNlV0svNGpYNGxuSkk2cSIsIm1hYyI6ImVmZTY2ZDU0NTNhMjBjNGI1MWU1OWU0MzIxNzcyNGNiNWE2YTdmZTIwNTY1NmI0OWJhZTc3NjVhZDk3ZDkyZTYiLCJ0YWciOiIifQ==', '2026-12-09 07:22:16', '2026-12-09 07:03:15', 0, NULL, 'admin', '0895611813850', 1, NULL, '2026-12-03 19:41:00', '2026-12-09 20:11:20'),
	(4, 'Dolf raja wattimena', 'dolfradja@gmail.com', '2026-12-08 21:00:42', '$argon2id$v=19$m=65536,t=4,p=1$aXNzTnE4dnV3V2hOODN2Mg$vCDqo4C/NyVLwpS8CxNdAgc6sU9mRTWnE2EiAb5wdnk', 'eyJpdiI6IlVlR3p2N2R0T1YrZXdWTkF6bGllaVE9PSIsInZhbHVlIjoiVE9ZZjhZSkZLS00vSE51R2F3ckMrNzZLZElOYWpsY3A2M0JWYnFPS082ZVM5RlcvK29rdWMxRjZFS3V5ZGNJRCIsIm1hYyI6IjE2OGEwMzAxOTkzZDJkNjdiY2Q3MGNiMDUxMDc2OTFjMTIxNjVmMDZjNTVhYjI3YjRmOTkyZmIyNDE1ZTk3MjMiLCJ0YWciOiIifQ==', '2026-12-11 00:01:17', '2026-12-08 21:00:42', 0, NULL, 'admin', '088276424573', 1, NULL, '2026-12-08 21:00:42', '2026-12-11 00:01:17'),
	(8, 'muhammad luthfi', 'beanburstcoffeeofficial@gmail.com', '2026-12-09 08:45:04', '$argon2id$v=19$m=19456,t=2,p=1$QjdxeE9ubjNRWFJZY1JhaQ$SzfZxNlTEBXdfVh7lpuf+Xgeepr59UTibE6UksK4z+g', NULL, NULL, '2026-12-09 08:44:30', 0, NULL, 'pemohon', '0895611813850', 1, NULL, '2026-12-09 08:44:30', '2026-12-11 00:07:57'),
	(10, 'alfan', 'globalizationtrendy@gmail.com', '2026-12-11 00:09:24', '$argon2id$v=19$m=19456,t=2,p=1$QmxtT2g5dFhvcmp1YThFQg$8PYY7q54w/+g9PQfe2Sa4s/fAqzcGhlEyQV++Pwt0is', NULL, NULL, '2026-12-11 00:08:57', 0, NULL, 'pemohon', '08956118133850', 1, NULL, '2026-12-11 00:08:57', '2026-12-11 00:41:19');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
