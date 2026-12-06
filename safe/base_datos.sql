CREATE DATABASE IF NOT EXISTS SafeResidence
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE SafeResidence;

CREATE TABLE IF NOT EXISTS roles (
  id_rol INT NOT NULL AUTO_INCREMENT,
  rol VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_rol),
  UNIQUE KEY uq_roles_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Usuarios (
  id_usuario INT NOT NULL AUTO_INCREMENT,
  nombres VARCHAR(50) NOT NULL,
  apellidos VARCHAR(50) NOT NULL,
  cedula VARCHAR(15) NOT NULL,
  telefono VARCHAR(10) NULL,
  usuario VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL,
  id_rol INT NOT NULL,
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uq_usuarios_usuario (usuario),
  UNIQUE KEY uq_usuarios_cedula (cedula),
  UNIQUE KEY uq_usuarios_email (email),
  KEY idx_usuarios_rol (id_rol),
  CONSTRAINT fk_usuarios_rol
    FOREIGN KEY (id_rol) REFERENCES roles (id_rol)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ingresos (
  id_ingreso INT NOT NULL AUTO_INCREMENT,
  fecha DATE NOT NULL,
  h_ingreso TIME NOT NULL,
  h_salida TIME NULL,
  id_usuario INT NOT NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_ingreso),
  KEY idx_ingresos_usuario_fecha (id_usuario, fecha),
  CONSTRAINT fk_ingresos_usuario
    FOREIGN KEY (id_usuario) REFERENCES Usuarios (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS propietarios (
  id_propietario INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  PRIMARY KEY (id_propietario),
  UNIQUE KEY uq_propietarios_usuario (id_usuario),
  CONSTRAINT fk_propietarios_usuario
    FOREIGN KEY (id_usuario) REFERENCES Usuarios (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS apartamentos (
  id_dep INT NOT NULL AUTO_INCREMENT,
  numero VARCHAR(4) NOT NULL,
  id_propietario INT NOT NULL,
  PRIMARY KEY (id_dep),
  UNIQUE KEY uq_apartamentos_numero (numero),
  KEY idx_apartamentos_propietario (id_propietario),
  CONSTRAINT fk_apartamentos_propietario
    FOREIGN KEY (id_propietario) REFERENCES propietarios (id_propietario)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS autorizaciones (
  id_autorizacion INT NOT NULL AUTO_INCREMENT,
  f_inicio DATE NOT NULL,
  f_fin DATE NOT NULL,
  id_usuario INT NOT NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_autorizacion),
  KEY idx_autorizaciones_usuario (id_usuario),
  CONSTRAINT fk_autorizaciones_usuario
    FOREIGN KEY (id_usuario) REFERENCES Usuarios (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO roles (rol) VALUES
  ('Administrador'),
  ('Vigilante'),
  ('Residente'),
  ('Propietario');
