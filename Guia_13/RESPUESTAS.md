# Guía 13 — Respuestas de actividades

## 3.1 Reflexión inicial

**1. ¿Por qué poner HTML en el Controlador o Modelo viola MVC?**  
Porque mezcla responsabilidades. El Modelo debe consultar y entregar datos; el Controlador coordina la lógica y decide qué información enviar; la Vista presenta el HTML. Si el Modelo o el Controlador construyen etiquetas, se dificulta mantener, probar y reutilizar cada capa.

**2. Diferencia entre `fetch()` y `fetchAll()`**  
`fetch()` obtiene una fila a la vez y puede devolver `false` cuando no hay más resultados. Es útil para una consulta puntual o para recorrer grandes resultados gradualmente. `fetchAll()` obtiene todas las filas disponibles y las devuelve en un arreglo multidimensional; es práctico para listados y tablas, aunque consume más memoria cuando el conjunto es grande.

**3. ¿Cómo `htmlspecialchars()` previene XSS?**  
Convierte caracteres con significado en HTML, como `<`, `>`, `&`, comillas simples y dobles, en entidades HTML. Así, una entrada como `<script>` se muestra como texto y el navegador no la interpreta como una etiqueta ejecutable. Se debe aplicar al imprimir datos en el contexto HTML.

## 3.2 Matriz conceptual

| Concepto | Descripción breve | Función en MVC |
|---|---|---|
| `PDOStatement::fetchAll()` | Retorna todas las filas del resultado en un arreglo multidimensional. | El Modelo obtiene el listado y lo entrega al Controlador. |
| `PDO::FETCH_ASSOC` | Cada fila se organiza como arreglo asociativo con nombres de columnas. | Permite acceder con `$fila['usuario']` o `$fila['email']`. |
| Sintaxis alternativa `foreach` | Recorre elementos con `foreach ($datos as $item): ... endforeach;`. | Mantiene la plantilla HTML legible. |
| XSS | Inyección de contenido/script que el navegador puede interpretar al mostrar datos sin escapar. | Riesgo en la Vista al imprimir entradas no neutralizadas. |
| `htmlspecialchars()` | Convierte caracteres especiales a entidades HTML. | Escapa los campos antes de mostrarlos. |

## 3.3 Apropiación del conocimiento

### Preguntas del diagrama de actividades (página 7)
- **¿Qué componente consulta la base de datos?** El Modelo, mediante PDO.
- **¿Por qué la Vista no ejecuta SQL?** Porque su responsabilidad es presentar datos; la consulta pertenece al Modelo y la coordinación al Controlador.
- **¿Qué ocurriría si no existiera el Controlador?** La Vista tendría que asumir la coordinación y posiblemente acceder directamente al Modelo, aumentando el acoplamiento y mezclando responsabilidades.
- **¿Qué ventajas aporta MVC?** Código organizado, mantenimiento más sencillo, reutilización, pruebas más claras y separación entre datos, lógica y presentación.

### Reparación del proyecto
Se separa el controlador de usuarios del controlador de navegación para evitar un “Controlador Dios”. `UsuarioController` concentra las acciones relacionadas con usuarios; `FormularioController` conserva la navegación. La plantilla llama al controlador correspondiente y el punto de entrada registra las rutas.

### Verificación XSS
Al imprimir cada campo se utiliza `Views\e()`, que llama a `htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`. Por ejemplo, el texto `<b>Usuario</b>` se presenta como texto literal y no como formato HTML.

## 3.3 Transferencia al proyecto formativo ADSO

**Entidad propuesta: Bienes y Patrimonio** del Sistema de Control de Acceso y Seguridad Patrimonial.

- **Modelo:** `BienModel::obtenerTodos()` ejecuta una consulta preparada y usa `fetchAll(PDO::FETCH_ASSOC)`.
- **Controlador:** `BienController::listar()` obtiene los bienes y los entrega a la vista.
- **Vista:** recorre los bienes con `foreach` y escapa todos los campos de texto.
- **Campos sugeridos:** código, nombre, categoría, ubicación, estado y responsable.
- **Seguridad:** los textos almacenados se escapan antes de imprimirlos para evitar XSS.

## Diagrama de actividades
El archivo `diagramas/actividad_listado.puml` muestra el flujo desde la solicitud del usuario hasta la consulta PDO, la decisión sobre si hay registros y la renderización segura de la tabla.

## Errores frecuentes
- **Array to string conversion:** ocurre al imprimir un arreglo completo con `echo`; se debe recorrer con `foreach`.
- **Nombre de columna incorrecto:** verificar los nombres reales retornados por `PDO::FETCH_ASSOC`; usar por ejemplo `$fila['usuario']` si la columna se llama `usuario`.
