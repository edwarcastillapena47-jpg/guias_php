# Guía 13 resuelta — Lectura multirregistro, vistas dinámicas y XSS

Proyecto de ejemplo en PHP 8.x + PDO. Consulta varios usuarios con `fetchAll(PDO::FETCH_ASSOC)`, pasa la colección por el controlador y renderiza la tabla con `foreach` y escape HTML.

## Instalación
1. Importar `database.sql` en MySQL (usa la base `curso_php_mvc`).
2. Ajustar credenciales en `config/database.php`.
3. Ejecutar desde esta carpeta: `php -S localhost:8001`.
4. Abrir `http://localhost:8001/index.php?action=usuarios`.

La tabla contiene datos de demostración. Para comprobar el escape, inserte como nombre el texto `<script>alert('XSS')</script>`. Debe aparecer como texto y nunca ejecutarse.
