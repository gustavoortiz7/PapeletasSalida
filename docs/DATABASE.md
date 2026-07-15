# Configuración de Base de Datos

## Esquema de Base de Datos

### Tablas Principales

#### papeletas_salida
Tabla central que almacena todas las solicitudes de papeletas de salida.

```sql
CREATE TABLE [dbo].[papeletas_salida](
    [id] [int] IDENTITY(1,1) NOT NULL,
    [funcionario_id] [int] NOT NULL,
    [tipo_salida] [varchar](20) NOT NULL,
    [fecha_salida] [date] NOT NULL,
    [hora_salida] [time] NOT NULL,
    [hora_regreso] [time] NULL,
    [motivo] [text] NULL,
    [observaciones] [text] NULL,
    [estado] [varchar](20) NOT NULL DEFAULT 'pendiente',
    [aprobado_por] [int] NULL,
    [fecha_aprobacion] [datetime] NULL,
    [qr_code] [text] NULL,
    [created_at] [datetime] NOT NULL DEFAULT GETDATE(),
    [updated_at] [datetime] NOT NULL DEFAULT GETDATE(),
    [deleted_at] [datetime] NULL,
    
    CONSTRAINT [PK_papeletas_salida] PRIMARY KEY CLUSTERED ([id] ASC),
    CONSTRAINT [FK_papeletas_funcionario] FOREIGN KEY([funcionario_id]) 
        REFERENCES [dbo].[personas] ([id]),
    CONSTRAINT [FK_papeletas_aprobador] FOREIGN KEY([aprobado_por]) 
        REFERENCES [dbo].[personas] ([id])
);
```

#### personas
Tabla que contiene información de funcionarios y administradores.

```sql
CREATE TABLE [dbo].[personas](
    [id] [int] IDENTITY(1,1) NOT NULL,
    [cedula] [varchar](20) NOT NULL,
    [nombres] [varchar](100) NOT NULL,
    [apellidos] [varchar](100) NOT NULL,
    [email] [varchar](100) NULL,
    [telefono] [varchar](20) NULL,
    [cargo] [varchar](100) NULL,
    [departamento] [varchar](100) NULL,
    [jefe_inmediato_id] [int] NULL,
    [estado] [varchar](20) NOT NULL DEFAULT 'activo',
    [created_at] [datetime] NOT NULL DEFAULT GETDATE(),
    [updated_at] [datetime] NOT NULL DEFAULT GETDATE(),
    
    CONSTRAINT [PK_personas] PRIMARY KEY CLUSTERED ([id] ASC),
    CONSTRAINT [UQ_personas_cedula] UNIQUE NONCLUSTERED ([cedula] ASC),
    CONSTRAINT [FK_personas_jefe] FOREIGN KEY([jefe_inmediato_id]) 
        REFERENCES [dbo].[personas] ([id])
);
```

#### estados
Tabla de referencia para estados de las papeletas.

```sql
CREATE TABLE [dbo].[estados](
    [id] [int] IDENTITY(1,1) NOT NULL,
    [codigo] [varchar](20) NOT NULL,
    [nombre] [varchar](50) NOT NULL,
    [descripcion] [text] NULL,
    [color] [varchar](7) NULL,
    [activo] [bit] NOT NULL DEFAULT 1,
    
    CONSTRAINT [PK_estados] PRIMARY KEY CLUSTERED ([id] ASC),
    CONSTRAINT [UQ_estados_codigo] UNIQUE NONCLUSTERED ([codigo] ASC)
);
```

#### horarios_administrativos
Tabla para gestionar horarios de trabajo de funcionarios administrativos.

```sql
CREATE TABLE [dbo].[horarios_administrativos](
    [id] [int] IDENTITY(1,1) NOT NULL,
    [funcionario_id] [int] NOT NULL,
    [dia_semana] [int] NOT NULL, -- 1=Lunes, 7=Domingo
    [hora_entrada] [time] NOT NULL,
    [hora_salida] [time] NOT NULL,
    [activo] [bit] NOT NULL DEFAULT 1,
    [created_at] [datetime] NOT NULL DEFAULT GETDATE(),
    
    CONSTRAINT [PK_horarios_administrativos] PRIMARY KEY CLUSTERED ([id] ASC),
    CONSTRAINT [FK_horarios_funcionario] FOREIGN KEY([funcionario_id]) 
        REFERENCES [dbo].[personas] ([id]),
    CONSTRAINT [UQ_horarios_funcionario_dia] UNIQUE NONCLUSTERED 
        ([funcionario_id] ASC, [dia_semana] ASC)
);
```

