## DATA\_PROTECTION.md \- PROTECCIÓN DE DATOS PERSONALES \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento establece los procedimientos y controles específicos para la protección de datos personales en el Sistema Integral de Gestión Catequística SIGC conforme a la Ley Federal de Protección de Datos Personales en Posesión de Particulares (LFPDPPP) de México. Define las medidas técnicas y organizativas para proteger datos de menores de edad, los derechos ARCO (Acceso, Rectificación, Cancelación, Oposición), y los procedimientos para consentimiento parental. Sirve como referencia para desarrolladores, administradores de sistema, y equipos legales para asegurar cumplimiento normativo.

## MARCO LEGAL APLICABLE

### Ley Federal de Protección de Datos Personales en Posesión de Particulares (LFPDPPP)

El sistema SIGC cumple con todos los requisitos de LFPDPPP publicada en Diario Oficial de la Federación el 5 de julio de 2010\. Esta ley regula el tratamiento legítimo controlado e informado de datos personales para garantizar la privacidad y el derecho a la autodeterminación informativa de las personas.

### Reglamento de la LFPDPPP

El reglamento publicado el 21 de diciembre de 2011 establece disposiciones específicas para implementación de medidas de seguridad, notificación de brechas, y procedimientos para ejercicio de derechos ARCO.

### Lineamientos del Aviso de Privacidad

Los lineamientos emitidos por el INAI (Instituto Nacional de Transparencia Acceso a la Información y Protección de Datos Personales) establecen requisitos mínimos para avisos de privacidad que el sistema SIGC implementa.

### Normas de la Iglesia Católica sobre Protección de Menores

Las normas de la Conferencia del Episcopado Mexicano establecen requisitos adicionales para protección de menores en actividades pastorales incluyendo catequesis. El sistema SIGC cumple con estas normas mediante controles de acceso reforzados y registro de auditoría de accesos a datos de menores.

## CLASIFICACIÓN DE DATOS

### Datos Personales Generales

Los datos personales generales incluyen nombre completo del estudiante, fecha de nacimiento, género, dirección, teléfono de contacto, email de contacto, nombre de padres o tutores, y parroquia de registro. Estos datos requieren protección estándar mediante acceso restringido por rol, registro de auditoría de accesos, y encriptación en tránsito mediante HTTPS.

### Datos Personales Sensibles

Los datos personales sensibles incluyen tipo de sangre, alergias conocidas, condiciones médicas, acta de bautismo escaneada, acta de nacimiento escaneada, INE de padres o padrinos escaneada, y fotografías de estudiantes. Estos datos requieren protección reforzada mediante encriptación AES-256 en reposo, acceso solo para roles autorizados (parish\_admin, catechist asignado, parent del estudiante), registro obligatorio en audit\_access\_logs, y no se comparten con terceros sin consentimiento explícito.

### Datos de Menores de Edad

Todos los datos de estudiantes menores de 18 años se clasifican como datos de menores requiriendo protección máxima. Estos datos requieren consentimiento parental obligatorio antes de registro, acceso restringido mediante verificación de relación familiar, retención limitada (5 años después de mayoría de edad o graduación), y eliminación segura mediante solicitud de derecho al olvido excepto datos sacramentales.

### Datos Sacramentales

Los datos sacramentales incluyen registros de bautismo, primera comunión, y confirmación con fechas, lugares, ministros, padrinos, y números de certificado. Por requerimiento de Derecho Canónico estos datos se retienen permanentemente sin posibilidad de eliminación completa. Estos datos tienen acceso restringido a parish\_admin y super\_admin, se registran en audit\_logs todos los accesos, y se protegen contra modificaciones no autorizadas.

## CONSENTIMIENTO PARENTAL

### Requisitos de Consentimiento

Antes de registrar cualquier dato de menor de 18 años el sistema requiere consentimiento parental válido. El consentimiento debe ser informado (padres conocen qué datos se recopilan y por qué), libre (sin coerción), específico (para fines determinados de catequesis), y verificable (mediante firma digital o documento escaneado).

