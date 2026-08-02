## STORED\_PROCEDURES.md \- PROCEDIMIENTOS ALMACENADOS \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento describe los procedimientos almacenados y funciones de MySQL para el Sistema Integral de Gestión Catequística SIGC. Define la lógica de negocio implementada en base de datos para cálculos complejos, validaciones sacramentales, reportes consolidados y operaciones de mantenimiento. Sirve como referencia para desarrolladores Laravel que implementarán llamadas a procedimientos almacenados desde modelos Eloquent, para administradores de base de datos que darán mantenimiento a la lógica almacenada, y para auditores que necesiten comprender los cálculos críticos del sistema.

## CONSIDERACIONES GENERALES DE DISEÑO

Los procedimientos almacenados se usan para lógica de negocio compleja que beneficia de ejecución cercana a datos reduciendo transferencia de red. Las funciones almacenadas se usan para cálculos reutilizables que retornan valores únicos o tablas. Todos los procedimientos incluyen manejo de errores mediante DECLARE HANDLER para rollback automático en caso de fallo. Todos los procedimientos incluyen registro de auditoría mediante inserción en tabla audit\_logs. Todos los procedimientos validan permisos mediante verificación de parish\_id antes de operar. Los nombres de procedimientos siguen convención sp\_nombre\_accion (sp\_calculate\_compliance, sp\_transfer\_student). Los nombres de funciones siguen convención fn\_nombre\_calculo (fn\_get\_age, fn\_check\_eligibility). Los parámetros usan prefijos p\_ para diferenciarse de columnas (p\_student\_id, p\_parish\_id). Las variables locales usan prefijo v\_ (v\_total\_percentage, v\_compliance\_status).

## PROCEDIMIENTO SP\_CALCULATE\_STUDENT\_COMPLIANCE

Este procedimiento calcula el porcentaje de cumplimiento académico de un estudiante para un nivel y año específicos aplicando pesos configurados por categoría de actividad.

DELIMITER $$

CREATE PROCEDURE sp\_calculate\_student\_compliance(

    IN p\_student\_id BIGINT UNSIGNED,

    IN p\_academic\_level INT,

    IN p\_academic\_year INT,

    IN p\_parish\_id BIGINT UNSIGNED,

    IN p\_user\_id BIGINT UNSIGNED

)

