# README.md \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

> **Actualización 2026-08-12:** La arquitectura y reglas de Escuela Catequística vigentes están en [SDD v2](../03-ARCHITECTURE/SDD.md), [PRD Addendum](../02-REQUIREMENTS/PRD_ADDENDUM_ESCUELA_CATEQUISTICA.md) y [Gap/Roadmap](../03-ARCHITECTURE/GAP_AND_ROADMAP.md). El stack live es Laravel 13 + Inertia/Vue/Vuetify (no Blade/Livewire del texto histórico siguiente).

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona una visión general completa del Sistema Integral de Gestión Catequística (SIGC) desarrollado con PHP Laravel y MySQL. Sirve como punto de entrada principal para desarrolladores, administradores y stakeholders que necesitan comprender el propósito, alcance y estructura del proyecto.

## DESCRIPCIÓN DEL PROYECTO

SIGC es una plataforma web multi-parroquia diseñada para digitalizar y organizar el proceso de formación catequística desde Kinder (4 años) hasta Confirmación (12 años). El sistema permite gestionar expedientes de catequizandos, control de asistencias con QR, evaluaciones académicas parametrizables, transparencia financiera y portabilidad de expedientes entre las 84 parroquias de una Diócesis.

## PROBLEMA QUE RESUELVE

Las parroquias actualmente enfrentan desafíos significativos en la gestión catequística: expedientes en papel que se pierden o deterioran, control manual de asistencias sin validación, criterios subjetivos de aprobación para sacramentos, opacidad en el manejo financiero de inscripciones y cooperativa, y falta de portabilidad cuando las familias cambian de parroquia. SIGC digitaliza todos estos procesos con tecnología accesible y funcional incluso en capillas con internet limitado.

## CARACTERÍSTICAS PRINCIPALES

Sistema multi-parroquia con aislamiento de datos por Row Level Security, registro completo de catequizandos con expediente digital y documentos escaneados, generación de credenciales con QR único para asistencias, control de asistencias con validación en dos pasos (QR más geolocalización), funcionamiento offline con sincronización automática al recuperar conexión, sistema académico escolar con 10 niveles (0 a 9\) y prerequisitos configurables, evaluaciones parametrizables con pesos por categoría que suman 100 por ciento, umbrales de aprobación claros (menos de 50 por ciento no aprobado, 50 a 70 por ciento recuperación, 70 a 90 por ciento revisión especial, 90 por ciento o más aprobado automático), módulo financiero para inscripciones, cooperativa, tienda y gastos con generación de recibos, control de inventario para productos de cooperativa, generación de documentos PDF (credenciales, constancias de nivel aprobado, boletas de Primera Comunión, boletas de Confirmación, certificados sacramentales, recibos de pago), notificaciones automáticas por WhatsApp para padres de familia, reportes de elegibilidad sacramental para Párrocos, portabilidad de expedientes entre parroquias de la Diócesis, y auditoría completa de todas las acciones del sistema.

## STACK TECNOLÓGICO

Backend desarrollado con PHP 8.2 o superior y Laravel 11.x, base de datos MySQL 8.0 o MariaDB 10.6, frontend con Blade Templates o Laravel Livewire para interactividad, TailwindCSS para estilos responsivos, Alpine.js para interactividad ligera en frontend, QR Code generation con librerías PHP (endroid/qr-code), generación de PDFs con DomPDF o TCPDF, autenticación con Laravel Sanctum para APIs o Laravel Breeze para web, colas de trabajo con Laravel Queue y Redis para sincronización offline, almacenamiento de archivos en local o servicios cloud compatibles con S3, caching con Redis o Memcached para optimización de rendimiento, y monitoreo de errores con Laravel Telescope en desarrollo y Sentry en producción.

## MODELO ECONÓMICO

Cuota de inscripción de 150 pesos mexicanos por niño (pago único) que incluye credencial física con foto y QR, certificado de inscripción, boleta de seguimiento, expediente digital y capacitación inicial a padres. Cuota de mantenimiento de 10 pesos mexicanos mensuales por niño activo que cubre hospedaje en servidores, actualizaciones del sistema, soporte técnico a catequistas y tesorería, respaldo de documentos y fotos, y generación de reportes para el Párroco. Este modelo es sostenible y accesible comparado con competidores internacionales que cobran 50 a 200 dólares mensuales fijos independientemente del número de niños.

## USUARIOS Y ROLES

Super Administrador tiene acceso completo a todas las parroquias, configuración global del sistema, gestión de usuarios diocesanos y acceso a reportes consolidados de la Diócesis. Administrador Diocesano puede ver reportes de todas las parroquias, estadísticas sacramentales consolidadas y generar informes para el Obispado pero no puede modificar datos de parroquias individuales. Administrador Parroquial (Párroco) tiene administración completa de su parroquia incluyendo gestión de usuarios parroquiales, configuración de niveles y evaluaciones, validación de sacramentos y acceso a todos los reportes financieros y académicos. Catequista puede registrar asistencias de sus grupos, calificar evaluaciones, ver progreso de sus alumnos y comunicarse con padres de familia pero solo tiene acceso a los estudiantes asignados a sus grupos. Tesorera registra transacciones financieras, cobra inscripciones, registra ventas de cooperativa, genera recibos y produce reportes financieros para el Párroco. Padre de Familia puede ver datos de sus hijos, consultar asistencias y calificaciones, recibir notificaciones y verificar pagos realizados pero solo tiene acceso de lectura a la información de sus propios hijos.

## ESTRUCTURA ACADÉMICA

