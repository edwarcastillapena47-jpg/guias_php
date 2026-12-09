# Guía 12 — Respuestas de actividades

## 3.1 Reflexión inicial

**1. ¿Qué fallas presenta validar solo con parámetros visibles en la URL?**  
La URL puede modificarse o copiarse y no demuestra la identidad de quien navega. Un usuario puede escribir directamente la dirección de un módulo privado, cambiar el parámetro `modulo` o compartir el enlace. La autorización debe verificarse en el servidor mediante una sesión válida y, cuando corresponda, mediante roles.

**2. ¿Por qué HTTP es stateless y cómo ayuda `$_SESSION`?**  
HTTP no conserva por sí mismo la información de una petición a la siguiente: cada solicitud se procesa de forma independiente. PHP permite asociar las peticiones a un identificador de sesión enviado normalmente en una cookie. `session_start()` recupera los datos guardados en el servidor y `$_SESSION` conserva información como el identificador, nombre y rol del usuario mientras la sesión siga activa.

**3. ¿Por qué no se compara directamente la contraseña con el hash?**  
`password_hash()` produce un hash con sal y parámetros propios; no es el texto original ni una cadena que deba compararse con `==`. La misma contraseña puede producir hashes diferentes. `password_verify($claveIngresada, $hashGuardado)` realiza la comprobación correcta sin revelar la contraseña almacenada.

## 3.2 Matriz conceptual

| Concepto | Descripción de funcionamiento | Dominio | Necesidad de refuerzo |
|---|---|---|---|
| `SELECT ... WHERE` | Consulta filas que cumplen una condición, por ejemplo `email = :email`. | Medio | Practicar parámetros enlazados y filtros. |
| `PDOStatement::fetch()` | Obtiene una fila del resultado; retorna `false` si no hay más filas. | Medio | Practicar `FETCH_ASSOC` y validar `false`. |
| `password_verify()` | Comprueba una contraseña de entrada contra un hash generado por `password_hash()`. | Medio | Diferenciar texto plano y hash. |
| `session_start()` | Inicia o recupera una sesión usando su identificador. | Medio | Entender cookies y momento de inicio. |
| `$_SESSION` | Arreglo del servidor para conservar datos entre peticiones de una sesión. | Medio | Guardar solo datos necesarios. |
| `session_regenerate_id()` | Cambia el identificador de sesión para reducir el riesgo de fijación de sesión. | Medio | Aplicarlo después de autenticar. |

*La columna de dominio es una autoevaluación inicial sugerida; se puede ajustar según el conocimiento real del aprendiz.*

## 3.3 Apropiación del conocimiento

### Flujo de autenticación
1. La vista `login.php` envía correo y contraseña por POST.
2. `AuthController` valida el método y los datos recibidos.
3. `UsuarioModel::obtenerPorEmail()` consulta con `SELECT ... WHERE` y `fetch()`.
4. `password_verify()` valida la contraseña.
5. Si es correcta, se inicia la sesión, se regenera el ID y se guardan los datos mínimos del usuario.
6. Se redirige al dashboard mediante `header()`.
7. `SessionGuard` comprueba la sesión antes de mostrar recursos privados.

### Interpretación del diagrama MVC
- **Usuario:** envía la solicitud desde el navegador.
- **Vista:** presenta el formulario y el dashboard.
- **Controlador:** recibe la petición y coordina el proceso.
- **Modelo:** consulta los datos del usuario.
- **PDO:** comunica la aplicación con MySQL.
- **SessionGuard:** bloquea solicitudes que no tienen sesión válida.

### Diagrama de secuencia UML
El archivo `diagramas/secuencia_autenticacion.puml` representa el acceso correcto, el rechazo de credenciales y la protección del dashboard.

## 3.4 Transferencia al proyecto formativo ADSO

**Aplicación propuesta al Sistema de Control de Acceso y Seguridad Patrimonial:** los usuarios del sistema ingresan con correo y contraseña. Los roles determinan los módulos permitidos:
- `ADMIN`: administra usuarios, bienes, reportes y configuración.
- `OPERADOR`: registra y consulta movimientos autorizados.
- `CLIENTE`: consulta únicamente la información habilitada para su cuenta.

El modelo recupera también el campo `rol`. El guard comprueba que la sesión esté autenticada y que el rol pertenezca a la lista permitida. La autorización se verifica en el servidor, no ocultando enlaces en la interfaz.

## Pruebas de laboratorio
1. **Login fallido:** correo inexistente o clave incorrecta; debe aparecer “Credenciales incorrectas”.
2. **Login exitoso:** con el usuario de prueba debe abrir el dashboard y mostrar el ID de sesión.
3. **Acceso directo:** abrir `index.php?action=dashboard` en una ventana privada debe redirigir al login.
4. **Logout:** cerrar sesión y volver a abrir el dashboard debe ser bloqueado.
5. **Roles:** un usuario CLIENTE no debe acceder a la ruta restringida a ADMIN.

## Glosario breve
- **Autenticación:** comprobar quién es el usuario.
- **Autorización:** determinar qué puede hacer.
- **Hash:** representación criptográfica de una contraseña.
- **Sesión:** mecanismo para asociar varias peticiones a un usuario.
- **Middleware / Session Guard:** barrera que valida el acceso antes de ejecutar una acción.
