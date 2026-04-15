# Sistema de Tablero de Actividades MVC

Proyecto en PHP + MySQL + Bootstrap para gestionar tareas estilo Trello.

## Características

- Crear columnas y mover tareas entre ellas
- Asignar tareas a personas o equipos
- Cada usuario puede ver el tablero y sus tareas
- Agregar comentarios y adjuntos a las tareas
- Historial de cambios por tarea
- Prioridad, fechas inicio/fin y campo PR
- Administrador puede gestionar usuarios, equipos, columnas y eliminar tareas
- Notificaciones para tareas próximas a vencer

## Instalación

1. Copie el proyecto a su servidor local (por ejemplo `c:\laragon\www\actividades`).
2. Cree la base de datos con `sql/setup.sql`.
3. Actualice las credenciales en `config/database.php` si es necesario.
4. Asegúrese de que la carpeta `uploads/` sea escribible por el servidor web.
5. Acceda a `http://localhost/actividades/index.php?route=login`.

## Usuario administrador

- Correo: `admin@local`
- Contraseña (hash incluido en SQL): `admin123`

## Notas

- Solo el administrador puede eliminar tareas.
- Las tareas pueden cambiar de columna o fecha para reprogramarlas.
- Las notificaciones se generan automáticamente para tareas con fecha de fin próxima.
