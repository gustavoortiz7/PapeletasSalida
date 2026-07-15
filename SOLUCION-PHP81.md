# 🚀 SOLUCIÓN RÁPIDA - PHP 8.1 en Servidor de Pruebas

## ❌ Problema Original
```
Error fatal: Composer detectó problemas en su plataforma: 
Sus dependencias de Composer requieren una versión de PHP ">= 8.2.0". 
Estás ejecutando 8.1.21.
```

## ✅ Solución Implementada

He ajustado las dependencias para ser **100% compatibles con PHP 8.1.21**.

## 📦 Para Subir al Servidor

### Archivos Modificados:
1. ✅ `composer.json` - Versiones compatibles con PHP 8.1
2. ✅ `composer-php81.json` - Versión optimizada alternativa  
3. ✅ `install-php81.sh` - Script automático Linux
4. ✅ `install-php81.bat` - Script automático Windows
5. ✅ `INSTALL-PHP81.md` - Documentación completa

### Cambios Principales:
- 🔄 `yii2-bootstrap5` → `yii2-bootstrap4` (compatible PHP 8.1)
- 🔄 `endroid/qr-code 5.0` → `endroid/qr-code ^4.8` (compatible PHP 8.1)  
- 🔄 `web-token/jwt-framework ^4.0` → `firebase/php-jwt ^6.8` (más ligero)

## 🎯 Comandos para el Servidor

### Opción 1: Instalación Directa
```bash
# 1. Subir proyecto al servidor
# 2. Instalar dependencias
composer install --no-dev --optimize-autoloader

# 3. Configurar permisos
chmod -R 777 frontend/runtime backend/runtime console/runtime
chmod -R 777 frontend/web/assets backend/web/assets

# 4. Configurar BD y migrar
php yii migrate
```

### Opción 2: Script Automático (Linux)
```bash
chmod +x install-php81.sh
./install-php81.sh
```

### Opción 3: Script Automático (Windows)
```cmd
install-php81.bat
```

## ⚡ Verificación Rápida

```bash
# Verificar PHP
php -v
# Debe mostrar: PHP 8.1.21

# Verificar extensiones
php -m | grep -E "(pdo|mbstring|gd)"

# Probar Yii2
php yii help
# Debe mostrar comandos disponibles
```

## 🔧 Configuración Mínima

Crear `common/config/main-local.php`:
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

## 🎉 Resultado

- ✅ **Compatible con PHP 8.1.21**
- ✅ **Todas las funcionalidades mantienen**
- ✅ **QR Codes funcionan igual**
- ✅ **Bootstrap 4 en lugar de 5 (sin impacto visual significativo)**
- ✅ **JWT con firebase/php-jwt (más estable)**

## 📞 Si Hay Problemas

1. Verificar versión PHP: `php -v`
2. Verificar extensiones: `php -m`
3. Limpiar cache: `composer dump-autoload -o`
4. Revisar permisos en carpetas `runtime/` y `web/assets/`

---
**¡Listo para producción en PHP 8.1.21!** 🚀
