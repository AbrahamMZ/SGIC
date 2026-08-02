## MIGRATIONS\_GUIDE.md \- GUÍA DE MIGRACIONES \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe la guía completa de migraciones de Laravel para el Sistema Integral de Gestión Catequística SIGC. Define la estructura, convenciones, orden de ejecución, ejemplos de código y mejores prácticas para crear, modificar y revertir migraciones de base de datos MySQL. Sirve como referencia para desarrolladores que implementarán el esquema de base de datos mediante el sistema de migraciones versionadas de Laravel asegurando consistencia entre ambientes de desarrollo, staging y producción.

## ESTRUCTURA DE CARPETAS DE MIGRACIONES

Las migraciones se organizan en la carpeta database/migrations del proyecto Laravel siguiendo estructura modular por dominio de negocio. Las migraciones base que no dependen de otras tablas se colocan en la raíz de database/migrations con prefijos de timestamp tempranos (2024\_01\_01\_000001). Las migraciones de módulos específicos se organizan en subcarpetas temáticas dentro de database/migrations incluyendo carpeta 01\_auth para tablas de autenticación y usuarios, carpeta 02\_parishes para tablas de configuración parroquial, carpeta 03\_students para tablas de estudiantes y contactos, carpeta 04\_academic para tablas de niveles académicos e inscripciones, carpeta 05\_calendar para tablas de calendario litúrgico y asistencias, carpeta 06\_evaluations para tablas de evaluaciones y cumplimiento, carpeta 07\_sacraments para tablas de sacramentos y certificados, carpeta 08\_finance para tablas de transacciones e inventario, carpeta 09\_audit para tablas de auditoría y logs, carpeta 10\_documents para tablas de documentos generados. Cada subcarpeta contiene migraciones con timestamps secuenciales que garantizan orden de ejecución correcto respetando dependencias de foreign keys.

## CONVENCIONES DE NOMENCLATURA

Los nombres de archivos de migración siguen formato YYYY\_MM\_DD\_HHMMSS\_description.php donde timestamp determina orden de ejecución. La descripción usa snake\_case descriptivo indicando acción y tabla (create\_parishes\_table, add\_qr\_code\_to\_students\_table, create\_foreign\_keys\_for\_attendance\_table). Los nombres de clases siguen PascalCase coincidiendo con nombre de archivo (CreateParishesTable, AddQrCodeToStudentsTable, CreateForeignKeysForAttendanceTable). Los nombres de tablas en migraciones usan snake\_case plural (parishes, users, students, family\_contacts, academic\_levels). Los nombres de columnas usan snake\_case singular (first\_name, birth\_date, sacrament\_type). Los nombres de índices usan formato idx\_tabla\_columna (idx\_students\_parish\_id, idx\_attendance\_event\_id). Los nombres de foreign keys usan formato fk\_tabla\_columna\_referencia (fk\_students\_parish\_id\_parishes). Los nombres de migraciones deben ser únicos en todo el proyecto para prevenir conflictos en merge de código.

## ORDEN DE EJECUCIÓN DE MIGRACIONES

