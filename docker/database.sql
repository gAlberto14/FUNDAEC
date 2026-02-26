SOURCE 'C:\Users\hgust\Downloads\SIE.sql';

CREATE TABLE categorias_equipos (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE ubicacion (
    id_ubicacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre_ubicacion VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255)
) ENGINE=InnoDB;


CREATE TABLE inventario (
    id_inventario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_inventario VARCHAR(150) NOT NULL,
    codigo_inventario VARCHAR(50) UNIQUE NOT NULL,
    serial VARCHAR(100) UNIQUE,
    marca VARCHAR(100),
    modelo VARCHAR(100),
    cantidad INT NOT NULL DEFAULT 1,
    estado TINYINT NOT NULL COMMENT '1=Activo, 2=Mantenimiento, 3=Baja',
    fecha_incorporacion DATE NOT NULL,
    fecha_baja DATE,
    valor_unitario DECIMAL(12,2),
    id_categoria INT NOT NULL,
    id_ubicacion INT NOT NULL
) ENGINE=InnoDB;

    CONSTRAINT fk_inventario_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categorias_equipos(id_categoria),
    CONSTRAINT fk_inventario_ubicacion
        FOREIGN KEY (id_ubicacion)
        REFERENCES ubicacion(id_ubicacion)

CREATE TABLE especificaciones (
    id_especificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_inventario INT NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    CONSTRAINT fk_especificaciones_inventario
        FOREIGN KEY (id_inventario)
        REFERENCES inventario(id_inventario)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE accesorios (
    id_accesorio INT AUTO_INCREMENT PRIMARY KEY,
    id_inventario INT NOT NULL,
    nombre_accesorio VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255),
    cantidad INT NOT NULL DEFAULT 1,
    estado TINYINT NOT NULL COMMENT '1=Activo, 2=Dañado, 3=Baja',

    CONSTRAINT fk_accesorios_inventario
        FOREIGN KEY (id_inventario)
        REFERENCES inventario(id_inventario)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_inventario_categoria ON inventario(id_categoria);
CREATE INDEX idx_inventario_ubicacion ON inventario(id_ubicacion);
CREATE INDEX idx_inventario_estado ON inventario(estado);


CREATE TABLE historial_inventario (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    id_inventario INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    accion VARCHAR(100) NOT NULL,
    observacion VARCHAR(255),
    CONSTRAINT fk_historial_inventario
        FOREIGN KEY (id_inventario)
        REFERENCES inventario(id_inventario)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE roles (
	rol_id INT AUTO_INCREMENT PRIMARY KEY,
	rol_nombre VARCHAR(255) not null
)

CREATE TABLE sedes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(255),
    activo TINYINT NOT NULL DEFAULT 1
);

CREATE TABLE usuarios (
	usuario_cedula INT PRIMARY KEY,
	primer_nombre VARCHAR(100) NOT NULL,
	segundo_nombre VARCHAR(100),
	primer_apellido VARCHAR(100) NOT NULL,
	segundo_apellido VARCHAR(100),
	correo VARCHAR (250) NOT NULL,
	rol INT not null,
    sede INT not null,
	CONSTRAINT fk_usuarios
		FOREIGN KEY (rol)
		REFERENCES roles(rol_id),
	CONSTRAINT fk_usuarios_sede
		FOREIGN KEY (sede)
		REFERENCES sedes(id)
)ENGINE=InnoDB

CREATE TABLE credenciales_ingreso (
	id INT AUTO_INCREMENT PRIMARY KEY,
	nombre_usuario VARCHAR(100) NOT NULL,
	contraseña VARCHAR(250) NOT NULL,
	usuario_cedula INT NOT NULL,
	CONSTRAINT fk_credenciales
		FOREIGN KEY (usuario_cedula)
		REFERENCES usuarios(usuario_cedula)
)ENGINE=InnoDB;


CREATE TABLE permisos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(200)
);

CREATE TABLE rol_permiso (
    rol_id INT,
    permiso_id INT,
    PRIMARY KEY (rol_id, permiso_id),
    FOREIGN KEY (rol_id) REFERENCES roles(rol_id) ON DELETE CASCADE,
    FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE
);