### Proceso de Obtención de Consentimiento

Paso 1 El sistema muestra aviso de privacidad completo durante registro de estudiante. Paso 2 El padre o tutor legal lee aviso de privacidad completo. Paso 3 El padre o tutor marca checkbox de aceptación de términos. Paso 4 El padre o tutor firma digitalmente mediante click con registro de IP y timestamp. Paso 5 El sistema genera documento de consentimiento en PDF con datos del padre, datos del menor, fecha, y firma. Paso 6 El sistema almacena consentimiento en tabla documents con enlace al estudiante. Paso 7 El sistema registra consentimiento\_granted en audit\_logs con user\_id y timestamp.

### Revocación de Consentimiento

Los padres pueden revocar consentimiento en cualquier momento mediante solicitud escrita a la parroquia. El sistema procesa revocación en máximo 5 días hábiles. La revocación elimina todos los datos personales del menor excepto datos sacramentales por requerimiento canónico. La revocación se registra en audit\_logs con user\_id, timestamp, y reason. El padre recibe confirmación de revocación procesada por email.

## DERECHOS ARCO

### Derecho de Acceso

Los padres o tutores tienen derecho a acceder a todos los datos personales de sus hijos registrados en el sistema. El acceso se solicita mediante formulario en portal de padres o solicitud escrita a parroquia. El sistema proporciona copia completa de datos en formato legible (PDF o Excel) dentro de 15 días hábiles. El acceso se registra en audit\_logs con user\_id, timestamp, y data\_accessed. No hay costo por ejercicio de derecho de acceso.

### Derecho de Rectificación

Los padres o tutores tienen derecho a rectificar datos inexactos o incompletos de sus hijos. La rectificación se solicita mediante formulario en portal de padres o solicitud escrita a parroquia con documentación comprobatoria. El sistema procesa rectificación en máximo 15 días hábiles. Las rectificaciones de datos críticos (nombre, fecha de nacimiento) requieren aprobación de parish\_admin. Las rectificaciones se registran en audit\_logs con old\_values, new\_values, user\_id, y timestamp.

### Derecho de Cancelación

Los padres o tutores tienen derecho a cancelar datos personales de sus hijos cuando consideren que ya no son necesarios para fines de catequesis. La cancelación se solicita mediante formulario escrito a parroquia con identificación oficial. El sistema procesa cancelación en máximo 15 días hábiles. Los datos sacramentales no pueden cancelarse por requerimiento de Derecho Canónico. Las cancelaciones se registran en audit\_logs con user\_id, timestamp, y data\_cancelled.

### Derecho de Oposición

Los padres o tutores tienen derecho a oponerse al tratamiento de datos personales de sus hijos para fines específicos. La oposición se solicita mediante formulario escrito a parroquia con justificación. El sistema procesa oposición en máximo 15 días hábiles. La oposición puede limitar funcionalidades del sistema (ej. no recibir notificaciones WhatsApp). Las oposiciones se registran en audit\_logs con user\_id, timestamp, y scope de oposición.

## MEDIDAS DE SEGURIDAD TÉCNICAS

### Encriptación de Datos

Los datos sensibles se encriptan en reposo usando AES-256 mediante cast encrypt de Laravel. Las columnas encriptadas incluyen phone, address, ine\_path, y document\_path en tablas de contactos y documentos. Las claves de encriptación se almacenan en gestor de secrets separado (AWS Secrets Manager o HashiCorp Vault). Las claves se rotan trimestralmente con procedimiento de re-encriptación de datos existentes.

### Control de Accesos

El acceso a datos personales requiere autenticación válida con usuario y contraseña. Los accesos se autorizan mediante roles y permisos configurados en config/permissions.php. Los accesos a datos de menores se registran obligatoriamente en audit\_access\_logs. Los intentos de acceso no autorizado se bloquean y registran como alertas de seguridad.

### Seguridad de Red

Todas las comunicaciones usan HTTPS con TLS 1.3 obligatorio. Los certificados SSL se renuevan automáticamente antes de expiración. El firewall perimetral bloquea todos los puertos excepto 80, 443, y 22 (SSH restringido por IP). Las bases de datos no son accesibles desde internet solo desde aplicación.

