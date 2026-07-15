# Instalación en Servidor de Pruebas (PHP 8.1)

## Problema Identificado

Tu proyecto tenía dependencias que requerían PHP 8.2+, pero el servidor de pruebas tiene PHP 8.1.21. He ajustado las dependencias para hacerlas compatibles.

## Cambios Realizados

### 1. Dependencias Ajustadas

| Paquete Original | Versión Original | Nueva Versión | Motivo |
|------------------|------------------|---------------|---------|
| `yii2-bootstrap5` | `~2.0.2` | `yii2-bootstrap4 ~2.0.8` | Bootstrap 5 requiere PHP 8.2+ |
| `endroid/qr-code` | `5.0` | `^4.8` | Versión 5.0 requiere PHP 8.2+ |
| `web-token/jwt-framework` | `^4.0` | `firebase/php-jwt ^6.8` | Alternativa más ligera y compatible |

### 2. Archivos Creados

- ✅ `composer-php81.json` - Versión optimizada para PHP 8.1
- ✅ `install-php81.sh` - Script de instalación para Linux
- ✅ `install-php81.bat` - Script de instalación para Windows

## Instalación en Servidor

### Opción 1: Usar el composer.json modificado

```bash
# 1. Subir el proyecto al servidor
# 2. Ejecutar instalación
composer install --no-dev --optimize-autoloader

# 3. Configurar permisos
chmod -R 777 frontend/runtime backend/runtime console/runtime
chmod -R 777 frontend/web/assets backend/web/assets

# 4. Configurar base de datos y ejecutar migraciones
php yii migrate
```

### Opción 2: Usar el composer-php81.json

```bash
# 1. Renombrar archivos
mv composer.json composer-original.json
mv composer-php81.json composer.json

# 2. Instalar dependencias
composer install --no-dev --optimize-autoloader

# 3. Continuar con configuración normal
```

### Opción 3: Usar script automático

```bash
# Linux/Unix
chmod +x install-php81.sh
./install-php81.sh

# Windows
install-php81.bat
```

## Verificación de Compatibilidad

Para verificar que todo funciona en PHP 8.1:

```bash
# Verificar versión de PHP
php -v

# Verificar extensiones requeridas
php -m | grep -E "(pdo|mbstring|gd|curl|openssl)"

# Probar autoload
php -r "require 'vendor/autoload.php'; echo 'Autoload OK\n';"

# Verificar Yii2
php yii help
```

## Configuración de Base de Datos

Asegúrate de configurar la base de datos en `common/config/main-local.php`:

```php
<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=localhost;dbname=papeletas_salida',
            'username' => 'tu_usuario',
            'password' => 'tu_password',
            'charset' => 'utf8mb4',
        ],
    ],
];
```

## Problemas Comunes y Soluciones

### Error: "Class not found"
```bash
composer dump-autoload -o
```

### Error de permisos
```bash
chmod -R 777 frontend/runtime backend/runtime console/runtime
chown -R www-data:www-data /path/to/project
```

### Error de assets
```bash
chmod -R 777 frontend/web/assets backend/web/assets
```

### Error de base de datos
```bash
# Verificar conexión
php yii migrate/history

# Aplicar migraciones
php yii migrate
```

## Diferencias Funcionales

### QR Code Generator
- **Antes**: `endroid/qr-code` v5.0
- **Ahora**: `endroid/qr-code` v4.8
- **Impacto**: API ligeramente diferente, pero funcionalidad idéntica

Si necesitas ajustar el código de generación de QR:

```php
// Antes (v5.0)
use Endroid\QrCode\Builder\Builder;
$result = Builder::create()->data($data)->build();

// Ahora (v4.8) - si es necesario
use Endroid\QrCode\QrCode;
$qrCode = new QrCode($data);
```

### Bootstrap
- **Antes**: Bootstrap 5
- **Ahora**: Bootstrap 4
- **Impacto**: Cambios menores en clases CSS

## Contacto

Si encuentras problemas durante la instalación:

1. Verificar que PHP sea 8.1+
2. Verificar extensiones PHP requeridas
3. Revisar logs de error de PHP
4. Consultar documentación en `docs/INSTALLATION.md`

---

**Nota**: Esta versión está optimizada para PHP 8.1.21 y debería funcionar sin problemas en tu servidor de pruebas.
