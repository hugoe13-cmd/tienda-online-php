-- Usa la base de datos creada por docker-compose (tienda_db)
\c tienda_db;

CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- Tabla categorias
CREATE TABLE IF NOT EXISTS categorias (
  id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  nombre VARCHAR(255) UNIQUE NOT NULL
);

-- Inserción de categorías iniciales
INSERT INTO categorias (nombre) VALUES
  ('Portatil'),
  ('Sobremesa'),
  ('Raton'),
  ('Teclado'),
  ('OTROS')
ON CONFLICT (nombre) DO NOTHING;

CREATE TABLE IF NOT EXISTS productos (
  id BIGSERIAL PRIMARY KEY,
  uuid UUID UNIQUE,
  marca VARCHAR(255),
  modelo VARCHAR(255),
  descripcion TEXT,
  precio DOUBLE PRECISION DEFAULT 0.0,
  stock INTEGER DEFAULT 0,
  imagen TEXT DEFAULT 'https://via.placeholder.com/150',
  categoria_id UUID REFERENCES categorias(id),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_deleted BOOLEAN DEFAULT FALSE
);

CREATE TABLE IF NOT EXISTS usuarios (
  id BIGSERIAL PRIMARY KEY,
  username VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nombre VARCHAR(255),
  apellidos VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_deleted BOOLEAN DEFAULT FALSE
);

CREATE TABLE IF NOT EXISTS user_roles (
  user_id BIGINT REFERENCES usuarios(id),
  roles VARCHAR(255)
);
