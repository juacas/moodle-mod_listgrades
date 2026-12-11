# Manual de pruebas: revisión de calificaciones

Este manual comprueba el proceso de revisión de una actividad **List Grades**, tanto con solicitudes directas como con reservas mediante una actividad **Consulta** (`mod_choice`). Los resultados indicados son los esperados; la creación de este documento no implica que las pruebas se hayan ejecutado.

## Preparación

Realiza las pruebas en un curso de pruebas, no en un curso real: se crearán solicitudes, comentarios y registros persistentes, y algunos casos implican eliminar actividades o datos. La interfaz puede variar ligeramente según la versión de Moodle, el tema y el idioma. Las fechas y horas se muestran en la zona horaria del usuario.

1. Utiliza una cuenta administradora, un profesor con permiso para gestionar revisiones y dos estudiantes, **Ana** y **Bruno**, matriculados en el mismo curso. Es recomendable asignarlos a grupos separados para comprobar el aislamiento y la gestión de todos los grupos.
2. En el libro de calificaciones crea un ítem numérico **Examen**, con máximo 100, y asigna, por ejemplo, 13 a Ana y 75 a Bruno. Añade feedback diferente para cada uno. Si se quiere comprobar la ausencia de nota, crea también un ítem sin calificar.
3. En los ajustes de administración de List Grades activa **Activar el proceso de revisión de calificaciones**. Anota el valor original de **Opciones de respuesta de revisión** antes de modificarlo y restáuralo al terminar. Las opciones se configuran una por línea.
4. Crea una actividad **Calificaciones del examen** en modo individual. Selecciona la nota y el feedback de **Examen**, mantén abierta su publicación y establece una **Fecha de revisión** futura. Activa **Activar el proceso de revisión en esta actividad**, sin activar inicialmente la reserva mediante Consulta.
5. Si se van a comprobar textos multilingües, activa el filtro compatible con las etiquetas utilizadas, por ejemplo Multilanguage Content (v2) para `{mlang ...}`, y configura los idiomas español e inglés.

Para simular el paso del tiempo, un profesor puede editar la fecha de revisión y situarla en el pasado. No cambies el reloj del servidor. Los registros ya creados conservan su fecha y su condición de fuera de plazo; cambiar la fecha de revisión posteriormente no debe reescribirlos. Para repetir un caso desde cero, crea otra actividad o curso de pruebas.

## 1. Activación y fecha

### R01. Desactivación global

1. Desactiva el ajuste global del proceso de revisión y edita una actividad List Grades.
2. Comprueba que se puede configurar la **Fecha de revisión**, pero no activar el proceso en la instancia.
3. Abre la actividad como estudiante con la publicación abierta.

**Resultado esperado:** la fecha se muestra antes del pie de página y no aparecen solicitudes, comentarios ni formulario de revisión. Vuelve a activar el ajuste global para los casos siguientes.

### R02. Activación por actividad y fecha obligatoria

1. Con el ajuste global activado, intenta activar el proceso de la actividad sin indicar fecha de revisión.
2. Guarda y comprueba la validación. Introduce una fecha futura y guarda de nuevo.
3. Crea o edita otra actividad con fecha de revisión, pero con el proceso desactivado.

**Resultado esperado:** la primera actividad exige una fecha cuando el proceso está activado. La segunda puede mostrar la fecha sin ofrecer el proceso de revisión.

## 2. Solicitud directa y gestión docente

### R03. Solicitar y anular antes de la revisión

1. Entra como Ana en **Calificaciones del examen** y comprueba su nota y feedback.
2. Pulsa **Solicitar revisión**.
3. Comprueba el mensaje de solicitud registrada con fecha y hora, el aviso de que la revisión aún no ha llegado y el botón **Anular solicitud de revisión**.
4. Anula la solicitud y vuelve a solicitarla.

**Resultado esperado:** la anulación cambia el estado, pero no borra el historial. La nueva solicitud vuelve a quedar activa y en el historial se conservan cronológicamente la solicitud anterior, la anulación y la nueva solicitud.

### R04. Solicitudes de varios estudiantes y tabla del profesor

