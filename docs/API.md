# API y Endpoints

## Descripción General

El sistema de Papeletas de Salida expone una API RESTful para integración con sistemas externos y comunicación AJAX del frontend. La API sigue las convenciones de Yii2 y utiliza autenticación basada en tokens JWT.

## Base URL

```
Desarrollo: http://localhost/PapeletasSalida/frontend/web
Producción: https://papeletas.tudominio.com
```

## Autenticación

### JWT Token

El sistema utiliza JSON Web Tokens (JWT) para autenticación de API.

#### Obtener Token

**Endpoint:** `POST /api/auth/login`

**Request:**
```json
{
    "username": "usuario@ejemplo.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "expires": "2025-07-15T10:30:00Z",
    "user": {
        "id": 123,
        "nombres": "Juan",
        "apellidos": "Pérez",
        "cedula": "1234567890",
        "cargo": "Analista",
        "departamento": "Informática"
    }
}
```

#### Usar Token

Incluir en el header de todas las requests:

```http
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

### Autenticación por Sesión

Para requests AJAX desde el frontend, se utiliza autenticación por sesión de Yii2.

## Endpoints de Papeletas

### Listar Papeletas

**Endpoint:** `GET /api/papeletas`

**Parámetros:**
- `page` (opcional): Número de página (default: 1)
- `per-page` (opcional): Elementos por página (default: 20, max: 100)
- `estado` (opcional): Filtrar por estado (pendiente, aprobada, rechazada, utilizada)
- `funcionario_id` (opcional): ID del funcionario
- `fecha_desde` (opcional): Fecha desde (YYYY-MM-DD)
- `fecha_hasta` (opcional): Fecha hasta (YYYY-MM-DD)
- `tipo_salida` (opcional): Tipo de salida (particular, SR, PI, etc.)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "funcionario_id": 123,
            "funcionario_nombres": "Juan Pérez",
            "funcionario_cedula": "1234567890",
            "tipo_salida": "particular",
            "fecha_salida": "2025-07-15",
            "hora_salida": "14:30:00",
            "hora_regreso": "16:30:00",
            "motivo": "Cita médica",
            "estado": "aprobada",
            "qr_code": "data:image/png;base64,iVBORw0KGgoAAAANSU...",
            "created_at": "2025-07-10T08:00:00Z",
            "horas_solicitadas": 2.0
        }
    ],
    "pagination": {
        "current_page": 1,
        "per_page": 20,
        "total_pages": 5,
        "total_items": 95
    }
}
```

### Obtener Papeleta Específica

