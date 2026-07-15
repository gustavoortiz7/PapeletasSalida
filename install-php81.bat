@echo off
REM Script de instalación para Windows con PHP 8.1
REM Sistema de Papeletas de Salida - Versión compatible

echo === Instalación Sistema Papeletas de Salida ===
echo Versión compatible con PHP 8.1+
echo.

REM Verificar versión de PHP
echo Verificando versión de PHP...
php -r "echo 'PHP versión: ' . PHP_VERSION . PHP_EOL;"

REM Verificar extensiones requeridas
echo Verificando extensiones de PHP...
php -m | findstr /C:"pdo" >nul
if errorlevel 1 (
    echo ❌ Error: Extensión PDO no encontrada
    pause
    exit /b 1
)

php -m | findstr /C:"mbstring" >nul
if errorlevel 1 (
    echo ❌ Error: Extensión mbstring no encontrada
    pause
    exit /b 1
)

echo ✅ Extensiones PHP verificadas
echo.

echo Iniciando instalación...

REM Crear directorios de runtime
echo Creando directorios de runtime...
if not exist "frontend\runtime\cache" mkdir "frontend\runtime\cache"
if not exist "frontend\runtime\logs" mkdir "frontend\runtime\logs"
if not exist "backend\runtime\cache" mkdir "backend\runtime\cache"
if not exist "backend\runtime\logs" mkdir "backend\runtime\logs"
if not exist "console\runtime\cache" mkdir "console\runtime\cache"
if not exist "console\runtime\logs" mkdir "console\runtime\logs"
if not exist "frontend\web\assets" mkdir "frontend\web\assets"
if not exist "backend\web\assets" mkdir "backend\web\assets"

REM Instalar dependencias
echo Instalando dependencias de Composer...
composer --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Error: Composer no está instalado
    echo Por favor instale Composer primero: https://getcomposer.org/
    pause
    exit /b 1
)

composer install --no-dev --optimize-autoloader
if errorlevel 1 (
    echo ❌ Error en la instalación de dependencias
    pause
    exit /b 1
)

REM Verificar archivos de configuración
echo Verificando configuración...
if not exist "common\config\main-local.php" (
    echo ⚠️  Advertencia: No existe common\config\main-local.php
    echo Necesita crear archivo de configuración de base de datos
)

if not exist "frontend\config\main-local.php" (
    echo ⚠️  Advertencia: No existe frontend\config\main-local.php
)

if not exist "backend\config\main-local.php" (
    echo ⚠️  Advertencia: No existe backend\config\main-local.php
)

echo.
echo ✅ Instalación completada
echo.
echo Pasos siguientes:
echo 1. Configurar la base de datos en common\config\main-local.php
echo 2. Ejecutar migraciones: php yii migrate
echo 3. Configurar el servidor web
echo.
echo Para más información, consulte docs\INSTALLATION.md
echo.
pause