Nivel 0 Kinder Catequético para niños de 4 a 6 años es opcional y no requiere prerequisitos. Niveles 1 a 4 son proceso de formación para niños de 7 a 9 años son opcionales y permiten entrada rezagada con evaluación diagnóstica. Nivel 5 Pre-Comunión para niños de 9 años es obligatorio y requisito para Primera Comunión. Nivel 6 Primera Comunión es sacramento para niños de 9 años requiere Nivel 5 aprobado. Nivel 7 Post-Comunión para niños de 10 a 12 años es opcional y prepara para Confirmación. Nivel 8 Pre-Confirmación para niños de 12 años es obligatorio y requisito para Confirmación. Nivel 9 Confirmación es sacramento para niños de 12 años requiere Nivel 8 aprobado y Primera Comunión recibida previamente. Regla crítica: no se puede cursar Confirmación sin haber cursado y aprobado Primera Comunión.

## REQUISITOS DE INFRAESTRUCTURA

Servidor con PHP 8.2 o superior con extensiones mbstring, tokenizer, xml, ctype, icond, bcmath, pdo\_mysql habilitadas. MySQL 8.0 o MariaDB 10.6 con soporte para transacciones y foreign keys. Mínimo 2 GB de RAM para instalación básica. 10 GB de almacenamiento para base de datos y archivos. Certificado SSL para HTTPS obligatorio. Acceso a cron jobs para colas y tareas programadas. Opcional Redis para caching y colas. Opcional servicio de email SMTP para notificaciones. Opcional Meta WhatsApp Cloud API para mensajes.

## INSTALACIÓN BÁSICA

Clonar repositorio del proyecto. Ejecutar composer install para dependencias de PHP. Copiar archivo .env.example a .env y configurar variables. Generar clave de aplicación con php artisan key:generate. Configurar conexión a base de datos en archivo .env. Ejecutar migraciones con php artisan migrate \--seed. Configurar permisos de carpetas storage y bootstrap/cache. Ejecutar php artisan storage:link para acceso a archivos. Configurar colas en .env con QUEUE\_CONNECTION=database o redis. Ejecutar php artisan queue:work para procesar colas. Configurar cron para tareas programadas. Acceder al sistema desde navegador web.

## SEGURIDAD Y PROTECCIÓN DE DATOS

Todos los datos de menores están protegidos con acceso mínimo necesario según rol del usuario. Row Level Security implementado mediante scopes de Laravel y políticas de acceso para asegurar que cada parroquia solo ve sus datos. Encriptación HTTPS obligatoria para todos los datos en tránsito. Contraseñas hasheadas con bcrypt. Logs de auditoría registran quién accedió a qué dato y cuándo. Consentimiento parental obligatorio para registro de niños. Derecho al olvido implementado para eliminación de datos bajo solicitud. No indexación en buscadores públicos mediante meta tags noindex. Backups automáticos diarios de base de datos y archivos.

## MÓDULOS DEL SISTEMA

Módulo de Autenticación y Gestión de Usuarios maneja login, registro, roles y permisos. Módulo de Parroquias gestiona configuración multi-parroquia. Módulo de Estudiantes administra expedientes de catequizandos con documentos y contactos. Módulo Académico configura niveles, cursos y prerequisitos. Módulo de Asistencias registra presencias con QR y geolocalización. Módulo de Evaluaciones gestiona calificaciones y pesos configurables. Módulo de Cumplimiento calcula elegibilidad sacramental con umbrales. Módulo de Sacramentos registra Bautismo, Primera Comunión y Confirmación. Módulo Financiero administra inscripciones, cooperativa y gastos. Módulo de Inventario controla productos de tienda parroquial. Módulo de Documentos genera PDFs de credenciales, boletas y certificados. Módulo de Reportes produce estadísticas para Párrocos y Diócesis. Módulo de Comunicación envía notificaciones por WhatsApp y email. Módulo de Auditoría registra todas las acciones del sistema para trazabilidad.

## DOCUMENTACIÓN RELACIONADA

PRD.md contiene requisitos funcionales y no funcionales detallados del producto. SDD.md describe arquitectura técnica y decisiones de diseño. DATABASE\_SCHEMA.md documenta estructura completa de base de datos MySQL. API\_DOCUMENTATION.md especifica todos los endpoints de la API REST. INSTALLATION\_GUIDE.md proporciona instrucciones paso a paso de instalación. DEPLOYMENT\_GUIDE.md explica proceso de despliegue a producción. USER MANUALS en carpeta 09-USER-MANUALS contienen guías por rol de usuario. SECURITY\_POLICY.md detalla políticas de seguridad y protección de datos.

## ESTADO DEL PROYECTO

Versión actual 1.0.0 en desarrollo para prototipo. Fase actual documentación y diseño de arquitectura. Próximo hito desarrollo de módulo de autenticación y parroquias. Roadmap completo disponible en PROJECT\_CHARTER.md.

## CONTACTO Y SOPORTE

Para dudas técnicas consultar documentación en carpeta 06-INSTALLATION. Para reporte de errores usar sistema de issues del repositorio. Para soporte de usuarios finales consultar manuales en carpeta 09-USER-MANUALS. Para decisiones pastorales o sacramentales consultar al Párroco o Comisión Diocesana de Catequesis.

## LICENCIA Y PROPIEDAD INTELECTUAL

Código fuente propiedad del desarrollador con licencia de uso para parroquias. Datos propiedad de cada parroquia respectiva. En caso de adopción diocesana negociar licencia de uso institucional. Acuerdo por escrito requerido con cada parroquia que adopte el sistema.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial del documento README para proyecto SIGC con stack Laravel y MySQL.  