**Endpoint:** `GET /api/papeletas/{id}`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "funcionario_id": 123,
        "funcionario": {
            "id": 123,
            "nombres": "Juan",
            "apellidos": "Pérez",
            "cedula": "1234567890",
            "cargo": "Analista",
            "departamento": "Informática",
            "email": "juan.perez@ejemplo.com"
        },
        "tipo_salida": "particular",
        "fecha_salida": "2025-07-15",
        "hora_salida": "14:30:00",
        "hora_regreso": "16:30:00",
        "motivo": "Cita médica",
        "observaciones": null,
        "estado": "aprobada",
        "aprobado_por": 456,
        "aprobador": {
            "nombres": "María",
            "apellidos": "González",
            "cargo": "Jefe de Departamento"
        },
        "fecha_aprobacion": "2025-07-12T09:15:00Z",
        "qr_code": "data:image/png;base64,iVBORw0KGgoAAAANSU...",
        "created_at": "2025-07-10T08:00:00Z",
        "updated_at": "2025-07-12T09:15:00Z",
        "horas_solicitadas": 2.0
    }
}
```

### Crear Nueva Papeleta

**Endpoint:** `POST /api/papeletas`

**Request:**
```json
{
    "funcionario_id": 123,
    "tipo_salida": "particular",
    "fecha_salida": "2025-07-20",
    "hora_salida": "14:30",
    "hora_regreso": "16:30",
    "motivo": "Cita médica"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Papeleta creada exitosamente",
    "data": {
        "id": 15,
        "funcionario_id": 123,
        "tipo_salida": "particular",
        "fecha_salida": "2025-07-20",
        "hora_salida": "14:30:00",
        "hora_regreso": "16:30:00",
        "motivo": "Cita médica",
        "estado": "pendiente",
        "qr_code": "data:image/png;base64,iVBORw0KGgoAAAANSU...",
        "created_at": "2025-07-15T10:30:00Z"
    }
}
```

### Validar Reglas de Negocio

**Endpoint:** `POST /api/papeletas/validar`

**Request:**
```json
{
    "funcionario_id": 123,
    "tipo_salida": "particular",
    "fecha_salida": "2025-07-20",
    "hora_salida": "14:30",
    "hora_regreso": "16:30"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "es_valida": false,
        "reglas": {
            "horas_acumuladas": {
                "valor": 2.5,
                "limite": 3.0,
                "texto": "2 horas 30 minutos",
                "porcentaje": 83.33,
                "puede_solicitar": true
            },
            "cantidad_particulares": {
                "valor": 3,
                "limite": 4,
                "puede_solicitar": true
            },
            "tiene_sr": {
                "valor": true,
                "puede_solicitar": false,
                "mensaje": "No puede solicitar salida particular porque ya tiene una salida SR este mes"
            },
            "tiene_pi": {
                "valor": false,
                "puede_solicitar": true
            }
        },
        "advertencias": [
            "Ha acumulado 2 horas 30 minutos de 3 horas permitidas este mes",
            "Recuerde que al solicitar salidas particulares asume total responsabilidad"
        ],
        "errores": [
            "No puede solicitar salida particular porque ya tiene una salida SR este mes"
        ]
    }
}
```

### Aprobar/Rechazar Papeleta

**Endpoint:** `PUT /api/papeletas/{id}/estado`

**Request:**
```json
{
    "estado": "aprobada",
    "observaciones": "Aprobada por motivos médicos"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Papeleta aprobada exitosamente",
    "data": {
        "id": 15,
        "estado": "aprobada",
        "aprobado_por": 456,
        "fecha_aprobacion": "2025-07-15T10:45:00Z",
        "observaciones": "Aprobada por motivos médicos"
    }
}
```

## Endpoints de Funcionarios

### Listar Funcionarios

**Endpoint:** `GET /api/funcionarios`

**Parámetros:**
- `page` (opcional): Número de página
- `search` (opcional): Búsqueda por nombre, apellido o cédula
- `departamento` (opcional): Filtrar por departamento
- `activos` (opcional): Solo funcionarios activos (true/false)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 123,
            "cedula": "1234567890",
            "nombres": "Juan",
            "apellidos": "Pérez",
            "email": "juan.perez@ejemplo.com",
            "cargo": "Analista",
            "departamento": "Informática",
            "estado": "activo"
        }
    ],
    "pagination": {
        "current_page": 1,
        "per_page": 20,
        "total_pages": 3,
        "total_items": 45
    }
}
```

### Obtener Funcionario

**Endpoint:** `GET /api/funcionarios/{id}`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 123,
        "cedula": "1234567890",
        "nombres": "Juan",
        "apellidos": "Pérez",
        "email": "juan.perez@ejemplo.com",
        "telefono": "0987654321",
        "cargo": "Analista",
        "departamento": "Informática",
        "jefe_inmediato": {
            "id": 456,
            "nombres": "María González",
            "cargo": "Jefe de Departamento"
        },
        "estado": "activo",
        "estadisticas": {
            "papeletas_mes_actual": 2,
            "horas_particulares_mes": 1.5,
            "tiene_sr_mes": false,
            "tiene_pi_mes": false
        }
    }
}
```

### Buscar Funcionario por Cédula

**Endpoint:** `GET /api/funcionarios/buscar/{cedula}`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 123,
        "cedula": "1234567890",
        "nombres": "Juan",
        "apellidos": "Pérez",
        "cargo": "Analista",
        "departamento": "Informática",
        "puede_solicitar": true,
        "restricciones": {
            "horas_acumuladas": 1.5,
            "tiene_sr": false,
            "tiene_pi": false
        }
    }
}
```

## Endpoints de Reportes

### Reporte de Horas por Funcionario

