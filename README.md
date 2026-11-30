# DAW2_0616_Grupo2_A05.1_GestioDeNotes

Aplicación web en PHP y MySQL para gestionar las notas de los alumnos de un instituto. El personal del centro inicia sesión, busca a un alumno y consulta, añade, modifica o borra sus notas.

## Funciones

- **Inicio y cierre de sesión:** acceso con correo y contraseña, validados en el navegador y en el servidor. Las contraseñas se guardan cifradas con hash.
- **Gestión de usuarios (solo administrador):** creación, modificación y eliminación de usuarios con su rol. Un administrador no puede eliminarse ni cambiarse el rol, así siempre queda uno.
- **Gestión de alumnos (solo administrador):** creación, modificación, inscripción en varias materias y eliminación con sus matrículas y notas.
- **Resultados:** nota media por materia, materia con la media más alta y mejor nota de cada materia.
- **Páginas protegidas:** sin iniciar sesión, la aplicación redirige al login. La cabecera muestra el nombre y el rol del usuario (administrador o profesor).
- **Listado de alumnos:** muestra el nombre, el correo, el curso y la clase, con filtros sumativos por nombre o apellidos, curso y clase, y paginación.
- **Ficha del alumno:** muestra sus datos personales y académicos, y las asignaturas en las que está matriculado con sus notas.
- **Gestión de notas:** las notas se muestran como texto y el botón «Editar notes» las hace editables. Desde ahí se añaden, modifican o borran notas (dejar el campo vacío borra la nota).
  - Se aceptan valores de 0 a 10 con un máximo de 2 decimales, con coma o con punto.
  - Solo se admiten asignaturas en las que el alumno está matriculado.
  - El guardado se hace en una transacción: si algo falla, se hace un rollback, no se guarda ningún cambio y se muestra un mensaje de error.
- **Diseño adaptable:** la interfaz, hecha con Bootstrap, funciona en ordenador y en móvil.

## Estructura del código

El backend (sesión, consultas y validaciones) está separado del frontend (HTML).

| Pantalla (frontend) | Backend |
| --- | --- |
| `login.php` | `includes/dades_login.php` prepara los errores y `processar_login.php` comprueba el login |
| `alumnes.php` | `includes/dades_alumnes.php` |
| `alumne.php` | `includes/dades_alumne.php` y `guardar_notes.php` |
| `formulari_alumne.php` | `includes/dades_formulari_alumne.php`, `guardar_alumne.php` y `eliminar_alumne.php` |
| `usuaris.php` | `includes/dades_usuaris.php` |
| `formulari_usuari.php` | `includes/dades_formulari_usuari.php`, `guardar_usuari.php` y `eliminar_usuari.php` |
| `resultats.php` | `includes/dades_resultats.php` |

- `includes/sessio.php` protege las páginas privadas y vuelve a leer el usuario en cada petición, por si un administrador lo ha modificado o eliminado.
- `includes/admin.php` protege las páginas que solo puede usar el administrador.
- `includes/validacions.php` valida en el servidor; `js/login.js` y `js/formularis.js`, en el navegador.
- `js/confirmar.js` pide confirmación antes de borrar datos.

## Base de datos

El alumno no está ligado a una clase, sino a asignaturas:

- `classe_assignatura` (n a n): qué asignaturas se imparten en cada clase. La clase aporta el curso y el año académico.
- `matricules` (n a n): qué alumno cursa cada asignatura de una clase, con su nota. La nota es `NULL` mientras no se ha puesto.

Así un alumno puede repetir una asignatura de primero mientras cursa otras de segundo. En los datos de ejemplo, Pol Ribas cursa 2n DAW A y repite Programació en 1r DAW A.

Los roles (`rols`) son de los usuarios que inician sesión (`usuaris`). Los alumnos no tienen rol ni inician sesión.

## Filtros sumativos

Los filtros del listado se acumulan: cada campo rellenado añade un `AND` a la consulta, y los vacíos no se aplican. Ejemplos con los datos iniciales:

| Filtros | Alumnos |
| --- | --- |
| Ninguno | 25 |
| Curso «1r DAW» | 15 |
| Clase «2n DAW A» | 7 |
| Curso «1r DAW» y clase «2n DAW A» | 1 (Pol Ribas, que cursa asignaturas de ambos) |

