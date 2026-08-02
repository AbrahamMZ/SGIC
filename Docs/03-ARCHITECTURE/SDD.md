## SDD.md \- SOFTWARE DESIGN DOCUMENT \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento de Diseño de Software (SDD) describe la arquitectura técnica, el diseño de la base de datos, los componentes del sistema, las interfaces y la infraestructura del Sistema Integral de Gestión Catequística SIGC desarrollado con PHP Laravel y MySQL. Sirve como guía técnica para el equipo de desarrollo para implementar el sistema conforme a los requisitos definidos en el PRD y asegura que la arquitectura sea escalable, segura y mantenible.

## ARQUITECTURA GENERAL DEL SISTEMA

El sistema sigue una arquitectura Modelo-Vista-Controlador (MVC) implementada mediante el framework Laravel 11\. El frontend utiliza Blade Templates combinados con Laravel Livewire para interactividad dinámica sin necesidad de una SPA compleja, lo que facilita el mantenimiento y el SEO. La base de datos es MySQL 8.0 gestionada mediante Eloquent ORM. El sistema opera bajo un modelo multi-tenant lógico donde todos los datos están aislados mediante un campo parish\_id en cada tabla relevante y políticas de acceso de Laravel. La aplicación está diseñada como Progressive Web App (PWA) para permitir funcionamiento offline mediante Service Workers y almacenamiento local en el navegador del cliente.

## STACK TECNOLÓGICO DETALLADO

Lenguaje de programación PHP versión 8.2 o superior con tipado estricto habilitado. Framework Backend Laravel versión 11.x utilizando todas las características modernas disponibles. Base de datos MySQL versión 8.0 o MariaDB 10.6 con motor InnoDB para transacciones. Frontend Blade Templates para renderizado del lado del servidor. Livewire 3.x para componentes reactivos sin escribir JavaScript complejo. Alpine.js para interactividad ligera en el cliente. TailwindCSS 3.x para estilos utilitarios y diseño responsivo. Autenticación Laravel Breeze para scaffolding de autenticación o Laravel Sanctum para APIs si se requiere integración móvil nativa en el futuro. Colas Laravel Queues con driver database o redis para procesamiento asíncrono. Caché Redis o Memcached para optimización de consultas frecuentes. Almacenamiento Local o S3 compatible para archivos subidos (fotos, documentos). Generación de PDF DomPDF o TCPDF para certificados y reportes. Generación de QR Endroid/QR-Code para credenciales. Notificaciones Laravel Notifications con canal personalizado para WhatsApp API.

## DISEÑO DE BASE DE DATOS

La base de datos está normalizada hasta la tercera forma normal (3FN) para evitar redundancias. Todas las tablas de datos de negocio incluyen las columnas created\_at, updated\_at para auditoría temporal. Todas las tablas de datos parroquiales incluyen parish\_id unsigned bigint nullable con índice para aislamiento multi-tenant. Las claves foráneas están definidas con on delete cascade o restrict según corresponda para integridad referencial. Los campos de texto largo usan tipo TEXT. Los campos monetarios usan DECIMAL(10,2) para precisión exacta. Los campos de fecha usan TIMESTAMP o DATE según necesiten hora. Los campos booleanos usan TINYINT(1). Los campos JSON usan tipo JSON para configuraciones flexibles.

## TABLAS PRINCIPALES DEL ESQUEMA

Tabla users almacena información de acceso con columns id, name, email, password, role, parish\_id, phone, is\_active. Tabla parishes almacena configuración de parroquias con columns id, name, code, address, phone, email, logo\_path, configuration\_json. Tabla students almacena datos de catequizandos con columns id, parish\_id, first\_name, last\_name, birth\_date, gender, address, blood\_type, photo\_path, qr\_code, status. Tabla family\_contacts almacena padres y padrinos con columns id, student\_id, relationship, full\_name, phone, whatsapp\_enabled, email. Tabla documents almacena archivos subidos con columns id, student\_id, type, file\_path, verified\_by, verified\_at. Tabla academic\_levels define la estructura escolar con columns id, parish\_id, level\_number, name, type, min\_age, max\_age, prerequisite\_level. Tabla enrollments vincula estudiantes con niveles con columns id, student\_id, level\_id, academic\_year, status, payment\_status. Tabla liturgical\_calendar almacena eventos con columns id, parish\_id, name, type, date, start\_time, end\_time, location, gps\_lat, gps\_lng, is\_mandatory. Tabla attendance registra asistencias con columns id, event\_id, student\_id, status, check\_in\_time, check\_out\_time, recorded\_by, gps\_lat, gps\_lng, is\_synced. Tabla academic\_evaluations almacena calificaciones con columns id, enrollment\_id, type, category, score, max\_score, weight, evaluated\_by. Tabla compliance\_results guarda cálculo de elegibilidad con columns id, student\_id, level\_id, academic\_year, total\_percentage, status, sacrament\_eligible. Tabla sacraments registra sacramentos con columns id, student\_id, type, date, parish\_id, minister\_name, certificate\_number. Tabla transactions maneja finanzas con columns id, parish\_id, student\_id, concept, amount, type, payment\_method, receipt\_number. Tabla inventory products para cooperativa con columns id, parish\_id, name, price, cost, stock. Tabla audit\_logs para seguridad con columns id, user\_id, action, table\_name, record\_id, old\_values, new\_values, ip\_address.