1. Solicita también una revisión como Bruno. Si se han creado grupos separados, asegúrate de que Ana y Bruno están en grupos diferentes.
2. Entra como profesor en la actividad y comprueba el contador situado antes de **Gestionar revisiones**. Debe contar las solicitudes activas, no todos los eventos históricos.
3. Abre **Gestionar revisiones**. Comprueba que el profesor puede gestionar las sesiones de ambos grupos.
4. Revisa la foto, el enlace al perfil, las columnas separadas de nombre y apellidos, el estado con fecha y hora, y la ordenación por nombre, apellidos y estado. Comprueba la navegación de vuelta a la actividad y el breadcrumb **Revisión**.
5. Despliega y contrae el historial de cada estudiante.

**Resultado esperado:** cada estudiante aparece en su propia fila; los historiales son independientes y se pueden desplegar y contraer. Una solicitud anulada permanece en la tabla con su estado y su historial, pero no aumenta el contador de solicitudes activas.

### R05. Comentarios del profesor y privacidad entre estudiantes

1. En la fila de Ana añade el comentario «Comentario privado para Ana» y en la de Bruno «Comentario privado para Bruno».
2. Despliega ambos historiales y comprueba autor y fecha/hora de cada comentario.
3. Entra por separado como Ana y como Bruno y abre la actividad.
4. Como estudiante intenta acceder directamente a la URL de gestión de revisiones del profesor.

**Resultado esperado:** cada estudiante ve solo los mensajes de su propia sesión; el profesor ve ambos historiales. El estudiante no puede acceder a la página de gestión ni añadir comentarios a la sesión de otro usuario. Un comentario vacío del profesor debe rechazarse.

### R06. Solicitud directa fuera de plazo

1. En una actividad sin Consulta vinculada, sitúa la fecha de revisión en el pasado.
2. Entra como un estudiante que no tenga solicitud activa y comprueba el aviso de que la revisión ya ha comenzado.
3. Pulsa **Solicitar revisión** y revisa el estado y el historial.

**Resultado esperado:** el botón sigue disponible y la solicitud se registra como **Fuera de plazo**. Si la solicitud está activa después del comienzo, la anulación directa deja de ofrecerse; el formulario de resultado pasa a estar disponible.

## 3. Resultado, evidencia y nueva respuesta

### R07. Validación del formulario

1. Con una solicitud activa de Ana y una fecha de revisión pasada, entra como Ana. Comprueba que el formulario aparece después del historial.
2. Escribe un comentario y pulsa **Registrar realización de la revisión** sin seleccionar ninguna opción.
3. Selecciona una o varias opciones, por ejemplo «He visto mis pruebas y recibido las explicaciones», y envía el formulario.

**Resultado esperado:** en el paso 2 aparece **Selecciona al menos una opción**, sin excepción técnica, y se conserva el comentario escrito. En el paso 3 se registra una sola respuesta con las opciones elegidas precedidas por ✓, el comentario y la fecha/hora. El formulario desaparece y no se puede enviar otra respuesta hasta que el profesor lo permita. Repite con otro estudiante sin comentario: también debe poder registrar el resultado marcando al menos una opción.

### R08. Instantánea de las calificaciones publicadas

1. Antes de registrar la respuesta de Ana, comprueba el contenido visible en su informe: nombre del ítem, `13/100` y su feedback. Si procede, incluye un ítem sin nota y otro seleccionado solo para feedback.
2. Registra el resultado de la revisión y comprueba el mensaje **La calificación publicada:** dentro de la misma entrada de conversación que las opciones y el comentario. Debe reflejar los ítems, notas y feedback efectivamente publicados para Ana, incluidos los valores vacíos cuando corresponda.
3. Cambia en el libro de calificaciones la nota o el feedback de Ana y vuelve a consultar el historial como estudiante y como profesor.

**Resultado esperado:** el informe actual puede reflejar la nueva calificación, pero la evidencia registrada al responder conserva la anterior y no añade una fecha independiente dentro del texto de calificaciones. El instante de la respuesta figura en la entrada del historial.

### R09. Publicación cerrada al responder

1. Crea una solicitud activa, sitúa la revisión en el pasado y cierra el periodo de publicación de notas antes de que el estudiante responda.
2. Como estudiante, registra el resultado marcando una opción.

**Resultado esperado:** el proceso de revisión sigue accesible y la respuesta se registra, pero no se incorporan a la evidencia calificaciones que el estudiante no podía ver al responder.

### R10. Permitir otra respuesta

1. En la página de gestión, localiza una respuesta ya registrada y pulsa **Permitir otra respuesta de estudiante** en su fila.
2. Entra como ese estudiante, comprueba que el historial anterior permanece visible y envía una segunda respuesta con opciones y comentario diferentes.
3. Vuelve a la gestión del profesor y despliega el historial.

