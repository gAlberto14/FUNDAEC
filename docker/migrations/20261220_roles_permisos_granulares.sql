-- ============================================================================
-- Permisos granulares por rol.
-- Convierte la matriz de permisos en el control real de acceso del sistema.
-- Idempotente y compatible con MySQL 8 / TiDB Cloud.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 1. Nuevas columnas de catalogo de permisos
-- ---------------------------------------------------------------------------
SET @col_perm_clave := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND COLUMN_NAME = 'clave'
);
SET @sql_perm_clave := IF(
  @col_perm_clave = 0,
  'ALTER TABLE `permisos` ADD COLUMN `clave` varchar(100) DEFAULT NULL AFTER `id`',
  'SELECT 1'
);
PREPARE stmt_perm_clave FROM @sql_perm_clave;
EXECUTE stmt_perm_clave;
DEALLOCATE PREPARE stmt_perm_clave;

SET @col_perm_modulo := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND COLUMN_NAME = 'modulo'
);
SET @sql_perm_modulo := IF(
  @col_perm_modulo = 0,
  'ALTER TABLE `permisos` ADD COLUMN `modulo` varchar(120) DEFAULT NULL AFTER `clave`',
  'SELECT 1'
);
PREPARE stmt_perm_modulo FROM @sql_perm_modulo;
EXECUTE stmt_perm_modulo;
DEALLOCATE PREPARE stmt_perm_modulo;

SET @col_perm_accion := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND COLUMN_NAME = 'accion'
);
SET @sql_perm_accion := IF(
  @col_perm_accion = 0,
  'ALTER TABLE `permisos` ADD COLUMN `accion` varchar(60) DEFAULT NULL AFTER `modulo`',
  'SELECT 1'
);
PREPARE stmt_perm_accion FROM @sql_perm_accion;
EXECUTE stmt_perm_accion;
DEALLOCATE PREPARE stmt_perm_accion;

SET @col_perm_descripcion := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND COLUMN_NAME = 'descripcion'
);
SET @sql_perm_descripcion := IF(
  @col_perm_descripcion = 0,
  'ALTER TABLE `permisos` ADD COLUMN `descripcion` varchar(255) DEFAULT NULL AFTER `nombre_permiso`',
  'SELECT 1'
);
PREPARE stmt_perm_descripcion FROM @sql_perm_descripcion;
EXECUTE stmt_perm_descripcion;
DEALLOCATE PREPARE stmt_perm_descripcion;

SET @col_perm_orden := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND COLUMN_NAME = 'orden'
);
SET @sql_perm_orden := IF(
  @col_perm_orden = 0,
  'ALTER TABLE `permisos` ADD COLUMN `orden` int NOT NULL DEFAULT ''0'' AFTER `descripcion`',
  'SELECT 1'
);
PREPARE stmt_perm_orden FROM @sql_perm_orden;
EXECUTE stmt_perm_orden;
DEALLOCATE PREPARE stmt_perm_orden;

SET @col_perm_activo := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND COLUMN_NAME = 'activo'
);
SET @sql_perm_activo := IF(
  @col_perm_activo = 0,
  'ALTER TABLE `permisos` ADD COLUMN `activo` tinyint(1) NOT NULL DEFAULT ''1'' AFTER `orden`',
  'SELECT 1'
);
PREPARE stmt_perm_activo FROM @sql_perm_activo;
EXECUTE stmt_perm_activo;
DEALLOCATE PREPARE stmt_perm_activo;

SET @idx_perm_clave := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND INDEX_NAME = 'uq_permisos_clave'
);
SET @sql_perm_idx_clave := IF(
  @idx_perm_clave = 0,
  'ALTER TABLE `permisos` ADD UNIQUE KEY `uq_permisos_clave` (`clave`)',
  'SELECT 1'
);
PREPARE stmt_perm_idx_clave FROM @sql_perm_idx_clave;
EXECUTE stmt_perm_idx_clave;
DEALLOCATE PREPARE stmt_perm_idx_clave;

SET @idx_perm_modulo := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'permisos' AND INDEX_NAME = 'idx_permisos_modulo'
);
SET @sql_perm_idx_modulo := IF(
  @idx_perm_modulo = 0,
  'ALTER TABLE `permisos` ADD KEY `idx_permisos_modulo` (`modulo`, `orden`)',
  'SELECT 1'
);
PREPARE stmt_perm_idx_modulo FROM @sql_perm_idx_modulo;
EXECUTE stmt_perm_idx_modulo;
DEALLOCATE PREPARE stmt_perm_idx_modulo;

