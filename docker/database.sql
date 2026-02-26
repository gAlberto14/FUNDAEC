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

--
-- Table structure for table `accesorios`
--

DROP TABLE IF EXISTS `accesorios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `accesorios` (
  `id_accesorio` int NOT NULL AUTO_INCREMENT,
  `id_inventario` int NOT NULL,
  `nombre_accesorio` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `estado` tinyint NOT NULL COMMENT '1=Activo, 2=Da├▒ado, 3=Baja',
  PRIMARY KEY (`id_accesorio`),
  KEY `fk_accesorios_inventario` (`id_inventario`),
  CONSTRAINT `fk_accesorios_inventario` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accesorios`
--

LOCK TABLES `accesorios` WRITE;
/*!40000 ALTER TABLE `accesorios` DISABLE KEYS */;
INSERT INTO `accesorios` VALUES (1,1,'Cargador','Cargador original HP',1,1),(2,1,'Mouse','Mouse inal├ímbrico',1,1),(3,2,'Teclado','Teclado est├índar USB',5,1),(4,3,'Cable de red','Cable UTP categor├¡a 6',10,1),(5,5,'Soporte','Soporte met├ílico para c├ímara',8,1),(6,6,'Bater├¡a interna','Bater├¡a de reemplazo',3,2);
/*!40000 ALTER TABLE `accesorios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_equipos`
--

DROP TABLE IF EXISTS `categorias_equipos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias_equipos` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_equipos`
--

LOCK TABLES `categorias_equipos` WRITE;
/*!40000 ALTER TABLE `categorias_equipos` DISABLE KEYS */;
INSERT INTO `categorias_equipos` VALUES (1,'Computadores','Equipos de c├│mputo de escritorio y port├ítiles'),(2,'Redes','Equipos de red y comunicaciones'),(3,'Perif├®ricos','Dispositivos de entrada y salida'),(4,'Seguridad','Equipos de seguridad electr├│nica'),(5,'Energ├¡a','Equipos de respaldo y energ├¡a');
/*!40000 ALTER TABLE `categorias_equipos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `credenciales_ingreso`
--

DROP TABLE IF EXISTS `credenciales_ingreso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `credenciales_ingreso` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(100) NOT NULL,
  `contrase├▒a` varchar(250) NOT NULL,
  `usuario_cedula` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_credenciales` (`usuario_cedula`),
  CONSTRAINT `fk_credenciales` FOREIGN KEY (`usuario_cedula`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `credenciales_ingreso`
--

LOCK TABLES `credenciales_ingreso` WRITE;
/*!40000 ALTER TABLE `credenciales_ingreso` DISABLE KEYS */;
INSERT INTO `credenciales_ingreso` VALUES (1,'PR1','1234',1111),(2,'admin','$2y$10$54X.6mCeoNfw5X/zJjsC.enKJC.puvDp2LfjCZUAYU5UE4/uGxOaa',101010),(3,'pruebas123','$2y$10$nCTLQAAejmjuRC02QJamMOkvubzc.Q3a44y2n2EBmHI9SnFnOuLVu',112244887);
/*!40000 ALTER TABLE `credenciales_ingreso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `especificaciones`
--

DROP TABLE IF EXISTS `especificaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `especificaciones` (
  `id_especificacion` int NOT NULL AUTO_INCREMENT,
  `id_inventario` int NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  PRIMARY KEY (`id_especificacion`),
  KEY `fk_especificaciones_inventario` (`id_inventario`),
  CONSTRAINT `fk_especificaciones_inventario` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `especificaciones`
--

LOCK TABLES `especificaciones` WRITE;
/*!40000 ALTER TABLE `especificaciones` DISABLE KEYS */;
INSERT INTO `especificaciones` VALUES (1,1,'Procesador Intel Core i7 11th Gen'),(2,1,'RAM 16GB DDR4'),(3,1,'Disco SSD 512GB'),(4,2,'Procesador Intel Core i5'),(5,2,'RAM 8GB'),(6,3,'Soporte VLAN y QoS'),(7,3,'Administrable'),(8,4,'Firewall integrado'),(9,4,'VPN soportada'),(10,6,'Autonom├¡a aproximada 45 minutos');
/*!40000 ALTER TABLE `especificaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estado_inventario`
--

DROP TABLE IF EXISTS `estado_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estado_inventario` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estado_inventario`
--

LOCK TABLES `estado_inventario` WRITE;
/*!40000 ALTER TABLE `estado_inventario` DISABLE KEYS */;
INSERT INTO `estado_inventario` VALUES (1,'DISPONIBLE'),(2,'NO DISPONIBLE'),(3,'MANTENIMIENTO');
/*!40000 ALTER TABLE `estado_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historial_inventario`
--

DROP TABLE IF EXISTS `historial_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `historial_inventario` (
  `id_historial` int NOT NULL AUTO_INCREMENT,
  `id_inventario` int NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `accion` varchar(100) NOT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_historial`),
  KEY `fk_historial_inventario` (`id_inventario`),
  CONSTRAINT `fk_historial_inventario` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historial_inventario`
--

LOCK TABLES `historial_inventario` WRITE;
/*!40000 ALTER TABLE `historial_inventario` DISABLE KEYS */;
INSERT INTO `historial_inventario` VALUES (1,1,'2026-02-16 00:04:55','Registro','Equipo nuevo asignado a desarrollo'),(2,2,'2026-02-16 00:04:55','Asignaci├│n','Equipos asignados a personal administrativo'),(3,3,'2026-02-16 00:04:55','Instalaci├│n','Switch instalado en sala de sistemas'),(4,6,'2026-02-16 00:04:55','Mantenimiento','Cambio de bater├¡as'),(5,5,'2026-02-16 00:04:55','Inspecci├│n','Revisi├│n de c├ímaras de seguridad');
/*!40000 ALTER TABLE `historial_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario`
--

DROP TABLE IF EXISTS `inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventario` (
  `id_inventario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `tipo_inventario` int NOT NULL,
  `id_ubicacion` int DEFAULT NULL,
  `activo` tinyint(1) NOT NULL,
  `fecha_creacion` datetime NOT NULL,
  PRIMARY KEY (`id_inventario`),
  KEY `inventario_ubicacion_FK` (`id_ubicacion`),
  KEY `inventario_tipo_inventario_FK` (`tipo_inventario`),
  CONSTRAINT `inventario_tipo_inventario_FK` FOREIGN KEY (`tipo_inventario`) REFERENCES `tipo_inventario` (`id_tipo_inv`),
  CONSTRAINT `inventario_ubicacion_FK` FOREIGN KEY (`id_ubicacion`) REFERENCES `ubicacion` (`id_ubicacion`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario`
--

LOCK TABLES `inventario` WRITE;
/*!40000 ALTER TABLE `inventario` DISABLE KEYS */;
INSERT INTO `inventario` VALUES (1,'Laptop Desarrollo',1,1,1,'2025-01-17 00:00:00'),(2,'PC Administrativo',1,1,1,'2025-01-17 00:00:00'),(3,'Switch 24 Puertos',1,1,1,'2025-01-17 00:00:00'),(4,'Router Principal',1,1,1,'2025-01-17 00:00:00'),(5,'C├ímara Seguridad',1,2,1,'2025-01-17 00:00:00'),(6,'UPS Oficina',1,1,1,'2025-01-17 00:00:00'),(8,'Laptop Asus Vivobook pro 14',1,2,1,'2026-02-23 01:24:10'),(9,'Lic Adobe Creative Cloud',2,NULL,1,'2026-02-23 01:24:10'),(10,'Autodesk AutoCAD 3D',2,NULL,1,'2026-02-23 01:24:10'),(11,'Licencia Microsoft',2,NULL,1,'2026-02-24 02:17:06');
/*!40000 ALTER TABLE `inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario_digital`
--

DROP TABLE IF EXISTS `inventario_digital`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_digital`
--

LOCK TABLES `inventario_digital` WRITE;
/*!40000 ALTER TABLE `inventario_digital` DISABLE KEYS */;
INSERT INTO `inventario_digital` VALUES (1,'Adobe Creative Cloud',1,9,'2026-02-20',0,4),(2,'Autodesk AutoCAD 3D',NULL,10,NULL,1,3),(3,'Microsoft 365',20,11,'2026-03-08',1,4);
/*!40000 ALTER TABLE `inventario_digital` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario_fisico`
--

DROP TABLE IF EXISTS `inventario_fisico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventario_fisico` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_activo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `serial` varchar(100) DEFAULT NULL,
  `estado` int NOT NULL COMMENT '1=Activo, 2=Mantenimiento, 3=Baja',
  `fecha_incorporacion` date NOT NULL,
  `fecha_baja` date DEFAULT NULL,
  `valor_unitario` decimal(12,2) DEFAULT NULL,
  `id_categoria` int NOT NULL,
  `id_inventario` decimal(10,0) NOT NULL,
  `marca` int NOT NULL,
  `modelo` int NOT NULL,
  `codigo` varchar(100) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial` (`serial`),
  KEY `idx_inventario_categoria` (`id_categoria`),
  KEY `idx_inventario_estado` (`estado`),
  KEY `inventario_fisico_marca_FK` (`marca`),
  KEY `inventario_fisico_modelo_marca_FK` (`modelo`),
  CONSTRAINT `inventario_fisico_categorias_equipos_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`),
  CONSTRAINT `inventario_fisico_estado_inventario_FK` FOREIGN KEY (`estado`) REFERENCES `estado_inventario` (`id`),
  CONSTRAINT `inventario_fisico_marca_FK` FOREIGN KEY (`marca`) REFERENCES `marca` (`mar_id`),
  CONSTRAINT `inventario_fisico_modelo_marca_FK` FOREIGN KEY (`modelo`) REFERENCES `modelo_marca` (`mod_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_fisico`
--

LOCK TABLES `inventario_fisico` WRITE;
/*!40000 ALTER TABLE `inventario_fisico` DISABLE KEYS */;
INSERT INTO `inventario_fisico` VALUES (1,'Laptop Desarrollo','SN-HP-001',1,'2024-01-15',NULL,3500000.00,1,1,1,1,'INV-001',5),(2,'PC Administrativo','SN-DELL-002',1,'2023-11-10',NULL,2800000.00,1,2,1,1,'INV-002',5),(3,'Switch 24 Puertos','SN-CISCO-003',1,'2023-05-20',NULL,4200000.00,2,3,1,1,'INV-003',5),(4,'Router Principal','SN-MK-004',1,'2024-02-01',NULL,2100000.00,2,4,1,1,'INV-004',5),(5,'C├ímara Seguridad','SN-HIK-005',1,'2023-09-12',NULL,650000.00,4,5,1,1,'INV-005',5),(6,'UPS Oficina','SN-APC-006',2,'2022-08-30',NULL,1800000.00,5,6,1,1,'INV-006',5),(7,'Asus Vivobook pro 14','SN-8224-36XP',1,'2026-02-20',NULL,1500000.00,1,8,1,2,'FD-EQ-002',8);
/*!40000 ALTER TABLE `inventario_fisico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marca`
--

DROP TABLE IF EXISTS `marca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marca` (
  `mar_id` int NOT NULL AUTO_INCREMENT,
  `mar_nombre` varchar(255) NOT NULL,
  PRIMARY KEY (`mar_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marca`
--

LOCK TABLES `marca` WRITE;
/*!40000 ALTER TABLE `marca` DISABLE KEYS */;
INSERT INTO `marca` VALUES (1,'ASUS');
/*!40000 ALTER TABLE `marca` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modelo_marca`
--

DROP TABLE IF EXISTS `modelo_marca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modelo_marca` (
  `mod_id` int NOT NULL AUTO_INCREMENT,
  `mod_nombre` varchar(100) NOT NULL,
  `mar_id` int NOT NULL,
  PRIMARY KEY (`mod_id`),
  KEY `modelo_marca_marca_FK` (`mar_id`),
  CONSTRAINT `modelo_marca_marca_FK` FOREIGN KEY (`mar_id`) REFERENCES `marca` (`mar_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modelo_marca`
--

LOCK TABLES `modelo_marca` WRITE;
/*!40000 ALTER TABLE `modelo_marca` DISABLE KEYS */;
INSERT INTO `modelo_marca` VALUES (1,'VIVOBOOK 15',1),(2,'VIVOBOOK PRO 14',1);
/*!40000 ALTER TABLE `modelo_marca` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permisos`
--

DROP TABLE IF EXISTS `permisos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permisos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_permiso` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permisos`
--

LOCK TABLES `permisos` WRITE;
/*!40000 ALTER TABLE `permisos` DISABLE KEYS */;
INSERT INTO `permisos` VALUES (1,'Inventario F├¡sico (Ver)'),(2,'Activos (Crear/Editar)'),(3,'Pr├®stamos (Aprobar)'),(4,'Auditor├¡a (Solo Lectura)'),(5,'Reportes (Exportar)'),(6,'Usuarios (Gestionar)'),(7,'Analista de datos(Data)');
/*!40000 ALTER TABLE `permisos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol_permiso`
--

DROP TABLE IF EXISTS `rol_permiso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol_permiso` (
  `rol_id` int NOT NULL,
  `permiso_id` int NOT NULL,
  PRIMARY KEY (`rol_id`,`permiso_id`),
  KEY `permiso_id` (`permiso_id`),
  CONSTRAINT `rol_permiso_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`) ON DELETE CASCADE,
  CONSTRAINT `rol_permiso_ibfk_2` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol_permiso`
--

LOCK TABLES `rol_permiso` WRITE;
/*!40000 ALTER TABLE `rol_permiso` DISABLE KEYS */;
INSERT INTO `rol_permiso` VALUES (1,1),(1,2),(1,3),(1,4),(5,4),(1,5),(5,5),(1,6),(2,6),(5,6);
/*!40000 ALTER TABLE `rol_permiso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `rol_id` int NOT NULL AUTO_INCREMENT,
  `rol_nombre` varchar(255) NOT NULL,
  PRIMARY KEY (`rol_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'ADMINISTRADOR'),(2,'OPERADOR LOGISTICO '),(5,'Recursos Humanos');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sedes`
--

DROP TABLE IF EXISTS `sedes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sedes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sedes`
--

LOCK TABLES `sedes` WRITE;
/*!40000 ALTER TABLE `sedes` DISABLE KEYS */;
INSERT INTO `sedes` VALUES (1,'Sede Principal',NULL,1),(2,'Cali - Sede Sur',NULL,1);
/*!40000 ALTER TABLE `sedes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_inventario`
--

DROP TABLE IF EXISTS `tipo_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipo_inventario` (
  `id_tipo_inv` int NOT NULL AUTO_INCREMENT,
  `nombre_tipo_inv` varchar(200) NOT NULL,
  PRIMARY KEY (`id_tipo_inv`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_inventario`
--

LOCK TABLES `tipo_inventario` WRITE;
/*!40000 ALTER TABLE `tipo_inventario` DISABLE KEYS */;
INSERT INTO `tipo_inventario` VALUES (1,'FISICO'),(2,'DIGITAL');
/*!40000 ALTER TABLE `tipo_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_servicio`
--

DROP TABLE IF EXISTS `tipo_servicio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipo_servicio` (
  `tipo_servicio_id` int NOT NULL AUTO_INCREMENT,
  `tipo_servicio_nombre` varchar(200) NOT NULL,
  PRIMARY KEY (`tipo_servicio_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_servicio`
--

LOCK TABLES `tipo_servicio` WRITE;
/*!40000 ALTER TABLE `tipo_servicio` DISABLE KEYS */;
INSERT INTO `tipo_servicio` VALUES (3,'LICENCIA PERPETUA '),(4,'SUSCRIPCION ANUAL');
/*!40000 ALTER TABLE `tipo_servicio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ubicacion`
--

DROP TABLE IF EXISTS `ubicacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ubicacion` (
  `id_ubicacion` int NOT NULL AUTO_INCREMENT,
  `nombre_ubicacion` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_ubicacion`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ubicacion`
--

LOCK TABLES `ubicacion` WRITE;
/*!40000 ALTER TABLE `ubicacion` DISABLE KEYS */;
INSERT INTO `ubicacion` VALUES (1,'Oficina Principal','Sede administrativa central'),(2,'Sala de Sistemas','├ürea de servidores y redes'),(3,'Bodega','Almacenamiento de equipos'),(4,'Recepci├│n','├ürea de atenci├│n al p├║blico'),(5,'Sucursal Norte','Oficina secundaria');
/*!40000 ALTER TABLE `ubicacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  PRIMARY KEY (`usuario_cedula`),
  KEY `usuarios_roles_FK` (`rol`),
  KEY `usuarios_sedes_FK` (`sede`),
  CONSTRAINT `usuarios_roles_FK` FOREIGN KEY (`rol`) REFERENCES `roles` (`rol_id`),
  CONSTRAINT `usuarios_sedes_FK` FOREIGN KEY (`sede`) REFERENCES `sedes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1111,'prueba',NULL,'admin',NULL,'prueba@gmail.com',2,1,2),(101010,'Alberto','Jose','Gomez','Perez','alberto@fundaec.org',1,1,1),(112244887,'Prueba 2','','2 prueba','pruebas','hgustavo1407@gmail.com',1,1,1);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-26  1:10:23