**Endpoint:** `GET /api/reportes/horas-funcionario`

**Parámetros:**
- `funcionario_id`: ID del funcionario
- `mes` (opcional): Mes (MM, default: mes actual)
- `año` (opcional): Año (YYYY, default: año actual)

**Response:**
```json
{
    "success": true,
    "data": {
        "funcionario": {
            "id": 123,
            "nombres": "Juan Pérez",
            "cedula": "1234567890"
        },
        "periodo": {
            "mes": 7,
            "año": 2025,
            "texto": "Julio 2025"
        },
        "resumen": {
            "total_papeletas": 3,
            "horas_particulares": 2.5,
            "tiene_sr": false,
            "tiene_pi": true,
            "limite_horas": 3.0,
            "porcentaje_usado": 83.33
        },
        "detalle": [
            {
                "fecha": "2025-07-05",
                "tipo": "particular",
                "horas": 1.5,
                "motivo": "Cita médica",
                "estado": "aprobada"
            }
        ]
    }
}
```

### Reporte General por Departamento

**Endpoint:** `GET /api/reportes/departamento`

**Parámetros:**
- `departamento`: Nombre del departamento
- `mes` (opcional): Mes
- `año` (opcional): Año

**Response:**
```json
{
    "success": true,
    "data": {
        "departamento": "Informática",
        "periodo": "Julio 2025",
        "resumen": {
            "total_funcionarios": 15,
            "total_papeletas": 45,
            "papeletas_pendientes": 5,
            "papeletas_aprobadas": 35,
            "papeletas_rechazadas": 5,
            "promedio_horas_por_funcionario": 1.8
        },
        "funcionarios": [
            {
                "id": 123,
                "nombres": "Juan Pérez",
                "papeletas": 3,
                "horas_acumuladas": 2.5,
                "porcentaje_limite": 83.33
            }
        ]
    }
}
```

## Endpoints de QR

### Generar QR para Papeleta

**Endpoint:** `GET /api/qr/papeleta/{id}`

**Response:**
```json
{
    "success": true,
    "data": {
        "qr_code": "data:image/png;base64,iVBORw0KGgoAAAANSU...",
        "url_verificacion": "https://papeletas.tudominio.com/verificar/ABC123DEF456",
        "codigo_verificacion": "ABC123DEF456"
    }
}
```

### Verificar QR

**Endpoint:** `GET /api/qr/verificar/{codigo}`

**Response:**
```json
{
    "success": true,
    "data": {
        "papeleta": {
            "id": 15,
            "funcionario_nombres": "Juan Pérez",
            "funcionario_cedula": "1234567890",
            "tipo_salida": "particular",
            "fecha_salida": "2025-07-20",
            "hora_salida": "14:30:00",
            "hora_regreso": "16:30:00",
            "motivo": "Cita médica",
            "estado": "aprobada",
            "aprobador": "María González"
        },
        "valido": true,
        "mensaje": "Papeleta válida y aprobada"
    }
}
```

## Manejo de Errores

### Códigos de Estado HTTP

- `200` OK - Operación exitosa
- `201` Created - Recurso creado exitosamente
- `400` Bad Request - Error en los datos enviados
- `401` Unauthorized - No autenticado
- `403` Forbidden - No autorizado para esta operación
- `404` Not Found - Recurso no encontrado
- `422` Unprocessable Entity - Error de validación
- `500` Internal Server Error - Error interno del servidor

### Formato de Errores

```json
{
    "success": false,
    "error": {
        "code": "VALIDATION_ERROR",
        "message": "Los datos enviados contienen errores",
        "details": {
            "funcionario_id": ["El funcionario es requerido"],
            "fecha_salida": ["La fecha debe ser futura"],
            "hora_regreso": ["La hora de regreso debe ser posterior a la de salida"]
        }
    }
}
```

### Códigos de Error Específicos

- `AUTH_REQUIRED` - Autenticación requerida
- `INVALID_TOKEN` - Token inválido o expirado
- `VALIDATION_ERROR` - Error de validación de datos
- `BUSINESS_RULE_VIOLATION` - Violación de regla de negocio
- `RESOURCE_NOT_FOUND` - Recurso no encontrado
- `PERMISSION_DENIED` - Permisos insuficientes
- `DUPLICATE_REQUEST` - Solicitud duplicada
- `LIMIT_EXCEEDED` - Límite excedido