**Resultado esperado:** el estudiante dispone de una nueva oportunidad; ambas respuestas y sus respectivas evidencias permanecen en la conversación con sus fechas. El formulario vuelve a ocultarse tras la segunda respuesta. No se abre una oportunidad para otro estudiante.

### R11. Opciones configurables y filtros

1. Configura dos opciones de revisión, una por línea, con traducciones, por ejemplo `{mlang es}Opción de prueba{mlang}{mlang other}Test option{mlang}`.
2. Con el filtro correspondiente activado, comprueba el formulario y el historial en español e inglés; registra una respuesta.
3. Cambia o elimina esa opción en los ajustes de administración. Si es necesario, usa **Permitir otra respuesta de estudiante** y envía una respuesta con una nueva opción.

**Resultado esperado:** el texto se presenta según el idioma y el filtro activos. El registro anterior conserva el texto y las etiquetas que se eligieron al responder, aunque cambie la configuración posterior; la respuesta nueva utiliza las opciones actuales.

## 4. Reservas con Consulta

### R12. Crear y vincular una Consulta

1. Comprueba que el ajuste **Gestionar las reservas con una consulta** está disponible aunque todavía no existan consultas en el curso.
2. En una actividad List Grades aún sin guardar, activa el proceso y la reserva con Consulta e intenta usar **Crear consulta para reservar revisión**.
3. Guarda primero la actividad con fecha de revisión futura, vuelve a editarla y pulsa el botón de creación. Comprueba el título propuesto y confirma.
4. Comprueba que se guardan los cambios y se vuelve al curso. Abre la nueva actividad **Reserva de revisión de [nombre de List Grades]**.

**Resultado esperado:** antes de guardar se pide guardar la actividad; después se crea y vincula la Consulta en la misma sección. Su descripción explica la reserva e incluye enlaces a List Grades y al libro de calificaciones. Hay cuatro turnos consecutivos de media hora desde la fecha de revisión, con límite de 3 respuestas por turno, y una quinta opción «A partir de las …» cuyo límite corresponde al número de estudiantes activos matriculados. La fecha de cierre de respuestas coincide inicialmente con la fecha de revisión. Los resultados se muestran siempre de forma anónima y se muestran las plazas disponibles.

### R13. Nombre duplicado y enlace en el formulario

1. Existiendo una Consulta con el título que se propone, pulsa de nuevo el botón de creación en la configuración de List Grades.
2. Comprueba el aviso de nombre duplicado y cancela; verifica que no se ha creado otra actividad.
3. Selecciona una Consulta existente y comprueba que desaparece el botón de creación y aparece **Abrir la consulta en otra pestaña**. Ábrela y verifica la actividad en la nueva pestaña; cambia la selección y comprueba que el botón apunta a la nueva actividad. Borra la selección y verifica que vuelve a aparecer el botón de creación.

**Resultado esperado:** el aviso permite decidir si se continúa o se cancela. El enlace corresponde a la Consulta seleccionada y el selector no incluye actividades eliminadas o en proceso de eliminación.

### R14. Solicitud, cambio de turno y anulación

1. Con una Consulta vinculada y abierta, entra como Ana en List Grades y sigue el enlace a la Consulta.
2. Elige un turno, vuelve a List Grades y comprueba que figura una solicitud activa.
3. Si la Consulta permite modificar la respuesta, cambia de turno y comprueba que no se crea una solicitud duplicada ni se anula la existente.
4. Elimina la respuesta de la Consulta y vuelve a List Grades. Si la Consulta admite varias respuestas, comprueba primero que eliminar solo una no cancela la solicitud mientras quede otra respuesta.

**Resultado esperado:** elegir un turno solicita la revisión y eliminar todas las respuestas pendientes la anula. El historial conserva ambas acciones e identifica al estudiante relacionado, a quien realizó la acción y la Consulta de origen cuando esta sea visible para el usuario. El profesor ve la trazabilidad en la sesión correspondiente.

### R15. Sincronizar respuestas existentes

1. Crea una Consulta y responde como Ana antes de vincularla a List Grades. Anota la fecha de modificación de la respuesta disponible en Moodle.
2. Vincula la Consulta desde la configuración de una actividad con revisión activa y guarda.
3. Comprueba el estado y el historial de Ana; vuelve a guardar la configuración sin cambiar la respuesta.

