-- MySQL dump 10.13  Distrib 8.0.45, for Linux (x86_64)
--
-- Host: localhost    Database: inventario_db
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `inventario_atributos`;
DROP TABLE IF EXISTS `atributo_opciones`;
DROP TABLE IF EXISTS `atributos`;
DROP TABLE IF EXISTS `modelos`;
DROP TABLE IF EXISTS `rol_permiso`;
DROP TABLE IF EXISTS `rol_notificacion`;
DROP TABLE IF EXISTS `prestamo`;
DROP TABLE IF EXISTS `pqrs`;
DROP TABLE IF EXISTS `permisos`;
DROP TABLE IF EXISTS `operacion_calendario`;
DROP TABLE IF EXISTS `notificacion`;
DROP TABLE IF EXISTS `novedades_inventario`;
DROP TABLE IF EXISTS `tipo_notificacion`;
DROP TABLE IF EXISTS `inventario_digital`;
DROP TABLE IF EXISTS `tipo_servicio`;
DROP TABLE IF EXISTS `historial_inventario`;
DROP TABLE IF EXISTS `especificaciones`;
DROP TABLE IF EXISTS `credenciales_ingreso`;
DROP TABLE IF EXISTS `configuracion`;
DROP TABLE IF EXISTS `bitacora`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `intentos_login`;
DROP TABLE IF EXISTS `sedes_areas`;
DROP TABLE IF EXISTS `sedes_zonas`;
DROP TABLE IF EXISTS `sedes`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `alquiler`;
DROP TABLE IF EXISTS `accion`;
DROP TABLE IF EXISTS `accesorios`;
DROP TABLE IF EXISTS `activo_perifericos`;
DROP TABLE IF EXISTS `activo_memorias`;
DROP TABLE IF EXISTS `activo_discos`;
DROP TABLE IF EXISTS `inventario_fisico`;
DROP TABLE IF EXISTS `subcategorias_equipos`;
DROP TABLE IF EXISTS `cat_areas`;
DROP TABLE IF EXISTS `cat_pisos`;
DROP TABLE IF EXISTS `cat_municipios`;
DROP TABLE IF EXISTS `estado_inventario`;
DROP TABLE IF EXISTS `categorias_equipos`;
DROP TABLE IF EXISTS `marca`;
DROP TABLE IF EXISTS `inventario`;
DROP TABLE IF EXISTS `ubicacion`;
DROP TABLE IF EXISTS `tipo_inventario`;

-- Table structure for table `cat_municipios`
--

