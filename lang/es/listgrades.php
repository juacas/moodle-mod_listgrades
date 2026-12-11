<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'listgrades', language 'en', branch 'MOODLE_20_STABLE'
 *
 * @package   mod_listgrades
 * @copyright 2024 onwards Juan Pablo de Castro  {@email juanpablo.decastro@uva.es}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

 $string['aepdmethod'] = 'Ofuscación de identificadores AEPD';
 $string['aepdmethod_help'] = 'Usar el método de ofuscación de identificadores que se utilizará para cumplir con la normativa de la Agencia Española de Protección de Datos: <a href="https://www.aepd.es/documento/orientaciones-da7.pdf">https://www.aepd.es/documento/orientaciones-da7.pdf</a>';
 $string['alloweddisplaymodes'] = 'Listados permitidos';
 $string['alloweddisplaymodes_help'] = 'Elija si las actividades pueden utilizar el formato Listado, Individual o ambos.';
 $string['boxplotsummary'] = 'Mínimo: {$a->min}; primer cuartil: {$a->q1}; mediana: {$a->median}; tercer cuartil: {$a->q3}; máximo: {$a->max}.';
$string['closedate'] = 'Fin de publicación de notas';
 $string['closedate_help'] = 'La fecha y hora en que se cerrará la lista.';
$string['collapsegradecategory'] = 'Contraer la categoría de calificación {$a}';

 $string['createlisting'] = 'Crear listado';
$string['defaultdisplaymode'] = 'Listados de notas por defecto';
$string['defaultdisplaymode_help'] = 'Formato de página seleccionado por defecto cuando se permiten ambos formatos.';
$string['defaultfooter'] = 'Texto predeterminado del pie de página';
 $string['defaultfooter_help'] = 'Texto predeterminado del pie de página que se mostrará al final del listado. Marcadores disponibles: <code>{logourl}</code>, <code>{logocompacturl}</code>, <code>{coursefullname}</code>, <code>{courseshortname}</code>, <code>{courseidnumber}</code>, <code>{courseurl}</code>, <code>{courseimage}</code> y <code>{coursesummary}</code>.';
 $string['defaultfootertext'] = '<hr>
 <p>Revisión de las calificaciones:</p>
 <p>Fecha:</p>
 <p>Hora:</p>
 <p>Lugar:</p>
 <hr>
 <p><img class="img-fluid align-bottom" style="margin: 10px; float: left;" role="presentation" src="{logourl}" alt="" width="64" height="64" align="left">Esta publicación se realiza con fines informativos en ejercicio de misiones de interés público previstas en la Ley Orgánica del Sistema Universitario. Su uso por el estudiante para otros fines, y en particular su alteración, manipulación o distribución indebida en redes sociales u otros medios públicos puede generar responsabilidad jurídica.</p>';
 $string['defaultintro'] = 'Texto predeterminado de introducción';
 $string['defaultintro_help'] = 'Texto predeterminado de introducción que se mostrará en la lista. Marcadores disponibles: <code>{logourl}</code>, <code>{logocompacturl}</code>, <code>{coursefullname}</code>, <code>{courseshortname}</code>, <code>{courseidnumber}</code>, <code>{courseurl}</code>, <code>{courseimage}</code> y <code>{coursesummary}</code>.';
$string['defaultintrotext'] = '<table border="0" width="100%"><tbody><tr><td><h3><img role="presentation" src="{logourl}" alt="" width="121" height="78"></h3></td>
 <td><h3>LISTADO DE CALIFICACIONES PROVISIONALES</h3><p>Convocatoria: ORDINARIA</p></td>
 </tr></tbody></table>';
    $string['defaultreviewinstructions'] = 'Instrucciones predeterminadas del proceso de revisión';
$string['defaultreviewinstructions_help'] = 'Instrucciones iniciales para las nuevas actividades List Grades. El profesor puede modificarlas en cada actividad.';
$string['displaymode'] = 'Formato de la página';
 $string['displaymode_help'] = 'Elija entre mostrar el listado de calificaciones o solo las calificaciones del usuario actual.';
 $string['displaymodeboth'] = 'Ambos';
$string['displaymodeindividual'] = 'Individual';
$string['displaymodelist'] = 'Listado';
$string['dynamicicon'] = 'Icono dinámico de la actividad';
$string['dynamicicon_help'] = 'Si se activa, el icono de la actividad indica si el usuario actual tiene alguna calificación o feedback que consultar.';
 $string['eventreviewaction'] = 'Acción del proceso de revisión registrada';