**Resultado esperado:** la respuesta existente se sincroniza como solicitud sin duplicarse al volver a guardar. Para la fecha de la respuesta sincronizada se utiliza la fecha de modificación disponible en Consulta, no necesariamente la fecha original de su primera respuesta. Las revisiones ya completadas y sus evidencias se conservan.

### R16. Disponibilidad, fuera de plazo y eliminación

1. Configura una Consulta vinculada con apertura futura y, después, con cierre pasado. En cada caso entra como estudiante en List Grades y abre el enlace.
2. Para probar acciones tardías, configura una Consulta que siga aceptando cambios después de la fecha de revisión de List Grades. Selecciona y después elimina una respuesta, según permita Consulta.
3. Oculta la Consulta al estudiante y comprueba el tratamiento del enlace y del nombre de la Consulta en el historial. Finalmente, elimina la Consulta en el curso de pruebas y vuelve a List Grades.

**Resultado esperado:** antes de que abra una Consulta visible, List Grades indica su fecha de apertura y mantiene el enlace. Una vez pasado el cierre de respuestas, el estudiante utiliza la solicitud directa en List Grades; sus acciones directas se conservan tras la sincronización. Las solicitudes o anulaciones aceptadas después de la fecha de revisión se registran como **Fuera de plazo**. Una Consulta oculta no se trata como eliminada: el estudiante recibe el aviso de que no está disponible y no se expone su nombre si no puede verla. Si se elimina o está en proceso de eliminación, el estudiante puede solicitar directamente en List Grades.

## 5. Trazabilidad y operaciones de administración

### R17. Registro de eventos

1. En un curso de pruebas realiza una solicitud, una anulación, una nueva solicitud y una respuesta del estudiante; añade también un comentario docente y permite otra respuesta.
2. Consulta el informe de registros de Moodle filtrando por la actividad, los usuarios y el intervalo de tiempo.

**Resultado esperado:** las acciones generan eventos de revisión con la persona que los realizó y el estudiante relacionado cuando corresponde. Contrasta las fechas y el tipo de acción con el historial. La respuesta mediante Consulta también deja constancia de su origen en el historial de List Grades.

### R18. Exportación y eliminación de datos personales — opcional

1. Solo en un entorno desechable y con una cuenta autorizada para solicitudes de datos, exporta los datos de Ana después de completar una revisión con comentario y evidencia de calificaciones.
2. Comprueba que la exportación incluye su historial y no incorpora el contenido privado de la sesión de Bruno. Comprueba también que no se revela a Ana el nombre de una Consulta que no puede ver.
3. Tramita la eliminación de los datos de Ana mediante las herramientas de privacidad de Moodle y comprueba que su historial se elimina sin borrar el de Bruno. Si se eliminan datos del profesor, verifica que se anonimiza su identificación en los mensajes conservados de los estudiantes según la API de privacidad de Moodle.

**Resultado esperado:** la exportación respeta el usuario y el contexto, y la eliminación solo afecta a los datos autorizados. **Esta prueba borra datos y no debe ejecutarse con usuarios o cursos reales.**

### R19. Copia de seguridad, restauración y reinicio — opcional

1. En un curso de pruebas, crea una copia de seguridad que incluya usuarios, List Grades y la Consulta vinculada. Restaura la copia en otro curso con los usuarios incluidos.
2. Comprueba el historial de cada estudiante, la evidencia y el enlace a la Consulta restaurada. Si se restaura sin uno de los componentes o sin usuarios, revisa las opciones de la copia y no presupongas que se hayan incluido sus datos.
3. Solo si se necesita verificar la limpieza, ejecuta el reinicio del curso seleccionando **Eliminar el historial del proceso de revisión de calificaciones**.

**Resultado esperado:** al restaurar ambos módulos y los datos de usuario, se conservan las sesiones y el vínculo correspondiente. El reinicio con esa opción elimina los historiales de revisión del curso de pruebas. **No ejecutes el reinicio en un curso real.**

## Registro de ejecución

Para cada ejecución anota versión de Moodle y del plugin, versión de PHP, navegador, idioma, zona horaria, fecha, personas de prueba y configuración relevante. Registra cada caso como **Correcto**, **Incorrecto** o **No ejecutado**, junto con los pasos, capturas sin datos reales y la diferencia entre el resultado esperado y el observado. Restaura los ajustes globales y elimina los recursos de prueba únicamente si está autorizado.