-- ---------------------------------------------------------------------------
-- 2. Catalogo de permisos granulares
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO `permisos` (`clave`, `modulo`, `accion`, `nombre_permiso`, `descripcion`, `orden`, `activo`) VALUES
('inventario_fisico.ver', 'Inventario físico', 'ver', 'Ver inventario físico', 'Consultar el listado y detalle de activos físicos', 10, 1),
('inventario_fisico.crear', 'Inventario físico', 'crear', 'Registrar activos físicos', 'Crear nuevos activos físicos', 11, 1),
('inventario_fisico.editar', 'Inventario físico', 'editar', 'Editar activos físicos', 'Modificar datos, garantía y periféricos de activos físicos', 12, 1),
('inventario_fisico.eliminar', 'Inventario físico', 'eliminar', 'Eliminar activos físicos', 'Eliminar activos físicos sin historial operativo', 13, 1),
('inventario_fisico.registrar_novedad', 'Inventario físico', 'registrar', 'Registrar novedades', 'Registrar novedades y notificar revisiones', 14, 1),
('traslados.ver', 'Traslados', 'ver', 'Ver traslados', 'Consultar el historial de traslados', 20, 1),
('traslados.registrar', 'Traslados', 'registrar', 'Registrar traslados', 'Registrar movimientos de activos entre ubicaciones', 21, 1),
('inventario_digital.ver', 'Licencias digitales', 'ver', 'Ver licencias digitales', 'Consultar software y licencias', 30, 1),
('inventario_digital.crear', 'Licencias digitales', 'crear', 'Registrar licencias digitales', 'Crear nuevas licencias digitales', 31, 1),
('prestamos.ver', 'Préstamos', 'ver', 'Ver préstamos', 'Consultar préstamos activos e historial', 40, 1),
('prestamos.crear', 'Préstamos', 'crear', 'Registrar préstamos', 'Registrar salidas en préstamo', 41, 1),
('prestamos.finalizar', 'Préstamos', 'gestionar', 'Finalizar préstamos', 'Registrar devoluciones y finalizar préstamos', 42, 1),
('alquileres.ver', 'Alquileres', 'ver', 'Ver alquileres', 'Consultar alquileres y cotizaciones', 50, 1),
('alquileres.crear', 'Alquileres', 'crear', 'Crear cotizaciones de alquiler', 'Generar nuevas cotizaciones de alquiler', 51, 1),
('alquileres.gestionar', 'Alquileres', 'gestionar', 'Gestionar alquileres', 'Iniciar, finalizar o cancelar alquileres', 52, 1),
('calendario.ver', 'Calendario', 'ver', 'Ver calendario', 'Consultar el calendario operativo', 60, 1),
('calendario.crear', 'Calendario', 'crear', 'Programar operaciones', 'Crear operaciones en el calendario', 61, 1),
('calendario.editar', 'Calendario', 'editar', 'Editar operaciones', 'Modificar operaciones propias del calendario', 62, 1),
('calendario.eliminar', 'Calendario', 'eliminar', 'Eliminar operaciones', 'Eliminar operaciones propias del calendario', 63, 1),
('pqrs.ver', 'PQRS', 'ver', 'Ver PQRS', 'Acceder a la bandeja y detalle de PQRS', 70, 1),
('pqrs.crear', 'PQRS', 'crear', 'Crear PQRS', 'Radicar nuevas peticiones, quejas, reclamos o sugerencias', 71, 1),
('pqrs.gestionar', 'PQRS', 'gestionar', 'Gestionar PQRS', 'Responder, actualizar y cerrar solicitudes', 72, 1),
('notificaciones.ver', 'Notificaciones', 'ver', 'Ver notificaciones', 'Consultar el centro de notificaciones y detalles', 80, 1),
('notificaciones.marcar_leida', 'Notificaciones', 'editar', 'Marcar notificaciones como leídas', 'Marcar notificaciones individuales o todas como leídas', 81, 1),
('notificaciones.revisar', 'Notificaciones', 'gestionar', 'Marcar alertas como revisadas', 'Cerrar alertas críticas y novedades pendientes', 82, 1),
('notificaciones.eliminar', 'Notificaciones', 'eliminar', 'Eliminar notificaciones', 'Eliminar notificaciones no críticas o ya revisadas', 83, 1),
('auditoria.ver', 'Auditoría', 'ver', 'Ver auditoría', 'Consultar la bitácora de auditoría', 90, 1),
('auditoria.exportar', 'Auditoría', 'exportar', 'Exportar auditoría', 'Descargar la bitácora en CSV', 91, 1),
('reportes.ver', 'Reportes', 'ver', 'Ver reportes', 'Consultar reportes operativos', 100, 1),
('reportes.exportar', 'Reportes', 'exportar', 'Exportar reportes', 'Descargar reportes en Excel/CSV', 101, 1),
('economico.ver', 'Económico', 'ver', 'Ver reporte económico', 'Consultar depreciación, valor neto y ROI', 110, 1),
('economico.exportar', 'Económico', 'exportar', 'Exportar reporte económico', 'Generar el reporte económico en PDF', 111, 1),
('catalogos.ver', 'Catálogos', 'ver', 'Ver catálogos', 'Consultar catálogos maestros', 120, 1),
('catalogos.gestionar', 'Catálogos', 'gestionar', 'Gestionar catálogos', 'Crear, editar y eliminar registros de catálogos', 121, 1),
('usuarios.ver', 'Usuarios y roles', 'ver', 'Ver usuarios', 'Consultar usuarios del sistema', 130, 1),
('usuarios.gestionar', 'Usuarios y roles', 'gestionar', 'Gestionar usuarios', 'Crear, editar, activar o desactivar usuarios', 131, 1),
('roles.gestionar', 'Usuarios y roles', 'gestionar', 'Gestionar roles y permisos', 'Crear y editar roles y sus permisos', 132, 1),
('configuracion.ver', 'Configuración', 'ver', 'Ver configuración', 'Consultar la configuración general', 140, 1),
('configuracion.gestionar', 'Configuración', 'gestionar', 'Modificar configuración', 'Cambiar parámetros generales del sistema', 141, 1);

