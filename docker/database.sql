-- MySQL dump 10.13  Distrib 8.0.44, for Linux (x86_64)
--
-- Host: localhost    Database: inventario_db
-- ------------------------------------------------------
-- Server version	8.0.44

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
-- Table structure for table `accion`
--

DROP TABLE IF EXISTS `accion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `accion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accion`
--

LOCK TABLES `accion` WRITE;
/*!40000 ALTER TABLE `accion` DISABLE KEYS */;
INSERT INTO `accion` VALUES (1,'CREAR'),(2,'EDITAR'),(3,'ELIMINAR');
/*!40000 ALTER TABLE `accion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `alquiler`
--

DROP TABLE IF EXISTS `alquiler`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alquiler`
--

LOCK TABLES `alquiler` WRITE;
/*!40000 ALTER TABLE `alquiler` DISABLE KEYS */;
INSERT INTO `alquiler` VALUES (1,'en curso','BWT','Mini pelicula escolar',1,'2026-02-27','2026-03-09',1071000,2),(2,'cancelado','BWT','Mini pelicula escolar',1,'2026-02-27','2026-03-09',1071000,2),(3,'cotizacion','Cocktails jamundi','Evento celebrando aniversario del negocio',4,'2026-02-27','2026-03-02',160650,1),(4,'cotizacion','FERRETERIA LOS FER','Evento privado',7,'2026-02-27','2026-03-02',481950,3),(5,'en curso','FERRETERIA LOS FER','Evento publico',2,'2026-02-28','2026-03-01',160650,3);
/*!40000 ALTER TABLE `alquiler` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bitacora`
--

DROP TABLE IF EXISTS `bitacora`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bitacora`
--

LOCK TABLES `bitacora` WRITE;
/*!40000 ALTER TABLE `bitacora` DISABLE KEYS */;
INSERT INTO `bitacora` VALUES (1,1,'Nuevo pr├®stamo creado para el activo Asus Vivobook pro 14 (FD-EQ-002) asignado a Miguel Cuellar hasta el 2026-03-03','2026-03-01 07:42:18',101010,'PRESTAMOS'),(2,1,'Nuevo pr├®stamo creado para el activo Router Principal (INV-004) asignado a Emmir Angel hasta el 2026-03-05','2026-03-01 14:58:15',101010,'PRESTAMOS'),(3,2,'Estado del usuario con c├®dula 112244887 cambiado a inactivo','2026-03-01 15:07:33',101010,'USUARIOS'),(4,2,'Estado del usuario con c├®dula 112244887 cambiado a activo','2026-03-01 15:07:37',101010,'USUARIOS'),(5,1,'Nuevo activo f├¡sico creado: JBL 14 New Generation (ID: 12)','2026-03-01 15:29:15',101010,'INVENTARIO_FISICO'),(6,1,'Nuevo activo digital creado: Adobe editor (ID: 13)','2026-03-01 15:30:18',101010,'INVENTARIO_DIGITAL'),(7,2,'Rol actualizado: ADMINISTRADOR (ID: 1)','2026-03-01 10:43:22',101010,'ROLES'),(8,1,'Nuevo usuario creado: Jhon Cundumi (C├®dula: 1108561)','2026-03-01 18:51:25',101010,'USUARIOS'),(9,2,'Stock del activo ID 8 reducido en 3 unidades por nuevo pr├®stamo (ID: 5)','2026-03-01 20:40:56',1108561,'PRESTAMOS'),(10,1,'Nuevo pr├®stamo creado para el activo JBL 14 New Generation (SA-EQ-006) asignado a Emmir RR Martin hasta el 2026-03-19','2026-03-01 20:40:56',1108561,'PRESTAMOS');
/*!40000 ALTER TABLE `bitacora` ENABLE KEYS */;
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
  `contrasena` varchar(250) NOT NULL,
  `fecha_cambio_password` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_cedula` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_credenciales` (`usuario_cedula`),
  CONSTRAINT `fk_credenciales` FOREIGN KEY (`usuario_cedula`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `credenciales_ingreso`
--

LOCK TABLES `credenciales_ingreso` WRITE;
/*!40000 ALTER TABLE `credenciales_ingreso` DISABLE KEYS */;
INSERT INTO `credenciales_ingreso` VALUES (1,'PR1','1234','2026-01-15 09:00:00',1111),(2,'admin','$2y$10$54X.6mCeoNfw5X/zJjsC.enKJC.puvDp2LfjCZUAYU5UE4/uGxOaa','2026-01-20 10:30:00',101010),(3,'pruebas123','$2y$10$nCTLQAAejmjuRC02QJamMOkvubzc.Q3a44y2n2EBmHI9SnFnOuLVu','2026-02-05 14:10:00',112244887),(4,'Emmir','$2y$10$zTCwCO/BPWAWAzYhhfsWqehsJjwCKHl53KLd9G5/JlOSOkFnCZeG.','2026-03-01 18:51:25',1108561);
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estado_inventario`
--

