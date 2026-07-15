# Manual de Usuario - Sistema de Papeletas de Salida

## Introducción

El Sistema de Papeletas de Salida es una herramienta web que permite a los funcionarios solicitar permisos de salida durante su jornada laboral de manera rápida y controlada.

## Acceso al Sistema

### Requisitos
- Navegador web moderno (Chrome, Firefox, Safari, Edge)
- Conexión a la red institucional
- Credenciales de acceso válidas

### URL de Acceso
```
http://[servidor]/funcionario/solicitudes-papeletas-salida/create
```

## Tipos de Salida

### 1. Salida Oficial (SO)
**¿Cuándo usar?** Para actividades relacionadas con el trabajo institucional.

**Características:**
- Sin límite de tiempo
- Requiere descripción detallada en observaciones
- No cuenta para límites personales

**Ejemplo:** Reuniones oficiales, capacitaciones, gestiones institucionales.

### 2. Salida Seguro Universitario (SU)
**¿Cuándo usar?** Para atención médica en el seguro universitario.

**Características:**
- Sin límite de tiempo
- No requiere observaciones detalladas
- Automáticamente justificada

**Ejemplo:** Citas médicas, exámenes, tratamientos.

### 3. Salida Particular (SP)
**¿Cuándo usar?** Para asuntos personales del funcionario.

**Características:**
- **Límite mensual:** 3 horas máximo
- **Límite de solicitudes:** Máximo 4 por mes (recomendado)
- Requiere justificación en observaciones

Esta salida tiene 3 subtipos:

#### 3.1 Normal (N)
- Salida y retorno el mismo día
- Cuenta para el límite de 3 horas/mes
- Horario libre dentro de la jornada laboral

#### 3.2 Salida Sin Retorno (SR)
- Solo se registra la salida (no hay retorno)
- **Máximo 1 por mes**
- Horarios predefinidos: 1 hora antes del fin de cada turno
- Una vez utilizada, no se puede solicitar Ingreso Salida en el mismo mes

#### 3.3 Ingreso Salida (I)
- Solo se registra llegada tardía
- **Máximo 1 por mes**
- Horarios predefinidos: 1 hora después del inicio de cada turno
- Una vez utilizada, no se puede solicitar Salida Sin Retorno en el mismo mes

## Cómo Usar el Sistema

### Paso 1: Acceder al Formulario

1. Abra su navegador web
2. Ingrese la URL del sistema
3. El formulario se cargará automáticamente con sus datos

### Paso 2: Revisar Información Personal

El sistema mostrará automáticamente:
- ✅ Su nombre completo
- ✅ Su unidad de trabajo
- ✅ Los turnos de su horario vigente

**Nota:** Esta información no se puede modificar.

### Paso 3: Seleccionar Tipo de Salida

1. **Haga clic** en el campo "Tipo de Salida"
2. **Seleccione** una de las opciones:
   - Salida Oficial
   - Salida Seguro Universitario  
   - Salida Particular

### Paso 4: Configurar Salida Particular (si aplica)

Si seleccionó "Salida Particular", aparecerán opciones adicionales:

#### Información que verá:
- 📊 **Horas acumuladas este mes:** Cuántas horas ha usado de su límite de 3
- 📊 **Cantidad de salidas particulares:** Cuántas solicitudes ha hecho este mes
- ⚠️ **Advertencias:** Si ya usó SR o I este mes

#### Seleccionar subtipo:
- ⚪ **Normal:** Para salidas con retorno
- ⚪ **Salida Sin Retorno:** Para salir antes del fin de turno
- ⚪ **Ingreso Salida:** Para llegar tarde

### Paso 5: Configurar Fecha y Horarios

#### Fecha de Salida
- Solo puede seleccionar **la fecha actual**
- Solo días **lunes a viernes**
- Los fines de semana aparecen deshabilitados

#### Hora de Salida
El comportamiento cambia según el tipo:

**Para Normal (N):**
- Campo libre para escribir la hora
- No puede ser menor a la hora actual

**Para Sin Retorno (SR):**
- Lista desplegable con horarios predefinidos
- Opciones: 1 hora antes del fin de cada turno
- Ejemplos: 11:00 AM, 17:00 PM (según sus turnos)

**Para Ingreso Salida (I):**
- El campo "Hora de Salida" se oculta
- Aparece "Hora de Ingreso" con horarios predefinidos
- Opciones: 1 hora después del inicio de cada turno

### Paso 6: Agregar Observaciones

- **Campo obligatorio** para Salida Oficial
- **Opcional** para otros tipos
- **Máximo 500 caracteres**
- Sea específico y claro en la justificación

### Paso 7: Revisar Advertencias

El sistema muestra alertas en tiempo real:

#### Alertas Informativas (Amarillas)
- "Recuerde: Solo puede solicitar una Salida Sin Retorno por mes"
- "Recuerde: El máximo permitido es 3 horas de salida particular al mes"

#### Alertas de Límite (Rojas)
- "Ha superado el máximo permitido de 3 horas"
- "Ya tiene una Salida Sin Retorno este mes"
- "Está excediendo el número de salidas particulares permitidas"

#### Mensaje de Responsabilidad
Si aparece:
> "Está solicitando una papeleta que excede el límite permitido o ya tiene una de este tipo este mes. **La solicitud será bajo su responsabilidad.**"

Significa que puede continuar, pero será su responsabilidad justificar la excepción.

### Paso 8: Enviar Solicitud

1. **Revise** todos los datos ingresados
2. **Haga clic** en el botón "💾 Guardar"
3. **Espere** la confirmación del sistema

## Validaciones del Sistema

### Validaciones Automáticas

❌ **No permite:**
- Fechas diferentes al día actual
- Fechas de fines de semana
- Horas anteriores a la actual
- Solicitudes sin datos requeridos

✅ **Valida automáticamente:**
- Límites de horas mensuales
- Restricciones de SR/I
- Horarios según tipo de salida
- Formatos de fecha y hora

### Mensajes de Error

Si ve errores en rojo:
- **Campos requeridos:** Complete la información faltante
- **Hora inválida:** "No puede registrar una hora menor a la actual"
- **Fecha inválida:** "Solo puede seleccionar lunes a viernes"

## Casos de Uso Comunes

### Caso 1: Cita Médica
```
Tipo: Salida Seguro Universitario
Fecha: Hoy
Hora: 14:00
Observaciones: Cita médica programada
```

### Caso 2: Gestión Personal (1 hora)
```
Tipo: Salida Particular
Subtipo: Normal
Fecha: Hoy
Hora Salida: 15:00
Hora Retorno: 16:00
Observaciones: Gestión bancaria personal
```

### Caso 3: Salir Temprano
```
Tipo: Salida Particular
Subtipo: Sin Retorno
Fecha: Hoy
Hora: 17:00 (predefinida)
Observaciones: Compromiso familiar urgente
```

### Caso 4: Llegada Tardía
```
Tipo: Salida Particular
Subtipo: Ingreso Salida
Fecha: Hoy
Hora Ingreso: 09:00 (predefinida)
Observaciones: Problema de transporte público
```

## Preguntas Frecuentes

### ❓ ¿Puedo modificar una papeleta ya enviada?
No, una vez enviada no se puede modificar. Debe crear una nueva solicitud.

### ❓ ¿Qué pasa si excedo las 3 horas mensuales?
Puede continuar solicitando, pero será bajo su responsabilidad y podría requerir justificación adicional.

### ❓ ¿Puedo usar SR e I en el mismo mes?
No, solo puede usar uno de estos dos tipos por mes.

### ❓ ¿Por qué no aparecen todas las horas en SR/I?
Estas opciones tienen horarios predefinidos basados en sus turnos de trabajo para mantener el control institucional.

### ❓ ¿El sistema cuenta automáticamente mis horas?
Sí, el sistema suma automáticamente todas sus salidas particulares del mes actual.

### ❓ ¿Puedo solicitar para días futuros?
No, solo se permite solicitar para el día actual.

### ❓ ¿Qué pasa los fines de semana?
El sistema no permite solicitudes para sábados y domingos ya que no son días laborables.

## Solución de Problemas

### Problema: La página no carga
**Solución:**
1. Verifique su conexión a internet
2. Actualice la página (F5)
3. Limpie el cache del navegador
4. Contacte soporte técnico

### Problema: No aparecen los horarios predefinidos
**Solución:**
1. Verifique que seleccionó "Salida Particular"
2. Confirme que eligió "Sin Retorno" o "Ingreso Salida"
3. Actualice la página si persiste

### Problema: No puedo seleccionar la fecha de hoy
**Solución:**
1. Verifique que es día laboral (lunes a viernes)
2. Confirme que la fecha de su computadora es correcta
3. Si es día feriado, consulte con su supervisor

### Problema: El botón "Guardar" no funciona
**Solución:**
1. Complete todos los campos obligatorios
2. Verifique que no hay mensajes de error en rojo
3. Revise que la hora no sea anterior a la actual

## Contacto y Soporte

Para problemas técnicos o dudas sobre el sistema:

- **Email:** soporte@institucion.edu
- **Teléfono:** [Número de soporte]
- **Horario de atención:** Lunes a viernes, 8:00 AM - 5:00 PM

---

*Manual de Usuario v1.0 - Julio 2025*