$string['expandgradecategory'] = 'Expandir la categoría de calificación {$a}';
  $string['feedback'] = 'Retroalimentación';
$string['footer'] = 'Sección de pie de página';
 $string['footerheader'] = 'Pie de página';
  $string['globalgradesnopass'] = 'Estudiantes presentados: {$a}. No se muestran datos de superación porque no se ha configurado una nota para aprobar.';
$string['globalgradessummary'] = 'Estudiantes presentados: {$a->presented}. Estudiantes que superan la prueba: {$a->passed} ({$a->percentage} %).';
$string['grade'] = 'Calificación';
$string['gradeitem'] = 'Ítem de calificación';
$string['gradeitems'] = 'Elementos de calificación para publicar.';
 $string['gradeitems_help'] = 'Para cada elemento, seleccione si se publica su calificación, su retroalimentación o ambas. Los controles al principio de la sección seleccionan o deseleccionan una columna completa.';
    $string['histogrambin'] = '{$a->range}: {$a->count} calificaciones ({$a->percentage} %)';
$string['illustrativegrade'] = 'Calificación ilustrativa';
 $string['individualgradedate'] = 'Fecha: {$a}';
 $string['individualgradeintro'] = 'La calificación de {$a} es:';
 $string['individualgradesintro'] = 'Las calificaciones de {$a} son:';
$string['itemnogrades'] = 'No hay calificaciones.';
 $string['listgrades:addinstance'] = 'Añadir un listado de notas';
$string['listgrades:managereviews'] = 'Ver las solicitudes de revisión de calificaciones';
$string['listgrades:view'] = 'Ver listados de notas';
$string['listingssettings'] = 'Listados';
$string['listingssettings_help'] = 'Configura la información que se muestra en los listados de calificaciones.';
$string['modulename'] = 'Publicación de notas';
$string['modulename_help'] = 'El módulo "list grades" permite a un profesor publicar las calificaciones de todos los estudiantes en una página del curso para cumplir con los requisitos de transparencia. Protege la privacidad de los estudiantes al ocultar el campo de usuario seleccionado por el profesor.';
$string['modulename_link'] = 'mod/listgrades/view';
$string['modulenameplural'] = 'Listar Calificaciones';
$string['nogradeitemsselected'] = 'No hay elementos de calificación seleccionados';
$string['nostatistics'] = 'No hay calificaciones disponibles para calcular estadísticas.';
$string['notopen'] = 'Esta lista aún no está disponible.';
$string['numericgradesasletters'] = 'Muestra estadística de notas como texto';
$string['numericgradesasletters_help'] = 'Añade barras horizontales de porcentajes usando las equivalencias de letras configuradas en el curso. El histograma numérico y el boxplot siguen estando disponibles de forma independiente.';
$string['numericgradewithmaximum'] = '{$a->grade}/{$a->maximum}';
 $string['opendate'] = 'Publicación de notas';