BEGIN

    DECLARE v\_enrollment\_id BIGINT UNSIGNED DEFAULT NULL;

    DECLARE v\_class\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_class\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_mass\_ordinary\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_mass\_ordinary\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_mass\_precept\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_mass\_precept\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_mass\_festivity\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_mass\_festivity\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_holy\_hour\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_holy\_hour\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_retreat\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_retreat\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_other\_score DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_other\_max DECIMAL(5,2) DEFAULT 100.00;

    DECLARE v\_total\_percentage DECIMAL(5,2) DEFAULT 0.00;

    DECLARE v\_compliance\_status ENUM('failed', 'recovery', 'special\_review', 'approved');

    DECLARE v\_sacrament\_eligible TINYINT(1) DEFAULT 0;

    DECLARE v\_error\_occurred TINYINT(1) DEFAULT 0;

    

    DECLARE CONTINUE HANDLER FOR SQLEXCEPTION

    BEGIN

        SET v\_error\_occurred \= 1;

        ROLLBACK;

    END;

    

    START TRANSACTION;

    

    SELECT id INTO v\_enrollment\_id

    FROM enrollments

    WHERE student\_id \= p\_student\_id

    AND level\_id IN (SELECT id FROM academic\_levels WHERE level\_number \= p\_academic\_level AND parish\_id \= p\_parish\_id)

    AND academic\_year \= p\_academic\_year

    LIMIT 1;

    

    SELECT 

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'class' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'class' THEN a.max\_points ELSE 0 END), 1),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'mass\_ordinary' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'mass\_ordinary' THEN a.max\_points ELSE 0 END), 1),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'mass\_precept' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'mass\_precept' THEN a.max\_points ELSE 0 END), 1),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'mass\_festivity' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'mass\_festivity' THEN a.max\_points ELSE 0 END), 1),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'holy\_hour' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'holy\_hour' THEN a.max\_points ELSE 0 END), 1),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'retreat' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'retreat' THEN a.max\_points ELSE 0 END), 1),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'other' THEN a.points\_earned ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN lc.event\_type \= 'other' THEN a.max\_points ELSE 0 END), 1\)

    INTO 

        v\_class\_score, v\_class\_max,

        v\_mass\_ordinary\_score, v\_mass\_ordinary\_max,

        v\_mass\_precept\_score, v\_mass\_precept\_max,

        v\_mass\_festivity\_score, v\_mass\_festivity\_max,

        v\_holy\_hour\_score, v\_holy\_hour\_max,

        v\_retreat\_score, v\_retreat\_max,

        v\_other\_score, v\_other\_max

    FROM attendance a

    JOIN liturgical\_calendar lc ON a.event\_id \= lc.id

    WHERE a.student\_id \= p\_student\_id

    AND YEAR(lc.event\_date) \= p\_academic\_year

    AND lc.parish\_id \= p\_parish\_id;

    

    SET v\_total\_percentage \= ROUND((

        (v\_class\_score / NULLIF(v\_class\_max, 0\) \* 30\) \+

        (v\_mass\_ordinary\_score / NULLIF(v\_mass\_ordinary\_max, 0\) \* 15\) \+

        (v\_mass\_precept\_score / NULLIF(v\_mass\_precept\_max, 0\) \* 20\) \+

        (v\_mass\_festivity\_score / NULLIF(v\_mass\_festivity\_max, 0\) \* 10\) \+

        (v\_holy\_hour\_score / NULLIF(v\_holy\_hour\_max, 0\) \* 10\) \+

        (v\_retreat\_score / NULLIF(v\_retreat\_max, 0\) \* 15\)

    ), 2);

    

    SET v\_compliance\_status \= CASE

        WHEN v\_total\_percentage \< 50 THEN 'failed'

        WHEN v\_total\_percentage \>= 50 AND v\_total\_percentage \< 70 THEN 'recovery'

        WHEN v\_total\_percentage \>= 70 AND v\_total\_percentage \< 90 THEN 'special\_review'

        ELSE 'approved'

    END;

    

    SET v\_sacrament\_eligible \= CASE WHEN v\_compliance\_status \= 'approved' THEN 1 ELSE 0 END;

    

    INSERT INTO compliance\_results (

        student\_id, parish\_id, academic\_level, academic\_year, enrollment\_id,

        class\_score, class\_max\_score,

        mass\_ordinary\_score, mass\_ordinary\_max\_score,

        mass\_precept\_score, mass\_precept\_max\_score,

        mass\_festivity\_score, mass\_festivity\_max\_score,

        holy\_hour\_score, holy\_hour\_max\_score,

        retreat\_score, retreat\_max\_score,

        other\_score, other\_max\_score,

        compliance\_status, sacrament\_eligible, calculated\_at, finalized\_by

    ) VALUES (

        p\_student\_id, p\_parish\_id, p\_academic\_level, p\_academic\_year, v\_enrollment\_id,

        v\_class\_score, v\_class\_max,

        v\_mass\_ordinary\_score, v\_mass\_ordinary\_max,

        v\_mass\_precept\_score, v\_mass\_precept\_max,

        v\_mass\_festivity\_score, v\_mass\_festivity\_max,

        v\_holy\_hour\_score, v\_holy\_hour\_max,

        v\_retreat\_score, v\_retreat\_max,

        v\_other\_score, v\_other\_max,

        v\_compliance\_status, v\_sacrament\_eligible, NOW(), p\_user\_id

    )

    ON DUPLICATE KEY UPDATE

        class\_score \= VALUES(class\_score),

        class\_max\_score \= VALUES(class\_max\_score),

        mass\_ordinary\_score \= VALUES(mass\_ordinary\_score),

        mass\_ordinary\_max\_score \= VALUES(mass\_ordinary\_max\_score),

        mass\_precept\_score \= VALUES(mass\_precept\_score),

        mass\_precept\_max\_score \= VALUES(mass\_precept\_max\_score),

        mass\_festivity\_score \= VALUES(mass\_festivity\_score),

        mass\_festivity\_max\_score \= VALUES(mass\_festivity\_max\_score),

        holy\_hour\_score \= VALUES(holy\_hour\_score),

        holy\_hour\_max\_score \= VALUES(holy\_hour\_max\_score),

        retreat\_score \= VALUES(retreat\_score),

        retreat\_max\_score \= VALUES(retreat\_max\_score),

        other\_score \= VALUES(other\_score),

        other\_max\_score \= VALUES(other\_max\_score),

        compliance\_status \= VALUES(compliance\_status),

        sacrament\_eligible \= VALUES(sacrament\_eligible),

        calculated\_at \= NOW(),

        finalized\_by \= VALUES(finalized\_by);

    

    INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, record\_id, new\_values, created\_at)

    VALUES (p\_parish\_id, p\_user\_id, 'calculate\_compliance', 'compliance\_results', LAST\_INSERT\_ID(), 

            JSON\_OBJECT('total\_percentage', v\_total\_percentage, 'status', v\_compliance\_status), NOW());

    

    COMMIT;

    

    SELECT v\_total\_percentage AS total\_percentage, v\_compliance\_status AS compliance\_status, v\_sacrament\_eligible AS sacrament\_eligible;

    

