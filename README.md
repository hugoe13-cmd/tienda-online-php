# Tienda Online – CRUD de Productos (PHP + PostgreSQL)

Proyecto desarrollado para el módulo **Desarrollo Web en Entorno Servidor (2º DAW)**.  
La aplicación consiste en una **tienda online** que permite gestionar productos mediante un CRUD completo, con autenticación de usuarios y subida de imágenes.

---

## Descripción general

La aplicación permite:

- Crear nuevos productos  
- Ver detalles completos  
- Editar información  
- Cambiar imagen del producto  
- Eliminar productos (borrado lógico)  
- Buscar por marca o modelo  

Además incorpora:

- Sistema de login  
- Roles de usuario (**Admin** / invitado)  
- Gestión de imágenes dentro de Docker  

---

## Tecnologías utilizadas

- PHP 8  
- PostgreSQL 12  
- Apache (via Docker)  
- Docker + Docker Compose  
- Composer  
- Bootstrap 5  
- PSR-4 Autoloading  
- ramsey/uuid  
- vlucas/phpdotenv  

---

## Estructura del proyecto

/tienda-web
│
├── src/
│ ├── config/ → Configuración y conexión BD
│ ├── models/ → Clases del modelo
│ ├── services/ → Lógica de negocio
│ └── public/ → DocumentRoot (páginas PHP)
│ ├── uploads/ → Carpeta de imágenes
│ └── *.php → CRUD y vistas
│
├── database/
│ └── init.sql → Script de tablas y datos iniciales
│
├── Dockerfile
├── docker-compose.yml
├── composer.json
└── README.md


## Requisitos previos

Para ejecutar el proyecto necesitas:

- Docker Desktop  
- Docker Compose  
- Git  
- (Opcional) PHP y Composer instalados en tu máquina  


## Instalación y ejecución

### Clonar el repositorio en bash

git clone <url-del-repositorio>
cd tienda-web

### Construir y levantar los contenedores en bash
docker compose up -d --build

### Instalar dependencias dentro del contenedor PHP en bash
docker exec -it php_app bash
composer install

### Acceder a la aplicación

Servicio:	URL:
Tienda	   http://localhost:8080

AdminerBD	   http://localhost:8081

Credenciales BD:

Parámetro	   Valor
Servidor	      postgres-db
Usuario	      admin
Contraseña	   pass123
Base de datos	tienda-db

### Usuario de prueba

El sistema crea automáticamente un administrador:

Usuario	Contraseña	Rol
admin	   admin123	   Administrador

## Uso de la aplicación
### Catálogo

Al acceder se muestra la lista de productos.
Si no estás logueado, te redirige al login.

### CRUD (solo admin)

Crear productos

Editar productos

Cambiar imagen

Eliminar (soft delete)

Buscar por marca o modelo

### Gestión de imágenes

Las imágenes se almacenan en:

src/public/uploads/

### Autor

Hugo Esteban Del Campo
GitHub: hugoe13-cmd
Repositorio: https://github.com/hugoe13-cmd/tienda-online-php.git

### Licencia

Uso educativo — No destinado a producción.