$string['opendate_help'] = 'La fecha y hora en que se publicará la lista.';
$string['pluginadministration'] = 'Administración del módulo List Grades';
$string['pluginname'] = 'Publicación de notas';
$string['printintro'] = 'Mostrar descripción del encabezado';
$string['privacy:metadata'] = 'Listgrades almacena solicitudes de revisión, comentarios del estudiante y del profesor, autor y fecha de cada acción, y una copia de la tabla de calificaciones publicada.';
$string['privacy:metadata:listgrades_review'] = 'Registro de acciones de estudiantes y profesores en el proceso de revisión de calificaciones.';
$string['privacy:metadata:listgrades_review:action'] = 'Acción registrada: solicitud, anulación, confirmación, comentario o reapertura.';
$string['privacy:metadata:listgrades_review:actorid'] = 'Usuario que realizó esta acción de revisión.';
$string['privacy:metadata:listgrades_review:comment'] = 'Mensaje de revisión, incluidas las opciones seleccionadas por el estudiante.';
$string['privacy:metadata:listgrades_review:listgradesid'] = 'Actividad de publicación asociada a la revisión.';
$string['privacy:metadata:listgrades_review:snapshot'] = 'Tabla de calificaciones publicadas guardada cuando el estudiante confirmó o comentó la revisión.';
$string['privacy:metadata:listgrades_review:timecreated'] = 'Fecha y hora en la que se registró la acción.';
$string['privacy:metadata:listgrades_review:userid'] = 'Estudiante al que corresponde este registro del proceso de revisión.';
$string['privacyaggregateshidden'] = 'Los resultados agregados están ocultos porque cinco o menos estudiantes tienen calificación en este ítem.';
$string['privacyallfailedhidden'] = 'Las estadísticas están ocultas porque todas las calificaciones están por debajo de la nota para aprobar.';
$string['privacyconditions'] = 'Condiciones de privacidad';
$string['privacyconditions_help'] = 'Según lo establecido en el Real Decreto 855/2026, de 21 de octubre, por el que se aprueba el Estatuto del Estudiantado Universitario de España y que se resume en: «No se publicarán resultados agregados cuando el número de estudiantes presentados sea igual o inferior a cinco. Tampoco se publicarán el número y el porcentaje de aprobados cuando todos los presentados hayan aprobado o suspendido, ni la distribución por tramos cuando todos se encuentren en el mismo tramo.»';
$string['privacydistributionhidden'] = 'La distribución está oculta porque todos los estudiantes se encuentran en el mismo tramo de calificación.';
$string['privacyglobalhidden'] = 'El número y el porcentaje de estudiantes que superan la prueba están ocultos porque todos los presentados han aprobado o suspendido.';
$string['privacyteachernotice'] = '(Los estudiantes no verán este bloque por completo.)';
$string['resetreviewprocess'] = 'Eliminar el historial del proceso de revisión de calificaciones';
$string['reviewaddcomment'] = 'Añadir comentario';
$string['reviewbreadcrumb'] = 'Revisión';
$string['reviewcancel'] = 'Anular solicitud de revisión';
$string['reviewcancelled'] = 'La solicitud de revisión se ha anulado. La acción queda registrada.';
$string['reviewcancelstudent'] = 'Estudiante: {$a}';
$string['reviewchoice'] = 'Consulta para las reservas';
$string['reviewchoiceafterreview'] = 'La revisión ya ha comenzado. Las solicitudes o anulaciones realizadas mediante esta consulta quedarán fuera de plazo:';
$string['reviewchoiceclosed'] = 'La consulta está cerrada desde {$a}; ya no se admiten respuestas.';
$string['reviewchoiceconfirm'] = '¿Crear y vincular la actividad de consulta «{$a}»? Se guardará la configuración actual de la actividad. La consulta incluirá cuatro turnos de media hora desde la fecha y hora de revisión, cada uno limitado a tres estudiantes, y un último turno abierto limitado al número de estudiantes matriculados. Las respuestas se cerrarán en la fecha de revisión. Los estudiantes verán siempre los resultados anónimos y las plazas disponibles.';
$string['reviewchoiceduplicate'] = 'Ya existe una consulta con este título en el curso. Si continúas, se creará otra consulta con el mismo título.';
$string['reviewchoicefrom'] = 'A partir de las {$a}';
$string['reviewchoicegradebook'] = 'libro de calificaciones';
$string['reviewchoicehasanswers'] = 'La consulta vinculada tiene respuestas, por lo que no se pueden regenerar sus turnos de revisión.';
$string['reviewchoiceinstruction'] = 'Utiliza la siguiente consulta para solicitar o cancelar tu reserva de revisión:';
$string['reviewchoiceintrofirst'] = 'Este registro sirve de solicitud oficial de revisión de la prueba {$a} y para ordenar los turnos y evitar esperas innecesarias. Si te borras de la lista se asumirá que cancelas la petición de revisión.';
$string['reviewchoiceintrogrades'] = 'Puedes ver las calificaciones publicadas en {$a->activity} o en el {$a->gradebook}.';
$string['reviewchoiceintroheading'] = 'Reserva de turno para revisión de {$a}';
$string['reviewchoiceintrosecond'] = 'Elige un horario de revisión eligiendo el hueco más temprano posible. Al elegir turno, sé respetuoso con tus compañeros para reducir las esperas de todos.';
$string['reviewchoicename'] = 'Reserva de revisión de {$a}';
$string['reviewchoicenotopen'] = 'La consulta todavía no está abierta. Se abrirá el {$a}.';
$string['reviewchoiceopen'] = 'Abrir la consulta en otra pestaña';
$string['reviewchoicerenameconfirm'] = '¿Cambiar el nombre de la consulta vinculada a «{$a}»? La configuración de List Grades se guardará en cualquier caso.';
$string['reviewchoicerenameheading'] = 'Cambiar nombre de la reserva de revisión';
$string['reviewchoicerequired'] = 'Selecciona una consulta de este curso.';
$string['reviewchoicerescheduleconfirm'] = '¿Sustituir todas las opciones de la consulta vinculada por cuatro turnos de media hora y un último turno abierto, a partir de la nueva fecha y hora? Los cuatro primeros tendrán un límite de tres estudiantes y el último, el número de estudiantes matriculados.';
$string['reviewchoicerescheduleheading'] = 'Actualizar turnos de revisión';
$string['reviewchoicesavefirst'] = 'Guarde primero esta actividad List Grades y vuelva a su configuración para crear la consulta.';
$string['reviewchoiceslot'] = '{$a->start}–{$a->end}';
$string['reviewchoiceunavailable'] = 'La consulta utilizada para gestionar las reservas de revisión no está disponible.';
$string['reviewcommenthistory'] = 'Historial de comentarios';
$string['reviewcommentrequired'] = 'Escriba un comentario sobre el proceso de revisión.';
$string['reviewconfirm'] = 'Confirmar que se realizó la revisión';
$string['reviewcopyavailable'] = 'Tengo acceso online o a una copia de mis pruebas de evaluación.';
$string['reviewcopyrequested'] = 'He reclamado una copia de mis pruebas de evaluación.';
$string['reviewcreatechoice'] = 'Crear consulta para reservar revisión';
$string['reviewcurrentgrades'] = 'Calificaciones actuales (no hay una copia guardada de la respuesta)';
$string['reviewdate'] = 'Fecha de revisión';
$string['reviewdate_help'] = 'Fecha y hora previstas para la revisión, que se muestran antes del pie de página. Si el proceso de revisión está activado, a partir de ese momento el estudiante puede confirmar si se realizó o dejar un comentario.';
$string['reviewdaterequired'] = 'Indique la fecha de revisión cuando active el proceso.';
$string['reviewenabled'] = 'Activar el proceso de revisión en esta actividad';
$string['reviewenabled_help'] = 'El estudiante podrá solicitar una revisión directamente en cualquier momento y anularla antes de la fecha prevista. A partir de esa fecha podrá dejar constancia de si se realizó o añadir un comentario. Si hay una consulta vinculada, su disponibilidad determina cuándo se puede solicitar.';
$string['reviewinstructions'] = 'Instrucciones del proceso de revisión';
$string['reviewinvalidaction'] = 'Esta acción de revisión ya no está disponible.';
$string['reviewlist'] = 'Historial de solicitudes de revisión';
$string['reviewmanage'] = 'Gestionar revisiones';
$string['reviewnone'] = 'No hay solicitudes de revisión.';
$string['reviewnotrequested'] = 'No has solicitado una revisión.';
$string['reviewobservations'] = 'Tengo observaciones que hacer sobre el proceso de revisión.';
$string['reviewoutcomecancelled'] = 'Solicitud anulada';
$string['reviewoutcomecommented'] = 'Comentario enviado';
$string['reviewoutcomevalidated'] = 'Confirmada';
$string['reviewoutofperiod'] = 'Fuera de plazo';
$string['reviewprocess'] = 'Activar el proceso de revisión de calificaciones';
$string['reviewprocess_help'] = 'Permite que el profesor active un proceso de revisión en las actividades de publicación individual de calificaciones.';
$string['reviewpublishedgrade'] = 'La calificación publicada:';
$string['reviewrecordcompletion'] = 'Registrar realización de la revisión';
$string['reviewrecordedby'] = 'Registrado por: {$a}';
$string['reviewrecordedbychoice'] = 'Registrado por: {$a->user} desde elección "{$a->choice}"';
$string['reviewreopen'] = 'Permitir otra respuesta de estudiante';
$string['reviewreopened'] = 'Se ha abierto una nueva oportunidad de revisión.';
$string['reviewreopenedmessage'] = 'Se ha abierto una nueva oportunidad de revisión para el estudiante.';
$string['reviewrequest'] = 'Solicitar revisión';
$string['reviewrequestcancelled'] = 'Solicitud de revisión anulada';
$string['reviewrequestcount'] = '{$a} solicitudes de revisión';
$string['reviewrequestcountone'] = '1 solicitud de revisión';
$string['reviewrequested'] = 'Revisión solicitada';
$string['reviewrequestedmessage'] = 'La solicitud de revisión ha quedado registrada. ({$a})';
$string['reviewrequestlate'] = 'La revisión ya ha comenzado. Si solicitas una revisión ahora, tu petición estará fuera de plazo.';
$string['reviewresponseoptions'] = 'Opciones de respuesta de revisión';
$string['reviewresponseoptions_help'] = 'Escriba una opción por línea. Se admiten etiquetas de filtros como {mlang es}...{mlang} si el filtro correspondiente está activado. El texto seleccionado se conserva en cada registro de revisión.';
$string['reviewresult'] = 'Registrar el resultado de la revisión';
$string['reviewresult_help'] = 'Selecciona las opciones que correspondan y, si lo deseas, añade comentarios sobre la revisión.';
$string['reviewsection'] = 'Proceso de revisión de calificaciones';
$string['reviewseen'] = 'He visto mis pruebas y recibido las explicaciones.';
$string['reviewselectionrequired'] = 'Selecciona al menos una opción.';
$string['reviewsettings'] = 'Proceso de revisión';
$string['reviewstatus'] = 'Estado de la revisión';
$string['reviewstudentcomment'] = 'Comentario del estudiante';
$string['reviewsubmitted'] = 'El resultado de la revisión ha quedado registrado.';
$string['reviewteachercomment'] = 'Comentario del profesor';
$string['reviewusechoice'] = 'Gestionar las reservas con una consulta';
$string['reviewusechoice_help'] = 'Los estudiantes solicitan la revisión al responder la consulta seleccionada y la cancelan al eliminar todas sus respuestas. Al vincular la consulta se sincronizan las respuestas existentes utilizando sus fechas de modificación disponibles. Las solicitudes y anulaciones posteriores a la fecha de revisión se marcan como fuera de plazo.';
$string['reviewviewsnapshot'] = 'Calificaciones publicadas al responder el estudiante';
$string['reviewwaiting'] = 'Todavía no ha llegado la fecha de revisión.';
$string['scalegradewithreference'] = '{$a->grade} ({$a->scale})';
$string['search:activity'] = 'listgrades';
$string['selectatleastonegradeitem'] = 'Seleccione al menos una calificación o retroalimentación.';
$string['selectedgradeitems'] = 'Elementos seleccionados';
$string['showboxplot'] = 'Mostrar boxplot';
$string['showboxplot_help'] = 'Muestra un boxplot con el mínimo, los cuartiles, la mediana y el máximo de los ítems de calificación numéricos.';
$string['showglobalpercentage'] = 'Mostrar porcentaje global';
$string['showglobalpercentage_help'] = 'Muestra el número de estudiantes presentados y el número y porcentaje de estudiantes que alcanzan la nota para aprobar.';
$string['showhistogram'] = 'Mostrar histograma numérico';
$string['showhistogram_help'] = 'Muestra u oculta el histograma de las calificaciones numéricas.';
$string['showstatistics'] = 'Mostrar estadísticas de calificaciones';
$string['showstatistics_help'] = 'Muestra gráficos de distribución para cada ítem de calificación tanto en modo Listado como Individual.';
$string['showuserfield'] = 'Mostrar identificadores de usuario';
$string['showuserfield_help'] = 'Seleccione si se mostrará el ID de usuario en la lista de calificaciones.';
$string['showusername'] = 'Mostrar nombres de usuario';
$string['showusername_help'] = 'Seleccione si se mostrará el nombre de usuario en la lista de calificaciones.';
$string['statistics'] = 'Estadísticas de calificaciones';
$string['statisticssettings'] = 'Estadísticas';
$string['statisticssettings_help'] = 'Configura la información estadística que muestran las publicaciones de calificaciones.';
$string['toggleallfeedback'] = 'Seleccionar/deseleccionar toda la retroalimentación';
$string['toggleallgrades'] = 'Seleccionar/deseleccionar todas las calificaciones';


$string['userfield'] = 'Campo de usuario';
$string['userfield_help'] = 'Seleccione el campo de usuario que se utilizará para mostrar la lista de usuarios.';
$string['userfieldmask'] = 'Máscara de campo de usuario';
$string['userfieldmask_help'] = 'Defina la máscara que se utilizará para ocultar el campo de usuario. Una * sustituirá al carácter, un - omitirá el carácter y un + mostrará el carácter.';
$string['useridalways'] = 'Siempre';
$string['useridnever'] = 'Nunca';
$string['useridonlyifnamecollide'] = 'Solo si hay colisión de nombres';