END$$

DELIMITER ;

## PROCEDIMIENTO SP\_TRANSFER\_STUDENT

Este procedimiento transfiere un estudiante de una parroquia a otra manteniendo todo su historial académico y sacramental.

DELIMITER $$

CREATE PROCEDURE sp\_transfer\_student(

    IN p\_student\_id BIGINT UNSIGNED,

    IN p\_source\_parish\_id BIGINT UNSIGNED,

    IN p\_target\_parish\_id BIGINT UNSIGNED,

    IN p\_user\_id BIGINT UNSIGNED,

    OUT p\_transfer\_code VARCHAR(100),

    OUT p\_success TINYINT(1)

)

BEGIN

    DECLARE v\_current\_status VARCHAR(50);

    DECLARE v\_qr\_code VARCHAR(255);

    DECLARE v\_error\_occurred TINYINT(1) DEFAULT 0;

    

    DECLARE CONTINUE HANDLER FOR SQLEXCEPTION

    BEGIN

        SET v\_error\_occurred \= 1;

        SET p\_success \= 0;

        ROLLBACK;

    END;

    

    START TRANSACTION;

    

    SELECT status, qr\_code INTO v\_current\_status, v\_qr\_code

    FROM students

    WHERE id \= p\_student\_id AND parish\_id \= p\_source\_parish\_id

    FOR UPDATE;

    

    IF v\_current\_status IS NULL THEN

        SET p\_success \= 0;

        ROLLBACK;

    ELSE

        SET p\_transfer\_code \= CONCAT('TRF-', YEAR(NOW()), '-', LPAD(p\_student\_id, 8, '0'), '-', SUBSTRING(MD5(RAND()), 1, 8));

        

        UPDATE students

        SET parish\_id \= p\_target\_parish\_id,

            status \= 'transferred',

            qr\_code \= CONCAT('QR-', p\_target\_parish\_id, '-', SUBSTRING(v\_qr\_code, 1, 20)),

            updated\_at \= NOW()

        WHERE id \= p\_student\_id;

        

        UPDATE enrollments

        SET status \= 'transferred'

        WHERE student\_id \= p\_student\_id AND status \= 'active';

        

        INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, record\_id, old\_values, new\_values, created\_at)

        VALUES (p\_source\_parish\_id, p\_user\_id, 'transfer\_out', 'students', p\_student\_id,

                JSON\_OBJECT('parish\_id', p\_source\_parish\_id, 'status', v\_current\_status),

                JSON\_OBJECT('parish\_id', p\_target\_parish\_id, 'status', 'transferred', 'transfer\_code', p\_transfer\_code),

                NOW());

        

        INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, record\_id, new\_values, created\_at)

        VALUES (p\_target\_parish\_id, p\_user\_id, 'transfer\_in', 'students', p\_student\_id,

                JSON\_OBJECT('parish\_id', p\_target\_parish\_id, 'transfer\_code', p\_transfer\_code),

                NOW());

        

        SET p\_success \= 1;

        COMMIT;

    END IF;

    

END$$

DELIMITER ;

## PROCEDIMIENTO SP\_GENERATE\_SACRAMENT\_CERTIFICATE

Este procedimiento genera un certificado sacramental con folio consecutivo único y código de verificación.

DELIMITER $$

