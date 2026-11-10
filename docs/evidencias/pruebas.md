# Casos de Prueba Manuales - Módulo Cliente (Adoptante)

| N.º | Caso de Prueba | Pasos Realizados | Resultado Esperado / Obtenido | Estado |
| :---: | :--- | :--- | :--- | :---: |
| 1 | Enviar solicitud sin iniciar sesión | Intentar enviar formulario de adopción desde el catálogo como invitado. | Redirige al formulario de inicio de sesión (`/login`). | Aprobado |
| 2 | Registrar solicitud con datos válidos | Iniciar sesión como Adoptante, llenar la motivación y hacer clic en enviar. | Registra la solicitud en BD y redirige al dashboard con mensaje de éxito. | Aprobado |
| 3 | Filtrado de mascotas por especie | Seleccionar la opción 'Gato' en el filtro del catálogo. | Muestra únicamente los gatos registrados en estado disponible. | Aprobado |
| 4 | Restricción de acceso por rol | Intentar acceder a la ruta `/refugio/dashboard` con usuario tipo Adoptante. | Retorna pantalla de error HTTP 403 (Acceso no autorizado). | Aprobado |
| 5 | Consulta de mis solicitudes | Acceder a `/adoptante/dashboard`. | Muestra la tabla con el listado de solicitudes y sus estados actuales. | Aprobado |