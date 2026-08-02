## SECURITY\_POLICY.md \- POLÍTICA DE SEGURIDAD \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento establece la política de seguridad integral para el Sistema Integral de Gestión Catequística SIGC. Define los controles de seguridad, estándares de protección de datos, gestión de accesos, respuesta a incidentes, y cumplimiento de regulaciones mexicanas e internacionales. Sirve como referencia para desarrolladores, administradores de sistema, auditores, y stakeholders para asegurar que el sistema protege adecuadamente los datos sensibles especialmente de menores de edad.

## ALCANCE DE LA POLÍTICA

Esta política aplica a todos los componentes del sistema SIGC incluyendo aplicación web, API REST, base de datos MySQL, servidores de almacenamiento, servicios de comunicación (WhatsApp, email), y todos los usuarios del sistema (super\_admin, diocesan\_admin, parish\_admin, catechist, treasurer, parent). Aplica a todos los ambientes (desarrollo, staging, producción) y cubre todos los datos procesados por el sistema especialmente datos personales de menores de 18 años.

## PRINCIPIOS DE SEGURIDAD

### Principio de Mínimo Privilegio

Todos los usuarios y componentes del sistema tienen solo los permisos mínimos necesarios para realizar sus funciones específicas. Los permisos se otorgan por rol predefinido no individualmente. Los privilegios elevados (super\_admin) requieren aprobación escrita y justificación documentada. Los permisos se revisan trimestralmente para remover accesos innecesarios.

### Principio de Defensa en Profundidad

El sistema implementa múltiples capas de seguridad de modo que si una capa falla otras continúan protegiendo. Las capas incluyen firewall perimetral, autenticación de usuarios, autorización por rol, encriptación de datos en tránsito y reposo, registro de auditoría, y monitoreo continuo. Ninguna capa única es considerada suficiente para protección completa.

### Principio de Seguridad por Defecto

Todas las configuraciones del sistema usan los valores más restrictivos por defecto. Los usuarios deben tomar acción explícita para habilitar funcionalidades menos seguras. Las contraseñas requieren complejidad mínima por defecto. Las sesiones expiran automáticamente después de 24 horas de inactividad por defecto. HTTPS es obligatorio por defecto en producción.

### Principio de Registro y Auditoría

Todas las acciones significativas en el sistema se registran para trazabilidad y detección de incidentes. Los logs incluyen quién, qué, cuándo, dónde, y cómo de cada acción. Los logs de acceso a datos de menores son obligatorios. Los logs se retienen por mínimo 12 meses (5 años para datos de menores). Los logs son inmutables no pueden modificarse o eliminarse excepto por política de retención ejecutada por job programado.

### Principio de Protección de Datos de Menores

Los datos de menores de 18 años tienen protección reforzada conforme a Ley Federal de Protección de Datos Personales en Posesión de Particulares de México. El consentimiento parental es obligatorio antes de registrar cualquier dato de menor. Los datos de menores se encriptan en reposo. Los accesos a datos de menores se registran y monitorean. Los datos de menores no se comparten con terceros sin consentimiento explícito.

## CONTROLES DE AUTENTICACIÓN

### Requisitos de Contraseña

Las contraseñas deben tener mínimo 8 caracteres. Las contraseñas deben incluir al menos una letra mayúscula, una letra minúscula, un número, y un carácter especial. Las contraseñas no pueden contener el nombre de usuario o email. Las contraseñas se hashean con bcrypt con costo mínimo de 12\. Las contraseñas nunca se almacenan en texto plano. Las contraseñas nunca se envían por email o se muestran en interfaz.

### Bloqueo de Cuenta

Las cuentas se bloquean temporalmente después de 5 intentos fallidos consecutivos de login. El bloqueo dura 30 minutos por defecto configurable. Durante el bloqueo todos los intentos de login se rechazan incluso con credenciales correctas. El desbloqueo es automático después del periodo de bloqueo o manual por parish\_admin con registro de auditoría. Los usuarios reciben notificación de bloqueo por email.