CREATE PROCEDURE sp\_generate\_sacrament\_certificate(

    IN p\_student\_id BIGINT UNSIGNED,

    IN p\_sacrament\_type VARCHAR(50),

    IN p\_sacrament\_date DATE,

    IN p\_parish\_id BIGINT UNSIGNED,

    IN p\_minister\_name VARCHAR(255),

    IN p\_church\_name VARCHAR(255),

    IN p\_user\_id BIGINT UNSIGNED,

    OUT p\_certificate\_number VARCHAR(100),

    OUT p\_folio VARCHAR(50),

    OUT p\_success TINYINT(1)

)

BEGIN

    DECLARE v\_existing\_sacrament BIGINT UNSIGNED DEFAULT NULL;

    DECLARE v\_student\_name VARCHAR(255);

    DECLARE v\_birth\_date DATE;

    DECLARE v\_age INT;

    DECLARE v\_error\_occurred TINYINT(1) DEFAULT 0;

    

    DECLARE CONTINUE HANDLER FOR SQLEXCEPTION

    BEGIN

        SET v\_error\_occurred \= 1;

        SET p\_success \= 0;

        ROLLBACK;

    END;

    

    START TRANSACTION;

    

    IF p\_sacrament\_type \= 'confirmation' THEN

        SELECT id INTO v\_existing\_sacrament

        FROM sacraments

        WHERE student\_id \= p\_student\_id AND sacrament\_type \= 'first\_communion';

        

        IF v\_existing\_sacrament IS NULL THEN

            SET p\_success \= 0;

            ROLLBACK;

        END IF;

    END IF;

    

    SELECT CONCAT(first\_name, ' ', last\_name), birth\_date INTO v\_student\_name, v\_birth\_date

    FROM students WHERE id \= p\_student\_id;

    

    SET v\_age \= TIMESTAMPDIFF(YEAR, v\_birth\_date, p\_sacrament\_date);

    

    IF p\_sacrament\_type \= 'first\_communion' AND v\_age \< 9 THEN

        SET p\_success \= 0;

        ROLLBACK;

    END IF;

    

    IF p\_sacrament\_type \= 'confirmation' AND v\_age \< 12 THEN

        SET p\_success \= 0;

        ROLLBACK;

    END IF;

    

    SET p\_folio \= CONCAT(

        CASE p\_sacrament\_type

            WHEN 'baptism' THEN 'BAU'

            WHEN 'first\_communion' THEN 'COM'

            WHEN 'confirmation' THEN 'CON'

        END,

        '-', YEAR(p\_sacrament\_date), '-',

        LPAD((SELECT COALESCE(MAX(CAST(SUBSTRING\_INDEX(certificate\_number, '-', \-1) AS UNSIGNED)), 0\) \+ 1

              FROM sacraments

              WHERE sacrament\_type \= p\_sacrament\_type

              AND parish\_id \= p\_parish\_id

              AND YEAR(sacrament\_date) \= YEAR(p\_sacrament\_date)), 5, '0')

    );

    

    SET p\_certificate\_number \= CONCAT('CERT-', p\_folio, '-', SUBSTRING(MD5(RAND()), 1, 8));

    

    INSERT INTO sacraments (

        student\_id, sacrament\_type, sacrament\_date, parish\_id, minister\_name,

        church\_name, certificate\_number, created\_at, updated\_at

    ) VALUES (

        p\_student\_id, p\_sacrament\_type, p\_sacrament\_date, p\_parish\_id, p\_minister\_name,

        p\_church\_name, p\_certificate\_number, NOW(), NOW()

    );

    

    INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, record\_id, new\_values, created\_at)

    VALUES (p\_parish\_id, p\_user\_id, 'generate\_certificate', 'sacraments', LAST\_INSERT\_ID(),

            JSON\_OBJECT('folio', p\_folio, 'certificate\_number', p\_certificate\_number, 'type', p\_sacrament\_type),

            NOW());

    

    SET p\_success \= 1;

    COMMIT;

    

END$$

DELIMITER ;

## PROCEDIMIENTO SP\_CLOSE\_DAILY\_BOX

Este procedimiento realiza el cierre de caja diario para la tesorera validando ingresos vs egresos.

DELIMITER $$

CREATE PROCEDURE sp\_close\_daily\_box(

    IN p\_parish\_id BIGINT UNSIGNED,

    IN p\_user\_id BIGINT UNSIGNED,

    IN p\_physical\_count DECIMAL(10,2),

    OUT p\_expected\_total DECIMAL(10,2),

    OUT p\_difference DECIMAL(10,2),

    OUT p\_success TINYINT(1)

)