### Seguridad de Aplicación

La aplicación implementa protección contra OWASP Top 10 incluyendo inyección SQL, XSS, CSRF, y autenticación rota. Las dependencias se verifican mediante composer audit y npm audit antes de cada deploy. El código se revisa con enfoque de seguridad antes de merge a producción.

## MEDIDAS DE SEGURIDAD ORGANIZATIVAS

### Capacitación de Personal

Todos los usuarios con acceso a datos de menores reciben capacitación inicial de 2 horas sobre protección de datos. La capacitación incluye LFPDPPP, normas de Iglesia Católica sobre menores, procedimientos de reporte de incidentes, y manejo seguro de contraseñas. La capacitación se actualiza anualmente y se registra en expediente de usuario.

### Políticas Internas

La parroquia implementa política interna de protección de datos conforme a este documento. La política se comunica a todos los usuarios del sistema. El incumplimiento de política puede resultar en revocación de accesos y acción disciplinaria.

### Acuerdos de Confidencialidad

Todos los usuarios con acceso a datos sensibles firman acuerdo de confidencialidad. Los acuerdos se renuevan anualmente. Los acuerdos se archivan en expediente de usuario para auditoría.

## NOTIFICACIÓN DE BRECHAS DE DATOS

### Detección de Brechas

El sistema detecta brechas mediante alertas automáticas de seguridad, reporte de usuarios, monitoreo de logs de auditoría, y escaneos periódicos de vulnerabilidades. Las brechas se clasifican por nivel (crítico, alto, medio, bajo) conforme a SECURITY\_POLICY.md.

### Procedimiento de Notificación

Para brechas críticas o altas que comprometan datos de menores se notifica dentro de 72 horas a INAI conforme a LFPDPPP. Se notifica a padres o tutores de menores afectados inmediatamente después de confirmar brecha. Se notifica a Diócesis para coordinación de comunicación y soporte. La notificación incluye naturaleza de brecha, datos comprometidos, medidas tomadas, y recomendaciones para afectados.

### Documentación de Brechas

Todas las brechas se documentan en registro de incidentes con fecha, hora, descripción, datos afectados, número de personas afectadas, medidas tomadas, y notificaciones realizadas. La documentación se retiene por mínimo 5 años para auditoría.

## RETENCIÓN Y ELIMINACIÓN DE DATOS

### Periodos de Retención

| Tipo de Dato | Periodo de Retención | Base Legal |
| :---- | :---: | :---- |
| Datos de estudiantes activos | Mientras esté inscrito \+ 5 años | LFPDPPP |
| Datos de estudiantes graduados | 5 años después de graduación | LFPDPPP |
| Datos sacramentales | Permanente | Derecho Canónico |
| Logs de auditoría | 12 meses mínimo | LFPDPPP |
| Logs de acceso a menores | 5 años mínimo | LFPDPPP |
| Consentimientos parentales | 5 años después de mayoría de edad | LFPDPPP |
| Brechas de seguridad | 5 años | LFPDPPP |

### Procedimiento de Eliminación

La eliminación de datos se solicita mediante derecho de cancelación ARCO. El sistema verifica que no hay obligación legal de retener datos (ej. sacramentales). El sistema elimina datos de todas las tablas y backups. El sistema genera certificado de eliminación para padre o tutor. La eliminación se registra en audit\_logs con user\_id, timestamp, y data\_deleted.

### Eliminación Segura

Los datos se eliminan mediante soft delete (is\_active \= false) para preservación de historial de auditoría. Después de periodo de gracia (30 días) los datos se eliminan físicamente de base de datos. Los backups que contienen datos eliminados se marcan para purga en siguiente ciclo de retención. Los archivos de storage se eliminan mediante unlink() con verificación de eliminación.

## TRANSFERENCIA DE DATOS

### Transferencia Nacional