### Gestión de Sesiones

Las sesiones expiran automáticamente después de 24 horas de inactividad. Las sesiones se invalidan al logout eliminando token de la base de datos. Las sesiones concurrentes están limitadas a 3 dispositivos por usuario. Los dispositivos no reconocidos requieren verificación adicional. Las sesiones se invalidan en todos los dispositivos al cambiar contraseña.

### Autenticación Multifactor (Opcional para Futuro)

La autenticación multifactor está disponible para roles con privilegios elevados (super\_admin, parish\_admin). Los métodos soportados incluyen TOTP (Google Authenticator), SMS, y email. MFA es obligatorio para acceso desde dispositivos no reconocidos. MFA es obligatorio para operaciones críticas (exportación masiva, cambios de configuración, eliminación de datos).

## CONTROLES DE AUTORIZACIÓN

### Matriz de Roles y Permisos

| Rol | Acceso a Datos de Menores | Acceso Financiero | Acceso a Sacramentos | Exportación de Datos |
| :---- | :---: | :---: | :---: | :---: |
| super\_admin | Completo | Completo | Completo | Completo |
| diocesan\_admin | Solo lectura | Solo lectura | Solo lectura | Solo reportes |
| parish\_admin | Completo su parroquia | Completo su parroquia | Completo su parroquia | Con aprobación |
| catechist | Solo sus grupos | Sin acceso | Solo registro | Sin acceso |
| treasurer | Solo datos necesarios | Completo su parroquia | Sin acceso | Solo finanzas |
| parent | Solo sus hijos | Solo sus pagos | Solo sus hijos | Sin acceso |

### Row Level Security

Todos los datos están aislados por parish\_id mediante Laravel Global Scope. Los usuarios de parroquia A no pueden acceder a datos de parroquia B bajo ninguna circunstancia. Los super\_admin pueden omitir el scope mediante withoutGlobalScope() explícito solo para funciones administrativas. Los intentos de acceso cruzado se registran en audit\_logs como alertas de seguridad.

### Control de Acceso a Funciones Críticas

Las siguientes funciones requieren aprobación de parish\_admin o super\_admin: exportación de más de 100 registros, eliminación de registros con datos históricos, cambios de configuración de seguridad, acceso a logs de auditoría completos, generación de certificados sacramentales, modificaciones de calificaciones de niveles sacramentales (5, 6, 8, 9).

## PROTECCIÓN DE DATOS

### Datos en Tránsito

Todas las comunicaciones entre cliente y servidor usan HTTPS con TLS 1.3 obligatorio. Los certificados SSL se renuevan automáticamente antes de expiración (mínimo 30 días de anticipación). Las APIs internas entre servicios usan autenticación mutua mediante tokens de servicio. Los webhooks de proveedores externos (WhatsApp, email) se validan mediante firma criptográfica.

### Datos en Reposo

Los datos sensibles en base de datos se encriptan usando AES-256 mediante cast encrypt de Laravel. Las columnas encriptadas incluyen teléfonos de contactos, direcciones de domicilio, documentos de identificación escaneados. Las claves de encriptación se almacenan en gestor de secrets separado de la base de datos. Los backups de base de datos se encriptan antes de transferir a storage externo.

### Datos de Menores

Los datos de menores de 18 años se clasifican como datos sensibles requiriendo protección reforzada. Los campos encriptados para menores incluyen nombre completo, fecha de nacimiento, dirección, teléfonos de contactos, documentos escaneados, actas de bautismo y nacimiento. Los accesos a expedientes completos de menores se registran en audit\_access\_logs obligatoriamente. Las exportaciones de datos de menores requieren aprobación de parish\_admin con justificación documentada.

### Retención y Eliminación de Datos

Los datos de estudiantes se retienen por 5 años después de graduación o último contacto. Los datos sacramentales (bautismo, comunión, confirmación) se retienen permanentemente por requerimiento de Derecho Canónico sin posibilidad de eliminación completa. Los logs de auditoría se retienen por mínimo 12 meses. Los datos personales pueden eliminarse mediante solicitud de derecho al olvido de padres o tutores excepto datos sacramentales. La eliminación de datos se registra en audit\_logs con justificación.