## Paginación

El listado muestra 10 alumnos por página. El administrador puede elegir 5, 10, 25 o 50, y la elección se guarda en su sesión. El desplegable se envía con el formulario de filtros y los enlaces de página llevan los filtros en la URL, así que no se pierden. Primero se cuentan los alumnos que cumplen los filtros (`COUNT`) y después se piden solo los de la página (`LIMIT` y `OFFSET`).

## Creación, modificación y eliminación de alumnos

- **Guardar:** `guardar_alumne.php` valida los datos (obligatorios, formato, longitud, correo único, fecha existente y edad entre 11 y 100 años). También comprueba que las materias existan y que no se repita una en dos clases del mismo año. Los datos y las matrículas se guardan en una transacción.
- **Materias:** las nuevas se añaden, las desmarcadas se borran con su nota y las demás no se tocan, para conservar la nota.
- **Eliminar:** `eliminar_alumne.php` borra en una transacción primero las matrículas, que contienen las notas, y después el alumno. No hay borrado en cascada. Si algo falla se hace `rollback`, y las claves foráneas impiden dejar registros huérfanos.

## Análisis de resultados

- **Media por materia:** `AVG` de todas las notas de la materia, sumando las clases en las que se imparte. No cuentan las notas `NULL`.
- **Mejor materia:** la primera de la lista, porque está ordenada por media.
- **Mejor nota de cada materia:** las notas llegan ordenadas de mayor a menor y se conserva la primera de cada materia. En un empate queda el primero por apellidos.

## Modificación de las notas

1. `alumne.php` muestra las notas como texto. Con «Editar notes» se carga la misma página con `editar=1` y las notas pasan a un formulario.
2. `guardar_notes.php` comprueba con un `if` que la petición llega por POST y que incluye el id de un alumno. Este `if` no recupera ninguna nota.
3. Consulta las asignaturas en las que está matriculado el alumno, para rechazar notas de matrículas que no son suyas. Esta consulta tampoco recupera notas.
4. Valida todas las notas recibidas. Si alguna no es correcta, no guarda nada y vuelve a la edición con los errores y con lo que se había escrito.
5. Dentro de un `try/catch` y de una transacción, actualiza la nota de cada matrícula. Un campo vacío deja la nota a `NULL`, sin borrar la matrícula.
6. Si todo va bien hace `commit`. Si falla algún cambio, hace `rollback` de todos y muestra que no se han podido guardar.

## Diseño responsive

Se usa la rejilla de 12 columnas de Bootstrap 5. El punto de corte principal es `md` (768px).

| Clase | Dónde | Qué hace |
| --- | --- | --- |
| `container`, `container-fluid`, `row` | Todas las pantallas | Delimitan el contenido y agrupan las columnas en filas |
| `col-12 col-md-6` | Login, ficha y formularios | Una columna en móvil, dos a partir de 768px |
| `col-12 col-md-4`, `col-6 col-md-3`, `col-12 col-md-2` | Filtros | En móvil, nombre y botones ocupan toda la fila y los desplegables media. En escritorio, todo en una fila (4 + 3 + 3 + 2) |
| `d-none d-md-table-cell` | Tablas de alumnos y usuarios | Oculta las columnas menos importantes en móvil |
| `col-12 col-lg-6` | Resultados | Una tabla debajo de otra hasta 992px y después de lado |
| `table-responsive` | Tablas | Si la tabla no cabe, el scroll horizontal afecta solo a la tabla |
| `navbar-expand-md`, `navbar-toggler`, `collapse` | Cabecera | Menú abierto a partir de 768px y plegado con botón hamburguesa por debajo |
| `d-flex`, `justify-content-*`, `align-items-center`, `flex-fill` | Login, filtros y cabeceras | Alinean y reparten los elementos |

En `css/estil.css`, la media query `max-width: 767px` reduce los títulos, y el logo y su espacio en el login para móviles. Los colores salen del logo y las animaciones se desactivan con `prefers-reduced-motion`.

## Roles del equipo

| Integrante | Rol |
| --- | --- |
| Nil | Impulsor |
| Pau | Coordinador |
| Raül | Finalizador |
| Izan | Soporte |
| Damián | Soporte |
