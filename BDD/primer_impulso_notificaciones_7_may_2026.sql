-- ============================================================
-- Migración: sistema de notificaciones
-- Fecha: 07 may 2026
-- ============================================================

ALTER TABLE `notificaciones` RENAME TO `notificaciones_old` /*!50000 IF EXISTS */;

CREATE TABLE IF NOT EXISTS `notificaciones` (
    `id`              INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    `usuario_id`      INT                 NOT NULL,
    `tipo`            VARCHAR(40)         NOT NULL,
    `mensaje`         VARCHAR(255)        NOT NULL,
    `url_destino`     VARCHAR(255)        DEFAULT NULL,
    `leida`           TINYINT(1)          NOT NULL DEFAULT 0,
    `fecha_creacion`  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_usuario`       (`usuario_id`),
    INDEX `idx_usuario_leida` (`usuario_id`, `leida`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