## GESTIÓN DE INCIDENTES DE SEGURIDAD

### Clasificación de Incidentes

| Nivel | Descripción | Tiempo de Respuesta | Notificación |
| :---: | :---- | :---- | :---- |
| Crítico | Pérdida o fuga de datos de menores, compromiso de credenciales de super\_admin | Inmediato (15 minutos) | Párroco, Diócesis, INAI, Padres afectados |
| Alto | Acceso no autorizado a datos sensibles, múltiples intentos de intrusión | 1 hora | Párroco, Diócesis |
| Medio | Intentos de acceso fallidos, configuraciones inseguras detectadas | 4 horas | Párroco |
| Bajo | Alertas de monitoreo rutinarias, intentos de fuerza bruta bloqueados | 24 horas | Registro en audit\_logs |

### Procedimiento de Respuesta a Incidentes

Paso 1 Detección mediante alertas automáticas, reporte de usuarios, o monitoreo de logs. Paso 2 Contención inmediata aislando sistemas afectados, revocando accesos comprometidos, cambiando credenciales. Paso 3 Investigación documentando cronología, identificando causa raíz, determinando alcance de compromiso. Paso 4 Erradicación eliminando causa raíz, parcheando vulnerabilidades, restaurando sistemas limpios. Paso 5 Recuperación restaurando servicios desde backups limpios, verificando integridad de datos. Paso 6 Notificación a stakeholders afectados conforme a clasificación de incidente. Paso 7 Documentación post-incidente con lecciones aprendidas y mejoras implementadas.

### Notificación de Brechas de Datos

En caso de brecha que comprometa datos personales de menores se notifica a: Autoridad de protección de datos (INAI en México) dentro de 72 horas conforme a LFPDPPP. Padres o tutores legales de menores afectados inmediatamente después de confirmar brecha. Diócesis para coordinación de comunicación y soporte pastoral. La notificación incluye naturaleza de la brecha, datos comprometidos, medidas tomadas, y recomendaciones para afectados.

## CUMPLIMIENTO LEGAL Y NORMATIVO

### Ley Federal de Protección de Datos Personales en Posesión de Particulares (México)

El sistema cumple con todos los requisitos de LFPDPPP incluyendo aviso de privacidad visible durante registro, consentimiento parental obligatorio para menores, ejercicio de derechos ARCO (Acceso, Rectificación, Cancelación, Oposición) mediante formulario, medidas de seguridad técnicas y organizativas, y notificación de brechas dentro de 72 horas.

### Normas de Protección de Menores de la Iglesia Católica

El sistema cumple con normas de protección de menores de la Conferencia del Episcopado Mexicano incluyendo verificación de antecedentes de catequistas (mediante registro externo parroquial), consentimiento parental para todas las actividades, registro de accesos a datos de menores, y retención permanente de registros sacramentales conforme a Derecho Canónico.

### Estándares de Seguridad de la Industria

El sistema sigue recomendaciones de OWASP Top 10 para aplicaciones web. El sistema pasa escaneo de vulnerabilidades sin hallazgos críticos o altos antes de cada despliegue a producción. El sistema implementa headers de seguridad HTTP (HSTS, CSP, X-Frame-Options, X-Content-Type-Options). El sistema usa dependencias sin vulnerabilidades conocidas verificadas mediante composer audit y npm audit.

## AUDITORÍA Y MONITOREO

### Registro de Auditoría

Todos los eventos de autenticación (logins exitosos, fallidos, bloqueos) se registran. Todos los accesos a datos sensibles se registran con fields\_accessed. Todas las modificaciones de datos críticos se registran con old\_values y new\_values. Todas las exportaciones de datos se registran con record\_count y file\_hash. Todos los cambios de configuración de seguridad se registran. Todos los intentos de acceso no autorizado se registran como alertas.

