CREATE DATABASE IF NOT EXISTS pegaso_db;
USE pegaso_db;

-- Tabla de noticias para el carrusel
CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activa TINYINT(1) DEFAULT 1
);

-- Tabla de contactos
CREATE TABLE contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    asunto VARCHAR(255),
    mensaje TEXT,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    respondido TINYINT(1) DEFAULT 0
);

-- Tabla de eventos
CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    fecha_evento DATE,
    hora_evento TIME,
    lugar VARCHAR(255),
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de divisiones/servicios
CREATE TABLE divisiones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255),
    activa TINYINT(1) DEFAULT 1
);

-- Tabla de foro
CREATE TABLE foro_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_post TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    aprobado TINYINT(1) DEFAULT 0
);

-- Tabla de usuarios admin
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo
INSERT INTO noticias (titulo, descripcion, imagen) VALUES
('Bienvenidos a Centro Dinámico Pegaso', 'Conoce nuestras instalaciones y servicios de calidad', 'noticia1.jpg'),
('Nuevos Servicios Disponibles', 'Ampliamos nuestra gama de servicios para mejor atención', 'noticia2.jpg'),
('Eventos Especiales', 'Próximos eventos y actividades en nuestro centro', 'noticia3.jpg');

INSERT INTO divisiones (nombre, descripcion, imagen) VALUES
('División Comercial', 'Servicios especializados para empresas y comercios', 'division1.jpg'),
('División Residencial', 'Soluciones integrales para el hogar', 'division2.jpg'),
('División Industrial', 'Servicios técnicos especializados', 'division3.jpg');

INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password