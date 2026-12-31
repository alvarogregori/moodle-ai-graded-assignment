<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Spanish language strings for the AI Graded Assignment activity.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'AI Graded Assignment';
$string['modulename'] = 'AI Graded Assignment';
$string['modulenameplural'] = 'AI Graded Assignments';
$string['aigradedassignname'] = 'Nombre de la actividad';
$string['aigradedassign:addinstance'] = 'Anadir una actividad AI Graded Assignment';
$string['aigradedassign:view'] = 'Ver AI Graded Assignment';
$string['aigradedassign:submit'] = 'Enviar trabajo';
$string['aigradedassign:viewownfeedback'] = 'Ver la evaluacion IA propia';
$string['aigradedassign:viewallsubmissions'] = 'Ver todas las entregas';
$string['aigradedassign:grade'] = 'Validar y editar evaluaciones IA';
$string['instructions'] = 'Instrucciones del assignment';
$string['aiconfig'] = 'Evaluacion IA';
$string['provider'] = 'Proveedor';
$string['provider:mistral'] = 'Mistral';
$string['provider:openai'] = 'OpenAI';
$string['provider:anthropic'] = 'Anthropic';
$string['provider:mock'] = 'Mock local (sin solicitud externa)';
$string['provider:default'] = 'Proveedor predeterminado del sitio';
$string['provider:compatible'] = 'Otro proveedor compatible con OpenAI';
$string['provider_help'] = 'Selecciona el proveedor usado por esta actividad. Las claves API y los modelos los configura el administrador del sitio. La rubrica privada, el ejemplo evaluado y la entrega se envian al proveedor remoto, salvo que se seleccione el mock local.';
$string['providerconfig'] = 'Proveedores de evaluacion';
$string['providerconfig_desc'] = 'Las credenciales API se guardan en la configuracion del sitio y no se muestran a profesores ni alumnos.';
$string['defaultprovider'] = 'Proveedor de evaluacion predeterminado';
$string['defaultprovider_desc'] = 'Proveedor usado automaticamente por las actividades nuevas y las configuradas con el proveedor predeterminado. Mistral es el valor inicial.';
$string['providersettings_desc'] = 'Deja vacia la clave API para mantener este proveedor desactivado.';
$string['apikey'] = 'Clave API';
$string['apikey_desc'] = 'Se guarda como ajuste de contrasena protegido en la configuracion de Moodle.';
$string['model_desc'] = 'Identificador exacto del modelo aceptado por el proveedor.';
$string['baseurl'] = 'URL base de la API';
$string['baseurl_desc'] = 'URL base sin la ruta final del endpoint. Cambiala solo para un servicio de confianza.';
$string['generationsettings'] = 'Ajustes de generacion';
$string['maxtokens'] = 'Maximo de tokens de salida';
$string['maxtokens_desc'] = 'Maximo de tokens para la respuesta estructurada (1–8000).';
$string['temperature_desc'] = 'Temperatura de muestreo. Para calificaciones consistentes se recomienda un valor bajo como 0.2.';
$string['incompleteproviderconfig'] = 'La configuracion de {$a} esta incompleta.';
$string['model'] = 'Modelo';
$string['temperature'] = 'Temperatura';
$string['maxtokens'] = 'Maximo de tokens de salida';
$string['maxchars'] = 'Maximo de caracteres extraidos';
$string['rubric'] = 'Rubrica';
$string['rubrictext'] = 'Texto de la rubrica';
$string['rubrictextplain'] = 'Rubrica';
$string['rubricfile'] = 'Archivo de rubrica';
$string['examples'] = 'Ejemplos evaluados';
$string['examplesample'] = 'Ejemplo {$a}: trabajo entregado';
$string['examplesampleplain'] = 'Trabajo de ejemplo';
$string['examplesamplefile'] = 'Ejemplo {$a}: archivo del trabajo entregado';
$string['exampleevaluation'] = 'Ejemplo {$a}: evaluacion esperada';
$string['exampleevaluationplain'] = 'Evaluacion esperada';
$string['examplenumber'] = 'Ejemplo evaluado {$a}';
$string['exampletext'] = 'Entrega de ejemplo';
$string['examplefeedback'] = 'Evaluacion del ejemplo';
$string['errorexamplepair'] = 'Completa tanto la entrega de ejemplo como su evaluacion, o deja ambos campos vacios.';
$string['submissionconfig'] = 'Configuracion de entregas';
$string['allowedfiletypes'] = 'Tipos de archivo permitidos';
$string['maxfilesize'] = 'Tamano maximo de subida';
$string['reevaluateallowed'] = 'Permitir reenvio y reevaluacion por el alumno';
$string['errorexamplesminimum'] = 'Anade al menos 3 ejemplos evaluados completos.';
$string['errorrubricrequired'] = 'Anade un archivo de rubrica.';
$string['submitwork'] = 'Enviar trabajo';
$string['submissiontext'] = 'Tu respuesta';
$string['yoursubmission'] = 'Tu entrega';
$string['evaluationcontext'] = 'Contexto de evaluacion';
$string['submissionfile'] = 'Archivo del trabajo';
$string['submissionstatus'] = 'Estado de la entrega';
$string['status:submitted'] = 'Enviado';
$string['status:queued'] = 'En cola';
$string['status:evaluating'] = 'Evaluando';
$string['status:evaluated'] = 'Evaluado';
$string['status:pendingreview'] = 'Pendiente de validacion del tutor';
$string['status:failed'] = 'Error';
$string['evaluation'] = 'Evaluacion IA';
$string['evaluatesubmission'] = 'Evaluar entrega';
$string['nosubmission'] = 'Todavia no hay entrega.';
$string['notyetavailable'] = 'La evaluacion todavia no esta disponible.';
$string['privacywarning'] = 'Tu entrega puede enviarse al proveedor IA configurado para su evaluacion.';
$string['report'] = 'Informe de entregas';
$string['student'] = 'Alumno';
$string['submittedat'] = 'Enviado';
$string['evaluatedat'] = 'Evaluado';
$string['viewreport'] = 'Ver entregas';
$string['setting:enablemistral'] = 'Activar Mistral';
$string['setting:enablemistral_desc'] = 'Permite usar Mistral en las instancias de actividad.';
$string['setting:mistralapikey'] = 'API key de Mistral';
$string['setting:enableopenai'] = 'Activar OpenAI';
$string['setting:enableopenai_desc'] = 'Permite usar OpenAI en las instancias de actividad.';
$string['setting:openaiapikey'] = 'API key de OpenAI';
$string['setting:enableanthropic'] = 'Activar Anthropic';
$string['setting:enableanthropic_desc'] = 'Permite usar Anthropic en las instancias de actividad.';
$string['setting:anthropicapikey'] = 'API key de Anthropic';
$string['setting:apikey_desc'] = 'Se guarda como secreto de configuracion del sitio.';
$string['setting:defaultmaxchars'] = 'Limite de caracteres por defecto';
$string['setting:defaultmaxchars_desc'] = 'Maximo de caracteres extraidos de la entrega que se enviaran al proveedor IA por defecto.';
$string['completionevaluated'] = 'Requerir evaluacion IA para completar esta actividad';
$string['completionevaluated_desc'] = 'El alumno debe enviar el trabajo y recibir una evaluacion IA';
$string['taskevaluatesubmission'] = 'Evaluar entrega de AI Graded Assignment';
$string['unsupportedfiletype'] = 'Este tipo de archivo no esta soportado por el extractor de texto actual.';
$string['ziparchiverequired'] = 'PHP ZipArchive es necesario para extraer archivos DOCX.';
$string['cannotopendocx'] = 'No se pudo abrir el archivo DOCX.';
$string['cannotreaddocx'] = 'No se pudo leer el texto del documento DOCX.';
$string['missingrequiredfile'] = 'Falta un archivo requerido en el area: {$a}';
$string['missingapikey'] = 'Falta la API key del proveedor: {$a}';
$string['unknownprovider'] = 'Proveedor IA desconocido: {$a}';
$string['providerrequestfailed'] = 'La solicitud al proveedor IA ha fallado: {$a}';
$string['invalidairesponse'] = 'El proveedor IA devolvio una respuesta no valida.';
$string['emptyairesponse'] = 'El proveedor IA devolvio una evaluacion vacia.';
$string['evaluationfailed'] = 'Tu trabajo se ha guardado, pero no se pudo evaluar: {$a}';
$string['tutorvalidation'] = 'Requerir validacion del tutor';
$string['tutorvalidation_desc'] = 'Mantiene la nota y evaluacion de la IA como propuesta privada hasta que un tutor las valide o edite.';
$string['submissionpendingreview'] = 'Tu trabajo ha sido evaluado por IA y esta pendiente de validacion del tutor.';
$string['awaitingtutorvalidation'] = 'La evaluacion IA esta pendiente de validacion. La nota y el comentario apareceran tras su aprobacion.';
$string['tutorreview'] = 'Validacion del tutor';
$string['reviewandvalidate'] = 'Revisar y validar';
$string['editvalidation'] = 'Editar resultado validado';
$string['reviewevaluation'] = 'Revisar evaluacion IA';
$string['reviewevaluationfor'] = 'Revisar evaluacion de {$a}';
$string['approveevaluation'] = 'Validar nota y comentario';
$string['evaluationapproved'] = 'La nota y el comentario se han validado y publicado.';
$string['errorscorerange'] = 'La nota debe ser un numero entre 0 y {$a}.';
$string['cannotreviewoldattempt'] = 'Solo se puede revisar el intento actual del alumno.';
$string['cannotreaddoc'] = 'No se pudo leer el texto del archivo DOC.';
$string['totalgrade'] = 'Calificación total';
$string['totalgrade_help'] = 'Los puntos que vale esta actividad en el libro de calificaciones. La IA siempre puntúa sobre 10 y el resultado se convierte a este total. Por ejemplo, 7,25 sobre 10 equivale a 18,13 sobre 25. La rúbrica y los ejemplos deben seguir siendo sobre 10.';
$string['maxattempts'] = 'Intentos permitidos';
$string['maxattempts_help'] = 'Cuántas veces puede cada alumno enviar su trabajo para ser evaluado. Un intento solo cuenta cuando el trabajo se ha evaluado, por lo que un fallo de la IA no lo consume. El último intento sustituye la nota anterior.';
$string['errortotalgrade'] = 'La calificación total debe ser un número mayor que 0 y no superior a {$a}.';
$string['attemptsused'] = 'Intentos usados: {$a->used} de {$a->allowed}';
$string['submissioninprogress'] = 'Tu envío anterior todavía se está evaluando. Espera un momento e inténtalo de nuevo.';
$string['gradeoutof'] = 'Nota (sobre {$a})';
$string['submission'] = 'Entrega';
$string['submissionnumber'] = 'Entrega {$a}';
$string['evaluationnumber'] = 'Evaluación {$a}';
$string['submissiontextmissing'] = 'No se guardó el texto de esta entrega.';
$string['notevaluated'] = 'Esta entrega no se ha evaluado.';
$string['evaluationsuperseded'] = 'Esta evaluación no se publicó porque una entrega más reciente la sustituyó.';
$string['privacy:metadata:evaluations:submissiontext'] = 'El texto entregado que se evaluó en este intento.';
