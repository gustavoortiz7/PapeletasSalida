#!/bin/bash

# Script de instalación para servidor con PHP 8.1
# Sistema de Papeletas de Salida - Versión compatible

echo "=== Instalación Sistema Papeletas de Salida ==="
echo "Versión compatible con PHP 8.1+"
echo ""

# Verificar versión de PHP
echo "Verificando versión de PHP..."
php_version=$(php -r "echo PHP_VERSION;")
echo "PHP versión detectada: $php_version"

# Verificar que sea al menos PHP 8.1
if php -r "exit(version_compare(PHP_VERSION, '8.1.0', '<') ? 1 : 0);"; then
    echo "❌ Error: Se requiere PHP 8.1.0 o superior"
    echo "Versión actual: $php_version"
    exit 1
else
    echo "✅ Versión de PHP compatible"
fi

echo ""
echo "Iniciando instalación..."

# Crear directorios de runtime si no existen
echo "Creando directorios de runtime..."
mkdir -p frontend/runtime/cache
mkdir -p frontend/runtime/logs
mkdir -p backend/runtime/cache
mkdir -p backend/runtime/logs
mkdir -p console/runtime/cache
mkdir -p console/runtime/logs

# Configurar permisos
echo "Configurando permisos..."
chmod -R 777 frontend/runtime
chmod -R 777 backend/runtime
chmod -R 777 console/runtime
chmod -R 777 frontend/web/assets
chmod -R 777 backend/web/assets

# Instalar dependencias con versiones compatibles
echo "Instalando dependencias de Composer..."
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader
else
    echo "❌ Error: Composer no está instalado"
    echo "Por favor instale Composer primero: https://getcomposer.org/"
    exit 1
fi

# Verificar si existen archivos de configuración
echo "Verificando configuración..."
if [ ! -f "common/config/main-local.php" ]; then
    echo "⚠️  Advertencia: No existe common/config/main-local.php"
    echo "Crear archivo de configuración de base de datos"
fi

if [ ! -f "frontend/config/main-local.php" ]; then
    echo "⚠️  Advertencia: No existe frontend/config/main-local.php"
fi

if [ ! -f "backend/config/main-local.php" ]; then
    echo "⚠️  Advertencia: No existe backend/config/main-local.php"
fi

echo ""
echo "✅ Instalación completada"
echo ""
echo "Pasos siguientes:"
echo "1. Configurar la base de datos en common/config/main-local.php"
echo "2. Ejecutar migraciones: php yii migrate"
echo "3. Configurar el servidor web"
echo ""
echo "Para más información, consulte docs/INSTALLATION.md"
