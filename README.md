# DAW2_0616_Grupo2_A05.1_GestioDeNotes

Aplicación web en PHP y MySQL para gestionar las notas de los alumnos de un instituto. El personal del centro inicia sesión, busca a un alumno y consulta, añade, modifica o borra sus notas.

## Funciones

- **Inicio y cierre de sesión:** acceso con correo y contraseña, validados en el navegador y en el servidor. Las contraseñas se guardan cifradas con hash.
- **Páginas protegidas:** sin iniciar sesión, la aplicación redirige al login. La cabecera muestra el nombre y el rol del usuario (administrador o profesor).
- **Listado de alumnos:** muestra los apellidos, el nombre, el correo, el curso y la clase, con filtros por nombre o apellidos, curso y clase.
- **CRUD de alumnos:** permite crear, editar y eliminar alumnos desde el listado. Valida los datos en el servidor y, al borrar, elimina primero sus notas en una transacción.
- **Ficha del alumno:** muestra sus datos personales y académicos, y las asignaturas de su curso con sus notas.
- **Gestión de notas:** desde la ficha se añaden, modifican o borran notas (dejar el campo vacío borra la nota).
  - Se aceptan valores de 0 a 10 con un máximo de 2 decimales, con coma o con punto.
  - Solo se admiten asignaturas del curso del alumno.
  - El guardado se hace en una transacción: si algo falla, no se guarda ningún cambio.
- **Diseño adaptable:** la interfaz, hecha con Bootstrap, funciona en ordenador y en móvil.

## Roles del equipo

| Integrante | Rol |
| --- | --- |
| Nil | Impulsor |
| Pau | Coordinador |
| Raül | Finalizador |
| Izan | Soporte |
| Damián | Soporte |