Los datos pueden transferirse entre parroquias de la misma Diócesis mediante procedimiento de transferencia de estudiante. La transferencia requiere consentimiento parental. La transferencia se registra en audit\_logs con source\_parish\_id, target\_parish\_id, y timestamp. Los datos se transfieren mediante canal encriptado.

### Transferencia Internacional

El sistema no transfiere datos personales fuera de México excepto servicios de nube (AWS, Meta WhatsApp) con servidores en Estados Unidos. Estos servicios tienen cláusulas contractuales de protección de datos. Los padres son informados de transferencias internacionales en aviso de privacidad.

### Transferencia a Terceros

Los datos no se comparten con terceros excepto autoridades competentes con orden legal o Diócesis para reportes consolidados. Las transferencias a terceros requieren consentimiento parental explícito. Las transferencias se registran en audit\_logs con third\_party\_name, purpose, y timestamp.

## AVISO DE PRIVACIDAD

### Contenido Mínimo

El aviso de privacidad incluye identidad y domicilio del responsable (parroquia), fines del tratamiento de datos, datos personales que se recopilan, medios de recopilación de datos, transferencia de datos a terceros, mecanismos para ejercicio de derechos ARCO, y cambios al aviso de privacidad.

### Publicación del Aviso

El aviso de privacidad está disponible en portal web de SIGC, se muestra durante registro de estudiantes, se envía por email a padres al registrar, y está disponible en formato impreso en secretaría parroquial.

### Actualización del Aviso

El aviso se actualiza cuando hay cambios en fines de tratamiento, cambios en datos recopilados, o cambios en legislación aplicable. Los padres son notificados de cambios al aviso por email. Las actualizaciones se registran en audit\_logs con version, date, y changes.

## AUDITORÍA DE CUMPLIMIENTO

### Auditoría Interna

La parroquia realiza auditoría interna de cumplimiento de protección de datos anualmente. La auditoría verifica controles de acceso, registros de consentimiento, ejercicio de derechos ARCO, notificaciones de brechas, y retención de datos. Los hallazgos se documentan con plan de acción y fechas de resolución.

### Auditoría Externa

La Diócesis puede realizar auditoría externa de cumplimiento cada 2 años. La auditoría externa verifica cumplimiento de LFPDPPP y normas de Iglesia Católica. Los hallazgos se reportan a liderazgo de parroquia y Diócesis.

### Registro de Cumplimiento

El sistema mantiene registro de cumplimiento incluyendo consentimientos parentales, ejercicios de derechos ARCO, notificaciones de brechas, auditorías realizadas, y capacitaciones de personal. Los registros se retienen por mínimo 5 años para auditoría.

## RESPONSABILIDADES

### Responsable de Datos (Parroquia)

Cada parroquia es responsable de datos de menores registrados en su parish\_id. El Párroco es responsable final de cumplimiento de LFPDPPP en su parroquia. El Párroco designa encargado de protección de datos para operaciones diarias.

### Encargado de Protección de Datos

El encargado recibe solicitudes ARCO, procesa consentimientos parentales, investiga brechas de datos, coordina auditorías de cumplimiento, y capacita a usuarios en protección de datos.

### Usuarios del Sistema

Los usuarios son responsables de proteger credenciales de acceso, no compartir datos de menores con no autorizados, reportar actividades sospechosas inmediatamente, y completar capacitación de protección de datos requerida.

## SANCIONES POR INCUMPLIMIENTO

El incumplimiento de esta política de protección de datos puede resultar en multas del INAI hasta 16 millones de pesos conforme a LFPDPPP, acción disciplinaria de la Diócesis, revocación de accesos al sistema, terminación de relación contractual si aplica, y responsabilidad penal si hay dolo o negligencia grave.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de política de protección de datos para proyecto SIGC estableciendo procedimientos para consentimiento parental, derechos ARCO, medidas de seguridad técnicas y organizativas, notificación de brechas, retención y eliminación de datos, transferencia de datos, aviso de privacidad, y auditoría de cumplimiento conforme a LFPDPPP de México y normas de Iglesia Católica para protección de datos de menores de edad.  