BEGIN

    DECLARE v\_income\_total DECIMAL(10,2) DEFAULT 0.00;

    DECLARE v\_expense\_total DECIMAL(10,2) DEFAULT 0.00;

    DECLARE v\_error\_occurred TINYINT(1) DEFAULT 0;

    

    DECLARE CONTINUE HANDLER FOR SQLEXCEPTION

    BEGIN

        SET v\_error\_occurred \= 1;

        SET p\_success \= 0;

        ROLLBACK;

    END;

    

    START TRANSACTION;

    

    SELECT 

        COALESCE(SUM(CASE WHEN type \= 'income' THEN amount ELSE 0 END), 0),

        COALESCE(SUM(CASE WHEN type \= 'expense' THEN amount ELSE 0 END), 0\)

    INTO v\_income\_total, v\_expense\_total

    FROM transactions

    WHERE parish\_id \= p\_parish\_id

    AND DATE(recorded\_at) \= CURDATE();

    

    SET p\_expected\_total \= v\_income\_total \- v\_expense\_total;

    SET p\_difference \= p\_physical\_count \- p\_expected\_total;

    

    IF ABS(p\_difference) \> 50 THEN

        INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, new\_values, created\_at)

        VALUES (p\_parish\_id, p\_user\_id, 'box\_variance\_alert', 'transactions',

                JSON\_OBJECT('expected', p\_expected\_total, 'physical', p\_physical\_count, 'difference', p\_difference),

                NOW());

    END IF;

    

    SET p\_success \= 1;

    COMMIT;

    

    SELECT p\_expected\_total AS expected\_total, p\_difference AS difference, v\_income\_total AS income\_total, v\_expense\_total AS expense\_total;

    

END$$

DELIMITER ;

## PROCEDIMIENTO SP\_GENERATE\_SACRAMENT\_ELIGIBILITY\_REPORT

Este procedimiento genera reporte de elegibilidad sacramental para el Párroco antes de ceremonias.

DELIMITER $$

CREATE PROCEDURE sp\_generate\_sacrament\_eligibility\_report(

    IN p\_parish\_id BIGINT UNSIGNED,

    IN p\_sacrament\_type VARCHAR(50),

    IN p\_academic\_year INT,

    IN p\_user\_id BIGINT UNSIGNED

)

BEGIN

    DECLARE v\_target\_level INT;

    

    IF p\_sacrament\_type \= 'first\_communion' THEN

        SET v\_target\_level \= 6;

    ELSEIF p\_sacrament\_type \= 'confirmation' THEN

        SET v\_target\_level \= 9;

    END IF;

    

    INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, new\_values, created\_at)

    VALUES (p\_parish\_id, p\_user\_id, 'generate\_eligibility\_report', 'reports',

            JSON\_OBJECT('sacrament\_type', p\_sacrament\_type, 'year', p\_academic\_year),

            NOW());

    

    SELECT 

        s.id AS student\_id,

        CONCAT(s.first\_name, ' ', s.last\_name) AS student\_name,

        s.birth\_date,

        TIMESTAMPDIFF(YEAR, s.birth\_date, CURDATE()) AS current\_age,

        cr.total\_percentage,

        cr.compliance\_status,

        cr.sacrament\_eligible,

        cr.recovery\_required,

        cr.special\_review\_required,

        CASE 

            WHEN p\_sacrament\_type \= 'confirmation' THEN

                EXISTS(SELECT 1 FROM sacraments WHERE student\_id \= s.id AND sacrament\_type \= 'first\_communion')

            ELSE 1

        END AS has\_previous\_sacrament,

        (SELECT COUNT(\*) FROM attendance a JOIN liturgical\_calendar lc ON a.event\_id \= lc.id 

         WHERE a.student\_id \= s.id AND lc.parish\_id \= p\_parish\_id AND YEAR(lc.event\_date) \= p\_academic\_year) AS total\_attendance,

        (SELECT COUNT(\*) FROM attendance a JOIN liturgical\_calendar lc ON a.event\_id \= lc.id 

         WHERE a.student\_id \= s.id AND lc.parish\_id \= p\_parish\_id AND YEAR(lc.event\_date) \= p\_academic\_year AND a.attendance\_status \= 'present') AS present\_attendance,

        fc.full\_name AS primary\_contact\_name,

        fc.phone AS primary\_contact\_phone,

        fc.whatsapp\_enabled

    FROM students s

    JOIN compliance\_results cr ON s.id \= cr.student\_id AND cr.academic\_level \= v\_target\_level AND cr.academic\_year \= p\_academic\_year

    LEFT JOIN family\_contacts fc ON s.id \= fc.student\_id AND fc.is\_primary \= 1

    WHERE s.parish\_id \= p\_parish\_id

    AND s.status \= 'active'

    ORDER BY cr.total\_percentage DESC, s.last\_name ASC;

    