Las migraciones se ejecutan en orden ascendente de timestamp garantizando que tablas padre existan antes de crear tablas hijo con foreign keys. El orden recomendado inicia con migración de parishes como tabla raíz del multi-tenancy sin dependencias externas. Continúa con migración de users que depende de parishes mediante foreign key opcional. Continúa con migración de students que depende de parishes mediante foreign key obligatorio. Continúa con migración de family\_contacts que depende de students mediante foreign key con cascade delete. Continúa con migración de documents que depende de students y users mediante foreign keys múltiples. Continúa con migración de academic\_levels que depende de parishes mediante foreign key. Continúa con migración de enrollments que depende de students y academic\_levels mediante foreign keys compuestos. Continúa con migración de liturgical\_calendar que depende de parishes y users mediante foreign keys. Continúa con migración de attendance que depende de liturgical\_calendar, students, enrollments y users mediante foreign keys múltiples. Continúa con migración de academic\_evaluations que depende de enrollments y users mediante foreign keys. Continúa con migración de compliance\_results que depende de students, parishes, enrollments y users mediante foreign keys múltiples. Continúa con migración de sacraments que depende de students y parishes mediante foreign keys con restrict delete. Continúa con migración de financial\_concepts que depende de parishes mediante foreign key. Continúa con migración de transactions que depende de parishes, financial\_concepts, students y users mediante foreign keys múltiples. Continúa con migración de inventory\_products que depende de parishes mediante foreign key. Continúa con migración de audit\_logs que depende de parishes y users mediante foreign keys con set null. Continúa con migración de level\_certificates que depende de students, parishes y users mediante foreign keys. Continúa con migración de sacrament\_report\_cards que depende de students, parishes, users y sacraments mediante foreign keys múltiples. Las migraciones de foreign keys pueden separarse en archivos dedicados ejecutándose después de todas las tablas creadas para mejor organización.

