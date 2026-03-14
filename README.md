# 🎮 Pokedex - Gestion de Pokemon

Sistema completo para gestionar Pokemon, tipos, habilidades y estadisticas. Aplicacion desarrollada con Laravel 11 y Filament 3.

---

## ✅ Descripcion

Sistema de gestion de Pokemon tipo Pokedex. Permite administrar Pokemon, sus tipos, habilidades y estadisticas de combate.

### ¿Que hace este proyecto?

- **Gestion de Pokemon**: Crear, editar y eliminar Pokemon
- **Tipos**: Administracion de tipos elementales
- **Habilidades**: Gestion de habilidades de Pokemon
- **Estadisticas**: HP, Ataque, Defensa, Velocidad
- **Dashboard**: Resumen de la coleccion de Pokemon
- **Panel Admin**: Acceso con Filament 3

---

## ✨ Caracteristicas Principales

| Caracteristica | Descripcion |
|----------------|-------------|
| **Pokemon** | CRUD completo de Pokemon |
| **Tipos** | Tipos elementales con colores |
| **Habilidades** | Habilidades regulares y ocultas |
| **Estadisticas** | HP, Ataque, Defensa, Velocidad |
| **Dashboard** | Resumen de la coleccion |
| **Panel Admin** | Acceso con Filament 3 |

---

## 🛠️ Stack Tecnologico

- **Backend**: PHP 8.2, Laravel 11, Filament 3
- **Frontend**: HTML5, Tailwind CSS (Filament)
- **Base de datos**: MySQL/MariaDB
- **Infraestructura**: Docker, Docker Compose, Nginx

---

## 📦 Instalacion y Uso

### Requisitos

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Docker

### Instalacion desde cero

```bash
# Clonar el repositorio
git clone <repositorio>

# Instalar dependencias
composer install

# Copiar archivo de entorno
cp .env.example .env

# Generar clave de aplicacion
php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Poblar base de datos con datos de ejemplo
php artisan db:seed

# Iniciar servidor
php artisan serve
```

### Usar Docker

```bash
# Construir y levantar contenedores
docker compose up -d --build

# Ver estado de los contenedores
docker compose ps

# Acceder al contenedor
docker compose exec app bash

# Ejecutar migraciones dentro del contenedor
php artisan migrate

# Poblar base de datos
php artisan db:seed

# Ver logs
docker compose logs -f app
```

### Credenciales por defecto

| Rol | Email | Contrasena |
|-----|-------|------------|
| Administrador | admin@pokedex.com | password |

---

## 🗂️ Estructura del Proyecto

```
Pokemon
├── app/
│   ├── Filament/           # Recursos de Filament
│   │   ├── Resources/      # Recursos (CRUD)
│   │   └── Providers/     # Proveedores de Panel
│   └── Models/            # Modelos Eloquent
├── database/
│   ├── migrations/        # Migraciones
│   ├── seeders/           # Seeders
│   └── factories/         # Factories
├── docker-compose.yml      # Docker Compose
├── Dockerfile             # Configuracion Docker
├── nginx.conf             # Configuracion Nginx
└── README.md
```

---

## 👨‍💻 Desarrollado por Isaac Esteban Haro Torres

**Ingeniero en Sistemas · Full Stack · Automatización · Data**

- 📧 Email: zackharo1@gmail.com
- 📱 WhatsApp: 098805517
- 💻 GitHub: https://github.com/ieharo1
- 🌐 Portafolio: https://ieharo1.github.io/portafolio-isaac.haro/

---

© 2026 Isaac Esteban Haro Torres - Todos los derechos reservados.