CREATE TABLE `cat_municipios` (
  `id_municipio` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_municipio`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `cat_pisos`
--

CREATE TABLE `cat_pisos` (
  `id_piso` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_piso`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `cat_areas`
--

CREATE TABLE `cat_areas` (
  `id_area` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id_area`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tipo_inventario`
--

CREATE TABLE `tipo_inventario` (
  `id_tipo_inv` int NOT NULL AUTO_INCREMENT,
  `nombre_tipo_inv` varchar(200) NOT NULL,
  PRIMARY KEY (`id_tipo_inv`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `ubicacion`
--

CREATE TABLE `ubicacion` (
  `id_ubicacion` int NOT NULL AUTO_INCREMENT,
  `nombre_ubicacion` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_ubicacion`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `inventario`
--

CREATE TABLE `inventario` (
  `id_inventario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `tipo_inventario` int NOT NULL,
  `id_ubicacion` int DEFAULT NULL,
  `activo` tinyint(1) NOT NULL,
  `stock_total` int NOT NULL DEFAULT '0',
  `fecha_creacion` datetime NOT NULL,
  PRIMARY KEY (`id_inventario`),
  KEY `inventario_ubicacion_FK` (`id_ubicacion`),
  KEY `inventario_tipo_inventario_FK` (`tipo_inventario`),
  KEY `idx_inventario_stock` (`stock_total`),
  CONSTRAINT `inventario_tipo_inventario_FK` FOREIGN KEY (`tipo_inventario`) REFERENCES `tipo_inventario` (`id_tipo_inv`),
  CONSTRAINT `inventario_ubicacion_FK` FOREIGN KEY (`id_ubicacion`) REFERENCES `ubicacion` (`id_ubicacion`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `marca`
--

CREATE TABLE `marca` (
  `mar_id` int NOT NULL AUTO_INCREMENT,
  `mar_nombre` varchar(255) NOT NULL,
  PRIMARY KEY (`mar_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `modelos`
--

CREATE TABLE `modelos` (
  `id_modelo` int NOT NULL AUTO_INCREMENT,
  `id_marca` int NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_modelo`),
  UNIQUE KEY `uq_modelo_marca_nombre` (`id_marca`, `nombre`),
  KEY `idx_modelo_marca` (`id_marca`),
  CONSTRAINT `modelos_marca_FK` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`mar_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `categorias_equipos`
--

CREATE TABLE `categorias_equipos` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `estado_inventario`
--

CREATE TABLE `estado_inventario` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `subcategorias_equipos`
--

CREATE TABLE `subcategorias_equipos` (
  `id_subcategoria` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `nombre_subcategoria` varchar(100) NOT NULL,
  `slug` varchar(50) NOT NULL,
  PRIMARY KEY (`id_subcategoria`),
  UNIQUE KEY `uq_subcategoria_slug` (`slug`),
  KEY `subcategorias_categoria_FK` (`id_categoria`),
  CONSTRAINT `subcategorias_categoria_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `atributos`
--

CREATE TABLE `atributos` (
  `id_atributo` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `id_subcategoria` int DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `tipo_dato` enum('texto','numero','decimal','booleano','opcion','opcion_multiple') NOT NULL DEFAULT 'texto',
  `unidad` varchar(30) DEFAULT NULL,
  `requerido` tinyint(1) NOT NULL DEFAULT '0',
  `orden` int NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_atributo`),
  UNIQUE KEY `uq_atributo_categoria_slug` (`id_categoria`, `slug`, `id_subcategoria`),
  KEY `idx_atributo_subcategoria` (`id_subcategoria`),
  CONSTRAINT `atributos_categoria_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`) ON DELETE CASCADE,
  CONSTRAINT `atributos_subcategoria_FK` FOREIGN KEY (`id_subcategoria`) REFERENCES `subcategorias_equipos` (`id_subcategoria`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `atributo_opciones`
--

CREATE TABLE `atributo_opciones` (
  `id_opcion` int NOT NULL AUTO_INCREMENT,
  `id_atributo` int NOT NULL,
  `valor` varchar(150) NOT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_opcion`),
  UNIQUE KEY `uq_opcion_atributo_valor` (`id_atributo`, `valor`),
  KEY `idx_opcion_atributo` (`id_atributo`),
  CONSTRAINT `atributo_opciones_atributo_FK` FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `inventario_fisico`
--

CREATE TABLE `inventario_fisico` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_activo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial` varchar(100) NOT NULL,
  `estado` int NOT NULL COMMENT '1=Disponible, 3=Mantenimiento, 6=En uso, 7=Dado de baja',
  `fecha_incorporacion` date NOT NULL,
  `fecha_baja` date DEFAULT NULL,
  `valor_unitario` decimal(12,2) DEFAULT NULL,
  `id_categoria` int NOT NULL,
  `id_subcategoria` int DEFAULT NULL,
  `id_inventario` int NOT NULL,
  `marca` int NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `id_modelo` int DEFAULT NULL,
  `codigo` varchar(100) DEFAULT NULL,
  `iva` int DEFAULT NULL,
  `vida_util_anos` int DEFAULT NULL,
  `tiene_garantia` tinyint(1) NOT NULL DEFAULT '0',
  `garantia_meses` int DEFAULT NULL,
  `garantia_fin` date DEFAULT NULL,
  `id_sede` int DEFAULT NULL,
  `id_municipio` int DEFAULT NULL,
  `id_piso` int DEFAULT NULL,
  `id_area` int DEFAULT NULL,
  `id_zona` int DEFAULT NULL,
  `motivo_cambio` varchar(255) DEFAULT NULL,
  `observaciones` text,
  `foto` varchar(255) DEFAULT NULL,
  `procesador` varchar(150) DEFAULT NULL,
  `sistema_operativo` varchar(100) DEFAULT NULL,
  `tipo_computadora` varchar(50) DEFAULT NULL,
  `tamano_pulgadas` decimal(5,2) DEFAULT NULL,
  `entradas_video` json DEFAULT NULL,
  `tipo_impresora` varchar(100) DEFAULT NULL,
  `tecnologia_impresion` varchar(100) DEFAULT NULL,
  `tamanos_papel` json DEFAULT NULL,
  `conectividad` json DEFAULT NULL,
  `velocidad_ppm` decimal(6,2) DEFAULT NULL,
  `resolucion_dpi` varchar(50) DEFAULT NULL,
  `tipo_escaner` varchar(100) DEFAULT NULL,
  `tamano_max_papel` varchar(100) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `dimensiones` varchar(100) DEFAULT NULL,
  `tipo_alimentacion` varchar(50) DEFAULT NULL,
  `potencia_voltaje` varchar(50) DEFAULT NULL,
  `unidad_medida` varchar(30) DEFAULT NULL,
  `accesorios` text,
  `titulo_obra` varchar(255) DEFAULT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `edicion_anio` varchar(50) DEFAULT NULL,
  `cantidad_stock` int DEFAULT NULL,
  `estanteria_pasillo` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial` (`serial`),
  UNIQUE KEY `uq_inventario_fisico_codigo` (`codigo`),
  KEY `idx_inventario_categoria` (`id_categoria`),
  KEY `idx_inventario_estado` (`estado`),
  KEY `idx_inventario_subcategoria` (`id_subcategoria`),
  KEY `idx_inventario_sede` (`id_sede`),
  KEY `idx_inventario_municipio` (`id_municipio`),
  KEY `idx_inventario_piso` (`id_piso`),
  KEY `idx_inventario_area` (`id_area`),
  KEY `idx_inventario_zona` (`id_zona`),
  KEY `idx_inventario_garantia_fin` (`garantia_fin`),
  KEY `inventario_fisico_marca_FK` (`marca`),
  KEY `idx_inventario_modelo` (`id_modelo`),
  KEY `inventario_fisico_inventario_FK` (`id_inventario`),
  CONSTRAINT `inventario_fisico_categorias_equipos_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`),
  CONSTRAINT `inventario_fisico_subcategoria_FK` FOREIGN KEY (`id_subcategoria`) REFERENCES `subcategorias_equipos` (`id_subcategoria`) ON DELETE SET NULL,
  CONSTRAINT `inventario_fisico_estado_inventario_FK` FOREIGN KEY (`estado`) REFERENCES `estado_inventario` (`id`),
  CONSTRAINT `inventario_fisico_inventario_FK` FOREIGN KEY (`id_inventario`) REFERENCES `inventario` (`id_inventario`),
  CONSTRAINT `inventario_fisico_marca_FK` FOREIGN KEY (`marca`) REFERENCES `marca` (`mar_id`),
  CONSTRAINT `inventario_fisico_modelo_FK` FOREIGN KEY (`id_modelo`) REFERENCES `modelos` (`id_modelo`) ON DELETE SET NULL,
  CONSTRAINT `inventario_fisico_sede_FK` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventario_fisico_municipio_FK` FOREIGN KEY (`id_municipio`) REFERENCES `cat_municipios` (`id_municipio`) ON DELETE SET NULL,
  CONSTRAINT `inventario_fisico_piso_FK` FOREIGN KEY (`id_piso`) REFERENCES `cat_pisos` (`id_piso`) ON DELETE SET NULL,
  CONSTRAINT `inventario_fisico_area_FK` FOREIGN KEY (`id_area`) REFERENCES `cat_areas` (`id_area`) ON DELETE SET NULL,
  CONSTRAINT `inventario_fisico_zona_FK` FOREIGN KEY (`id_zona`) REFERENCES `sedes_zonas` (`id_zona`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `inventario_atributos`
--

CREATE TABLE `inventario_atributos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `id_atributo` int NOT NULL,
  `id_opcion` int DEFAULT NULL,
  `valor_texto` text,
  `valor_numero` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_inventario_atributo_opcion` (`id_activo`, `id_atributo`, `id_opcion`),
  KEY `idx_inventario_atributo` (`id_activo`),
  KEY `idx_atributo_valor` (`id_atributo`),
  KEY `fk_inventario_atributo_opcion` (`id_opcion`),
  CONSTRAINT `inventario_atributos_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventario_atributos_atributo_FK` FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE,
  CONSTRAINT `inventario_atributos_opcion_FK` FOREIGN KEY (`id_opcion`) REFERENCES `atributo_opciones` (`id_opcion`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `activo_discos`
--

CREATE TABLE `activo_discos` (
  `id_disco` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `capacidad` varchar(50) DEFAULT NULL,
  `unidad` varchar(10) DEFAULT NULL,
  `tipo` varchar(20) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_disco`),
  KEY `activo_discos_activo_FK` (`id_activo`),
  CONSTRAINT `activo_discos_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `activo_memorias`
--

CREATE TABLE `activo_memorias` (
  `id_memoria` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `capacidad` varchar(50) DEFAULT NULL,
  `tipo` varchar(20) DEFAULT NULL,
  `slot` varchar(20) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_memoria`),
  KEY `activo_memorias_activo_FK` (`id_activo`),
  CONSTRAINT `activo_memorias_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `activo_perifericos`
--

CREATE TABLE `activo_perifericos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `id_periferico` int DEFAULT NULL,
  `tipo` varchar(100) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  `modelo` varchar(150) DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT NULL,
  `desvinculado_en` datetime DEFAULT NULL,
  `motivo_desvinculacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_activo_periferico` (`id_activo`, `id_periferico`),
  UNIQUE KEY `uq_periferico_unico` (`id_periferico`),
  KEY `idx_perifericos_activo` (`id_activo`),
  KEY `idx_perifericos_desvinculado` (`desvinculado_en`),
  KEY `activo_perifericos_periferico_FK` (`id_periferico`),
  CONSTRAINT `activo_perifericos_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activo_perifericos_periferico_FK` FOREIGN KEY (`id_periferico`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `accesorios`
--

CREATE TABLE `accesorios` (
  `id_accesorio` int NOT NULL AUTO_INCREMENT,
  `id_inventario` int NOT NULL,
  `nombre_accesorio` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `estado` tinyint NOT NULL COMMENT '1=Activo, 2=Danado, 3=Baja',
  PRIMARY KEY (`id_accesorio`),
  KEY `fk_accesorios_inventario` (`id_inventario`),
  CONSTRAINT `fk_accesorios_inventario` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `accion`
--

CREATE TABLE `accion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `alquiler`
--

CREATE TABLE `alquiler` (
  `id_alquiler` int NOT NULL AUTO_INCREMENT,
  `estado` varchar(100) NOT NULL,
  `cliente` varchar(100) NOT NULL,
  `proyecto` varchar(100) NOT NULL,
  `activo` int NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` varchar(100) NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `cantidad` int NOT NULL,
  PRIMARY KEY (`id_alquiler`),
  KEY `alquiler_inventario_fisico_FK` (`activo`),
  CONSTRAINT `alquiler_inventario_fisico_FK` FOREIGN KEY (`activo`) REFERENCES `inventario_fisico` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `rol_id` int NOT NULL AUTO_INCREMENT,
  `rol_nombre` varchar(255) NOT NULL,
  PRIMARY KEY (`rol_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `sedes`
--

CREATE TABLE `sedes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `id_municipio` int DEFAULT NULL,
  `activo` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sedes_municipio_FK` (`id_municipio`),
  CONSTRAINT `sedes_municipio_FK` FOREIGN KEY (`id_municipio`) REFERENCES `cat_municipios` (`id_municipio`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `sedes_zonas`
--

CREATE TABLE `sedes_zonas` (
  `id_zona` int NOT NULL AUTO_INCREMENT,
  `id_sede` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_zona`),
  UNIQUE KEY `uq_sede_zona` (`id_sede`, `nombre`),
  KEY `sedes_zonas_sede_FK` (`id_sede`),
  CONSTRAINT `sedes_zonas_sede_FK` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `sedes_areas`
--

CREATE TABLE `sedes_areas` (
  `id_sede` int NOT NULL,
  `id_area` int NOT NULL,
  PRIMARY KEY (`id_sede`, `id_area`),
  KEY `idx_sedes_areas_area` (`id_area`),
  CONSTRAINT `sedes_areas_sede_FK` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sedes_areas_area_FK` FOREIGN KEY (`id_area`) REFERENCES `cat_areas` (`id_area`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario_cedula` int NOT NULL,
  `primer_nombre` varchar(100) NOT NULL,
  `segundo_nombre` varchar(100) DEFAULT NULL,
  `primer_apellido` varchar(100) NOT NULL,
  `segundo_apellido` varchar(100) DEFAULT NULL,
  `correo` varchar(250) NOT NULL,
  `rol` int NOT NULL,
  `estado` tinyint(1) NOT NULL,
  `sede` int DEFAULT NULL,
  `fecha_vinculacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`usuario_cedula`),
  KEY `usuarios_roles_FK` (`rol`),
  KEY `usuarios_sedes_FK` (`sede`),
  CONSTRAINT `usuarios_roles_FK` FOREIGN KEY (`rol`) REFERENCES `roles` (`rol_id`),
  CONSTRAINT `usuarios_sedes_FK` FOREIGN KEY (`sede`) REFERENCES `sedes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `novedades_inventario`
--

CREATE TABLE `novedades_inventario` (
  `id_novedad` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `descripcion` text NOT NULL,
  `requiere_revision` tinyint(1) NOT NULL DEFAULT '0',
  `revisada` tinyint(1) NOT NULL DEFAULT '0',
  `registrado_por` int NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revisada_por` int DEFAULT NULL,
  `fecha_revision` datetime DEFAULT NULL,
  PRIMARY KEY (`id_novedad`),
  KEY `idx_novedad_activo` (`id_activo`),
  KEY `idx_novedad_revision` (`requiere_revision`, `revisada`),
  KEY `idx_novedad_usuario` (`registrado_por`),
  KEY `idx_novedad_revisor` (`revisada_por`),
  CONSTRAINT `novedades_inventario_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `novedades_inventario_usuario_FK` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`usuario_cedula`),
  CONSTRAINT `novedades_inventario_revisor_FK` FOREIGN KEY (`revisada_por`) REFERENCES `usuarios` (`usuario_cedula`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `intentos_login`
--

CREATE TABLE `intentos_login` (
  `clave_intento` varchar(280) NOT NULL,
  `intentos_fallidos` int unsigned NOT NULL DEFAULT '0',
  `bloqueado_hasta` datetime DEFAULT NULL,
  `ultimo_intento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultima_ip` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`clave_intento`),
  KEY `idx_intentos_bloqueado` (`bloqueado_hasta`),
  KEY `idx_intentos_ultimo` (`ultimo_intento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `bitacora`
--

CREATE TABLE `bitacora` (
  `id_bitacora` int NOT NULL AUTO_INCREMENT,
  `accion` int NOT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `fecha_registro` datetime NOT NULL,
  `autor` int NOT NULL,
  `modulo` varchar(100) NOT NULL,
  PRIMARY KEY (`id_bitacora`),
  KEY `bitacora_accion_FK` (`accion`),
  KEY `bitacora_usuarios_FK` (`autor`),
  CONSTRAINT `bitacora_accion_FK` FOREIGN KEY (`accion`) REFERENCES `accion` (`id`),
  CONSTRAINT `bitacora_usuarios_FK` FOREIGN KEY (`autor`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `configuracion`
--

CREATE TABLE `configuracion` (
  `id_config` int NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `tipo` enum('texto','numero','booleano','email') DEFAULT 'texto',
  `categoria` enum('empresa','sistema','seguridad','integracion') NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `ultima_modificacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modificado_por` int DEFAULT NULL COMMENT 'ID del usuario que hizo el cambio',
  PRIMARY KEY (`id_config`),
  UNIQUE KEY `clave` (`clave`),
  KEY `configuracion_usuario_FK` (`modificado_por`),
  CONSTRAINT `configuracion_usuario_FK` FOREIGN KEY (`modificado_por`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `credenciales_ingreso`
--

CREATE TABLE `credenciales_ingreso` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(100) NOT NULL,
  `contrasenia` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuario_cedula` int NOT NULL,
  `fecha_cambio_password` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_credenciales` (`usuario_cedula`),
  CONSTRAINT `fk_credenciales` FOREIGN KEY (`usuario_cedula`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `especificaciones`
--

CREATE TABLE `especificaciones` (
  `id_especificacion` int NOT NULL AUTO_INCREMENT,
  `id_inventario` int NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  PRIMARY KEY (`id_especificacion`),
  KEY `fk_especificaciones_inventario` (`id_inventario`),
  CONSTRAINT `fk_especificaciones_inventario` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `historial_inventario`
--

CREATE TABLE `historial_inventario` (
  `id_historial` int NOT NULL AUTO_INCREMENT,
  `id_inventario` int NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `accion` varchar(100) NOT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_historial`),
  KEY `fk_historial_inventario` (`id_inventario`),
  CONSTRAINT `fk_historial_inventario` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tipo_servicio`
--

CREATE TABLE `tipo_servicio` (
  `tipo_servicio_id` int NOT NULL AUTO_INCREMENT,
  `tipo_servicio_nombre` varchar(200) NOT NULL,
  PRIMARY KEY (`tipo_servicio_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `inventario_digital`
--

CREATE TABLE `inventario_digital` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_act_digital` varchar(200) NOT NULL,
  `limite_equipos` int DEFAULT NULL,
  `id_inventario` int NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `estado` tinyint(1) NOT NULL,
  `tipo_servicio` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `inventario_digital_inventario_FK` (`id_inventario`),
  KEY `inventario_digital_tipo_servicio_FK` (`tipo_servicio`),
  CONSTRAINT `inventario_digital_inventario_FK` FOREIGN KEY (`id_inventario`) REFERENCES `inventario` (`id_inventario`),
  CONSTRAINT `inventario_digital_tipo_servicio_FK` FOREIGN KEY (`tipo_servicio`) REFERENCES `tipo_servicio` (`tipo_servicio_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tipo_notificacion`
--

CREATE TABLE `tipo_notificacion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_tipo` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `notificacion`
--

CREATE TABLE `notificacion` (
  `id_notificacion` int NOT NULL AUTO_INCREMENT,
  `tipo_notificacion` int NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `referencia_id` int DEFAULT NULL COMMENT 'ID del registro relacionado (prestamo, alquiler, etc)',
  `referencia_tabla` varchar(50) DEFAULT NULL COMMENT 'Tabla de referencia (prestamo, alquiler, inventario_fisico)',
  `prioridad` enum('alta','media','baja') DEFAULT 'media',
  `leida` tinyint(1) DEFAULT '0',
  `revisada` tinyint(1) NOT NULL DEFAULT '0',
  `eliminada` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `usuario_destino` int DEFAULT NULL COMMENT 'Si es para un usuario especifico',
  PRIMARY KEY (`id_notificacion`),
  KEY `notificacion_tipo_FK` (`tipo_notificacion`),
  KEY `idx_notificacion_leida` (`leida`),
  KEY `idx_notificacion_revisada` (`revisada`),
  KEY `idx_notificacion_eliminada` (`eliminada`),
  KEY `idx_notificacion_usuario` (`usuario_destino`),
  CONSTRAINT `notificacion_tipo_FK` FOREIGN KEY (`tipo_notificacion`) REFERENCES `tipo_notificacion` (`id`),
  CONSTRAINT `notificacion_usuario_FK` FOREIGN KEY (`usuario_destino`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `operacion_calendario`
--

CREATE TABLE `operacion_calendario` (
  `id_operacion` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `responsable` varchar(200) NOT NULL,
  `ubicacion` varchar(200) DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `tipo` enum('maintenance','audit') NOT NULL DEFAULT 'maintenance',
  `categoria` varchar(120) DEFAULT NULL,
  `detalle` text,
  `creado_por` int DEFAULT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_operacion`),
  KEY `idx_operacion_fecha` (`fecha`),
  KEY `idx_operacion_creado_por` (`creado_por`),
  CONSTRAINT `operacion_calendario_usuario_FK` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`usuario_cedula`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `permisos`
--

CREATE TABLE `permisos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) DEFAULT NULL,
  `modulo` varchar(120) DEFAULT NULL,
  `accion` varchar(60) DEFAULT NULL,
  `nombre_permiso` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permisos_clave` (`clave`),
  KEY `idx_permisos_modulo` (`modulo`,`orden`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `pqrs`
--

CREATE TABLE `pqrs` (
  `id_pqrs` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `usuario_cedula` int NOT NULL,
  `tipo` enum('Peticion','Queja','Reclamo','Sugerencia') NOT NULL,
  `categoria` varchar(120) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `mensaje_imagen` text,
  `estado` enum('Pendiente','En proceso','Resuelto','Cerrado') NOT NULL DEFAULT 'Pendiente',
  `prioridad` enum('Normal','Urgente') NOT NULL DEFAULT 'Normal',
  `respuesta` text,
  `respuesta_imagen` text,
  `respondido_por` int DEFAULT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `fecha_respuesta` datetime DEFAULT NULL,
  PRIMARY KEY (`id_pqrs`),
  UNIQUE KEY `uq_pqrs_codigo` (`codigo`),
  KEY `idx_pqrs_usuario` (`usuario_cedula`),
  KEY `idx_pqrs_respondido` (`respondido_por`),
  CONSTRAINT `pqrs_respondido_fk` FOREIGN KEY (`respondido_por`) REFERENCES `usuarios` (`usuario_cedula`),
  CONSTRAINT `pqrs_usuario_fk` FOREIGN KEY (`usuario_cedula`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `prestamo`
--

CREATE TABLE `prestamo` (
  `id_prestamo` int NOT NULL AUTO_INCREMENT,
  `id_activo_fisico` int NOT NULL,
  `usuario_responsable` int DEFAULT NULL,
  `responsable` varchar(200) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `estado` varchar(200) NOT NULL,
  `motivo` text,
  PRIMARY KEY (`id_prestamo`),
  KEY `prestamo_inventario_fisico_FK` (`id_activo_fisico`),
  KEY `idx_prestamo_usuario` (`usuario_responsable`),
  CONSTRAINT `prestamo_inventario_fisico_FK` FOREIGN KEY (`id_activo_fisico`) REFERENCES `inventario_fisico` (`id`),
  CONSTRAINT `prestamo_usuario_FK` FOREIGN KEY (`usuario_responsable`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `rol_notificacion`
--

CREATE TABLE `rol_notificacion` (
  `rol_id` int NOT NULL,
  `tipo_notificacion_id` int NOT NULL,
  PRIMARY KEY (`rol_id`,`tipo_notificacion_id`),
  KEY `idx_rol_notif_rol` (`rol_id`),
  KEY `idx_rol_notif_tipo` (`tipo_notificacion_id`),
  CONSTRAINT `rol_notificacion_rol_FK` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`) ON DELETE CASCADE,
  CONSTRAINT `rol_notificacion_tipo_FK` FOREIGN KEY (`tipo_notificacion_id`) REFERENCES `tipo_notificacion` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `rol_permiso`
--

CREATE TABLE `rol_permiso` (
  `rol_id` int NOT NULL,
  `permiso_id` int NOT NULL,
  PRIMARY KEY (`rol_id`,`permiso_id`),
  KEY `permiso_id` (`permiso_id`),
  CONSTRAINT `rol_permiso_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`) ON DELETE CASCADE,
  CONSTRAINT `rol_permiso_ibfk_2` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tipo_inventario` VALUES (1,'FISICO'),(2,'DIGITAL');
--
INSERT INTO `ubicacion` VALUES (1,'Oficina Principal','Sede administrativa central'),(2,'Sala de Sistemas','Area de servidores y redes'),(3,'Bodega','Almacenamiento de equipos'),(4,'Recepcion','Area de atencion al publico'),(5,'Sucursal Norte','Oficina secundaria');
--
INSERT INTO `inventario` VALUES (1,'Laptop Desarrollo',1,1,1,1,'2025-01-17 00:00:00'),(2,'PC Administrativo',1,1,1,1,'2025-01-17 00:00:00'),(3,'Switch 24 Puertos',1,1,1,1,'2025-01-17 00:00:00'),(4,'Router Principal',1,1,1,1,'2025-01-17 00:00:00'),(5,'Camara Seguridad',1,2,1,1,'2025-01-17 00:00:00'),(6,'UPS Oficina',1,1,1,1,'2025-01-17 00:00:00'),(8,'Laptop Asus Vivobook pro 14',1,2,1,1,'2026-02-23 01:24:10'),(9,'Lic Adobe Creative Cloud',2,NULL,1,1,'2026-02-23 01:24:10'),(10,'Autodesk AutoCAD 3D',2,NULL,1,1,'2026-02-23 01:24:10'),(11,'Licencia Microsoft',2,NULL,1,1,'2026-02-24 02:17:06'),(12,'Parlantes JBL',1,1,1,1,'2026-03-01 15:29:15'),(13,'Licencia editor adobe editor',2,NULL,1,1,'2026-03-01 15:30:18'),(14,'Lector biometrico HilkVision',1,4,1,4,'2026-03-03 18:52:54');
--
INSERT INTO `marca` VALUES (1,'ASUS'),(2,'HP'),(3,'DELL'),(4,'LENOVO'),(5,'EPSON'),(6,'CANON'),(7,'SAMSUNG'),(8,'LOGITECH'),(9,'GENERICO');
--
INSERT INTO `categorias_equipos` VALUES (1,'Computadores','Equipos de computo de escritorio y portatiles'),(2,'Redes','Equipos de red y comunicaciones'),(3,'Perifericos','Dispositivos de entrada y salida'),(4,'Seguridad','Equipos de seguridad electronica'),(5,'Energia','Equipos de respaldo y energia'),(6,'Tecnología','Computadores, impresoras, monitores, periféricos y equipos audiovisuales'),(7,'Muebles','Sillas, escritorios, archivadores y mobiliario de aula'),(8,'Herramientas','Herramientas eléctricas, manuales, equipos de campo y kits operativos'),(9,'Textos','Cartillas, libros, guías y material didáctico'),(10,'Enseres','Neveras, ventiladores, aires acondicionados y electrodomésticos'),(11,'Seguridad y Salud en el Trabajo (SST)','Extintores, camillas, botiquines, EPP, señalización y equipos de emergencia');
--
INSERT INTO `estado_inventario` VALUES (1,'DISPONIBLE'),(2,'NO DISPONIBLE'),(3,'MANTENIMIENTO'),(4,'ALQUILER'),(5,'PRESTAMO'),(6,'EN USO'),(7,'DADO DE BAJA');
--
INSERT INTO `subcategorias_equipos` VALUES (1,6,'Computador','computador'),(2,6,'Impresora','impresora'),(3,6,'Monitor','monitor'),(4,6,'Scanner','escaner'),(5,7,'Escritorio y mesa','escritorio'),(6,7,'Sillas y asientos','silla'),(7,7,'Archivador y estantería','archivador'),(8,7,'Mueble de aula','mobiliario_aula'),(9,8,'Herramienta eléctrica/inalámbrica','herramienta_electrica'),(10,8,'Herramienta manual','herramienta_manual'),(11,8,'Equipo de campo y jardinería','equipo_campo'),(12,8,'Kit operativos','kit_operativo'),(13,9,'Cartillas pedagógicas','cartilla'),(14,9,'Libros institucionales','libro'),(15,9,'Guías de estudio','guia'),(16,9,'Material didáctico','material_didactico'),(17,6,'Teclado','teclado'),(18,6,'Mouse','mouse'),(19,6,'Video Beam','video_beam'),(20,6,'Cámara de video','camara_video'),(21,6,'Video grabadora de audio','videograbadora_audio'),(22,6,'Parlante','parlante'),(23,10,'Nevera','nevera'),(24,10,'Ventilador','ventilador'),(25,10,'Aire acondicionado','aire_acondicionado'),(26,10,'Horno microondas','horno_microondas'),(27,10,'Licuadora','licuadora'),(28,10,'Cafetera','cafetera'),(29,10,'Estufa','estufa'),(30,10,'Robot aspiradora','robot_aspiradora'),(31,11,'Extintor','extintor'),(32,11,'Camilla','camilla'),(33,11,'Botiquín','botiquin'),(34,11,'Elementos de protección personal (EPP)','epp'),(35,11,'Señalización','senalizacion'),(36,11,'Equipo de emergencia','equipo_emergencia');
--
INSERT INTO `atributos` (`id_atributo`, `id_categoria`, `id_subcategoria`, `nombre`, `slug`, `tipo_dato`, `unidad`, `requerido`, `orden`, `activo`) VALUES (31,10,NULL,'Capacidad / tamaño','capacidad','texto',NULL,0,1,1),(32,10,NULL,'Voltaje / potencia','voltaje','texto',NULL,0,2,1),(33,10,NULL,'Color','color','texto',NULL,0,3,1),(34,10,NULL,'Dimensiones','dimensiones','texto',NULL,0,4,1),(35,10,NULL,'Accesorios','accesorios','texto',NULL,0,5,1),(36,6,17,'Especificaciones adicionales','especificaciones_adicionales','texto',NULL,0,1,1),(37,6,18,'Especificaciones adicionales','especificaciones_adicionales','texto',NULL,0,1,1),(38,6,19,'Especificaciones adicionales','especificaciones_adicionales','texto',NULL,0,1,1),(39,6,20,'Especificaciones adicionales','especificaciones_adicionales','texto',NULL,0,1,1),(40,6,21,'Especificaciones adicionales','especificaciones_adicionales','texto',NULL,0,1,1),(41,6,22,'Especificaciones adicionales','especificaciones_adicionales','texto',NULL,0,1,1),(42,11,31,'Tipo de extintor','tipo_extintor','opcion',NULL,0,1,1),(43,11,31,'Capacidad','capacidad_extintor','texto',NULL,0,2,1),(44,11,31,'Fecha de última recarga','fecha_ultima_recarga','texto',NULL,0,3,1),(45,11,31,'Frecuencia de recarga','frecuencia_recarga_meses','numero','meses',0,4,1),(46,11,31,'Próximo vencimiento','fecha_proximo_vencimiento','texto',NULL,0,5,1),(47,11,31,'Estado de presión','estado_presion','opcion',NULL,0,6,1),(48,11,31,'Responsable de inspección','responsable_inspeccion','texto',NULL,0,7,1),(49,11,32,'Tipo de camilla','tipo_camilla','opcion',NULL,0,1,1),(50,11,32,'Capacidad de carga','capacidad_carga_kg','numero','kg',0,2,1),(51,11,32,'Material de la camilla','material_camilla','texto',NULL,0,3,1),(52,11,32,'Dimensiones','dimensiones','texto',NULL,0,4,1),(53,11,32,'Fecha de última inspección','fecha_ultima_inspeccion','texto',NULL,0,5,1),(54,11,32,'Frecuencia de inspección','frecuencia_inspeccion_meses','numero','meses',0,6,1),(55,11,32,'Próxima inspección','fecha_proxima_inspeccion','texto',NULL,0,7,1),(56,11,32,'Accesorios','accesorios','texto',NULL,0,8,1),(57,11,33,'Tipo de botiquín','tipo_botiquin','opcion',NULL,0,1,1),(58,11,33,'Contenido del botiquín','contenido_botiquin','texto',NULL,0,2,1),(59,11,33,'Fecha de vencimiento de insumos','fecha_vencimiento_insumos','texto',NULL,0,3,1),(60,11,33,'Frecuencia de revisión','frecuencia_revision_meses','numero','meses',0,4,1),(61,11,33,'Responsable del botiquín','responsable_botiquin','texto',NULL,0,5,1),(62,11,34,'Tipo de EPP','tipo_epp','opcion_multiple',NULL,0,1,1),(63,11,34,'Talla','talla_epp','texto',NULL,0,2,1),(64,11,34,'Fecha de entrega','fecha_entrega_epp','texto',NULL,0,3,1),(65,11,34,'Fecha de vencimiento','fecha_vencimiento_epp','texto',NULL,0,4,1),(66,11,34,'Frecuencia de reposición','frecuencia_reposicion_meses','numero','meses',0,5,1),(67,11,34,'Responsable de entrega','responsable_entrega_epp','texto',NULL,0,6,1),(68,11,35,'Tipo de señalización','tipo_senalizacion','opcion',NULL,0,1,1),(69,11,35,'Material','material_senal','texto',NULL,0,2,1),(70,11,35,'Dimensiones','dimensiones_senal','texto',NULL,0,3,1),(71,11,35,'Cantidad','cantidad_senal','numero',NULL,0,4,1),(72,11,35,'Fecha de instalación','fecha_instalacion_senal','texto',NULL,0,5,1),(73,11,35,'Estado de la señal','estado_senal','opcion',NULL,0,6,1),(74,11,36,'Tipo de equipo de emergencia','tipo_equipo_emergencia','opcion',NULL,0,1,1),(75,11,36,'Fecha de última revisión','fecha_ultima_revision','texto',NULL,0,2,1),(76,11,36,'Frecuencia de revisión','frecuencia_revision_meses','numero','meses',0,3,1),(77,11,36,'Próxima revisión','fecha_proxima_revision','texto',NULL,0,4,1),(78,11,36,'Accesorios','accesorios_equipo','texto',NULL,0,5,1),(79,11,36,'Responsable','responsable_equipo','texto',NULL,0,6,1);
--
INSERT INTO `atributo_opciones` (`id_opcion`, `id_atributo`, `valor`, `orden`, `activo`) VALUES (57,42,'Polvo químico seco ABC',1,1),(58,42,'CO2',2,1),(59,42,'Agua presurizada',3,1),(60,42,'Espuma AFFF',4,1),(61,42,'Clase K',5,1),(62,42,'Halón',6,1),(63,42,'Otro',7,1),(64,47,'Óptima',1,1),(65,47,'Baja',2,1),(66,47,'Requiere recarga',3,1),(67,49,'Rígida',1,1),(68,49,'Plegable',2,1),(69,49,'Tabla espinal',3,1),(70,49,'Cuchara',4,1),(71,49,'Otro',5,1),(72,57,'Portátil',1,1),(73,57,'Fijo',2,1),(74,57,'Vehículo',3,1),(75,57,'Otro',4,1),(76,62,'Casco',1,1),(77,62,'Guantes',2,1),(78,62,'Gafas de protección',3,1),(79,62,'Protección auditiva',4,1),(80,62,'Arnés de seguridad',5,1),(81,62,'Botas de seguridad',6,1),(82,62,'Mascarilla',7,1),(83,62,'Otro',8,1),(84,68,'Evacuación',1,1),(85,68,'Prohibición',2,1),(86,68,'Obligación',3,1),(87,68,'Advertencia',4,1),(88,68,'Emergencia',5,1),(89,68,'Otro',6,1),(90,73,'Legible',1,1),(91,73,'Deteriorada',2,1),(92,73,'No legible',3,1),(93,74,'DEA',1,1),(94,74,'Lavaojos',2,1),(95,74,'Ducha de emergencia',3,1),(96,74,'Inmovilizador',4,1),(97,74,'Collarín',5,1),(98,74,'Kit de derrames',6,1),(99,74,'Otro',7,1);
--
INSERT INTO `cat_municipios` VALUES (1,'Cali','Valle del Cauca'),(2,'Palmira','Valle del Cauca'),(3,'Buenaventura','Valle del Cauca'),(4,'Bogota D.C.','Cundinamarca'),(5,'Medellin','Antioquia');
--
INSERT INTO `cat_pisos` VALUES (1,'Piso 1'),(2,'Piso 2'),(3,'Piso 3'),(4,'Sotano'),(5,'Sin piso');
--
INSERT INTO `cat_areas` VALUES (1,'Administracion'),(2,'Sistemas'),(3,'Bodega'),(4,'Recepcion'),(5,'Sala de Sistemas'),(6,'Aulas'),(7,'Mantenimiento');
--
INSERT INTO `inventario_fisico` (`id`, `nombre_activo`, `serial`, `estado`, `fecha_incorporacion`, `fecha_baja`, `valor_unitario`, `id_categoria`, `id_inventario`, `marca`, `modelo`, `codigo`, `iva`, `vida_util_anos`) VALUES (1,'Laptop Desarrollo','SN-HP-001',1,'2024-01-15',NULL,3500000.00,1,1,1,'VIVOBOOK 15','INV-001',19,5),(2,'PC Administrativo','SN-DELL-002',1,'2023-11-10',NULL,2800000.00,1,2,1,'VIVOBOOK 15','INV-002',19,5),(3,'Switch 24 Puertos','SN-CISCO-003',1,'2023-05-20',NULL,4200000.00,2,3,1,'VIVOBOOK 15','INV-003',19,5),(4,'Router Principal','SN-MK-004',1,'2024-02-01',NULL,2100000.00,2,4,1,'VIVOBOOK 15','INV-004',5,5),(5,'Camara Seguridad','SN-HIK-005',1,'2023-09-12',NULL,650000.00,4,5,1,'VIVOBOOK 15','INV-005',19,5),(6,'UPS Oficina','SN-APC-006',2,'2022-08-30',NULL,1800000.00,5,6,1,'VIVOBOOK 15','INV-006',19,5),(7,'Asus Vivobook pro 14','SN-8224-36XP',4,'2026-02-20',NULL,1500000.00,1,8,1,'VIVOBOOK PRO 14','FD-EQ-002',19,5),(8,'JBL 14 New Generation','SX-824-43XP',1,'2026-02-27',NULL,90000.00,1,12,1,'VIVOBOOK PRO 14','SA-EQ-006',19,5),(9,'HilkVision #1','SNK-23-45',5,'2026-03-03',NULL,10000000.00,4,14,1,'VIVOBOOK 15','FD-014-001',19,5),(10,'HilkVision #2','SNK-23-46',5,'2026-03-03',NULL,10000000.00,4,14,1,'VIVOBOOK 15','FD-014-002',19,5),(11,'HilkVision #3','SNK-23-47',1,'2026-03-03',NULL,10000000.00,4,14,1,'VIVOBOOK 15','FD-014-003',19,5),(12,'HilkVision #4','SNK-23-48',1,'2026-03-03',NULL,10000000.00,4,14,1,'VIVOBOOK 15','FD-014-004',19,5);
--
INSERT INTO `accesorios` VALUES (1,1,'Cargador','Cargador original HP',1,1),(2,1,'Mouse','Mouse inalambrico',1,1),(3,2,'Teclado','Teclado estandar USB',5,1),(4,3,'Cable de red','Cable UTP categoria 6',10,1),(5,5,'Soporte','Soporte metalico para camara',8,1),(6,6,'Bateria interna','Bateria de reemplazo',3,2);
--
INSERT INTO `accion` VALUES (1,'CREAR'),(2,'EDITAR'),(3,'ELIMINAR'),(4,'INGRESAR'),(5,'TRASLADAR');
--
INSERT INTO `alquiler` VALUES (1,'finalizado','BWT','Mini pelicula escolar',1,'2026-02-27','2026-03-09',1071000,2),(2,'cancelado','BWT','Mini pelicula escolar',1,'2026-02-27','2026-03-09',1071000,2),(3,'en curso','Cocktails jamundi','Evento celebrando aniversario del negocio',4,'2026-02-27','2026-03-02',160650,1),(4,'cotizacion','FERRETERIA LOS FER','Evento privado',7,'2026-02-27','2026-03-02',481950,3),(5,'en curso','FERRETERIA LOS FER','Evento publico',2,'2026-02-28','2026-03-01',160650,3),(6,'cotizacion','BWT','Evento privado',9,'2026-03-03','2026-03-08',267750,2),(7,'cancelado','BWT','Evento privado',10,'2026-03-03','2026-03-08',267750,2),(8,'cotizacion','BWT','Evento privado',10,'2026-03-03','2026-03-08',267750,1);
--
INSERT INTO `roles` VALUES (1,'ADMINISTRADOR'),(2,'OPERARIO/DIGITADOR'),(3,'AUDITOR INSTITUCIONAL'),(5,'RECURSOS HUMANOS');
--
INSERT INTO `sedes` (`id`, `nombre`, `direccion`, `id_municipio`, `activo`) VALUES (1,'FUNDAEC',NULL,1,1),(2,'CUBR',NULL,1,1);
--
INSERT INTO `sedes_zonas` (`id_zona`, `id_sede`, `nombre`, `activo`) VALUES (1,1,'Recepción',1),(2,1,'Contabilidad',1),(3,1,'Programa PAS',1),(4,1,'Comunicaciones',1),(5,1,'Finanzas',1),(6,1,'Administración y RR:HH',1),(7,1,'Programas',1),(8,1,'Dirección',1),(9,1,'Cocina primer piso',1),(10,1,'Cocina tercer piso',1),(11,1,'Comedor primer piso',1),(12,1,'Comedor tercer piso',1),(13,1,'Salón de reuniones primer piso',1),(14,1,'Salón de reuniones tercer piso',1),(15,1,'Oficina Taraneh',1),(16,2,'Oficina principal',1),(17,2,'Cocina',1),(18,2,'Comedor',1);
--
-- Areas / dependencias asociadas inicialmente a todas las sedes
--
INSERT INTO `sedes_areas` (`id_sede`, `id_area`) SELECT s.`id`, a.`id_area` FROM `sedes` s CROSS JOIN `cat_areas` a;
--
INSERT INTO `usuarios` (`usuario_cedula`, `primer_nombre`, `segundo_nombre`, `primer_apellido`, `segundo_apellido`, `correo`, `rol`, `estado`, `sede`, `fecha_vinculacion`) VALUES (1111,'prueba',NULL,'admin',NULL,'prueba@gmail.com',2,1,2,'2026-03-01 00:00:00'),(101010,'Alberto','Jose','Gomez','Perez','alberto@fundaec.org',1,1,1,'2026-03-01 00:00:00'),(112244887,'Prueba 2','','2 prueba','pruebas','hgustavo1407@gmail.com',1,1,1,'2026-03-01 00:00:00');
INSERT INTO `bitacora` VALUES (1,1,'Nuevo prestamo creado para el activo Asus Vivobook pro 14 (FD-EQ-002) asignado a Miguel Cuellar hasta el 2026-03-03','2026-03-01 07:42:18',101010,'PRESTAMOS'),(2,1,'Nuevo prestamo creado para el activo Router Principal (INV-004) asignado a Emmir Angel hasta el 2026-03-05','2026-03-01 14:58:15',101010,'PRESTAMOS'),(3,2,'Estado del usuario con cedula 112244887 cambiado a inactivo','2026-03-01 15:07:33',101010,'USUARIOS'),(4,2,'Estado del usuario con cedula 112244887 cambiado a activo','2026-03-01 15:07:37',101010,'USUARIOS'),(5,1,'Nuevo activo fisico creado: JBL 14 New Generation (ID: 12)','2026-03-01 15:29:15',101010,'INVENTARIO_FISICO'),(6,1,'Nuevo activo digital creado: Adobe editor (ID: 13)','2026-03-01 15:30:18',101010,'INVENTARIO_DIGITAL'),(7,2,'Rol actualizado: ADMINISTRADOR (ID: 1)','2026-03-01 10:43:22',101010,'ROLES'),(8,1,'Nuevo lote de activos: HilkVision (4 unidades) - ID Inventario: 14','2026-03-03 18:52:55',101010,'INVENTARIO_FISICO'),(9,2,'Unidad fisica ID 11 asignada en prestamo (ID: 5)','2026-03-03 19:25:48',101010,'PRESTAMOS'),(10,1,'Nuevo prestamo creado para Lector biometrico HilkVision (SN: SNK-23-47) asignado a Miguel Cuellar','2026-03-03 19:25:48',101010,'PRESTAMOS'),(11,1,'Nueva cotizacion de 2 unidades para BWT','2026-03-03 19:51:15',101010,'ALQUILER'),(12,2,'Alquiler #1 finalizado. Unidad ID 1 devuelta','2026-03-03 20:15:34',101010,'ALQUILER'),(13,2,'Alquiler #7 cancelado. Unidad ID 10 devuelta','2026-03-03 20:15:48',101010,'ALQUILER'),(14,1,'Nueva cotizacion de 1 unidades para BWT','2026-03-03 20:21:29',101010,'ALQUILER'),(15,2,'Prestamo #5 finalizado. Unidad fisica ID 11 devuelta','2026-03-03 20:26:00',101010,'PRESTAMOS'),(16,2,'Prestamo #5 marcado como finalizado','2026-03-03 20:26:00',101010,'PRESTAMOS'),(17,2,'Prestamo #3 finalizado. Unidad fisica ID 2 devuelta','2026-03-03 20:26:07',101010,'PRESTAMOS'),(18,2,'Prestamo #3 marcado como finalizado','2026-03-03 20:26:07',101010,'PRESTAMOS'),(19,1,'Nuevo prestamo creado para Laptop Asus Vivobook pro 14 (SN: SN-8224-36XP) asignado a Alberto Gomez (Cedula: 101010)','2026-03-03 21:25:00',101010,'PRESTAMOS'),(20,1,'Nuevo rol creado: Ingeniero (ID: 6) con 3 permisos y 1 tipos de notificaciones','2026-03-03 21:43:23',101010,'ROLES');
--
INSERT INTO `configuracion` VALUES (1,'empresa_razon_social','FUNDAEC - Fundacion para la Aplicacion y Ensenanza de las Ciencias','texto','empresa','Razon social de la empresa','2026-03-02 01:50:23',NULL),(2,'empresa_nit','900.231.554-1','texto','empresa','NIT o registro fiscal','2026-03-02 01:50:23',NULL),(3,'empresa_direccion','Diagonal 45 # 22-10, Sede Administrativa, Cali, Colombia','texto','empresa','Direccion principal','2026-03-02 01:50:23',NULL),(4,'empresa_email','administracion@fundaec.org','email','empresa','Email de contacto','2026-03-02 01:50:23',NULL),(5,'empresa_web','www.fundaec.org','texto','empresa','Sitio web corporativo','2026-03-02 01:50:23',NULL),(6,'prestamo_dias_maximo','15','numero','sistema','Duracion maxima de prestamo en dias','2026-03-02 01:50:23',NULL),(7,'prestamo_alerta_horas','24','numero','sistema','Horas antes del vencimiento para alertar','2026-03-02 01:50:23',NULL),(8,'stock_umbral_critico','3','numero','sistema','Cantidad minima para alerta de stock','2026-03-02 01:50:23',NULL),(9,'stock_notificar_director','1','booleano','sistema','Notificar al director en bajas de stock','2026-03-02 01:50:23',NULL),(10,'sesion_expiracion_minutos','60','numero','seguridad','Minutos de inactividad para cerrar sesion','2026-03-01 21:52:57',101010),(11,'login_intentos_maximos','4','numero','seguridad','Intentos fallidos antes de bloquear','2026-03-01 21:52:58',101010),(12,'2fa_habilitado','0','booleano','seguridad','Doble factor de autenticacion activado','2026-03-02 01:50:23',NULL),(13,'integracion_api_externa','0','booleano','integracion','Sincronizacion con ERP externo','2026-03-02 01:50:23',NULL),(14,'integracion_smtp','1','booleano','integracion','Envio de emails habilitado','2026-03-02 01:50:23',NULL),(15,'integracion_backup_nube','1','booleano','integracion','Respaldo en nube activado','2026-03-02 01:50:23',NULL);
INSERT INTO `configuracion` (`clave`, `valor`, `tipo`, `categoria`, `descripcion`, `ultima_modificacion`, `modificado_por`)
SELECT 'login_bloqueo_minutos', '15', 'numero', 'seguridad', 'Minutos de bloqueo tras superar los intentos fallidos de login', NOW(), NULL
WHERE NOT EXISTS (SELECT 1 FROM `configuracion` WHERE `clave` = 'login_bloqueo_minutos');
--
INSERT INTO `credenciales_ingreso` VALUES (1,'PR1','$2y$10$cfJF256M.HCEXukPfHVUBOstnb4j0paQXhicfOVEebnWur0T16aSS',1111,NULL),(2,'admin','$2y$10$54X.6mCeoNfw5X/zJjsC.enKJC.puvDp2LfjCZUAYU5UE4/uGxOaa',101010,NULL),(3,'pruebas123','$2y$10$nCTLQAAejmjuRC02QJamMOkvubzc.Q3a44y2n2EBmHI9SnFnOuLVu',112244887,NULL);
--
INSERT INTO `especificaciones` VALUES (1,1,'Procesador Intel Core i7 11th Gen'),(2,1,'RAM 16GB DDR4'),(3,1,'Disco SSD 512GB'),(4,2,'Procesador Intel Core i5'),(5,2,'RAM 8GB'),(6,3,'Soporte VLAN y QoS'),(7,3,'Administrable'),(8,4,'Firewall integrado'),(9,4,'VPN soportada'),(10,6,'Autonomia aproximada 45 minutos');
--
INSERT INTO `historial_inventario` VALUES (1,1,'2026-02-16 00:04:55','Registro','Equipo nuevo asignado a desarrollo'),(2,2,'2026-02-16 00:04:55','Asignacion','Equipos asignados a personal administrativo'),(3,3,'2026-02-16 00:04:55','Instalacion','Switch instalado en sala de sistemas'),(4,6,'2026-02-16 00:04:55','Mantenimiento','Cambio de baterias'),(5,5,'2026-02-16 00:04:55','Inspeccion','Revision de camaras de seguridad');
--
INSERT INTO `tipo_servicio` VALUES (3,'LICENCIA PERPETUA '),(4,'SUSCRIPCION ANUAL');
--
INSERT INTO `inventario_digital` VALUES (1,'Adobe Creative Cloud',1,9,'2026-02-20',0,4),(2,'Autodesk AutoCAD 3D',NULL,10,NULL,1,3),(3,'Microsoft 365',20,11,'2026-03-08',1,4),(4,'Adobe editor',7,13,'2026-03-13',1,4);
--
INSERT INTO `tipo_notificacion` VALUES (1,'alerta'),(2,'prestamo'),(3,'sistema'),(4,'exito');
--
INSERT INTO `notificacion` (`id_notificacion`, `tipo_notificacion`, `titulo`, `descripcion`, `referencia_id`, `referencia_tabla`, `prioridad`, `leida`, `eliminada`, `fecha_creacion`, `usuario_destino`) VALUES (1,2,'Nuevo Prestamo Registrado','Activo Asus Vivobook pro 14 (FD-EQ-002) asignado a Miguel Cuellar hasta el 2026-03-03',3,'prestamo','media',0,0,'2026-03-01 07:42:18',NULL),(2,2,'Nuevo Prestamo Registrado','Activo Router Principal (INV-004) asignado a Emmir Angel hasta el 2026-03-05',4,'prestamo','media',0,0,'2026-03-01 14:58:15',NULL),(3,2,'Nuevo Prestamo Registrado','Activo Lector biometrico HilkVision (SN: SNK-23-47) asignado a Miguel Cuellar hasta el 2026-03-12',5,'prestamo','media',1,0,'2026-03-03 19:25:48',NULL),(4,4,'Nueva Cotizacion Generada','Cotizacion para 2 unidades - Cliente: BWT',6,'alquiler','media',0,0,'2026-03-03 19:51:15',NULL),(5,4,'Nueva Cotizacion Generada','Cotizacion para 1 unidades - Cliente: BWT',8,'alquileres','media',0,0,'2026-03-03 20:21:29',NULL),(6,2,'Prestamo Asignado a tu Nombre','Se te ha asignado el activo Laptop Asus Vivobook pro 14 (Codigo: FD-EQ-002, SN: SN-8224-36XP). Fecha de retorno: 2026-03-06. Motivo: Jugar',6,'prestamo','media',0,0,'2026-03-03 21:25:00',101010),(7,2,'Nuevo Prestamo Registrado','Activo Laptop Asus Vivobook pro 14 (SN: SN-8224-36XP) asignado a Alberto Gomez hasta el 2026-03-06',6,'prestamo','media',0,0,'2026-03-03 21:25:00',NULL),(8,3,'PQRS Creada Exitosamente','Tu Reclamo ha sido registrada con el codigo PQR-260303212541EEAA. Recibiras actualizaciones cuando sea atendida.',2,'pqrs','media',0,0,'2026-03-03 21:25:41',101010),(9,3,'Nueva PQRS: PQR-260303212541EEAA','Nueva Reclamo creada por Alberto Gomez. Categoria: Mantenimiento. Prioridad: Urgente',2,'pqrs','alta',0,0,'2026-03-03 21:25:41',NULL);
--
INSERT INTO `permisos` (`id`, `clave`, `modulo`, `accion`, `nombre_permiso`, `descripcion`, `orden`, `activo`) VALUES
(1,'inventario_fisico.ver','Inventario físico','ver','Ver inventario físico','Consultar el listado y detalle de activos físicos',10,1),
(2,'inventario_fisico.crear','Inventario físico','crear','Registrar activos físicos','Crear nuevos activos físicos',11,1),
(3,'inventario_fisico.editar','Inventario físico','editar','Editar activos físicos','Modificar datos, garantía y periféricos de activos físicos',12,1),
(4,'inventario_fisico.eliminar','Inventario físico','eliminar','Eliminar activos físicos','Eliminar activos físicos sin historial operativo',13,1),
(5,'inventario_fisico.registrar_novedad','Inventario físico','registrar','Registrar novedades','Registrar novedades y notificar revisiones',14,1),
(6,'traslados.ver','Traslados','ver','Ver traslados','Consultar el historial de traslados',20,1),
(7,'traslados.registrar','Traslados','registrar','Registrar traslados','Registrar movimientos de activos entre ubicaciones',21,1),
(8,'inventario_digital.ver','Licencias digitales','ver','Ver licencias digitales','Consultar software y licencias',30,1),
(9,'inventario_digital.crear','Licencias digitales','crear','Registrar licencias digitales','Crear nuevas licencias digitales',31,1),
(10,'prestamos.ver','Préstamos','ver','Ver préstamos','Consultar préstamos activos e historial',40,1),
(11,'prestamos.crear','Préstamos','crear','Registrar préstamos','Registrar salidas en préstamo',41,1),
(12,'prestamos.finalizar','Préstamos','gestionar','Finalizar préstamos','Registrar devoluciones y finalizar préstamos',42,1),
(13,'alquileres.ver','Alquileres','ver','Ver alquileres','Consultar alquileres y cotizaciones',50,1),
(14,'alquileres.crear','Alquileres','crear','Crear cotizaciones de alquiler','Generar nuevas cotizaciones de alquiler',51,1),
(15,'alquileres.gestionar','Alquileres','gestionar','Gestionar alquileres','Iniciar, finalizar o cancelar alquileres',52,1),
(16,'calendario.ver','Calendario','ver','Ver calendario','Consultar el calendario operativo',60,1),
(17,'calendario.crear','Calendario','crear','Programar operaciones','Crear operaciones en el calendario',61,1),
(18,'calendario.editar','Calendario','editar','Editar operaciones','Modificar operaciones propias del calendario',62,1),
(19,'calendario.eliminar','Calendario','eliminar','Eliminar operaciones','Eliminar operaciones propias del calendario',63,1),
(20,'pqrs.ver','PQRS','ver','Ver PQRS','Acceder a la bandeja y detalle de PQRS',70,1),
(21,'pqrs.crear','PQRS','crear','Crear PQRS','Radicar nuevas peticiones, quejas, reclamos o sugerencias',71,1),
(22,'pqrs.gestionar','PQRS','gestionar','Gestionar PQRS','Responder, actualizar y cerrar solicitudes',72,1),
(23,'notificaciones.ver','Notificaciones','ver','Ver notificaciones','Consultar el centro de notificaciones y detalles',80,1),
(24,'notificaciones.marcar_leida','Notificaciones','editar','Marcar notificaciones como leídas','Marcar notificaciones individuales o todas como leídas',81,1),
(25,'notificaciones.revisar','Notificaciones','gestionar','Marcar alertas como revisadas','Cerrar alertas críticas y novedades pendientes',82,1),
(26,'notificaciones.eliminar','Notificaciones','eliminar','Eliminar notificaciones','Eliminar notificaciones no críticas o ya revisadas',83,1),
(27,'auditoria.ver','Auditoría','ver','Ver auditoría','Consultar la bitácora de auditoría',90,1),
(28,'auditoria.exportar','Auditoría','exportar','Exportar auditoría','Descargar la bitácora en CSV',91,1),
(29,'reportes.ver','Reportes','ver','Ver reportes','Consultar reportes operativos',100,1),
(30,'reportes.exportar','Reportes','exportar','Exportar reportes','Descargar reportes en Excel/CSV',101,1),
(31,'economico.ver','Económico','ver','Ver reporte económico','Consultar depreciación, valor neto y ROI',110,1),
(32,'economico.exportar','Económico','exportar','Exportar reporte económico','Generar el reporte económico en PDF',111,1),
(33,'catalogos.ver','Catálogos','ver','Ver catálogos','Consultar catálogos maestros',120,1),
(34,'catalogos.gestionar','Catálogos','gestionar','Gestionar catálogos','Crear, editar y eliminar registros de catálogos',121,1),
(35,'usuarios.ver','Usuarios y roles','ver','Ver usuarios','Consultar usuarios del sistema',130,1),
(36,'usuarios.gestionar','Usuarios y roles','gestionar','Gestionar usuarios','Crear, editar, activar o desactivar usuarios',131,1),
(37,'roles.gestionar','Usuarios y roles','gestionar','Gestionar roles y permisos','Crear y editar roles y sus permisos',132,1),
(38,'configuracion.ver','Configuración','ver','Ver configuración','Consultar la configuración general',140,1),
(39,'configuracion.gestionar','Configuración','gestionar','Modificar configuración','Cambiar parámetros generales del sistema',141,1);
--
INSERT INTO `pqrs` VALUES (1,'PQR-26030320491743E9',101010,'Queja','Infraestructura','Humedad en los banos',NULL,'Pendiente','Normal',NULL,NULL,NULL,'2026-03-03 20:49:17','2026-03-03 20:49:17',NULL),(2,'PQR-260303212541EEAA',101010,'Reclamo','Mantenimiento','Mantenimiento a/c',NULL,'Pendiente','Urgente',NULL,NULL,NULL,'2026-03-03 21:25:41','2026-03-03 21:25:41',NULL);
--
INSERT INTO `prestamo` (`id_prestamo`, `id_activo_fisico`, `usuario_responsable`, `responsable`, `fecha_inicio`, `fecha_fin`, `cantidad`, `estado`, `motivo`) VALUES (1,1,NULL,'Miguel Cuellar','2026-02-26','2026-03-04',1,'finalizado','Llevar a revisar por temas de hardware'),(2,7,NULL,'Jhon Jairo','2026-03-02','2026-03-04',1,'finalizado','Motivo de trabajo de campo'),(3,2,NULL,'Miguel Cuellar','2026-03-01','2026-03-03',1,'finalizado','Uso temporal mientras reparan mi pc asignada'),(4,8,NULL,'Emmir Angel','2026-03-02','2026-03-05',1,'activo','Evento privado'),(5,11,NULL,'Miguel Cuellar','2026-03-03','2026-03-12',1,'finalizado','conff'),(6,7,101010,'Alberto Gomez','2026-03-03','2026-03-06',1,'activo','Jugar');
--
INSERT INTO `rol_notificacion` VALUES (1,1),(1,2),(1,3),(1,4),(2,1),(2,2),(2,4),(3,1),(3,3),(5,1),(5,3),(5,4);
--
INSERT INTO `rol_permiso` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),(1,13),(1,14),(1,15),(1,16),(1,17),(1,18),(1,19),(1,20),(1,21),(1,22),(1,23),(1,24),(1,25),(1,26),(1,27),(1,28),(1,29),(1,30),(1,31),(1,32),(1,33),(1,34),(1,35),(1,36),(1,37),(1,38),(1,39),(2,1),(2,2),(2,3),(2,5),(2,6),(2,7),(2,8),(2,9),(2,10),(2,11),(2,12),(2,13),(2,14),(2,15),(2,16),(2,17),(2,18),(2,19),(2,21),(2,23),(2,24),(2,25),(2,26),(3,1),(3,6),(3,8),(3,10),(3,13),(3,16),(3,21),(3,23),(3,24),(3,25),(3,26),(3,27),(3,28),(3,29),(3,30),(3,31),(3,32),(5,1),(5,6),(5,8),(5,10),(5,13),(5,16),(5,20),(5,21),(5,22),(5,23),(5,24),(5,25),(5,26);
--
SET FOREIGN_KEY_CHECKS=1;

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