### Monitoreo Continuo

El sistema monitorea en tiempo real intentos de login fallidos por IP y usuario. El sistema monitorea accesos masivos a datos (más de 50 registros en 1 hora). El sistema monitorea exportaciones de datos (más de 100 registros). El sistema monitorea cambios de permisos y roles. El sistema monitorea configuraciones de seguridad modificadas. El sistema monitorea disponibilidad de servicios (uptime 99.5% mínimo).

### Alertas de Seguridad

Las alertas se generan automáticamente para: 5 o más intentos fallidos de login desde misma IP, acceso a más de 50 expedientes de menores en 1 día, exportación de más de 100 registros, cambios de roles o permisos de usuarios, modificaciones de configuración de seguridad, acceso desde IPs o ubicaciones geográficas sospechosas, acceso fuera de horario laboral (9 PM a 6 AM). Las alertas críticas se notifican inmediatamente a parish\_admin mediante email y WhatsApp.

## CAPACITACIÓN EN SEGURIDAD

### Usuarios Administrativos

Párrocos, tesoreras, y administradores parroquiales reciben capacitación inicial de 2 horas sobre: protección de contraseñas, reconocimiento de phishing, manejo seguro de datos de menores, procedimiento de reporte de incidentes, y uso adecuado de permisos de acceso. La capacitación se actualiza anualmente con nuevas amenazas y mejores prácticas.

### Desarrolladores

Los desarrolladores reciben capacitación en: codificación segura para PHP y Laravel, prevención de vulnerabilidades OWASP Top 10, manejo seguro de secrets y credenciales, y procedimiento de revisión de código con enfoque de seguridad. La capacitación se actualiza con cada nueva versión del framework o librerías críticas.

### Catequistas

Las catequistas reciben capacitación básica de 1 hora sobre: protección de contraseñas, no compartir credenciales, reconocimiento de intentos de phishing, y reporte de actividades sospechosas. La capacitación se incluye en formación inicial de catequistas y se actualiza anualmente.

## REVISIÓN Y ACTUALIZACIÓN DE POLÍTICA

Esta política de seguridad se revisa anualmente como mínimo. Las revisiones incluyen: evaluación de nuevas amenazas de seguridad, cambios en regulaciones legales, lecciones aprendidas de incidentes, actualización de mejores prácticas de la industria, y feedback de usuarios y auditores. Las actualizaciones se documentan en historial de cambios con fecha, autor, y descripción de cambios. Las actualizaciones críticas se implementan inmediatamente sin esperar revisión anual.

## RESPONSABILIDADES

### Super Admin

Responsable de implementar controles de seguridad técnicos, revisar alertas de seguridad críticas, investigar incidentes de seguridad, actualizar política de seguridad anualmente, y reportar estado de seguridad a Diócesis trimestralmente.

### Parish Admin (Párroco)

Responsable de aprobar accesos de usuarios a su parroquia, revisar alertas de seguridad de su parroquia, aprobar exportaciones de datos sensibles, notificar a padres de incidentes que afecten a sus hijos, y asegurar capacitación de usuarios de su parroquia.

### Usuarios

Responsables de proteger sus credenciales, no compartir contraseñas, reportar actividades sospechosas inmediatamente, completar capacitación de seguridad requerida, y seguir procedimientos de seguridad establecidos.

## SANCIONES POR INCUMPLIMIENTO

El incumplimiento de esta política de seguridad puede resultar en: revocación de accesos al sistema, acción disciplinaria conforme a políticas parroquiales, reporte a autoridades si hay violación legal, y terminación de relación contractual si aplica. Las sanciones se determinan caso por caso considerando severidad del incumplimiento, intencionalidad, y daño causado.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de política de seguridad para proyecto SIGC estableciendo controles de autenticación, autorización, protección de datos, gestión de incidentes, cumplimiento legal (LFPDPPP México y normas de Iglesia Católica), auditoría, monitoreo, capacitación, y responsabilidades para protección de datos sensibles especialmente de menores de edad.  