## ESTRATEGIA MULTI-TENANT

El aislamiento de datos se implementa mediante un scope global de Laravel llamado ScopeParish que se aplica a todos los modelos que tienen columna parish\_id. Este scope filtra automáticamente todas las consultas para incluir WHERE parish\_id \= auth()-\>user()-\>parish\_id excepto para usuarios con rol super\_admin. Las políticas de Laravel (Policies) validan permisos a nivel de instancia para asegurar que un usuario de la parroquia A no pueda editar datos de la parroquia B incluso si conoce el ID. Los índices de base de datos incluyen siempre parish\_id como primera columna para optimización de consultas filtradas. Las claves foráneas validan existencia de parish\_id antes de insertar registros hijos.

## SEGURIDAD Y AUTENTICACIÓN

La autenticación se gestiona mediante Laravel Session Auth con encriptación de cookies. Las contraseñas se hashean usando bcrypt con costo 12\. El middleware Authenticate verifica sesión activa en todas las rutas protegidas. El middleware EnsureUserHasRole verifica permisos basados en roles definidos en configuración. La protección CSRF está habilitada en todos los formularios POST. La protección XSS se maneja automáticamente por Blade escapando variables por defecto. La protección contra inyección SQL se garantiza usando Eloquent ORM con binding de parámetros. Los datos sensibles en base de datos se encriptan usando cast encrypt de Laravel si es requerido por normativa. Los logs de acceso se almacenan en tabla audit\_logs sin posibilidad de borrado por usuarios normales. El acceso a datos de menores requiere logueo explícito en auditoría cada vez que se visualiza un expediente completo.

## DISEÑO DE INTERFAZ DE USUARIO

La interfaz sigue un diseño responsivo mobile-first utilizando TailwindCSS. Los componentes Livewire permiten actualización parcial de páginas sin recarga completa mejorando experiencia en conexiones lentas. El menú de navegación es colapsable en móviles para maximizar espacio de contenido. Los formularios incluyen validación en tiempo real con mensajes de error claros debajo de cada campo. Los botones de acción crítica (eliminar, cancelar) requieren confirmación mediante modal. Los estados de carga muestran spinners o skeletons para feedback visual. Los colores siguen una paleta institucional parroquial configurable mediante variables CSS. La tipografía es sans-serif legible con tamaño mínimo de 16px para cuerpos de texto. Los iconos usan librería SVG ligera para no afectar rendimiento.

## ESTRATEGIA OFFLINE-FIRST

El funcionamiento offline se implementa mediante Service Workers registrados en el navegador del cliente. Los assets estáticos (CSS, JS, imágenes) se cachean mediante Cache First strategy. Las peticiones API de lectura se cachean mediante Stale While Revalidate para mostrar datos rápidos. Las peticiones API de escritura (asistencias, evaluaciones) se interceptan y si no hay conexión se guardan en IndexedDB del navegador en una cola de sincronización. Un servicio de sync en el cliente monitorea estado de conexión navigator.onLine y cuando recupera internet envía la cola al servidor mediante job de Laravel. El servidor procesa la cola validando timestamps para evitar duplicados y responde con confirmación para limpiar IndexedDB. La UI muestra indicador visual de estado offline/online en barra superior.

## GENERACIÓN DE DOCUMENTOS PDF

La generación de PDFs se realiza en el servidor usando DomPDF para garantizar consistencia de formato. Las plantillas son vistas Blade específicas para PDF con CSS inline compatible. Las imágenes (logos, firmas, QR) se incrustan como base64 o rutas absolutas accesibles. Los folios consecutivos se generan mediante tabla de control en base de datos con bloqueo transaccional para evitar duplicados. Los archivos PDF generados se almacenan en storage/app/private con enlaces temporales firmados para descarga segura. Los QR de verificación en PDFs apuntan a ruta pública sin auth que valida folio en base de datos.

## INTEGRACIÓN CON WHATSAPP

