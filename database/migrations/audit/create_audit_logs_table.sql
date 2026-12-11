-- Run this once in the production database used by the "audit" connection.
-- This creates schema only; it does not import local audit records.

CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `actor_user_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(100) NOT NULL,
    `auditable_type` VARCHAR(150) NOT NULL,
    `auditable_id` BIGINT UNSIGNED NOT NULL,
    `changes` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `audit_logs_actor_user_id_index` (`actor_user_id`),
    KEY `audit_logs_action_index` (`action`),
    KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`, `auditable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @audit_migration_name = '2026_11_05_000000_create_audit_logs_table';
SET @audit_migration_batch = (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT @audit_migration_name, @audit_migration_batch
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1
    FROM `migrations`
    WHERE `migration` = @audit_migration_name
);