## EJEMPLO DE MIGRACIÓN CREATE\_PARISHES\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('parishes', function (Blueprint $table) {

            $table-\>id();

            $table-\>string('name', 255);

            $table-\>string('code', 50)-\>unique();

            $table-\>text('address')-\>nullable();

            $table-\>string('phone', 20)-\>nullable();

            $table-\>string('email', 255)-\>nullable();

            $table-\>string('logo\_path', 500)-\>nullable();

            $table-\>json('configuration')-\>nullable();

            $table-\>boolean('is\_active')-\>default(true);

            $table-\>timestamps();

            

            $table-\>index('is\_active', 'idx\_parishes\_is\_active');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('parishes');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_USERS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('users', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('parish\_id')-\>nullable()-\>constrained('parishes')-\>onDelete('set null');

            $table-\>string('name', 255);

            $table-\>string('email', 255)-\>unique();

            $table-\>string('password', 255);

            $table-\>enum('role', \['super\_admin', 'diocesan\_admin', 'parish\_admin', 'catechist', 'treasurer', 'parent'\]);

            $table-\>string('phone', 20)-\>nullable();

            $table-\>boolean('is\_active')-\>default(true);

            $table-\>timestamp('last\_login\_at')-\>nullable();

            $table-\>rememberToken();

            $table-\>timestamps();

            

            $table-\>index('role', 'idx\_users\_role');

            $table-\>index('is\_active', 'idx\_users\_is\_active');

            $table-\>index(\['parish\_id', 'is\_active'\], 'idx\_users\_parish\_active');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('users');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_STUDENTS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('students', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('parish\_id')-\>constrained('parishes')-\>onDelete('restrict');

            $table-\>string('qr\_code', 255)-\>unique();

            $table-\>string('first\_name', 100);

            $table-\>string('last\_name', 100);

            $table-\>date('birth\_date');

            $table-\>enum('gender', \['M', 'F'\])-\>nullable();

            $table-\>text('address')-\>nullable();

            $table-\>string('blood\_type', 10)-\>nullable();

            $table-\>text('allergies')-\>nullable();

            $table-\>text('medical\_conditions')-\>nullable();

            $table-\>string('photo\_path', 500)-\>nullable();

            $table-\>integer('current\_level')-\>default(0);

            $table-\>enum('status', \['active', 'graduated', 'transferred', 'inactive'\])-\>default('active');

            $table-\>timestamps();

            

            $table-\>index('birth\_date', 'idx\_students\_birth\_date');

            $table-\>index('current\_level', 'idx\_students\_current\_level');

            $table-\>index('status', 'idx\_students\_status');

            $table-\>index(\['parish\_id', 'status'\], 'idx\_students\_parish\_status');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('students');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_FAMILY\_CONTACTS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('family\_contacts', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('student\_id')-\>constrained('students')-\>onDelete('cascade');

            $table-\>enum('relationship', \['father', 'mother', 'godfather', 'godmother', 'guardian'\]);

            $table-\>string('full\_name', 255);

            $table-\>string('phone', 20);

            $table-\>boolean('whatsapp\_enabled')-\>default(false);

            $table-\>string('email', 255)-\>nullable();

            $table-\>text('address')-\>nullable();

            $table-\>string('ine\_path', 500)-\>nullable();

            $table-\>boolean('is\_primary')-\>default(false);

            $table-\>timestamps();

            

            $table-\>index('relationship', 'idx\_family\_contacts\_relationship');

            $table-\>index('whatsapp\_enabled', 'idx\_family\_contacts\_whatsapp');

            $table-\>index('is\_primary', 'idx\_family\_contacts\_primary');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('family\_contacts');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_ACADEMIC\_LEVELS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('academic\_levels', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('parish\_id')-\>constrained('parishes')-\>onDelete('cascade');

            $table-\>integer('level\_number');

            $table-\>string('name', 100);

            $table-\>string('code', 50);

            $table-\>enum('level\_type', \['kinder', 'process', 'process\_mandatory', 'sacrament'\]);

            $table-\>enum('sacrament\_type', \['first\_communion', 'confirmation'\])-\>nullable();

            $table-\>integer('min\_age')-\>nullable();

            $table-\>integer('max\_age')-\>nullable();

            $table-\>integer('recommended\_age')-\>nullable();

            $table-\>integer('requires\_previous\_level')-\>nullable();

            $table-\>enum('requires\_sacrament\_completion', \['first\_communion', 'confirmation'\])-\>nullable();

            $table-\>decimal('min\_attendance\_percentage', 5, 2)-\>default(80.00);

            $table-\>boolean('is\_active')-\>default(true);

            $table-\>integer('order\_index');

            $table-\>json('configuration')-\>nullable();

            $table-\>timestamps();

            

            $table-\>unique(\['parish\_id', 'level\_number'\], 'uk\_academic\_levels\_parish\_level');

            $table-\>index('level\_type', 'idx\_academic\_levels\_type');

            $table-\>index('is\_active', 'idx\_academic\_levels\_active');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('academic\_levels');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_ENROLLMENTS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('enrollments', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('student\_id')-\>constrained('students')-\>onDelete('cascade');

            $table-\>foreignId('level\_id')-\>constrained('academic\_levels')-\>onDelete('restrict');

            $table-\>integer('academic\_year');

            $table-\>date('enrollment\_date')-\>useCurrent();

            $table-\>enum('status', \['active', 'completed', 'withdrawn', 'transferred'\])-\>default('active');

            $table-\>enum('payment\_status', \['pending', 'paid', 'partial'\])-\>default('pending');

            $table-\>timestamps();

            

            $table-\>unique(\['student\_id', 'level\_id', 'academic\_year'\], 'uk\_enrollments\_student\_level\_year');

            $table-\>index('academic\_year', 'idx\_enrollments\_year');

            $table-\>index('status', 'idx\_enrollments\_status');

            $table-\>index('payment\_status', 'idx\_enrollments\_payment');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('enrollments');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_ATTENDANCE\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('attendance', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('event\_id')-\>constrained('liturgical\_calendar')-\>onDelete('cascade');

            $table-\>foreignId('student\_id')-\>constrained('students')-\>onDelete('cascade');

            $table-\>foreignId('enrollment\_id')-\>nullable()-\>constrained('enrollments')-\>onDelete('set null');

            $table-\>enum('attendance\_status', \['present', 'late', 'absent', 'excused', 'justified'\])-\>default('present');

            $table-\>timestamp('check\_in\_time')-\>nullable();

            $table-\>timestamp('check\_out\_time')-\>nullable();

            $table-\>decimal('points\_earned', 5, 2)-\>default(0.00);

            $table-\>decimal('max\_points', 5, 2)-\>default(10.00);

            $table-\>foreignId('recorded\_by')-\>constrained('users');

            $table-\>timestamp('recorded\_at')-\>useCurrent();

            $table-\>decimal('gps\_lat', 10, 8)-\>nullable();

            $table-\>decimal('gps\_lng', 11, 8)-\>nullable();

            $table-\>string('device\_id', 255)-\>nullable();

            $table-\>boolean('is\_verified')-\>default(false);

            $table-\>text('justification\_reason')-\>nullable();

            $table-\>string('justification\_document\_path', 500)-\>nullable();

            $table-\>foreignId('justified\_by')-\>nullable()-\>constrained('users')-\>onDelete('set null');

            $table-\>timestamp('justified\_at')-\>nullable();

            $table-\>boolean('is\_synced')-\>default(true);

            $table-\>integer('sync\_attempts')-\>default(0);

            $table-\>timestamps();

            

            $table-\>unique(\['event\_id', 'student\_id'\], 'uk\_attendance\_event\_student');

            $table-\>index('attendance\_status', 'idx\_attendance\_status');

            $table-\>index('recorded\_at', 'idx\_attendance\_recorded\_at');

            $table-\>index('is\_synced', 'idx\_attendance\_synced');

            $table-\>index(\['student\_id', 'recorded\_at'\], 'idx\_attendance\_student\_date');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('attendance');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_COMPLIANCE\_RESULTS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('compliance\_results', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('student\_id')-\>constrained('students');

            $table-\>foreignId('parish\_id')-\>constrained('parishes');

            $table-\>integer('academic\_level');

            $table-\>integer('academic\_year');

            $table-\>foreignId('enrollment\_id')-\>nullable()-\>constrained('enrollments')-\>onDelete('set null');

            

            $table-\>decimal('class\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('class\_max\_score', 5, 2)-\>default(100.00);

            $table-\>decimal('mass\_ordinary\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('mass\_ordinary\_max\_score', 5, 2)-\>default(100.00);

            $table-\>decimal('mass\_precept\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('mass\_precept\_max\_score', 5, 2)-\>default(100.00);

            $table-\>decimal('mass\_festivity\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('mass\_festivity\_max\_score', 5, 2)-\>default(100.00);

            $table-\>decimal('holy\_hour\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('holy\_hour\_max\_score', 5, 2)-\>default(100.00);

            $table-\>decimal('retreat\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('retreat\_max\_score', 5, 2)-\>default(100.00);

            $table-\>decimal('other\_score', 5, 2)-\>default(0.00);

            $table-\>decimal('other\_max\_score', 5, 2)-\>default(100.00);

            

            $table-\>decimal('total\_percentage', 5, 2)-\>storedAs(

                'ROUND((

                    (class\_score / NULLIF(class\_max\_score, 0\) \* 30\) \+

                    (mass\_ordinary\_score / NULLIF(mass\_ordinary\_max\_score, 0\) \* 15\) \+

                    (mass\_precept\_score / NULLIF(mass\_precept\_max\_score, 0\) \* 20\) \+

                    (mass\_festivity\_score / NULLIF(mass\_festivity\_max\_score, 0\) \* 10\) \+

                    (holy\_hour\_score / NULLIF(holy\_hour\_max\_score, 0\) \* 10\) \+

                    (retreat\_score / NULLIF(retreat\_max\_score, 0\) \* 15\)

                ), 2)'

            );

            

            $table-\>enum('compliance\_status', \['failed', 'recovery', 'special\_review', 'approved'\])-\>nullable();

            $table-\>boolean('sacrament\_eligible')-\>default(false);

            $table-\>boolean('recovery\_required')-\>default(false);

            $table-\>boolean('recovery\_completed')-\>default(false);

            $table-\>date('recovery\_date')-\>nullable();

            $table-\>decimal('recovery\_score', 5, 2)-\>nullable();

            $table-\>boolean('special\_review\_required')-\>default(false);

            $table-\>boolean('special\_review\_completed')-\>default(false);

            $table-\>date('special\_review\_date')-\>nullable();

            $table-\>foreignId('special\_reviewed\_by')-\>nullable()-\>constrained('users')-\>onDelete('set null');

            $table-\>text('special\_review\_comments')-\>nullable();

            $table-\>boolean('special\_review\_approved')-\>nullable();

            $table-\>timestamp('calculated\_at')-\>useCurrent();

            $table-\>timestamp('finalized\_at')-\>nullable();

            $table-\>foreignId('finalized\_by')-\>nullable()-\>constrained('users')-\>onDelete('set null');

            $table-\>timestamps();

            

            $table-\>unique(\['student\_id', 'academic\_level', 'academic\_year'\], 'uk\_compliance\_student\_level\_year');

            $table-\>index('compliance\_status', 'idx\_compliance\_status');

            $table-\>index('sacrament\_eligible', 'idx\_compliance\_eligible');

            $table-\>index('academic\_year', 'idx\_compliance\_year');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('compliance\_results');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_SACRAMENTS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('sacraments', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('student\_id')-\>constrained('students')-\>onDelete('restrict');

            $table-\>enum('sacrament\_type', \['baptism', 'first\_communion', 'confirmation'\]);

            $table-\>date('sacrament\_date');

            $table-\>foreignId('parish\_id')-\>constrained('parishes')-\>onDelete('restrict');

            $table-\>string('church\_name', 255)-\>nullable();

            $table-\>string('minister\_name', 255)-\>nullable();

            $table-\>string('minister\_title', 100)-\>nullable();

            $table-\>string('certificate\_number', 100)-\>unique()-\>nullable();

            $table-\>string('certificate\_path', 500)-\>nullable();

            $table-\>string('godfather\_name', 255)-\>nullable();

            $table-\>string('godmother\_name', 255)-\>nullable();

            $table-\>text('notes')-\>nullable();

            $table-\>timestamps();

            

            $table-\>index('sacrament\_type', 'idx\_sacraments\_type');

            $table-\>index('sacrament\_date', 'idx\_sacraments\_date');

            $table-\>index(\['student\_id', 'sacrament\_type'\], 'idx\_sacraments\_student\_type');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('sacraments');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_TRANSACTIONS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('transactions', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('parish\_id')-\>constrained('parishes')-\>onDelete('cascade');

            $table-\>foreignId('concept\_id')-\>constrained('financial\_concepts')-\>onDelete('restrict');

            $table-\>foreignId('student\_id')-\>nullable()-\>constrained('students')-\>onDelete('set null');

            $table-\>decimal('amount', 10, 2);

            $table-\>enum('type', \['income', 'expense'\]);

            $table-\>enum('payment\_method', \['cash', 'transfer', 'card'\])-\>nullable();

            $table-\>text('description')-\>nullable();

            $table-\>string('receipt\_number', 100)-\>unique()-\>nullable();

            $table-\>string('receipt\_path', 500)-\>nullable();

            $table-\>foreignId('recorded\_by')-\>constrained('users');

            $table-\>timestamp('recorded\_at')-\>useCurrent();

            $table-\>string('fiscal\_folio', 100)-\>nullable();

            $table-\>timestamps();

            

            $table-\>index('type', 'idx\_transactions\_type');

            $table-\>index('recorded\_at', 'idx\_transactions\_recorded\_at');

            $table-\>index(\['parish\_id', 'recorded\_at'\], 'idx\_transactions\_parish\_date');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('transactions');

    }

};

## EJEMPLO DE MIGRACIÓN CREATE\_AUDIT\_LOGS\_TABLE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::create('audit\_logs', function (Blueprint $table) {

            $table-\>id();

            $table-\>foreignId('parish\_id')-\>nullable()-\>constrained('parishes')-\>onDelete('set null');

            $table-\>foreignId('user\_id')-\>nullable()-\>constrained('users')-\>onDelete('set null');

            $table-\>string('action', 100);

            $table-\>string('table\_name', 100);

            $table-\>unsignedBigInteger('record\_id')-\>nullable();

            $table-\>json('old\_values')-\>nullable();

            $table-\>json('new\_values')-\>nullable();

            $table-\>string('ip\_address', 45)-\>nullable();

            $table-\>text('user\_agent')-\>nullable();

            $table-\>timestamp('created\_at')-\>useCurrent();

            

            $table-\>index('action', 'idx\_audit\_logs\_action');

            $table-\>index('table\_name', 'idx\_audit\_logs\_table');

            $table-\>index('created\_at', 'idx\_audit\_logs\_created\_at');

            $table-\>index(\['user\_id', 'created\_at'\], 'idx\_audit\_logs\_user\_date');

            $table-\>engine \= 'InnoDB';

            $table-\>charset \= 'utf8mb4';

            $table-\>collation \= 'utf8mb4\_unicode\_ci';

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('audit\_logs');

    }

};

## EJEMPLO DE MIGRACIÓN DE FOREIGN KEYS SEPARADA

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::table('documents', function (Blueprint $table) {

            $table-\>foreignId('uploaded\_by')-\>constrained('users');

            $table-\>foreignId('verified\_by')-\>nullable()-\>constrained('users')-\>onDelete('set null');

        });

        

        Schema::table('liturgical\_calendar', function (Blueprint $table) {

            $table-\>foreignId('created\_by')-\>constrained('users');

            $table-\>foreignId('updated\_by')-\>nullable()-\>constrained('users')-\>onDelete('set null');

        });

    }

    public function down(): void

    {

        Schema::table('documents', function (Blueprint $table) {

            $table-\>dropForeign(\['uploaded\_by'\]);

            $table-\>dropForeign(\['verified\_by'\]);

        });

        

        Schema::table('liturgical\_calendar', function (Blueprint $table) {

            $table-\>dropForeign(\['created\_by'\]);

            $table-\>dropForeign(\['updated\_by'\]);

        });

    }

};

## EJEMPLO DE MIGRACIÓN DE MODIFICACIÓN DE TABLA EXISTENTE

\<?php

use Illuminate\\Database\\Migrations\\Migration;

use Illuminate\\Database\\Schema\\Blueprint;

use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration

{

    public function up(): void

    {

        Schema::table('students', function (Blueprint $table) {

            $table-\>string('qr\_code', 255)-\>unique()-\>change();

            $table-\>index('qr\_code', 'idx\_students\_qr\_code');

        });

    }

    public function down(): void

    {

        Schema::table('students', function (Blueprint $table) {

            $table-\>dropIndex('idx\_students\_qr\_code');

            $table-\>string('qr\_code', 255)-\>change();

        });

    }

};

## COMANDOS DE MIGRACIÓN DE LARAVEL

El comando php artisan migrate ejecuta todas las migraciones pendientes en orden de timestamp actualizando tabla migrations de seguimiento. El comando php artisan migrate:status muestra estado de todas las migraciones indicando cuáles están ejecutadas o pendientes. El comando php artisan migrate:rollback revierte la última tanda de migraciones ejecutando método down de cada archivo. El comando php artisan migrate:reset revierte todas las migraciones ejecutadas dejando base de datos vacía. El comando php artisan migrate:refresh ejecuta rollback completo seguido de migrate para reinicio total de base de datos. El comando php artisan migrate:fresh elimina todas las tablas mediante drop y ejecuta migrate desde cero más rápido que refresh. El comando php artisan migrate:fresh \--seed elimina tablas, ejecuta migraciones y corre seeders para datos iniciales. El comando php artisan migrate:install crea tabla migrations si no existe en base de datos nueva. El comando php artisan make:migration create\_name\_table genera archivo de migración nuevo con timestamp actual. El comando php artisan make:migration add\_column\_to\_table \--table=nombre genera migración de modificación de tabla existente. El comando php artisan migrate \--force ejecuta migraciones en producción sin confirmación interactiva requerida en deploy automatizado. El comando php artisan migrate \--pretend muestra queries SQL que se ejecutarían sin aplicar cambios reales para revisión previa.

## MEJORES PRÁCTICAS DE MIGRACIONES

Las migraciones deben ser idempotentes pudiendo ejecutarse múltiples veces sin errores mediante verificación de existencia antes de crear. Las migraciones deben ser reversibles implementando método down completo que revierta todos los cambios del método up. Las migraciones no deben contener lógica de negocio solo definición de esquema de base de datos. Las migraciones deben usar tipos de datos específicos de MySQL evitando genéricos que puedan variar entre motores. Las migraciones deben definir explícitamente engine charset y collation en cada tabla para consistencia. Las migraciones deben crear índices en columnas usadas frecuentemente en WHERE JOIN y ORDER BY. Las migraciones deben usar foreign keys con nombres explícitos para identificación clara en errores. Las migraciones deben evitar datos hardcodeados usando seeders separados para datos iniciales. Las migraciones deben probarse en ambiente de staging antes de producción validando rollback. Las migraciones deben documentarse con comentarios en cambios no obvios o complejos. Las migraciones no deben modificarse después de ejecutarse en producción creando nueva migración para cambios adicionales. Las migraciones deben agruparse lógicamente por módulo facilitando rollback selectivo si es necesario.

## ESTRATEGIA DE MIGRACIÓN EN PRODUCCIÓN

Antes de ejecutar migraciones en producción se debe crear backup completo de base de datos mediante mysqldump con opción single-transaction para consistencia. Se debe poner aplicación en modo mantenimiento mediante php artisan down previniendo acceso de usuarios durante migración. Se debe ejecutar migración en ventana de mantenimiento programada (Domingos 2-4 AM) minimizando impacto. Se debe verificar estado de migración mediante php artisan migrate:status confirmando todas completadas sin errores. Se debe probar funcionalidad crítica manualmente validando que cambios aplicaron correctamente. Se debe restaurar aplicación mediante php artisan up solo después de confirmación de éxito. Se debe monitorear logs de aplicación y base de datos durante primeras 24 horas detectando errores relacionados con migración. Se debe tener plan de rollback documentado ejecutando php artisan migrate:rollback si hay errores críticos. Se debe comunicar a stakeholders antes y después de migración confirmando ventana y completación.

## ESTRATEGIA DE MIGRACIÓN PARA MULTI-TENANT

Las migraciones se ejecutan una sola vez creando esquema compartido para todas las parroquias en misma base de datos. Los datos seed de configuración base (niveles académicos 0-9) se insertan para cada parroquia nueva automáticamente mediante evento o observer. Las migraciones que agregan columnas new afectan todas las parroquias simultáneamente asegurando consistencia de esquema. Las migraciones que modifican datos deben filtrar por parish\_id para no afectar parroquias no objetivo. Las migraciones de foreign keys deben considerar que parish\_id puede ser null para super\_admin en tabla users. Las migraciones de índices deben incluir parish\_id como primera columna para optimización de consultas multi-tenant.

## SOLUCIÓN DE PROBLEMAS COMUNES

Error de foreign key constraint failed se resuelve verificando que tabla padre existe antes de crear hijo y que tipos de datos coinciden exactamente. Error de duplicate entry se resuelve verificando que migración no se ejecutó previamente mediante tabla migrations. Error de max key length se resuelve usando utf8mb4 con prefix length en índices de columnas varchar largas. Error de timestamp default se resuelve configurando MySQL con explicit\_defaults\_for\_timestamp habilitado. Error de migration not found se resuelve ejecutando composer dump-autoload para regenerar autoload de clases. Error de connection refused se resuelve verificando configuración de base de datos en archivo .env. Error de syntax en stored column se resuelve probando expresión SQL directamente en MySQL antes de migración. Error de rollback failed se resuelve implementando down completo y reversible en cada migración.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de guía de migraciones para proyecto SIGC describiendo estructura, convenciones, orden de ejecución, ejemplos de código para 17 tablas principales, comandos de Laravel, mejores prácticas y estrategia de migración en producción para MySQL 8.0 con Laravel 11\.  