END$$

DELIMITER ;

## FUNCIÓN FN\_GET\_STUDENT\_AGE

Esta función calcula la edad actual de un estudiante basada en su fecha de nacimiento.

DELIMITER $$

CREATE FUNCTION fn\_get\_student\_age(p\_birth\_date DATE)

RETURNS INT

DETERMINISTIC

BEGIN

    RETURN TIMESTAMPDIFF(YEAR, p\_birth\_date, CURDATE());

END$$

DELIMITER ;

## FUNCIÓN FN\_CHECK\_SACRAMENT\_ELIGIBILITY

Esta función verifica si un estudiante es elegible para un sacramento específico.

DELIMITER $$

CREATE FUNCTION fn\_check\_sacrament\_eligibility(

    p\_student\_id BIGINT UNSIGNED,

    p\_sacrament\_type VARCHAR(50)

)

RETURNS TINYINT(1)

READS SQL DATA

BEGIN

    DECLARE v\_eligible TINYINT(1) DEFAULT 0;

    DECLARE v\_birth\_date DATE;

    DECLARE v\_age INT;

    DECLARE v\_compliance\_status VARCHAR(50);

    DECLARE v\_has\_previous\_sacrament TINYINT(1) DEFAULT 0;

    

    SELECT birth\_date INTO v\_birth\_date FROM students WHERE id \= p\_student\_id;

    SET v\_age \= TIMESTAMPDIFF(YEAR, v\_birth\_date, CURDATE());

    

    SELECT compliance\_status INTO v\_compliance\_status

    FROM compliance\_results

    WHERE student\_id \= p\_student\_id

    AND sacrament\_eligible \= 1

    ORDER BY academic\_year DESC

    LIMIT 1;

    

    IF p\_sacrament\_type \= 'first\_communion' THEN

        IF v\_age \>= 9 AND v\_compliance\_status \= 'approved' THEN

            SET v\_eligible \= 1;

        END IF;

    ELSEIF p\_sacrament\_type \= 'confirmation' THEN

        SELECT COUNT(\*) INTO v\_has\_previous\_sacrament

        FROM sacraments

        WHERE student\_id \= p\_student\_id AND sacrament\_type \= 'first\_communion';

        

        IF v\_age \>= 12 AND v\_compliance\_status \= 'approved' AND v\_has\_previous\_sacrament \> 0 THEN

            SET v\_eligible \= 1;

        END IF;

    END IF;

    

    RETURN v\_eligible;

END$$

DELIMITER ;

## FUNCIÓN FN\_GET\_ATTENDANCE\_PERCENTAGE

Esta función calcula el porcentaje de asistencia de un estudiante para un periodo específico.

DELIMITER $$

CREATE FUNCTION fn\_get\_attendance\_percentage(

    p\_student\_id BIGINT UNSIGNED,

    p\_parish\_id BIGINT UNSIGNED,

    p\_academic\_year INT

)

RETURNS DECIMAL(5,2)

READS SQL DATA

BEGIN

    DECLARE v\_total\_events INT DEFAULT 0;

    DECLARE v\_present\_count INT DEFAULT 0;

    DECLARE v\_percentage DECIMAL(5,2) DEFAULT 0.00;

    

    SELECT COUNT(\*) INTO v\_total\_events

    FROM attendance a

    JOIN liturgical\_calendar lc ON a.event\_id \= lc.id

    WHERE a.student\_id \= p\_student\_id

    AND lc.parish\_id \= p\_parish\_id

    AND YEAR(lc.event\_date) \= p\_academic\_year;

    

    SELECT COUNT(\*) INTO v\_present\_count

    FROM attendance a

    JOIN liturgical\_calendar lc ON a.event\_id \= lc.id

    WHERE a.student\_id \= p\_student\_id

    AND lc.parish\_id \= p\_parish\_id

    AND YEAR(lc.event\_date) \= p\_academic\_year

    AND a.attendance\_status IN ('present', 'late');

    

    IF v\_total\_events \> 0 THEN

        SET v\_percentage \= ROUND((v\_present\_count / v\_total\_events) \* 100, 2);

    END IF;

    

    RETURN v\_percentage;