### Vistas (Views)

#### vw_papeletas_completas
Vista que une información de papeletas con datos del funcionario.

```sql
CREATE VIEW [dbo].[vw_papeletas_completas] AS
SELECT 
    p.id,
    p.tipo_salida,
    p.fecha_salida,
    p.hora_salida,
    p.hora_regreso,
    p.motivo,
    p.observaciones,
    p.estado,
    p.qr_code,
    p.created_at,
    
    -- Información del funcionario
    f.cedula as funcionario_cedula,
    f.nombres as funcionario_nombres,
    f.apellidos as funcionario_apellidos,
    f.email as funcionario_email,
    f.cargo as funcionario_cargo,
    f.departamento as funcionario_departamento,
    
    -- Información del aprobador
    a.nombres as aprobador_nombres,
    a.apellidos as aprobador_apellidos,
    p.fecha_aprobacion,
    
    -- Campos calculados
    CASE 
        WHEN p.hora_regreso IS NOT NULL 
        THEN DATEDIFF(MINUTE, p.hora_salida, p.hora_regreso) / 60.0
        ELSE NULL
    END as horas_solicitadas,
    
    CASE p.estado
        WHEN 'pendiente' THEN 'Pendiente de Aprobación'
        WHEN 'aprobada' THEN 'Aprobada'
        WHEN 'rechazada' THEN 'Rechazada'
        WHEN 'utilizada' THEN 'Utilizada'
        ELSE p.estado
    END as estado_texto

FROM papeletas_salida p
INNER JOIN personas f ON p.funcionario_id = f.id
LEFT JOIN personas a ON p.aprobado_por = a.id
WHERE p.deleted_at IS NULL;
```

### Índices Recomendados

```sql
-- Índices para optimizar consultas frecuentes

-- Búsqueda por funcionario y fechas
CREATE INDEX IX_papeletas_funcionario_fecha 
ON papeletas_salida (funcionario_id, fecha_salida, estado);

-- Búsqueda por estado para administradores
CREATE INDEX IX_papeletas_estado_fecha 
ON papeletas_salida (estado, fecha_salida) 
WHERE deleted_at IS NULL;

-- Búsqueda por cédula en personas
CREATE INDEX IX_personas_cedula 
ON personas (cedula) 
WHERE estado = 'activo';

-- Optimización para cálculos de horas acumuladas
CREATE INDEX IX_papeletas_calculo_horas 
ON papeletas_salida (funcionario_id, tipo_salida, fecha_salida, hora_salida, hora_regreso) 
WHERE estado IN ('aprobada', 'utilizada') AND deleted_at IS NULL;
```

### Procedimientos Almacenados

#### sp_calcular_horas_acumuladas
Calcula las horas acumuladas de un funcionario en un período específico.

```sql
CREATE PROCEDURE [dbo].[sp_calcular_horas_acumuladas]
    @funcionario_id INT,
    @tipo_salida VARCHAR(20),
    @fecha_inicio DATE,
    @fecha_fin DATE
AS
BEGIN
    SET NOCOUNT ON;
    
    SELECT 
        ISNULL(SUM(
            CASE 
                WHEN hora_regreso IS NOT NULL 
                THEN DATEDIFF(MINUTE, hora_salida, hora_regreso) / 60.0
                ELSE 0
            END
        ), 0) as horas_acumuladas,
        
        COUNT(*) as cantidad_solicitudes
        
    FROM papeletas_salida 
    WHERE funcionario_id = @funcionario_id
        AND tipo_salida = @tipo_salida
        AND fecha_salida BETWEEN @fecha_inicio AND @fecha_fin
        AND estado IN ('aprobada', 'utilizada')
        AND deleted_at IS NULL;
END;
```

#### sp_obtener_restricciones_funcionario
Obtiene las restricciones aplicables a un funcionario.

