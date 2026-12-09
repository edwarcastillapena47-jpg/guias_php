# Guía 15 – Ajuste del proyecto con la arquitectura MVC (Refactorización) (RESUELTA)

## Objetivo
Refactorizar la aplicación MVC sin cambiar su comportamiento: sacar de `FormularioController` la lógica de acciones (`validarLogin`, `salir`, `borrar`) y llevarla a un `RouterController`.

## 4.1 Problema
`FormularioController::traerPaginaController()` mezclaba tres responsabilidades: interpretar acciones, ejecutar lógica de negocio (login, logout, borrado) y resolver vistas. Viola el **Principio de Responsabilidad Única (SRP)**.

## 4.1.1 / 4.1.2 Solución
Crear `controllers/RouterController.php` (namespace `App\Controllers`) con `dispatch()`:
- `validarLogin` → `(new AuthController())->login()`
- `salir` → `(new AuthController())->logout()`
- `borrar` → valida sesión y el id (`(int)`, `> 0`), llama `UsuarioController::eliminarUsuario($id)` y redirige a `usuarios`.

Estructura de `controllers/`: `RouterController.php`, `FormularioController.php`, `UsuarioController.php`, `AuthController.php`.

## `index.php` modificado
```php
require_once 'controllers/RouterController.php';
\App\Controllers\RouterController::dispatch();   // acciones especiales
$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();                          // vista normal
```
(Se añadió `ob_start()` para poder usar `header()` desde las vistas protegidas.)

## 4.1.3 Beneficio inmediato
`FormularioController` queda solo con `cargarPlantilla()` y `traerPaginaController()` (resolver vistas).

## 4.2 Tabla SRP
| Componente | Responsabilidad |
|---|---|
| FormularioController | Gestionar vistas y navegación |
| UsuarioController | Gestionar CRUD de usuarios |
| AuthController | Gestionar autenticación |
| RouterController | Gestionar acciones de la aplicación |
| UsuarioModel | Acceso a datos de usuarios |
| SessionGuard | Controlar acceso a rutas protegidas |

## 4.3 – 4.7 Diagramas (PlantUML)

### Arquitectura refactorizada
```plantuml
@startuml
actor Usuario
package Controladores { [RouterController] [FormularioController] [AuthController] [UsuarioController] }
package "Vista" { [template.php] [dashboard.php] [login.php] [registro.php] [usuarios.php] [editar.php] }
package Middleware { [SessionGuard] }
package Modelo { [UsuarioModel] [Conexion PDO] }
database "MySQL usuarios" as DB
Usuario --> [RouterController]
[RouterController] --> [FormularioController]
[RouterController] --> [AuthController]
[RouterController] --> [UsuarioController]
[FormularioController] --> [template.php]
[AuthController] --> [UsuarioModel]
[AuthController] --> [SessionGuard]
[UsuarioController] --> [UsuarioModel]
[dashboard.php] ..> [SessionGuard] : protege
[UsuarioModel] --> [Conexion PDO]
[Conexion PDO] --> DB
@enduml
```

### Estructura física
```
proyecto_mvc/
├── index.php
├── controllers/  RouterController, FormularioController, UsuarioController, AuthController
├── models/       Conexion, Enlaces, UsuarioModel
├── middleware/   SessionGuard
└── views/        helpers.php, template.php, modules/(nav, registro, login, dashboard, usuarios, editar, error404, inicio, salir)
```

### Flujo de solicitud
```plantuml
@startuml
start
:Usuario realiza solicitud;
:index.php;
:RouterController::dispatch();
if (¿Acción especial?) then (Sí)
  if (Login) then (Sí)
    :AuthController;
  else (No)
    if (Eliminar Usuario) then (Sí)
      :UsuarioController;
    else (Logout)
      :AuthController;
    endif
  endif
else (No)
  :FormularioController;
  :Resolver vista;
  :Renderizar template.php;
endif
stop
@enduml
```

### Secuencia Soft Delete
```plantuml
@startuml
actor Usuario
Usuario -> usuarios.php : Clic Eliminar
usuarios.php -> RouterController : action=borrar&id=4
RouterController -> UsuarioController : eliminarUsuario(4)
UsuarioController -> UsuarioModel : eliminarUsuario(4)
UsuarioModel -> MySQL : UPDATE usuarios SET activo = 0
MySQL --> UsuarioModel : OK
UsuarioModel --> UsuarioController : true
UsuarioController --> RouterController : true
RouterController --> usuarios.php : Redirección usuarios
@enduml
```

### Diagrama de clases
```plantuml
@startuml
class RouterController { +dispatch(): void }
class FormularioController { +cargarPlantilla(): void\n+traerPaginaController(): void }
class UsuarioController { +registrarUsuario(): void\n+listarUsuarios(): array\n+obtenerUsuarioPorId(id): array|false\n+actualizarUsuario(): void\n+eliminarUsuario(id): bool }
class AuthController { -usuarioModel: UsuarioModel\n+login(): void\n+logout(): void }
class UsuarioModel { +registrarUsuarioModel(): bool\n+obtenerPorEmail(): array|false\n+obtenerTodosUsuarios(): array\n+obtenerUsuarioPorId(): array|false\n+actualizarUsuario(): bool\n+eliminarUsuario(): bool }
class Conexion { +conectar(): PDO }
class Enlaces { +obtenerRutaModulo(): string }
class SessionGuard { +iniciarSesion(): void\n+proteger(): void }
RouterController --> FormularioController
RouterController --> UsuarioController
RouterController --> AuthController
FormularioController --> Enlaces
UsuarioController --> UsuarioModel
AuthController --> UsuarioModel
AuthController --> SessionGuard
UsuarioModel --|> Conexion
@enduml
```

## Verificación de que no cambió el comportamiento
- [ ] Login correcto → dashboard; incorrecto → login con error.
- [ ] Salir cierra sesión.
- [ ] Eliminar (soft delete) y redirección a `usuarios`.
- [ ] Editar y registrar siguen funcionando.
- [ ] Acción inexistente → 404.