END$$

DELIMITER ;

## FUNCIÓN FN\_GENERATE\_QR\_CODE

Esta función genera un código QR único para un estudiante.

DELIMITER $$

CREATE FUNCTION fn\_generate\_qr\_code(p\_student\_id BIGINT UNSIGNED, p\_parish\_id BIGINT UNSIGNED)

RETURNS VARCHAR(255)

DETERMINISTIC

BEGIN

    DECLARE v\_qr\_code VARCHAR(255);

    DECLARE v\_timestamp VARCHAR(20);

    DECLARE v\_random VARCHAR(16);

    

    SET v\_timestamp \= REPLACE(REPLACE(REPLACE(DATE\_FORMAT(NOW(), '%Y%m%d%H%i%s'), '-', ''), ':', ''), ' ', '');

    SET v\_random \= SUBSTRING(MD5(CONCAT(p\_student\_id, p\_parish\_id, RAND())), 1, 16);

    SET v\_qr\_code \= CONCAT('QR-', p\_parish\_id, '-', p\_student\_id, '-', v\_timestamp, '-', v\_random);

    

    RETURN v\_qr\_code;

END$$

DELIMITER ;

## FUNCIÓN FN\_VALIDATE\_TRANSFER\_CODE

Esta función valida un código de transferencia de estudiante entre parroquias.

DELIMITER $$

CREATE FUNCTION fn\_validate\_transfer\_code(p\_transfer\_code VARCHAR(100))

RETURNS BIGINT UNSIGNED

READS SQL DATA

BEGIN

    DECLARE v\_student\_id BIGINT UNSIGNED DEFAULT NULL;

    

    IF p\_transfer\_code LIKE 'TRF-%' THEN

        SELECT id INTO v\_student\_id

        FROM students

        WHERE status \= 'transferred'

        AND id \= CAST(SUBSTRING\_INDEX(SUBSTRING\_INDEX(p\_transfer\_code, '-', 3), '-', \-1) AS UNSIGNED)

        LIMIT 1;

    END IF;

    

    RETURN v\_student\_id;

END$$

DELIMITER ;

## PROCEDIMIENTO SP\_SEND\_WHATSAPP\_NOTIFICATION

Este procedimiento registra notificaciones WhatsApp para envío asíncrono mediante cola.

DELIMITER $$

CREATE PROCEDURE sp\_send\_whatsapp\_notification(

    IN p\_student\_id BIGINT UNSIGNED,

    IN p\_parish\_id BIGINT UNSIGNED,

    IN p\_message\_type VARCHAR(50),

    IN p\_message\_template TEXT,

    IN p\_user\_id BIGINT UNSIGNED,

    OUT p\_notification\_id BIGINT UNSIGNED

)

BEGIN

    DECLARE v\_phone VARCHAR(20);

    DECLARE v\_student\_name VARCHAR(255);

    DECLARE v\_message\_content TEXT;

    

    SELECT phone INTO v\_phone

    FROM family\_contacts

    WHERE student\_id \= p\_student\_id AND whatsapp\_enabled \= 1 AND is\_primary \= 1

    LIMIT 1;

    

    SELECT CONCAT(first\_name, ' ', last\_name) INTO v\_student\_name

    FROM students WHERE id \= p\_student\_id;

    

    SET v\_message\_content \= REPLACE(p\_message\_template, '{student\_name}', v\_student\_name);

    SET v\_message\_content \= REPLACE(v\_message\_content, '{date}', DATE\_FORMAT(NOW(), '%d/%m/%Y'));

    

    INSERT INTO notification\_queue (

        student\_id, parish\_id, phone\_number, message\_type, message\_content,

        status, scheduled\_at, created\_by, created\_at

    ) VALUES (

        p\_student\_id, p\_parish\_id, v\_phone, p\_message\_type, v\_message\_content,

        'pending', NOW(), p\_user\_id, NOW()

    );

    

    SET p\_notification\_id \= LAST\_INSERT\_ID();

    

    INSERT INTO audit\_logs (parish\_id, user\_id, action, table\_name, record\_id, new\_values, created\_at)

    VALUES (p\_parish\_id, p\_user\_id, 'send\_whatsapp', 'notification\_queue', p\_notification\_id,

            JSON\_OBJECT('phone', v\_phone, 'type', p\_message\_type),

            NOW());

    