LOCK TABLES `estado_inventario` WRITE;
/*!40000 ALTER TABLE `estado_inventario` DISABLE KEYS */;
INSERT INTO `estado_inventario` VALUES (1,'DISPONIBLE'),(2,'NO DISPONIBLE'),(3,'MANTENIMIENTO'),(4,'ALQUILER');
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario`
--

LOCK TABLES `inventario` WRITE;
/*!40000 ALTER TABLE `inventario` DISABLE KEYS */;
INSERT INTO `inventario` VALUES (1,'Laptop Desarrollo',1,1,1,'2025-01-17 00:00:00'),(2,'PC Administrativo',1,1,1,'2025-01-17 00:00:00'),(3,'Switch 24 Puertos',1,1,1,'2025-01-17 00:00:00'),(4,'Router Principal',1,1,1,'2025-01-17 00:00:00'),(5,'C├ímara Seguridad',1,2,1,'2025-01-17 00:00:00'),(6,'UPS Oficina',1,1,1,'2025-01-17 00:00:00'),(8,'Laptop Asus Vivobook pro 14',1,2,1,'2026-02-23 01:24:10'),(9,'Lic Adobe Creative Cloud',2,NULL,1,'2026-02-23 01:24:10'),(10,'Autodesk AutoCAD 3D',2,NULL,1,'2026-02-23 01:24:10'),(11,'Licencia Microsoft',2,NULL,1,'2026-02-24 02:17:06'),(12,'Parlantes JBL',1,1,1,'2026-03-01 15:29:15'),(13,'Licencia editor adobe editor',2,NULL,1,'2026-03-01 15:30:18');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_digital`
--

