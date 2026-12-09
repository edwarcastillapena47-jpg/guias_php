# Guía 12 resuelta — Autenticación y control de sesiones MVC

Solución de referencia en PHP 8.x + PDO para el módulo de autenticación. Ajuste las credenciales de MySQL en `config/database.php` antes de ejecutar.

## Instalación
1. Crear la base de datos importando `database.sql`.
2. Configurar usuario y contraseña de MySQL en `config/database.php`.
3. Desde esta carpeta ejecutar `php -S localhost:8000`.
4. Abrir `http://localhost:8000/index.php?action=login`.

## Usuario de prueba
- Correo: `admin@demo.com`
- Contraseña: `PasswordDemo2026!`
- Rol: `ADMIN`

El hash se genera en `database.sql` mediante un valor de ejemplo ya calculado para PHP `password_hash`. Si desea regenerarlo, ejecute `php scripts/generar_hash.php` y reemplace el valor de la columna `password`.

## Rutas
- `index.php?action=login`: formulario e inicio de sesión.
- `index.php?action=dashboard`: panel protegido.
- `index.php?action=logout`: cierre de sesión.
- `index.php?action=usuarios`: ejemplo de ruta restringida a ADMIN.

La solución incluye el reto de transferencia: roles `ADMIN`, `OPERADOR` y `CLIENTE` y `SessionGuard::protegerPorRol()`.