CREATE TABLE `inventario` (
  `id_inventario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `tipo_inventario` int NOT NULL,
  `id_ubicacion` int NOT NULL,
  `activo` tinyint(1) NOT NULL,
  `fecha_creacion` datetime NOT NULL,
  PRIMARY KEY (`id_inventario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE inventario_db.marca (
	mar_id int auto_increment NOT NULL,
	mar_nombre varchar(255) NOT NULL,
	CONSTRAINT marca_pk PRIMARY KEY (mar_id)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE inventario_db.modelo_marca (
	mod_id INT auto_increment NOT NULL,
	mod_nombre varchar(100) NOT NULL,
	mar_id INT NOT NULL,
	CONSTRAINT modelo_marca_pk PRIMARY KEY (mod_id),
	CONSTRAINT modelo_marca_marca_FK FOREIGN KEY (mar_id) REFERENCES inventario_db.marca(mar_id)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE inventario_db.estado_inventario (
	id int auto_increment NOT NULL,
	nombre varchar(200) NOT NULL,
	CONSTRAINT estado_inventario_pk PRIMARY KEY (id)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE inventario_db.tipo_inventario (
	id_tipo_inv int auto_increment NOT NULL,
	nombre_tipo_inv varchar(200) NOT NULL,
	CONSTRAINT tipo_inventario_pk PRIMARY KEY (id_tipo_inv)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE inventario_db.inventario_digital (
	id int auto_increment NOT NULL,
	nombre_act_digital varchar(200) NOT NULL,
	limite_equipos int NOT NULL,
	id_inventario int NOT NULL,
	fecha_vencimiento DATE NOT NULL,
	estado bool NOT NULL,
	CONSTRAINT NewTable_PK PRIMARY KEY (id),
	CONSTRAINT inventario_digital_inventario_FK FOREIGN KEY (id_inventario) REFERENCES inventario_db.inventario(id_inventario)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE inventario_db.tipo_servicio (
	tipo_servicio_id int NOT NULL,
	tipo_servicio_nombre varchar(200) NOT NULL,
	CONSTRAINT NewTable_PK PRIMARY KEY (tipo_servicio_id)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_0900_ai_ci;


-- INSERTS --

INSERT INTO categorias_equipos (nombre_categoria, descripcion) VALUES
('Computadores', 'Equipos de cómputo de escritorio y portátiles'),
('Redes', 'Equipos de red y comunicaciones'),
('Periféricos', 'Dispositivos de entrada y salida'),
('Seguridad', 'Equipos de seguridad electrónica'),
('Energía', 'Equipos de respaldo y energía');


INSERT INTO ubicacion (nombre_ubicacion, descripcion) VALUES
('Oficina Principal', 'Sede administrativa central'),
('Sala de Sistemas', 'Área de servidores y redes'),
('Bodega', 'Almacenamiento de equipos'),
('Recepción', 'Área de atención al público'),
('Sucursal Norte', 'Oficina secundaria');


INSERT INTO inventario (
    nombre_inventario,
    codigo_inventario,
    serial,
    marca,
    modelo,
    cantidad,
    estado,
    fecha_incorporacion,
    fecha_baja,
    valor_unitario,
    id_categoria,
    id_ubicacion
) VALUES
('Laptop Desarrollo', 'INV-001', 'SN-HP-001', 'HP', 'ProBook 450', 1, 1, '2024-01-15', NULL, 3500000.00, 1, 1),
('PC Administrativo', 'INV-002', 'SN-DELL-002', 'Dell', 'Optiplex 3080', 5, 1, '2023-11-10', NULL, 2800000.00, 1, 1),
('Switch 24 Puertos', 'INV-003', 'SN-CISCO-003', 'Cisco', 'SG250', 2, 1, '2023-05-20', NULL, 4200000.00, 2, 2),
('Router Principal', 'INV-004', 'SN-MK-004', 'MikroTik', 'RB4011', 1, 1, '2024-02-01', NULL, 2100000.00, 2, 2),
('Cámara Seguridad', 'INV-005', 'SN-HIK-005', 'Hikvision', 'DS-2CD', 8, 1, '2023-09-12', NULL, 650000.00, 4, 4),
('UPS Oficina', 'INV-006', 'SN-APC-006', 'APC', 'Back-UPS 1500', 3, 2, '2022-08-30', NULL, 1800000.00, 5, 3);


INSERT INTO especificaciones (id_inventario, descripcion) VALUES
(1, 'Procesador Intel Core i7 11th Gen'),
(1, 'RAM 16GB DDR4'),
(1, 'Disco SSD 512GB'),
(2, 'Procesador Intel Core i5'),
(2, 'RAM 8GB'),
(3, 'Soporte VLAN y QoS'),
(3, 'Administrable'),
(4, 'Firewall integrado'),
(4, 'VPN soportada'),
(6, 'Autonomía aproximada 45 minutos');



INSERT INTO accesorios (
    id_inventario,
    nombre_accesorio,
    descripcion,
    cantidad,
    estado
) VALUES
(1, 'Cargador', 'Cargador original HP', 1, 1),
(1, 'Mouse', 'Mouse inalámbrico', 1, 1),
(2, 'Teclado', 'Teclado estándar USB', 5, 1),
(3, 'Cable de red', 'Cable UTP categoría 6', 10, 1),
(5, 'Soporte', 'Soporte metálico para cámara', 8, 1),
(6, 'Batería interna', 'Batería de reemplazo', 3, 2);


INSERT INTO historial_inventario (
    id_inventario,
    accion,
    observacion
) VALUES
(1, 'Registro', 'Equipo nuevo asignado a desarrollo'),
(2, 'Asignación', 'Equipos asignados a personal administrativo'),
(3, 'Instalación', 'Switch instalado en sala de sistemas'),
(6, 'Mantenimiento', 'Cambio de baterías'),
(5, 'Inspección', 'Revisión de cámaras de seguridad');


INSERT INTO roles (rol_nombre) VALUES 
('ADMINISTRADOR'),
('OPERADOR LOGISTICO')

INSERT INTO sedes (nombre, direccion) VALUES
('Sede Principal', 'Calle 123 #45-67, Ciudad'),
('Cali - Sede Sur', 'Avenida 456 #78-90, Ciudad');

INSERT INTO usuarios (
    usuario_cedula, 
    primer_nombre, 
    segundo_nombre, 
    primer_apellido, 
    segundo_apellido, 
    correo,
    rol,
    sede) 
VALUES (101010, 'Alberto', 'Jose', 'Gomez', 'Perez', 'alberto@fundaec.org',1,1);

INSERT INTO credenciales_ingreso (
    nombre_usuario, 
    contraseña, 
    usuario_cedula)  //admin123
VALUES ('admin', '$2y$10$54X.6mCeoNfw5X/zJjsC.enKJC.puvDp2LfjCZUAYU5UE4/uGxOaa',101010);

INSERT INTO permisos (nombre_permiso) VALUES
('Inventario Fisico (Ver)'),
('Activos (Crear/Editar)'),
('Préstamos (Aprobar)'),
('Auditoria (Solo lectura)'),
('Reportes (Exportar)'),
('Uusarios (Gestionar)'); 

INSERT INTO rol_permiso (rol_id, permiso_id) VALUES
(1, 1), 
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(2, 1),
(2, 4); 