LOCK TABLES `inventario_digital` WRITE;
/*!40000 ALTER TABLE `inventario_digital` DISABLE KEYS */;
INSERT INTO `inventario_digital` VALUES (1,'Adobe Creative Cloud',1,9,'2026-02-20',0,4),(2,'Autodesk AutoCAD 3D',NULL,10,NULL,1,3),(3,'Microsoft 365',20,11,'2026-03-08',1,4),(4,'Adobe editor',7,13,'2026-03-13',1,4);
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
  `id_inventario` int NOT NULL,
  `marca` int NOT NULL,
  `modelo` int NOT NULL,
  `codigo` varchar(100) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '1',
  `iva` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial` (`serial`),
  KEY `idx_inventario_categoria` (`id_categoria`),
  KEY `idx_inventario_estado` (`estado`),
  KEY `inventario_fisico_marca_FK` (`marca`),
  KEY `inventario_fisico_modelo_marca_FK` (`modelo`),
  KEY `inventario_fisico_inventario_FK` (`id_inventario`),
  CONSTRAINT `inventario_fisico_categorias_equipos_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`),
  CONSTRAINT `inventario_fisico_estado_inventario_FK` FOREIGN KEY (`estado`) REFERENCES `estado_inventario` (`id`),
  CONSTRAINT `inventario_fisico_inventario_FK` FOREIGN KEY (`id_inventario`) REFERENCES `inventario` (`id_inventario`),
  CONSTRAINT `inventario_fisico_marca_FK` FOREIGN KEY (`marca`) REFERENCES `marca` (`mar_id`),
  CONSTRAINT `inventario_fisico_modelo_marca_FK` FOREIGN KEY (`modelo`) REFERENCES `modelo_marca` (`mod_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_fisico`
--

LOCK TABLES `inventario_fisico` WRITE;
/*!40000 ALTER TABLE `inventario_fisico` DISABLE KEYS */;
INSERT INTO `inventario_fisico` VALUES (1,'Laptop Desarrollo','SN-HP-001',1,'2024-01-15',NULL,3500000.00,1,1,1,1,'INV-001',3,19),(2,'PC Administrativo','SN-DELL-002',1,'2023-11-10',NULL,2800000.00,1,2,1,1,'INV-002',2,19),(3,'Switch 24 Puertos','SN-CISCO-003',1,'2023-05-20',NULL,4200000.00,2,3,1,1,'INV-003',5,19),(4,'Router Principal','SN-MK-004',1,'2024-02-01',NULL,2100000.00,2,4,1,1,'INV-004',2,5),(5,'C├ímara Seguridad','SN-HIK-005',1,'2023-09-12',NULL,650000.00,4,5,1,1,'INV-005',5,19),(6,'UPS Oficina','SN-APC-006',2,'2022-08-30',NULL,1800000.00,5,6,1,1,'INV-006',5,19),(7,'Asus Vivobook pro 14','SN-8224-36XP',1,'2026-02-20',NULL,1500000.00,1,8,1,2,'FD-EQ-002',4,19),(8,'JBL 14 New Generation','SX-824-43XP',1,'2026-02-27',NULL,90000.00,1,12,1,2,'SA-EQ-006',4,19);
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
-- Table structure for table `notificacion`
--

DROP TABLE IF EXISTS `notificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacion` (
  `id_notificacion` int NOT NULL AUTO_INCREMENT,
  `tipo_notificacion` int NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `referencia_id` int DEFAULT NULL COMMENT 'ID del registro relacionado (pr├®stamo, alquiler, etc)',
  `referencia_tabla` varchar(50) DEFAULT NULL COMMENT 'Tabla de referencia (prestamo, alquiler, inventario_fisico)',
  `destinatario_cedula` int DEFAULT NULL,
  `prioridad` enum('alta','media','baja') DEFAULT 'media',
  `leida` tinyint(1) DEFAULT '0',
  `fecha_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `usuario_destino` int DEFAULT NULL COMMENT 'Si es para un usuario espec├¡fico',
  PRIMARY KEY (`id_notificacion`),
  KEY `notificacion_tipo_FK` (`tipo_notificacion`),
  KEY `idx_notif_destinatario` (`destinatario_cedula`),
  CONSTRAINT `notificacion_tipo_FK` FOREIGN KEY (`tipo_notificacion`) REFERENCES `tipo_notificacion` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacion`
--

LOCK TABLES `notificacion` WRITE;
/*!40000 ALTER TABLE `notificacion` DISABLE KEYS */;
INSERT INTO `notificacion` VALUES (3,3,'Actualizacion de su PQRS (PQR-2603011859346A7D)','Estado actual: En proceso\nTipo: Peticion - Licencias\nRespondio: Alberto\nRespuesta oficial:\nYa se renovo la licencia, porfavor vuelva a intentarlo',1006,'pqrs',1108561,'media',1,'2026-03-01 19:09:04',NULL),(4,3,'Actualizacion de su PQRS (PQR-2603011859346A7D)','Estado actual: Cerrado\nTipo: Peticion - Licencias\nRespondio: Alberto\nRespuesta oficial:\nYa se renovo la licencia, porfavor vuelva a intentarlo',1006,'pqrs',1108561,'alta',1,'2026-03-01 19:18:10',NULL),(5,2,'Nuevo Pr├®stamo Registrado','Activo JBL 14 New Generation (SA-EQ-006) asignado a Emmir RR Martin hasta el 2026-03-19',5,'prestamo',NULL,'media',0,'2026-03-01 20:40:56',NULL);
/*!40000 ALTER TABLE `notificacion` ENABLE KEYS */;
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
-- Table structure for table `pqrs`
--

DROP TABLE IF EXISTS `pqrs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=1007 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pqrs`
--

LOCK TABLES `pqrs` WRITE;
/*!40000 ALTER TABLE `pqrs` DISABLE KEYS */;
INSERT INTO `pqrs` VALUES (1000,'PQR-1000',112244887,'Queja','Infraestructura','Varias sillas del laboratorio presentan desgaste en la base rodante, lo que genera riesgo ergonomico.',NULL,'Resuelto','Normal','Se agendo reemplazo de mobiliario para la proxima semana.',NULL,101010,'2026-02-05 09:20:00','2026-02-06 10:10:00','2026-02-06 10:10:00'),(1001,'PQR-1001',1111,'Peticion','Software / Licencias','Solicito instalacion de licencia AutoCAD para el equipo FD-EQ-442 por requerimiento de proyecto.',NULL,'En proceso','Normal','Solicitud en validacion de cupos de licencias con TI.',NULL,101010,'2026-02-07 14:30:00','2026-02-08 09:40:00','2026-02-08 09:40:00'),(1002,'PQR-1002',112244887,'Reclamo','Hardware','El proyector del auditorio B no enciende y hay evento programado hoy.',NULL,'Pendiente','Urgente',NULL,NULL,NULL,'2026-02-08 08:10:00','2026-02-08 08:10:00',NULL),(1003,'PQR-260301183652047F',101010,'Sugerencia','Hardware','Vendo mi caminadora, o la cambio por una Nmax','[\"/uploads/pqrs/pqr_req_PQR-260301183652047F_7e87a089.jpg\",\"/uploads/pqrs/pqr_req_PQR-260301183652047F_d5b1c9be.jpg\",\"/uploads/pqrs/pqr_req_PQR-260301183652047F_89d20e59.jpg\",\"/uploads/pqrs/pqr_req_PQR-260301183652047F_2e8bfa29.jpg\"]','Pendiente','Urgente',NULL,NULL,NULL,'2026-03-01 18:36:52','2026-03-01 18:36:52',NULL),(1004,'PQR-260301183909BB02',101010,'Reclamo','Infraestructura','testeo de pqrs','[\"/uploads/pqrs/pqr_req_PQR-260301183909BB02_9161ff21.jpg\"]','Pendiente','Urgente',NULL,NULL,NULL,'2026-03-01 18:39:09','2026-03-01 18:39:09',NULL),(1005,'PQR-260301184006DCB7',101010,'Peticion','Software','123 soy inmortal',NULL,'Pendiente','Normal',NULL,NULL,NULL,'2026-03-01 18:40:06','2026-03-01 18:40:06',NULL),(1006,'PQR-2603011859346A7D',1108561,'Peticion','Licencias','La licencia de Office caduco, podrian renovarla o darme otra?, gracias',NULL,'Cerrado','Urgente','Ya se renovo la licencia, porfavor vuelva a intentarlo','[\"/uploads/pqrs/pqr_1006_20260301191810_d1fac0c3.jpg\"]',101010,'2026-03-01 18:59:34','2026-03-01 19:18:10','2026-03-01 19:18:10');
/*!40000 ALTER TABLE `pqrs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prestamo`
--

DROP TABLE IF EXISTS `prestamo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prestamo` (
  `id_prestamo` int NOT NULL AUTO_INCREMENT,
  `activo` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `responsable` varchar(200) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` varchar(200) NOT NULL,
  `motivo` text,
  PRIMARY KEY (`id_prestamo`),
  KEY `prestamo_inventario_fisico_FK` (`activo`),
  CONSTRAINT `prestamo_inventario_fisico_FK` FOREIGN KEY (`activo`) REFERENCES `inventario_fisico` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prestamo`
--

LOCK TABLES `prestamo` WRITE;
/*!40000 ALTER TABLE `prestamo` DISABLE KEYS */;
INSERT INTO `prestamo` VALUES (1,5,1,'Miguel Cuellar','2026-02-26','2026-03-04','finalizado','Llevar a revisar por temas de hardware'),(2,7,2,'Jhon Jairo','2026-03-02','2026-03-04','finalizado','Motivo de trabajo de campo'),(3,7,1,'Miguel Cuellar','2026-03-01','2026-03-03','activo','Uso temporal mientras reparan mi pc asignada'),(4,4,2,'Emmir Angel','2026-03-02','2026-03-05','activo','Evento privado'),(5,8,3,'Emmir RR Martin','2026-03-01','2026-03-19','activo','Me lo quiero llevar');
/*!40000 ALTER TABLE `prestamo` ENABLE KEYS */;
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
-- Table structure for table `tipo_notificacion`
--

DROP TABLE IF EXISTS `tipo_notificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipo_notificacion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_tipo` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_notificacion`
--

