# README - Sistema de Papeletas de Salida

<div align="center">
  <h1>🎫 Sistema de Papeletas de Salida</h1>
  
  <p>
    <strong>Sistema web para gestión de solicitudes de salidas temporales de funcionarios</strong>
  </p>
  
  <p>
    <img src="https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/Yii2-2.0.45+-1f7a8c?style=flat-square&logo=yii&logoColor=white" alt="Yii2">
    <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Bootstrap-4.6+-7952B3?style=flat-square&logo=bootstrap&logoColor=white" alt="Bootstrap">
    <img src="https://img.shields.io/badge/License-MIT-green.svg?style=flat-square" alt="License">
    <img src="https://img.shields.io/badge/PHP%208.1-Compatible-brightgreen?style=flat-square" alt="PHP 8.1 Compatible">
  </p>
  
  <p>
    <a href="#-características">Características</a> •
    <a href="#-instalación-rápida">Instalación</a> •
    <a href="#-documentación">Documentación</a> •
    <a href="#-contribuir">Contribuir</a> •
    <a href="#-licencia">Licencia</a>
  </p>
</div>

## 📋 Índice

- [Acerca del Proyecto](#-acerca-del-proyecto)
- [Características](#-características)
- [Tecnologías](#-tecnologías)
- [Instalación Rápida](#-instalación-rápida)
- [Configuración](#-configuración)
- [Uso](#-uso)
- [Documentación](#-documentación)
- [API](#-api)
- [Testing](#-testing)
- [Contribuir](#-contribuir)
- [Roadmap](#-roadmap)
- [Licencia](#-licencia)
- [Soporte](#-soporte)

## 🎯 Acerca del Proyecto

El **Sistema de Papeletas de Salida** es una aplicación web desarrollada en Yii2 que permite a las organizaciones gestionar de manera eficiente las solicitudes de salidas temporales de sus funcionarios. El sistema automatiza el proceso de solicitud, aprobación y seguimiento de papeletas, implementando reglas de negocio específicas y generando códigos QR para verificación.

### ¿Por qué este proyecto?

- **Automatización**: Elimina el proceso manual de papeletas físicas
- **Control**: Implementa reglas de negocio para diferentes tipos de salidas
- **Trazabilidad**: Mantiene un historial completo de todas las solicitudes
- **Seguridad**: Genera códigos QR únicos para verificación
- **Reportes**: Proporciona estadísticas y reportes detallados

## ✨ Características

### 🔐 Gestión de Usuarios
- **Autenticación segura** con sesiones y JWT tokens
- **Roles diferenciados**: Funcionarios y Administradores
- **Perfil de usuario** con información personal y laboral

### 📝 Solicitudes de Papeletas
- **Múltiples tipos** de salida: Particular, SR, PI, etc.
- **Validación en tiempo real** de reglas de negocio
- **Interfaz intuitiva** con formularios responsivos
- **Vista previa** antes de confirmar solicitud

### ⚡ Reglas de Negocio Automáticas
- **Límite de 3 horas** mensuales para salidas particulares
- **Restricciones de SR/PI** - no se pueden combinar en el mismo mes
- **Máximo 4 solicitudes** particulares por mes
- **Validación de horarios** y fechas futuras

### 🎫 Códigos QR
- **Generación automática** de códigos QR únicos
- **Verificación instantánea** del estado de papeletas
- **Información completa** en el código QR

### 📊 Panel de Administración
- **Dashboard** con estadísticas en tiempo real
- **Gestión de usuarios** y roles
- **Aprobación/rechazo** de solicitudes
- **Reportes avanzados** por funcionario y departamento

### 📈 Reportes y Estadísticas
- **Horas acumuladas** por funcionario
- **Estadísticas departamentales**
- **Exportación** a Excel/PDF
- **Gráficos interactivos**

### 🔄 API RESTful
- **Endpoints completos** para integración
- **Autenticación JWT**
- **Documentación OpenAPI**
- **Rate limiting**

## 🛠 Tecnologías

### Backend
- **[PHP 8.1+](https://www.php.net/)** - Lenguaje principal (Compatible con PHP 8.1.21)
- **[Yii Framework 2.0](https://www.yiiframework.com/)** - Framework MVC
- **[MySQL 8.0](https://www.mysql.com/)** / **[SQL Server](https://www.microsoft.com/sql-server)** - Base de datos
- **[Composer](https://getcomposer.org/)** - Gestión de dependencias

### Frontend
- **[Bootstrap 4.6](https://getbootstrap.com/)** - Framework CSS
- **[jQuery 3.6](https://jquery.com/)** - Biblioteca JavaScript
- **[Chart.js](https://www.chartjs.org/)** - Gráficos interactivos
- **[FontAwesome](https://fontawesome.com/)** - Iconografía

### Herramientas
- **[QR Code Generator](https://github.com/endroid/qr-code)** - Generación de códigos QR
- **[JWT](https://jwt.io/)** - Autenticación API
- **[Codeception](https://codeception.com/)** - Framework de testing
- **[Docker](https://www.docker.com/)** - Containerización (opcional)

## � Instalación Rápida

### Opción 1: Instalación Automática (PHP 8.1)
```bash
# Para Linux/macOS
chmod +x install-php81.sh
./install-php81.sh

# Para Windows
install-php81.bat
```

### Opción 2: Instalación Manual
```bash

## ⚙️ Configuración

### Variables de Entorno

Crear archivo `.env` en la raíz:

```env
# Base de datos
DB_DSN=mysql:host=localhost;dbname=papeletas
DB_USERNAME=root
DB_PASSWORD=

# Debug (solo desarrollo)
YII_DEBUG=true
YII_ENV=dev

# JWT Secret (cambiar en producción)
JWT_SECRET=tu-clave-secreta-muy-larga-y-segura

# Email
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USERNAME=tu-email@gmail.com
SMTP_PASSWORD=tu-password
```

### Configuración de Producción

```bash
# Optimizar autoloader
composer install --no-dev --optimize-autoloader

# Configurar variables de entorno
export YII_DEBUG=false
export YII_ENV=prod

# Configurar permisos
chmod -R 755 .
chmod -R 777 frontend/runtime backend/runtime console/runtime
chmod -R 777 frontend/web/assets backend/web/assets
```

## 💡 Uso

### Para Funcionarios

1. **Iniciar Sesión**
   ```
   Acceder con credenciales institucionales
   ```

2. **Crear Solicitud**
   ```
   Dashboard → Nueva Papeleta → Completar formulario
   ```

3. **Verificar Reglas**
   ```
   El sistema valida automáticamente las reglas de negocio
   Muestra advertencias y restricciones en tiempo real
   ```

4. **Generar QR**
   ```
   Una vez aprobada, se genera automáticamente el código QR
   ```

### Para Administradores

1. **Gestionar Solicitudes**
   ```
   Panel Admin → Papeletas Pendientes → Aprobar/Rechazar
   ```

2. **Ver Reportes**
   ```
   Reportes → Seleccionar período → Generar estadísticas
   ```

3. **Gestionar Usuarios**
   ```
   Usuarios → Agregar/Editar funcionarios
   ```

## 📚 Documentación

La documentación completa está disponible en la carpeta `docs/`:

- **[📖 Manual de Usuario](docs/USER_MANUAL.md)** - Guía paso a paso para usuarios finales
- **[🔧 Guía Técnica](docs/TECHNICAL.md)** - Arquitectura y detalles técnicos
- **[⚡ Instalación](docs/INSTALLATION.md)** - Guía completa de instalación
- **[🗄️ Base de Datos](docs/DATABASE.md)** - Esquema y configuración de BD
- **[🔌 API](docs/API.md)** - Documentación de endpoints
- **[🤝 Contribución](docs/CONTRIBUTING.md)** - Guía para contribuidores

### Acceso Rápido

| Tema | Enlace |
|------|--------|
| Primeros pasos | [Manual de Usuario](docs/USER_MANUAL.md#primeros-pasos) |
| Configuración | [Instalación](docs/INSTALLATION.md#configuración) |
| API Reference | [API Docs](docs/API.md#endpoints) |
| Arquitectura | [Técnica](docs/TECHNICAL.md#arquitectura) |

## 🔌 API

El sistema expone una API RESTful completa:

### Autenticación

```http
POST /api/auth/login
Content-Type: application/json

{
  "username": "usuario@ejemplo.com",
  "password": "password123"
}
```

### Crear Papeleta

```http
POST /api/papeletas
Authorization: Bearer {token}
Content-Type: application/json

{
  "funcionario_id": 123,
  "tipo_salida": "particular",
  "fecha_salida": "2025-07-20",
  "hora_salida": "14:30",
  "hora_regreso": "16:30",
  "motivo": "Cita médica"
}
```

### Validar Reglas

```http
POST /api/papeletas/validar
Authorization: Bearer {token}
Content-Type: application/json

{
  "funcionario_id": 123,
  "tipo_salida": "particular",
  "fecha_salida": "2025-07-20"
}
```

📖 **[Ver documentación completa de API](docs/API.md)**

## 🧪 Testing

### Ejecutar Tests

```bash
# Tests unitarios
vendor/bin/codecept run unit

# Tests funcionales
vendor/bin/codecept run functional

# Tests de integración
vendor/bin/codecept run api

# Todos los tests con cobertura
vendor/bin/codecept run --coverage
```

### Tests Específicos

```bash
# Test específico
vendor/bin/codecept run unit models/PapeletasSalidaTest

# Test con debug
vendor/bin/codecept run functional --debug
```

### Estructura de Tests

```
tests/
├── unit/          # Tests unitarios
├── functional/    # Tests funcionales
├── api/          # Tests de API
└── _support/     # Helpers y configuración
```

## 🤝 Contribuir

¡Las contribuciones son bienvenidas! Antes de contribuir:

1. **Fork** el repositorio
2. **Crear** una rama feature (`git checkout -b feature/nueva-caracteristica`)
3. **Commit** tus cambios (`git commit -m 'feat: agregar nueva característica'`)
4. **Push** a la rama (`git push origin feature/nueva-caracteristica`)
5. **Abrir** un Pull Request

### Lineamientos

- Seguir [PSR-12](https://www.php-fig.org/psr/psr-12/) para PHP
- Escribir tests para nueva funcionalidad
- Mantener documentación actualizada
- Usar [Conventional Commits](https://www.conventionalcommits.org/)

📖 **[Ver guía completa de contribución](docs/CONTRIBUTING.md)**

## 🗺️ Roadmap

### v2.0 (Próximamente)
- [ ] **Notificaciones push** en tiempo real
- [ ] **App móvil** nativa (React Native)
- [ ] **Integración LDAP/Active Directory**
- [ ] **Workflow avanzado** con múltiples aprobadores
- [ ] **API webhooks** para integraciones externas

### v2.1
- [ ] **Dashboard avanzado** con widgets personalizables
- [ ] **Reportes automáticos** por email
- [ ] **Integración calendario** (Outlook, Google Calendar)
- [ ] **Firma digital** para aprobaciones

### v2.2
- [ ] **Machine Learning** para detección de patrones
- [ ] **Geolocalización** para validación de salidas
- [ ] **Chatbot** para consultas frecuentes
- [ ] **Multi-tenancy** para múltiples organizaciones

## 🏗️ Arquitectura del Sistema

```
frontend/          # Aplicación principal (funcionarios)
├── controllers/   # Controladores MVC
├── models/       # Modelos de datos
├── views/        # Vistas/templates
└── web/          # Assets públicos

backend/          # Panel administrativo
├── controllers/  # Controladores admin
├── models/       # Modelos específicos
└── views/        # Vistas admin

common/           # Código compartido
├── models/       # Modelos base
├── config/       # Configuración
└── helpers/      # Utilidades

console/          # Comandos CLI
├── controllers/  # Comandos
└── migrations/   # Migraciones DB

docs/             # Documentación completa
├── USER_MANUAL.md    # Manual de usuario
├── TECHNICAL.md      # Documentación técnica
├── INSTALLATION.md   # Guía de instalación
├── DATABASE.md       # Configuración de BD
├── API.md           # Documentación API
└── CONTRIBUTING.md   # Guía de contribución
```

## 📊 Métricas del Proyecto

| Métrica | Valor |
|---------|-------|
| **Líneas de código** | ~15,000 |
| **Archivos PHP** | 85+ |
| **Tests** | 120+ |
| **Cobertura** | 90%+ |
| **Endpoints API** | 25+ |
| **Documentación** | Completa |

## 🌐 Compatibilidad

### Navegadores Soportados
- ✅ Chrome 80+
- ✅ Firefox 75+
- ✅ Safari 13+
- ✅ Edge 80+

### Versiones PHP Soportadas
- ❌ PHP 7.4 (No soportado)
- ❌ PHP 8.0 (No soportado)
- ✅ PHP 8.1 (Completamente compatible - Versión mínima)
- ✅ PHP 8.2 (Compatible)
- ✅ PHP 8.3 (Compatible)

### Bases de Datos
- ✅ MySQL 8.0+
- ✅ MariaDB 10.4+
- ✅ SQL Server 2016+
- ⚠️ PostgreSQL (experimental)

## 📄 Licencia

Este proyecto está licenciado bajo la Licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

```
MIT License

Copyright (c) 2025 Sistema de Papeletas de Salida

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

## 📞 Soporte

### 🐛 Reportar Bugs
Si encuentras un bug, por favor [crea un issue](https://github.com/tu-usuario/PapeletasSalida/issues/new?template=bug_report.md) con la información detallada.

### 💡 Solicitar Características
Para nuevas características, [crea un feature request](https://github.com/tu-usuario/PapeletasSalida/issues/new?template=feature_request.md) explicando el caso de uso.

### 💬 Comunidad
- **GitHub Discussions**: [Discusiones del proyecto](https://github.com/tu-usuario/PapeletasSalida/discussions)
- **Email**: soporte@tudominio.com
- **Documentación**: [Wiki del proyecto](https://github.com/tu-usuario/PapeletasSalida/wiki)

### 🆘 Soporte Profesional
Para soporte profesional, consultoría o desarrollo personalizado:
- **Email**: comercial@tudominio.com
- **Teléfono**: +1-234-567-8900

---

<div align="center">
  <p>
    <strong>Hecho con ❤️ por el equipo de desarrollo</strong>
  </p>
  
  <p>
    <a href="#-sistema-de-papeletas-de-salida">⬆️ Volver arriba</a>
  </p>
  
  <p>
    <sub>Sistema de Papeletas de Salida v1.0 - 2025</sub>
  </p>
</div>
    widgets/             contains frontend widgets
vendor/                  contains dependent 3rd-party packages
environments/            contains environment-based overrides
```