-- Los permisos antiguos quedan inactivos; sus enlaces se migran abajo.
UPDATE `permisos` SET `activo` = 0 WHERE `clave` IS NULL OR `clave` = '';

-- ---------------------------------------------------------------------------
-- 3. Migracion de permisos antiguos para roles personalizados existentes
--    (equivalencia aproximada segun permisos legados 1..7)
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` = 'inventario_fisico.ver'
WHERE rp.`permiso_id` = 1 AND pn.`activo` = 1;

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` IN (
  'inventario_fisico.crear', 'inventario_fisico.editar',
  'inventario_fisico.registrar_novedad', 'traslados.registrar'
)
WHERE rp.`permiso_id` = 2 AND pn.`activo` = 1;

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` IN ('prestamos.ver', 'prestamos.crear', 'prestamos.finalizar')
WHERE rp.`permiso_id` = 3 AND pn.`activo` = 1;

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` = 'auditoria.ver'
WHERE rp.`permiso_id` = 4 AND pn.`activo` = 1;

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` IN ('reportes.ver', 'reportes.exportar')
WHERE rp.`permiso_id` = 5 AND pn.`activo` = 1;

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` IN (
  'usuarios.ver', 'usuarios.gestionar', 'roles.gestionar',
  'catalogos.ver', 'catalogos.gestionar',
  'configuracion.ver', 'configuracion.gestionar'
)
WHERE rp.`permiso_id` = 6 AND pn.`activo` = 1;

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT rp.`rol_id`, pn.`id`
FROM `rol_permiso` rp
JOIN `permisos` pn ON pn.`clave` IN ('reportes.ver', 'reportes.exportar', 'economico.ver', 'economico.exportar')
WHERE rp.`permiso_id` = 7 AND pn.`activo` = 1;

-- Acceso base historico para todos los roles existentes: PQRS y notificaciones.
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`activo` = 1 AND p.`clave` IN (
  'pqrs.crear',
  'notificaciones.ver', 'notificaciones.marcar_leida',
  'notificaciones.revisar', 'notificaciones.eliminar'
);

-- Administrador: todos los permisos activos.
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`activo` = 1
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'ADMINISTRADOR';