LOCK TABLES `tipo_notificacion` WRITE;
/*!40000 ALTER TABLE `tipo_notificacion` DISABLE KEYS */;
INSERT INTO `tipo_notificacion` VALUES (1,'alerta'),(2,'prestamo'),(3,'sistema'),(4,'exito');
/*!40000 ALTER TABLE `tipo_notificacion` ENABLE KEYS */;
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
  `telefono` varchar(20) DEFAULT NULL,
  `rol` int NOT NULL,
  `estado` tinyint(1) NOT NULL,
  `sede` int DEFAULT NULL,
  `fecha_vinculacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
INSERT INTO `usuarios` VALUES (1111,'prueba',NULL,'admin',NULL,'prueba@gmail.com',NULL,2,1,2,'2026-01-15 09:00:00'),(101010,'Alberto','Jose','Gomez','Perez','alberto@fundaec.org',NULL,1,1,1,'2026-01-20 10:30:00'),(1108561,'Jhon','Emmir','Cundumi','Riascos','FundaecEmmir@gmail.com',NULL,2,1,2,'2026-03-01 18:51:25'),(112244887,'Prueba 2','','2 prueba','pruebas','hgustavo1407@gmail.com',NULL,1,1,1,'2026-02-05 14:10:00');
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

-- Dump completed on 2026-03-02  2:14:39
