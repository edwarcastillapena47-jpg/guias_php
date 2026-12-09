# Guía 14 – Borrado y Actualización dinámica en MVC con PHP 8.x (RESUELTA)

## 3.1 Reflexión inicial
**1. ¿Por qué el borrado físico es desaconsejado frente al Borrado Lógico?**
- `DELETE` es irreversible: un error en el `WHERE` o un fallo destruye datos sin recuperación (en el caso de estudio, registros financieros).
- Se rompe la **integridad referencial**: otras tablas (facturas, pagos) pueden referenciar la fila borrada.
- Se pierde **trazabilidad y auditoría**: no se sabe quién existió ni cuándo.
- El Soft Delete (`activo = 0`) conserva el dato, permite restaurarlo y las consultas solo filtran `WHERE activo = 1`.

**2. ¿Cómo se previene el Parameter Tampering al editar/eliminar?**
- Casting y validación estricta del ID: `(int) $_GET['id']` y comprobar `> 0`.
- Sentencias preparadas con `bindParam(..., PDO::PARAM_INT)` (evita inyección SQL).
- Verificar sesión y autorización (`SessionGuard::proteger()`) antes de actuar.
- Consultar el registro antes de editarlo (si no existe/está inactivo: "Usuario no encontrado").
- Mejoras recomendadas: token CSRF, usar POST (no GET) para eliminar y validar que el usuario tenga permiso sobre ese registro.
- `<input type="hidden">` NO es seguridad: solo oculta visualmente; el servidor siempre debe revalidar.

## 3.2 Taller diagnóstico
- **UPDATE en 2 fases:** Precarga (GET: busca por ID y llena el formulario) → Guardado (POST: ejecuta `UPDATE` con los campos editados).
- **Campo oculto:** `<input type="hidden" name="id" value="...">` envía el ID en el cuerpo POST sin mostrarlo para edición.
- **Soft Delete:** se actualiza `activo = 0` en lugar de borrar la fila.

## 3.3 Apropiación – Pasos resueltos (ver código en `proyecto_mvc/`)
| Paso | Resultado | Archivo |
|---|---|---|
| 1 | `ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;` | `database.sql` |
| 2 | `obtenerTodosUsuarios()` con `WHERE activo = 1` | `models/UsuarioModel.php` |
| 3 | `obtenerUsuarioPorId()` con `AND activo = 1` | `models/UsuarioModel.php` |
| 4 | `obtenerPorEmail()` con `AND activo = 1 LIMIT 1` | `models/UsuarioModel.php` |
| 5 | Método `obtenerUsuarioPorId(int $id): array\|false` | `models/UsuarioModel.php` |
| 6 | `actualizarUsuario(int $id, array $datos): bool` | `models/UsuarioModel.php` |
| 7 | `eliminarUsuario(int $id): bool` → `UPDATE ... SET activo = 0` | `models/UsuarioModel.php` |
| 8-11 | Controlador: `obtenerUsuarioPorId()`, `actualizarUsuario()`, `eliminarUsuario()` | `controllers/UsuarioController.php` |
| 12 | Rutas `editar` y `borrar` (corregido el typo `editar.*hp` → `editar.php`) | `models/Enlaces.php` |
| 13 | Métodos del modelo y del controlador (Gráficas 12 y 13) | ver clases |
| 14 | Vista de edición (hidden id, valores escapados con `e()`) | `views/modules/editar.php` |
| 15 | `confirm()` en el enlace Eliminar | `views/modules/usuarios.php` |
| 16 | Acción `borrar` (en la Guía 15 pasa al `RouterController`) | `controllers/RouterController.php` |

### Observaciones técnicas (errores de la guía corregidos)
- `editar.*hp` en Enlaces → `editar.php`.
- Mensajes de `error_log` copiados (`actualizarUsuario` dentro de `eliminarUsuario`, `btenerUsuarioPorId`) → corregidos.
- La guía llama `actualizarUsuario()` debajo del formulario; aquí se llama **antes** de precargar para que el formulario muestre los datos ya actualizados.
- Se agregó `SessionGuard::proteger()` a las rutas `editar`, `usuarios` y `borrar`.
- `actualizarUsuario` valida ID > 0, nombre no vacío y email con `FILTER_VALIDATE_EMAIL`.

## 3.3-17 Pruebas (lista de chequeo)
- [ ] Registrar usuario → aparece en `usuarios`.
- [ ] Iniciar sesión.
- [ ] Editar: el formulario se precarga con nombre y email; al guardar muestra mensaje y datos nuevos.
- [ ] Editar con `id=99999` → "Usuario no encontrado".
- [ ] Eliminar: confirmación → desaparece de la lista; en BD la fila sigue con `activo = 0`.
- [ ] Usuario eliminado ya no puede iniciar sesión.
- [ ] Sin sesión, `index.php?action=borrar&id=1` redirige al login.

## 3.4 Reto ADSO
Replicar el patrón (columna `activo`, filtros `WHERE activo = 1`, editar en 2 fases, `eliminar` lógico) en las demás entidades administrables del proyecto formativo, y subir el resultado a GitHub con el diagrama UML.

## 18. Diagrama de componentes (PlantUML)
```plantuml
@startuml
package "Controllers" {
  [FrontController (index.php)] 
  [FormularioController]
  [UsuarioController]
  [AuthController]
}
package "Models" { [UsuarioModel] [Conexion (PDO)] }
package "Views" { [template.php] [usuarios.php] [editar.php] [login.php] [registro.php] [dashboard.php] }
package "Middleware" { [SessionGuard] }
database "MySQL: usuarios" as DB
[FrontController (index.php)] --> [FormularioController]
[FormularioController] --> [template.php]
[editar.php] ..> [UsuarioController] : precarga / actualizar
[usuarios.php] ..> [UsuarioController] : listar
[UsuarioController] --> [UsuarioModel]
[AuthController] --> [UsuarioModel]
[UsuarioModel] --> [Conexion (PDO)]
[Conexion (PDO)] --> DB
[dashboard.php] ..> [SessionGuard] : protege
@enduml
```