-- Operario/Digitador: permisos operativos.
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`activo` = 1 AND p.`clave` IN (
  'inventario_fisico.ver', 'inventario_fisico.crear', 'inventario_fisico.editar',
  'inventario_fisico.registrar_novedad',
  'inventario_digital.ver', 'inventario_digital.crear',
  'traslados.ver', 'traslados.registrar',
  'prestamos.ver', 'prestamos.crear', 'prestamos.finalizar',
  'alquileres.ver', 'alquileres.crear', 'alquileres.gestionar',
  'calendario.ver', 'calendario.crear', 'calendario.editar', 'calendario.eliminar'
)
WHERE UPPER(TRIM(r.`rol_nombre`)) IN ('OPERARIO/DIGITADOR', 'OPERADOR LOGISTICO');

-- Auditor institucional: solo lectura y exportacion.
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`activo` = 1 AND p.`clave` IN (
  'inventario_fisico.ver', 'inventario_digital.ver', 'traslados.ver',
  'prestamos.ver', 'alquileres.ver', 'calendario.ver',
  'auditoria.ver', 'auditoria.exportar',
  'reportes.ver', 'reportes.exportar',
  'economico.ver', 'economico.exportar'
)
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'AUDITOR INSTITUCIONAL';

-- Recursos Humanos: lectura operativa y gestion PQRS.
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`activo` = 1 AND p.`clave` IN (
  'inventario_fisico.ver', 'inventario_digital.ver', 'traslados.ver',
  'prestamos.ver', 'alquileres.ver', 'calendario.ver',
  'pqrs.ver', 'pqrs.gestionar'
)
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'RECURSOS HUMANOS';

-- Limpiar enlaces y filas de permisos legados.
DELETE rp FROM `rol_permiso` rp
JOIN `permisos` p ON p.`id` = rp.`permiso_id`
WHERE p.`clave` IS NULL OR p.`clave` = '';

DELETE FROM `permisos` WHERE `clave` IS NULL OR `clave` = '';

-- Asegurar que todo rol existente con una accion tenga el permiso Ver de su modulo.
INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT DISTINCT rp.`rol_id`, pv.`id`
FROM `rol_permiso` rp
JOIN `permisos` pa ON pa.`id` = rp.`permiso_id` AND pa.`activo` = 1
JOIN (
  SELECT 'inventario_fisico.crear' AS accion, 'inventario_fisico.ver' AS ver
  UNION ALL SELECT 'inventario_fisico.editar', 'inventario_fisico.ver'
  UNION ALL SELECT 'inventario_fisico.eliminar', 'inventario_fisico.ver'
  UNION ALL SELECT 'inventario_fisico.registrar_novedad', 'inventario_fisico.ver'
  UNION ALL SELECT 'traslados.registrar', 'traslados.ver'
  UNION ALL SELECT 'traslados.registrar', 'inventario_fisico.ver'
  UNION ALL SELECT 'inventario_digital.crear', 'inventario_digital.ver'
  UNION ALL SELECT 'prestamos.crear', 'prestamos.ver'
  UNION ALL SELECT 'prestamos.finalizar', 'prestamos.ver'
  UNION ALL SELECT 'alquileres.crear', 'alquileres.ver'
  UNION ALL SELECT 'alquileres.gestionar', 'alquileres.ver'
  UNION ALL SELECT 'calendario.crear', 'calendario.ver'
  UNION ALL SELECT 'calendario.editar', 'calendario.ver'
  UNION ALL SELECT 'calendario.eliminar', 'calendario.ver'
  UNION ALL SELECT 'pqrs.gestionar', 'pqrs.ver'
  UNION ALL SELECT 'notificaciones.marcar_leida', 'notificaciones.ver'
  UNION ALL SELECT 'notificaciones.revisar', 'notificaciones.ver'
  UNION ALL SELECT 'notificaciones.eliminar', 'notificaciones.ver'
  UNION ALL SELECT 'auditoria.exportar', 'auditoria.ver'
  UNION ALL SELECT 'reportes.exportar', 'reportes.ver'
  UNION ALL SELECT 'economico.exportar', 'economico.ver'
  UNION ALL SELECT 'catalogos.gestionar', 'catalogos.ver'
  UNION ALL SELECT 'usuarios.gestionar', 'usuarios.ver'
  UNION ALL SELECT 'roles.gestionar', 'usuarios.ver'
  UNION ALL SELECT 'configuracion.gestionar', 'configuracion.ver'
) dep ON dep.accion = pa.`clave`
JOIN `permisos` pv ON pv.`clave` = dep.ver AND pv.`activo` = 1;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261220_roles_permisos_granulares', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20261220_roles_permisos_granulares'
);