```sql
CREATE PROCEDURE [dbo].[sp_obtener_restricciones_funcionario]
    @funcionario_id INT,
    @fecha_consulta DATE
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @fecha_inicio_mes DATE = DATEFROMPARTS(YEAR(@fecha_consulta), MONTH(@fecha_consulta), 1);
    DECLARE @fecha_fin_mes DATE = EOMONTH(@fecha_consulta);
    
    -- Verificar si tiene SR o PI este mes
    DECLARE @tiene_sr BIT = 0;
    DECLARE @tiene_pi BIT = 0;
    
    IF EXISTS (
        SELECT 1 FROM papeletas_salida 
        WHERE funcionario_id = @funcionario_id
            AND tipo_salida = 'SR'
            AND fecha_salida BETWEEN @fecha_inicio_mes AND @fecha_fin_mes
            AND estado IN ('aprobada', 'utilizada')
            AND deleted_at IS NULL
    )
        SET @tiene_sr = 1;
    
    IF EXISTS (
        SELECT 1 FROM papeletas_salida 
        WHERE funcionario_id = @funcionario_id
            AND tipo_salida = 'PI'
            AND fecha_salida BETWEEN @fecha_inicio_mes AND @fecha_fin_mes
            AND estado IN ('aprobada', 'utilizada')
            AND deleted_at IS NULL
    )
        SET @tiene_pi = 1;
    
    -- Calcular horas de particulares este mes
    DECLARE @horas_particulares DECIMAL(5,2);
    EXEC sp_calcular_horas_acumuladas 
        @funcionario_id, 
        'particular', 
        @fecha_inicio_mes, 
        @fecha_fin_mes;
    
    SELECT 
        @tiene_sr as tiene_sr,
        @tiene_pi as tiene_pi,
        @horas_particulares as horas_particulares_mes;
END;
```

### Triggers

#### tr_papeletas_salida_audit
Trigger para auditoría de cambios en papeletas.

```sql
CREATE TRIGGER [dbo].[tr_papeletas_salida_audit]
ON [dbo].[papeletas_salida]
AFTER INSERT, UPDATE, DELETE
AS
BEGIN
    SET NOCOUNT ON;
    
    -- Registro de auditoría (implementar tabla de auditoría según necesidades)
    -- Este es un ejemplo básico
    
    IF EXISTS (SELECT * FROM inserted) AND NOT EXISTS (SELECT * FROM deleted)
    BEGIN
        -- INSERT
        UPDATE papeletas_salida 
        SET updated_at = GETDATE() 
        WHERE id IN (SELECT id FROM inserted);
    END
    
    IF EXISTS (SELECT * FROM inserted) AND EXISTS (SELECT * FROM deleted)
    BEGIN
        -- UPDATE
        UPDATE papeletas_salida 
        SET updated_at = GETDATE() 
        WHERE id IN (SELECT id FROM inserted);
    END
END;
```

### Funciones Útiles

#### fn_calcular_horas_entre_tiempos
Función para calcular horas entre dos tiempos.

```sql
CREATE FUNCTION [dbo].[fn_calcular_horas_entre_tiempos]
(
    @hora_inicio TIME,
    @hora_fin TIME
)
RETURNS DECIMAL(5,2)
AS
BEGIN
    DECLARE @horas DECIMAL(5,2);
    
    SET @horas = DATEDIFF(MINUTE, @hora_inicio, @hora_fin) / 60.0;
    
    RETURN ISNULL(@horas, 0);
END;
```

#### fn_formatear_horas_texto
Función para formatear horas decimales a texto "X horas Y minutos".

```sql
CREATE FUNCTION [dbo].[fn_formatear_horas_texto]
(
    @horas_decimal DECIMAL(5,2)
)
RETURNS VARCHAR(50)
AS
BEGIN
    DECLARE @resultado VARCHAR(50);
    DECLARE @horas_enteras INT;
    DECLARE @minutos INT;
    
    SET @horas_enteras = FLOOR(@horas_decimal);
    SET @minutos = (@horas_decimal - @horas_enteras) * 60;
    
    IF @horas_enteras = 0 AND @minutos = 0
        SET @resultado = '0 horas';
    ELSE IF @horas_enteras = 0
        SET @resultado = CAST(@minutos AS VARCHAR(10)) + ' minutos';
    ELSE IF @minutos = 0
        SET @resultado = CAST(@horas_enteras AS VARCHAR(10)) + 
                        CASE WHEN @horas_enteras = 1 THEN ' hora' ELSE ' horas' END;
    ELSE
        SET @resultado = CAST(@horas_enteras AS VARCHAR(10)) + 
                        CASE WHEN @horas_enteras = 1 THEN ' hora ' ELSE ' horas ' END +
                        CAST(@minutos AS VARCHAR(10)) + ' minutos';
    
    RETURN @resultado;
END;
```

### Configuración de Seguridad

#### Permisos por Rol

