## USER\_STORIES.md \- HISTORIAS DE USUARIO \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento detalla las historias de usuario para el desarrollo del sistema SIGC. Cada historia describe una funcionalidad desde la perspectiva del usuario final, definiendo claramente quién la necesita, qué necesita y por qué la necesita. Las historias sirven como base para la planificación de sprints, estimación de esfuerzo y definición de criterios de aceptación para el equipo de desarrollo Laravel.

## FORMATO DE HISTORIAS DE USUARIO

Todas las historias siguen el formato estándar como usuario rol quiero acción para beneficio. Cada historia incluye criterios de aceptación específicos que deben cumplirse para considerar la historia como terminada. Las historias están priorizadas usando el método MoSCoW (Must have, Should have, Could have, Won't have).

## HISTORIAS DE USUARIO MODULO DE AUTENTICACIÓN

Como Super Administrador quiero crear cuentas de Administradores Diocesanos para que puedan supervisar múltiples parroquias sin acceso de edición. Criterios de aceptación: El Super Admin puede asignar rol diocesan\_auth desde el panel de usuarios. El nuevo usuario recibe email de activación. El usuario diocesano puede ver todas las parroquias pero no editar datos sensibles.

Como Administrador Parroquial quiero registrar nuevos usuarios catequistas y tesoreras para que puedan acceder al sistema con permisos limitados. Criterios de aceptación: El Parish Admin puede crear usuarios solo con parish\_id de su parroquia. Puede asignar roles catechist o treasurer. Los usuarios creados deben cambiar contraseña en primer login.

Como Catequista quiero iniciar sesión con mi email y contraseña para acceder a mis grupos de catequesis. Criterios de aceptación: Login válido redirige a dashboard de catequista. Login inválido muestra error genérico por seguridad. Sesión expira después de 24 horas de inactividad.

Como Padre de Familia quiero recuperar mi contraseña olvidada mediante email para recuperar acceso a la información de mis hijos. Criterios de aceptación: Solicito recuperación desde login. Recibo email con token seguro. Token expira en 1 hora. Puedo establecer nueva contraseña válida.

Como Super Administrador quiero ver logs de todos los logins para auditar accesos sospechosos al sistema. Criterios de aceptación: Tabla de auditoría registra IP, user agent, timestamp y resultado (éxito/fallo). Super Admin puede filtrar logs por fecha y usuario. Alertas se generan por múltiples intentos fallidos.

## HISTORIAS DE USUARIO MODULO DE PARROQUIAS

Como Super Administrador quiero crear nuevas parroquias en el sistema para expandir la cobertura del SIGC a más comunidades. Criterios de aceptación: Formulario de creación con nombre, dirección, código único. Código único se genera automáticamente (ejemplo PAR001). Parroquia creada aparece en listado global.

Como Administrador Diocesano quiero ver estadísticas consolidadas de todas las parroquias para reportar al Obispado. Criterios de aceptación: Dashboard muestra total de catequizandos, sacramentos y ingresos por parroquia. Gráficos comparativos entre parroquias. Exporte a PDF disponible.

Como Administrador Parroquial quiero configurar los datos de mi parroquia para que aparezcan correctamente en los documentos generados. Criterios de aceptación: Puedo subir logo parroquial. Puedo editar dirección, teléfono y email. Cambios se reflejan en PDFs inmediatamente.

Como Super Administrador quiero desactivar una parroquia que ya no usa el sistema para mantener la base de datos limpia. Criterios de aceptación: Parroquia desactivada no permite nuevos logins de usuarios asociados. Datos históricos permanecen accesibles solo para Super Admin. Estado cambia a inactivo en base de datos.

## HISTORIAS DE USUARIO MODULO DE ESTUDIANTES

Como Secretaría Parroquial quiero registrar un nuevo catequizando con todos sus datos personales para crear su expediente digital. Criterios de aceptación: Formulario con campos obligatorios (nombre, fecha nacimiento, bautismo). Upload de documentos (PDF, JPG). Validación de edad según nivel solicitado.

Como Catequista quiero buscar un estudiante por nombre o QR para verificar su identidad rápidamente. Criterios de aceptación: Buscador en tiempo real. Escaneo de QR abre perfil del estudiante. Resultados muestran foto y nivel actual.

Como Padre de Familia quiero actualizar los datos de contacto de mi hijo para asegurar que recibo las notificaciones correctas. Criterios de acceso: Solo puedo editar teléfonos y emails de contactos asociados a mi hijo. No puedo editar datos sacramentales. Cambios requieren validación por email.

Como Administrador Parroquial quiero transferir un estudiante a otra parroquia para que no pierda su historial al mudarse. Criterios de aceptación: Genera código de transferencia único. Parroquia destino puede importar expediente completo. Historial de asistencias y evaluaciones se mantiene.

Como Super Administrador quiero ver todos los estudiantes activos en la Diócesis para planificación pastoral. Criterios de aceptación: Listado filtrable por parroquia, nivel, edad. Conteo total en tiempo real. Exporte a Excel disponible.

Como Secretaría Parroquial quiero importar estudiantes desde un archivo Excel para migrar datos de años anteriores. Criterios de aceptación: Plantilla de importación descargable. Validación de datos antes de guardar. Reporte de errores en filas inválidas.

## HISTORIAS DE USUARIO MODULO DE ASISTENCIAS

Como Catequista quiero escanear el QR de un estudiante al llegar a clase para registrar su asistencia rápidamente. Criterios de aceptación: Lector QR funciona en navegador móvil. Registro se guarda localmente si no hay internet. Sync automático al recuperar conexión.

Como Catequista quiero validar que estoy en la capilla correcta antes de registrar asistencias para prevenir fraudes. Criterios de aceptación: Sistema verifica geolocalización del dispositivo. Radio de validez de 50 metros desde ubicación del evento. Alerta si está fuera de rango.

Como Administrador Parroquial quiero ver el reporte de asistencias del día para controlar la participación de los catequizandos. Criterios de aceptación: Dashboard muestra presentes, ausentes, tarde del día. Filtros por nivel y grupo. Totales calculados automáticamente.

Como Padre de Familia quiero recibir notificación cuando mi hijo falte a clase para estar informado. Criterios de aceptación: WhatsApp o email enviado automáticamente después de 15 minutos de inicio de clase. Mensaje incluye nombre del hijo y fecha. Opción de justificar ausencia desde el enlace.

Como Catequista quiero registrar asistencia masiva de todo el grupo para ahorrar tiempo en clase. Criterios de aceptación: Lista de estudiantes del grupo con checkboxes. Marcar todos como presentes por defecto. Solo marcar ausentes individualmente. Guardado rápido.

Como Administrador Parroquial quiero justificar una ausencia por motivo médico para que no afecte el porcentaje del estudiante. Criterios de aceptación: Upload de comprobante médico. Cambio de estado de absent a justified. Recálculo automático de porcentaje de cumplimiento.

## HISTORIAS DE USUARIO MODULO DE EVALUACIONES

Como Catequista quiero registrar la calificación de un quiz para evaluar el conocimiento doctrinal del estudiante. Criterios de aceptación: Formulario de evaluación con puntaje numérico o descriptivo. Vinculación a tema específico del nivel. Guardado inmediato.

Como Administrador Parroquial quiero configurar los pesos de las evaluaciones para definir qué es más importante en la formación. Criterios de aceptación: Interfaz para asignar porcentajes a categorías (clases, misas, retiros). Validación que suma 100 por ciento. Cambios aplican a año catequístico actual.

Como Padre de Familia quiero ver las calificaciones de mi hijo para saber su progreso académico. Criterios de aceptación: Vista de solo lectura con listado de evaluaciones. Promedio calculado visible. Comentarios de catequista incluidos.

Como Catequista quiero registrar una evaluación de recuperación para dar oportunidad a estudiantes reprobados. Criterios de aceptación: Vinculación a evaluación original. Máximo 2 intentos permitidos. Nueva calificación reemplaza anterior si es mayor.

Como Administrador Parroquial quiero ver el promedio del grupo para identificar estudiantes en riesgo. Criterios de aceptación: Reporte con lista de estudiantes por promedio. Alertas visuales para promedios menores a 70\. Exporte a PDF disponible.

## HISTORIAS DE USUARIO MODULO DE CUMPLIMIENTO

Como Sistema quiero calcular automáticamente el porcentaje de cumplimiento de cada estudiante para determinar elegibilidad sacramental. Criterios de aceptación: Cálculo ejecutado nightly o por evento. Considera asistencias y evaluaciones ponderadas. Resultado guardado en tabla compliance\_results.

Como Párroco quiero ver la lista de estudiantes elegibles para Primera Comunión para autorizar el sacramento. Criterios de aceptación: Reporte filtra estudiantes con 90 por ciento o más de cumplimiento. Indica pendientes de recuperación o revisión. Exporte para ceremonia disponible.

Como Padre de Familia quiero saber si mi hijo es elegible para el sacramento para planificar la ceremonia. Criterios de aceptación: Estado visible en portal de padres (Elegible, En Proceso, No Elegible). Razones detalladas si no es elegible. Fecha estimada de sacramento si es elegible.

Como Catequista quiero identificar estudiantes en proceso de recuperación para darles seguimiento especial. Criterios de aceptación: Lista de estudiantes entre 50 y 70 por ciento de cumplimiento. Tareas de recuperación asignadas visibles. Estado de completado actualizable.

Como Párroco quiero aprobar una excepción pastoral para un estudiante con 80 por ciento de cumplimiento para casos especiales. Criterios de aceptación: Formulario de excepción con justificación escrita. Requiere firma digital del Párroco. Registro en auditoría con motivo.

## HISTORIAS DE USUARIO MODULO DE SACRAMENTOS

Como Secretaría Parroquial quiero registrar un Bautismo realizado para mantener el historial sacramental del niño. Criterios de aceptación: Formulario con fecha, lugar, ministro, padrinos. Generación de número de certificado único. Upload de acta escaneada.

Como Párroco quiero validar que un estudiante tiene Primera Comunión antes de autorizar Confirmación para cumplir normas canónicas. Criterios de aceptación: Sistema bloquea registro de Confirmación si no existe Bautismo y Comunión previos. Alerta visual de prerequisitos faltantes.

Como Secretaría Parroquial quiero generar certificados de Primera Comunión para entregar a los familias en la ceremonia. Criterios de aceptación: PDF con folio de seguridad, datos completos, firmas. QR de verificación incluido. Impresión en lote disponible.

Como Super Administrador quiero verificar la autenticidad de un certificado sacramental desde la web pública para validación externa. Criterios de aceptación: Página pública sin login. Búsqueda por folio o QR. Muestra datos básicos y validez (Válido/Inválido).

Como Administrador Parroquial quiero corregir un error en un certificado ya emitido para mantener la integridad de los registros. Criterios de aceptación: Solo Párroco puede editar. Registro de auditoría con cambio anterior y nuevo. Nueva versión del certificado generada.

## HISTORIAS DE USUARIO MODULO FINANCIERO

Como Tesorera quiero registrar el pago de inscripción de un niño para controlar los ingresos parroquiales. Criterios de aceptación: Formulario de pago con monto predefinido (150 pesos). Generación automática de recibo PDF. Estado de estudiante cambia a inscrito.

Como Tesorera quiero registrar ventas de la cooperativa para controlar el inventario y ingresos. Criterios de aceptación: Selección de producto y cantidad. Descuento automático de stock. Registro de ingreso en caja diaria.

Como Párroco quiero ver el balance financiero del mes para tomar decisiones de gasto. Criterios de aceptación: Dashboard con ingresos vs gastos. Desglose por categoría (inscripciones, cooperativa, donativos). Comparativa con mes anterior.

Como Padre de Familia quiero ver el historial de pagos de mi hijo para verificar que no haya adeudos. Criterios de aceptación: Lista de transacciones con fecha, concepto y monto. Estado de cuenta actual (Al corriente o Adeudo). Descarga de recibos disponible.

Como Tesorera quiero cerrar la caja del día para cuadrar los ingresos físicos con los del sistema. Criterios de aceptación: Reporte de cierre con total esperado. Campo para ingresar total físico contado. Diferencias registradas y justificadas.

Como Administrador Parroquial quiero configurar conceptos de ingreso personalizados para adaptar el sistema a necesidades locales. Criterios de aceptación: CRUD de conceptos (ejemplo Uso de Baños, Donativo Especial). Activos o inactivos según necesite.

## HISTORIAS DE USUARIO MODULO DE DOCUMENTOS

Como Secretaría Parroquial quiero generar credenciales con QR para todos los estudiantes inscritos para identificación oficial. Criterios de aceptación: Generación en lote desde listado. PDF con formato de credencial estándar. Foto del estudiante incluida.

Como Catequista quiero imprimir una constancia de nivel aprobado para un estudiante que terminó el año. Criterios de aceptación: Datos de cumplimiento automáticos. Firmas de catequista y Párroco incluidas. Folio consecutivo generado.

Como Párroco quiero firmar digitalmente los certificados sacramentales para validar su autenticidad. Criterios de aceptación: Firma cargada en configuración de parroquia. Se imprime automáticamente en PDFs oficiales. No editable por otros usuarios.

Como Padre de Familia quiero descargar la boleta de calificaciones de mi hijo para trámite escolar. Criterios de aceptación: PDF disponible en portal de padres. QR de verificación incluido. Vigencia indicada en documento.

Como Super Administrador quiero auditar qué documentos se han generado para control de folios. Criterios de aceptación: Log de generación de PDFs con usuario y timestamp. Conteo de folios por tipo y año. Alerta de saltos en consecutivos.

## HISTORIAS DE USUARIO MODULO DE REPORTES

Como Párroco quiero ver el dashboard principal al iniciar sesión para tener visión general de la parroquia. Criterios de aceptación: Métricas clave (niños activos, asistencias hoy, balance mes). Gráficos simples. Actualización en tiempo real.

Como Coordinador Diocesano quiero generar reporte consolidado de sacramentos para el Obispado. Criterios de aceptación: Filtro por año y zona pastoral. Totales por tipo de sacramento. Exporte a Excel y PDF oficial.

Como Catequista quiero imprimir lista de asistencia para llevarla a clase si falla el sistema. Criterios de aceptación: PDF con lista de estudiantes del grupo. Espacio para firma manual. Código de respaldo para registro posterior.

Como Tesorera quiero generar reporte de ingresos por concepto para la reunión de consejo pastoral. Criterios de aceptación: Desglose detallado por categoría. Gráfico de pastel visual. Periodo seleccionable (semana, mes, año).

Como Super Administrador quiero ver métricas de uso del sistema para planificar infraestructura. Criterios de aceptación: Usuarios activos por día, pico de conexiones, uso de storage. Tendencias de crecimiento. Alertas de capacidad.

## HISTORIAS DE USUARIO MODULO DE COMUNICACIÓN

Como Sistema quiero enviar recordatorio automático antes de misas de precepto para mejorar asistencia. Criterios de aceptación: Mensaje WhatsApp 1 día antes del evento. Solo a padres de estudiantes del nivel correspondiente. Registro de envío en historial.

Como Catequista quiero enviar mensaje manual a padres de mi grupo para avisos urgentes. Criterios de aceptación: Selector de estudiantes del grupo. Plantilla de mensaje editable. Envío individual o masivo.

Como Padre de Familia quiero configurar mis preferencias de notificación para no recibir mensajes fuera de horario. Criterios de aceptación: Checkbox para WhatsApp, Email, SMS. Configuración de horario de silencio. Guardado en perfil de contacto.

Como Administrador Parroquial quiero ver reporte de entregas de mensajes para evaluar efectividad. Criterios de aceptación: Tasa de apertura, tasa de entrega, errores. Listado de números inválidos. Sugerencias de limpieza de base de datos.

## HISTORIAS DE USUARIO MODULO DE AUDITORÍA

Como Super Administrador quiero ver quién accedió a datos sensibles para investigar posibles fugas de información. Criterios de aceptación: Log de accesos a tablas students, sacraments, finance. Filtros por usuario y fecha. Exporte para investigación.

Como Párroco quiero saber quién modificó una calificación para mantener integridad académica. Criterios de aceptación: Historial de cambios en evaluaciones con usuario anterior y nuevo. Timestamp preciso. Motivo de cambio si es obligatorio.

Como Super Administrador quiero recibir alerta por comportamiento anómalo para prevenir fraudes internos. Criterios de aceptación: Alerta por más de 50 accesos en 1 hora. Alerta por cambios masivos de datos. Notificación por email al Super Admin.

Como Auditor Externo quiero exportar logs de auditoría para revisión de cumplimiento legal. Criterios de aceptación: Exporte en formato CSV o JSON. Todos los campos de log incluidos. Sin datos sensibles en el exporte de logs.

## MATRIZ DE PRIORIDAD MOSCOW

Must Have (Crítico para Fase 1): Historias de autenticación básica, registro de estudiantes, escaneo de QR offline, cálculo de cumplimiento básico, registro de sacramentos, generación de credenciales, reporte de elegibilidad.

Should Have (Importante para Fase 2): Historias de módulo financiero completo, notificaciones WhatsApp, boletas sacramentales, transferencia entre parroquias, dashboard diocesano, auditoría detallada.

Could Have (Deseable para Fase 3): Historias de importación masiva, firma digital avanzada, excepción pastoral automatizada, reporte de métricas de uso, configuración de horarios de notificación.

Won't Have (Fuera de alcance inicial): Integración con pasarelas de pago en línea, aplicación nativa iOS/Android, videoconferencias, integración con sistemas civiles de registro.

## CRITERIOS DE ACEPTACIÓN TÉCNICOS GENERALES

Todas las historias deben implementarse siguiendo patrones de diseño de Laravel (Controllers, Models, Requests, Resources). Todas las historias deben incluir tests unitarios y de integración con cobertura mínima de 80 por ciento. Todas las historias deben pasar revisión de código (code review) antes de merge a rama principal. Todas las historias deben documentar cambios en API si aplican. Todas las historias deben considerar seguridad de datos de menores (encriptación, acceso mínimo). Todas las historias deben funcionar en entorno offline cuando aplique (servicios de cola, IndexedDB). Todas las historias deben incluir manejo de errores amigable para el usuario final.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de historias de usuario para proyecto SIGC cubriendo los 14 módulos del sistema con enfoque en Laravel y MySQL.  
