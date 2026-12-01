CREATE DATABASE IF NOT EXISTS streaming_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE streaming_db;

CREATE TABLE IF NOT EXISTS contenidos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(180) NOT NULL,
  tipo ENUM('pelicula','serie') NOT NULL,
  genero VARCHAR(80) NOT NULL,
  anio SMALLINT UNSIGNED NOT NULL,
  duracion_minutos SMALLINT UNSIGNED NOT NULL,
  descripcion TEXT NOT NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_tipo (tipo),
  INDEX idx_genero (genero)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO contenidos (titulo,tipo,genero,anio,duracion_minutos,descripcion) VALUES
('Planeta Azul','serie','Documental',2023,48,'Serie documental sobre los océanos y la vida marina.'),
('La última función','pelicula','Drama',2022,116,'Una historia sobre la memoria y el cine de barrio.'),
('Código de estrellas','serie','Ciencia ficción',2024,42,'Un equipo explora señales de otro sistema.');