## Rate Limiting

La API implementa limitación de peticiones para prevenir abuso:

- **Autenticados**: 1000 requests/hora
- **No autenticados**: 100 requests/hora
- **Endpoints de autenticación**: 10 requests/minuto

**Headers de respuesta:**
```http
X-RateLimit-Limit: 1000
X-RateLimit-Remaining: 999
X-RateLimit-Reset: 1721912400
```

## Ejemplos de Uso

### JavaScript/AJAX

```javascript
// Función para hacer requests autenticados
async function apiRequest(endpoint, method = 'GET', data = null) {
    const token = localStorage.getItem('jwt_token');
    
    const config = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${token}`
        }
    };
    
    if (data) {
        config.body = JSON.stringify(data);
    }
    
    const response = await fetch(`/api${endpoint}`, config);
    return await response.json();
}

// Crear nueva papeleta
const nuevaPapeleta = await apiRequest('/papeletas', 'POST', {
    funcionario_id: 123,
    tipo_salida: 'particular',
    fecha_salida: '2025-07-20',
    hora_salida: '14:30',
    hora_regreso: '16:30',
    motivo: 'Cita médica'
});

// Validar reglas de negocio
const validacion = await apiRequest('/papeletas/validar', 'POST', {
    funcionario_id: 123,
    tipo_salida: 'particular',
    fecha_salida: '2025-07-20',
    hora_salida: '14:30',
    hora_regreso: '16:30'
});
```

### PHP/cURL

```php
function makeApiRequest($endpoint, $method = 'GET', $data = null) {
    $token = $_SESSION['jwt_token'] ?? '';
    
    $curl = curl_init();
    
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://papeletas.tudominio.com/api{$endpoint}",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            "Authorization: Bearer {$token}"
        ]
    ]);
    
    if ($data) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    return json_decode($response, true);
}

// Obtener papeletas de un funcionario
$papeletas = makeApiRequest('/papeletas?funcionario_id=123');
```

### Python/Requests

```python
import requests
import json

class PapeletasAPI:
    def __init__(self, base_url, token):
        self.base_url = base_url
        self.headers = {
            'Content-Type': 'application/json',
            'Authorization': f'Bearer {token}'
        }
    
    def create_papeleta(self, data):
        response = requests.post(
            f'{self.base_url}/api/papeletas',
            headers=self.headers,
            json=data
        )
        return response.json()
    
    def get_papeletas(self, params=None):
        response = requests.get(
            f'{self.base_url}/api/papeletas',
            headers=self.headers,
            params=params
        )
        return response.json()

# Uso
api = PapeletasAPI('https://papeletas.tudominio.com', 'tu_jwt_token')

# Crear papeleta
nueva_papeleta = api.create_papeleta({
    'funcionario_id': 123,
    'tipo_salida': 'particular',
    'fecha_salida': '2025-07-20',
    'hora_salida': '14:30',
    'hora_regreso': '16:30',
    'motivo': 'Cita médica'
})
```

## Webhooks

### Configuración

El sistema puede enviar notificaciones automáticas a URLs externas cuando ocurren eventos específicos.

**Eventos disponibles:**
- `papeleta.creada` - Nueva papeleta creada
- `papeleta.aprobada` - Papeleta aprobada
- `papeleta.rechazada` - Papeleta rechazada
- `papeleta.utilizada` - Papeleta marcada como utilizada

**Formato de webhook:**
```json
{
    "event": "papeleta.aprobada",
    "timestamp": "2025-07-15T10:45:00Z",
    "data": {
        "papeleta_id": 15,
        "funcionario_id": 123,
        "funcionario_nombres": "Juan Pérez",
        "tipo_salida": "particular",
        "fecha_salida": "2025-07-20",
        "estado_anterior": "pendiente",
        "estado_actual": "aprobada",
        "aprobado_por": 456
    }
}
```

---

*Documentación de API v1.0 - Julio 2025*