La integración se realiza mediante Laravel Notifications con canal personalizado que consume Meta WhatsApp Cloud API. Los números de teléfono se validan formato internacional antes de guardar. Las plantillas de mensajes se almacenan en base de datos para edición sin código. El envío de mensajes se procesa mediante colas para no bloquear respuesta al usuario. Los estados de entrega (sent, delivered, read) se actualizan mediante webhooks de WhatsApp que Laravel recibe y procesa. Los costos de mensajes se monitorean mediante reporte de uso de API para control de presupuesto.

## INFRAESTRUCTURA Y DESPLIEGUE

El servidor recomendado es VPS con Ubuntu 22.04 LTS mínimo 2GB RAM 2 vCPU. El stack de servidor incluye Nginx como web server, PHP-FPM 8.2, MySQL 8.0, Redis para caché. El despliegue se automatiza mediante GitHub Actions o Laravel Envoyer. El dominio requiere certificado SSL Let's Encrypt renovado automáticamente. Los backups de base de datos se ejecutan diariamente mediante cron job usando mysqldump y se suben a storage externo (S3 o FTP). Los logs de Laravel se rotan semanalmente para no llenar disco. El monitoreo de uptime se realiza mediante servicio externo que pinguea endpoint de health check cada 5 minutos.

## MANEJO DE ERRORES Y LOGS

Los errores de producción se registran en archivo daily.log sin mostrar detalles al usuario. El paquete Laravel Telescope se usa en entorno local para debugging. El servicio Sentry se integra en producción para captura de errores excepcionales con trazas completas. Los errores de usuario (validaciones) se muestran mediante sesión flash con mensajes amigables. Los errores de sistema (500) muestran página personalizada con contacto de soporte. Los intentos de acceso no autorizado (403) se registran en auditoría para seguridad.

## PRUEBAS Y CALIDAD

Las pruebas unitarias se escriben usando PHPUnit cubriendo modelos, servicios y lógica de negocio. Las pruebas de integración verifican interacción entre controladores y base de datos usando base de datos de testing en memoria. Las pruebas E2E se implementan con Laravel Dusk para flujos críticos de navegador. La cobertura mínima requerida es 80 por ciento en módulos críticos (auth, finanzas, sacramentos). El análisis estático de código se realiza con PHPStan nivel 5 para detectar errores antes de runtime. Los estándares de código siguen PSR-12 mediante Laravel Pint para formateo automático.

## RENDIMIENTO Y OPTIMIZACIÓN

Las consultas N+1 se previenen usando eager loading con with en Eloquent. Los índices de base de datos se crean en columnas usadas en WHERE, JOIN y ORDER BY. El caché de consultas pesadas se implementa mediante remember de Laravel con TTL adecuado. Los assets se minifican y versionan mediante mix o Vite integrado en Laravel. Las imágenes se optimizan y redimensionan al subir mediante intervención de Intervention Image. La paginación se usa en todos los listados grandes para limitar memoria. Las colas pesadas (envío emails, generación PDFs) se procesan en background workers separados.

## MANTENIMIENTO Y ESCALABILIDAD

El código está modularizado por dominios (Auth, Students, Finance) para facilitar mantenimiento. Las configuraciones sensibles están en archivo .env nunca en código. Las migraciones de base de datos son versionadas y reversibles cuando es posible. La escalabilidad horizontal se permite mediante arquitectura stateless de sesiones (redis o database driver). La base de datos puede escalarse a réplicas de lectura para reportes pesados. El almacenamiento de archivos puede migrar de local a S3 sin cambios de código usando Laravel Filesystem.

## GLOSARIO TÉCNICO

Tenant se refiere a cada parroquia como unidad de aislamiento de datos. Scope se refiere a Laravel Global Scope para filtrado automático de parish\_id. Policy se refiere a Laravel Authorization Policy para permisos granulares. Job se refiere a Laravel Queue Job para procesamiento asíncrono. Livewire se refiere a componente full-stack reactivo de Laravel. Migration se refiere a script de control de versiones de esquema de base de datos. Seeder se refiere a script de poblado de datos iniciales o de prueba.

## REFERENCIAS Y DEPENDENCIAS

Documentación oficial de Laravel 11\. Documentación de MySQL 8.0. Documentación de TailwindCSS 3\. Documentación de Laravel Livewire 3\. Documentación de Meta WhatsApp Cloud API. Estándares PSR de PHP-FIG. Guías de seguridad OWASP para aplicaciones web. Ley Federal de Protección de Datos Personales de México.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial del SDD describiendo arquitectura Laravel y MySQL para proyecto SIGC con detalles de diseño de base de datos seguridad e infraestructura.  