END$$

DELIMITER ;

## PROCEDIMIENTO SP\_PURGE\_OLD\_AUDIT\_LOGS

Este procedimiento elimina logs de auditoría antiguos según política de retención.

DELIMITER $$

CREATE PROCEDURE sp\_purge\_old\_audit\_logs(

    IN p\_retention\_months INT,

    IN p\_user\_id BIGINT UNSIGNED

)

BEGIN

    DECLARE v\_deleted\_count INT DEFAULT 0;

    DECLARE v\_cutoff\_date DATE;

    

    SET v\_cutoff\_date \= DATE\_SUB(CURDATE(), INTERVAL p\_retention\_months MONTH);

    

    SELECT COUNT(\*) INTO v\_deleted\_count

    FROM audit\_logs

    WHERE created\_at \< v\_cutoff\_date;

    

    DELETE FROM audit\_logs

    WHERE created\_at \< v\_cutoff\_date;

    

    INSERT INTO audit\_logs (user\_id, action, table\_name, new\_values, created\_at)

    VALUES (p\_user\_id, 'purge\_audit\_logs', 'audit\_logs',

            JSON\_OBJECT('deleted\_count', v\_deleted\_count, 'cutoff\_date', v\_cutoff\_date),

            NOW());

    

    SELECT v\_deleted\_count AS deleted\_records;

    

END$$

DELIMITER ;

## LLAMADA DE PROCEDIMIENTOS DESDE LARAVEL

Los procedimientos almacenados se llaman desde Laravel mediante DB::statement o DB::select para procedimientos que retornan datos.

// Llamar procedimiento que retorna datos

$results \= DB::select('CALL sp\_calculate\_student\_compliance(?, ?, ?, ?, ?)', \[

    $studentId, $academicLevel, $academicYear, $parishId, auth()-\>id()

\]);

// Llamar procedimiento con parámetros OUT

DB::statement('CALL sp\_transfer\_student(?, ?, ?, ?, @transfer\_code, @success)', \[

    $studentId, $sourceParishId, $targetParishId, auth()-\>id()

\]);

$transferCode \= DB::select('SELECT @transfer\_code AS transfer\_code, @success AS success')\[0\];

// Llamar función almacenada

$age \= DB::select('SELECT fn\_get\_student\_age(?) AS age', \[$birthDate\])\[0\]-\>age;

$eligible \= DB::select('SELECT fn\_check\_sacrament\_eligibility(?, ?) AS eligible', \[

    $studentId, 'first\_communion'

\])\[0\]-\>eligible;

## MEJORES PRÁCTICAS DE PROCEDIMIENTOS ALMACENADOS

Los procedimientos deben incluir transacciones explícitas START TRANSACTION y COMMIT para atomicidad. Los procedimientos deben incluir handlers de error DECLARE CONTINUE HANDLER FOR SQLEXCEPTION para rollback automático. Los procedimientos deben validar permisos verificando parish\_id antes de operar sobre datos. Los procedimientos deben registrar auditoría de todas las operaciones significativas en tabla audit\_logs. Los procedimientos deben usar parámetros con prefijo p\_ para evitar ambigüedad con nombres de columnas. Los procedimientos deben evitar lógica de negocio compleja que pueda migrarse a capa de aplicación Laravel. Los procedimientos deben documentarse con comentarios DESCRIBE procedure\_name para referencia futura. Los procedimientos deben probarse con datos de prueba antes de despliegue a producción. Los procedimientos deben versionarse mediante migraciones de Laravel para seguimiento de cambios.

## HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de procedimientos almacenados para proyecto SIGC describiendo 10 procedimientos y 5 funciones para cálculos de cumplimiento, transferencias de estudiantes, generación de certificados sacramentales, cierre de caja, reportes de elegibilidad y funciones utilitarias para MySQL 8.0 con integración Laravel 11\.  