```sql
-- Crear roles de base de datos
CREATE ROLE db_papeletas_funcionario;
CREATE ROLE db_papeletas_admin;
CREATE ROLE db_papeletas_readonly;

-- Permisos para funcionarios (solo sus propios datos)
GRANT SELECT, INSERT, UPDATE ON vw_papeletas_completas TO db_papeletas_funcionario;
GRANT SELECT ON personas TO db_papeletas_funcionario;
GRANT SELECT ON estados TO db_papeletas_funcionario;

-- Permisos para administradores
GRANT SELECT, INSERT, UPDATE, DELETE ON papeletas_salida TO db_papeletas_admin;
GRANT SELECT, INSERT, UPDATE, DELETE ON personas TO db_papeletas_admin;
GRANT SELECT ON estados TO db_papeletas_admin;
GRANT EXECUTE ON sp_calcular_horas_acumuladas TO db_papeletas_admin;
GRANT EXECUTE ON sp_obtener_restricciones_funcionario TO db_papeletas_admin;

-- Permisos de solo lectura
GRANT SELECT ON vw_papeletas_completas TO db_papeletas_readonly;
GRANT SELECT ON personas TO db_papeletas_readonly;
GRANT SELECT ON estados TO db_papeletas_readonly;
```

### Scripts de Mantenimiento

#### Limpieza de Datos Antiguos

```sql
-- Script para archivar papeletas antiguas (ejecutar mensualmente)
CREATE PROCEDURE [dbo].[sp_archivar_papeletas_antiguas]
    @meses_antiguedad INT = 12
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @fecha_limite DATE = DATEADD(MONTH, -@meses_antiguedad, GETDATE());
    
    -- Crear tabla de archivo si no existe
    IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[papeletas_salida_archivo]'))
    BEGIN
        SELECT * 
        INTO papeletas_salida_archivo 
        FROM papeletas_salida 
        WHERE 1 = 0; -- Crear estructura sin datos
    END
    
    -- Mover registros antiguos al archivo
    INSERT INTO papeletas_salida_archivo
    SELECT * FROM papeletas_salida
    WHERE fecha_salida < @fecha_limite
        AND estado IN ('utilizada', 'rechazada');
    
    -- Eliminar registros movidos
    DELETE FROM papeletas_salida
    WHERE fecha_salida < @fecha_limite
        AND estado IN ('utilizada', 'rechazada');
    
    SELECT @@ROWCOUNT as registros_archivados;
END;
```

#### Optimización de Índices

```sql
-- Script para reorganizar índices (ejecutar semanalmente)
CREATE PROCEDURE [dbo].[sp_optimizar_indices_papeletas]
AS
BEGIN
    SET NOCOUNT ON;
    
    -- Reorganizar índices fragmentados
    ALTER INDEX ALL ON papeletas_salida REORGANIZE;
    ALTER INDEX ALL ON personas REORGANIZE;
    
    -- Actualizar estadísticas
    UPDATE STATISTICS papeletas_salida;
    UPDATE STATISTICS personas;
    
    PRINT 'Optimización de índices completada';
END;
```

### Backup y Restauración

#### Script de Backup

```sql
-- Backup completo de base de datos
BACKUP DATABASE [PapeletasSalida] 
TO DISK = N'C:\Backups\PapeletasSalida_Full.bak' 
WITH FORMAT, INIT, NAME = N'PapeletasSalida-Full Database Backup', 
SKIP, NOREWIND, NOUNLOAD, STATS = 10;

-- Backup diferencial
BACKUP DATABASE [PapeletasSalida] 
TO DISK = N'C:\Backups\PapeletasSalida_Diff.bak' 
WITH DIFFERENTIAL, FORMAT, INIT, NAME = N'PapeletasSalida-Differential Database Backup', 
SKIP, NOREWIND, NOUNLOAD, STATS = 10;
```

#### Script de Restauración

```sql
-- Restaurar desde backup
USE master;
ALTER DATABASE [PapeletasSalida] SET SINGLE_USER WITH ROLLBACK IMMEDIATE;

RESTORE DATABASE [PapeletasSalida] 
FROM DISK = N'C:\Backups\PapeletasSalida_Full.bak' 
WITH FILE = 1, NOUNLOAD, REPLACE, STATS = 5;

ALTER DATABASE [PapeletasSalida] SET MULTI_USER;
```

---

*Documentación de Base de Datos v1.0 - Julio 2025*
