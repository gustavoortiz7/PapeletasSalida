# Guía de Instalación y Configuración

## Requisitos del Sistema

### Servidor
- **Sistema Operativo:** Windows Server 2016+ o Linux (Ubuntu 18.04+)
- **Servidor Web:** Apache 2.4+ o Nginx 1.14+
- **PHP:** 7.4+ (recomendado 8.0+, compatible con 8.1)
- **Base de Datos:** SQL Server 2016+ o MySQL 8.0+
- **Memoria RAM:** Mínimo 4GB (recomendado 8GB)
- **Espacio en Disco:** Mínimo 2GB

### ⚠️ Instalación PHP 8.1
Para servidores con PHP 8.1 (común en pruebas), ver: **[INSTALL-PHP81.md](../INSTALL-PHP81.md)**

### PHP Extensiones Requeridas
```
- php-pdo
- php-pdo_sqlsrv (para SQL Server)
- php-pdo_mysql (para MySQL)
- php-mbstring
- php-openssl
- php-gd
- php-curl
- php-zip
- php-xml
- php-json
```

### Cliente (Navegador)
- **Navegadores Soportados:**
  - Chrome 80+
  - Firefox 75+
  - Safari 13+
  - Edge 80+
- **JavaScript:** Habilitado
- **Cookies:** Habilitadas

## Instalación Paso a Paso

### 1. Preparación del Entorno

#### Windows (XAMPP)
```bash
# Descargar e instalar XAMPP
# https://www.apachefriends.org/download.html

# Iniciar servicios
Apache Service: START
MySQL Service: START
```

#### Linux (Ubuntu)
```bash
# Actualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar Apache
sudo apt install apache2 -y

# Instalar PHP y extensiones
sudo apt install php8.0 php8.0-cli php8.0-common php8.0-curl php8.0-gd php8.0-json php8.0-mbstring php8.0-mysql php8.0-xml php8.0-zip libapache2-mod-php8.0 -y

# Instalar MySQL
sudo apt install mysql-server -y

# Instalar Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Configuración de Base de Datos

#### SQL Server
```sql
-- Crear base de datos
CREATE DATABASE PapeletasSalida;
USE PapeletasSalida;

-- Crear usuario específico
CREATE LOGIN papeletas_user WITH PASSWORD = 'TuPassword123!';
CREATE USER papeletas_user FOR LOGIN papeletas_user;
ALTER ROLE db_datareader ADD MEMBER papeletas_user;
ALTER ROLE db_datawriter ADD MEMBER papeletas_user;
ALTER ROLE db_ddladmin ADD MEMBER papeletas_user;
```

#### MySQL
```sql
-- Crear base de datos
CREATE DATABASE papeletas_salida CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Crear usuario
CREATE USER 'papeletas_user'@'localhost' IDENTIFIED BY 'TuPassword123!';
GRANT ALL PRIVILEGES ON papeletas_salida.* TO 'papeletas_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Descargar e Instalar el Proyecto

```bash
# Navegar al directorio web
cd /var/www/html  # Linux
cd C:\xampp\htdocs  # Windows

# Clonar repositorio (si aplica)
git clone [URL_DEL_REPOSITORIO] PapeletasSalida

# O descomprimir archivo ZIP
unzip PapeletasSalida.zip

# Navegar al proyecto
cd PapeletasSalida

# Instalar dependencias con Composer
composer install --no-dev --optimize-autoloader

# Configurar permisos (Linux)
sudo chown -R www-data:www-data /var/www/html/PapeletasSalida
sudo chmod -R 755 /var/www/html/PapeletasSalida
sudo chmod -R 777 frontend/runtime backend/runtime console/runtime
sudo chmod -R 777 frontend/web/assets backend/web/assets
```

### 4. Configuración del Proyecto

#### 4.1 Configurar Entorno
```bash
# Copiar archivos de configuración
cp common/config/main-local.php.dist common/config/main-local.php
cp common/config/params-local.php.dist common/config/params-local.php
cp frontend/config/main-local.php.dist frontend/config/main-local.php
cp backend/config/main-local.php.dist backend/config/main-local.php

# Windows
copy common\config\main-local.php.dist common\config\main-local.php
copy common\config\params-local.php.dist common\config\params-local.php
copy frontend\config\main-local.php.dist frontend\config\main-local.php
copy backend\config\main-local.php.dist backend\config\main-local.php
```

#### 4.2 Configurar Base de Datos

**Editar `common/config/main-local.php`:**

**Para SQL Server:**
```php
<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'sqlsrv:Server=localhost;Database=PapeletasSalida',
            'username' => 'papeletas_user',
            'password' => 'TuPassword123!',
            'charset' => 'utf8',
            
            // Configuraciones adicionales para SQL Server
            'attributes' => [
                PDO::ATTR_TIMEOUT => 30,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ],
        ],
    ],
];
```

**Para MySQL:**
```php
<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=localhost;dbname=papeletas_salida',
            'username' => 'papeletas_user',
            'password' => 'TuPassword123!',
            'charset' => 'utf8mb4',
        ],
    ],
];
```

#### 4.3 Configurar Parámetros

**Editar `common/config/params-local.php`:**
```php
<?php
return [
    'adminEmail' => 'admin@tudominio.com',
    'supportEmail' => 'soporte@tudominio.com',
    'senderEmail' => 'noreply@tudominio.com',
    'senderName' => 'Sistema Papeletas',
    
    // Configuraciones específicas del sistema
    'maxHorasParticulares' => 3,
    'maxSolicitudesParticulares' => 4,
];
```

### 5. Ejecutar Migraciones

```bash
# Aplicar migraciones de base de datos
php yii migrate --interactive=0

# Si hay migraciones específicas del módulo
php yii migrate/up --migrationPath=@app/modules/funcionario/migrations
```

### 6. Configuración del Servidor Web

#### Apache (.htaccess)

**Crear/editar `frontend/web/.htaccess`:**
```apache
RewriteEngine on

# If a directory or a file exists, use it directly
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Otherwise forward it to index.php
RewriteRule . index.php

# Security: Hide sensitive files
<Files ~ "^(\.htaccess|\.gitignore|composer\.json|composer\.lock|README\.md)$">
    Order allow,deny
    Deny from all
</Files>

# Disable server signature
ServerSignature Off

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
```

**Configurar VirtualHost (`/etc/apache2/sites-available/papeletas.conf`):**
```apache
<VirtualHost *:80>
    ServerName papeletas.tudominio.com
    DocumentRoot /var/www/html/PapeletasSalida/frontend/web
    
    <Directory /var/www/html/PapeletasSalida/frontend/web>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/papeletas_error.log
    CustomLog ${APACHE_LOG_DIR}/papeletas_access.log combined
</VirtualHost>
```

#### Nginx

**Crear `/etc/nginx/sites-available/papeletas`:**
```nginx
server {
    listen 80;
    server_name papeletas.tudominio.com;
    root /var/www/html/PapeletasSalida/frontend/web;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(ht|svn|git) {
        deny all;
    }
    
    # Security headers
    add_header X-Frame-Options DENY;
    add_header X-Content-Type-Options nosniff;
    add_header X-XSS-Protection "1; mode=block";
}
```

### 7. Configuración SSL (Producción)

#### Usando Let's Encrypt
```bash
# Instalar Certbot
sudo apt install certbot python3-certbot-apache -y

# Obtener certificado
sudo certbot --apache -d papeletas.tudominio.com

# Configurar renovación automática
sudo crontab -e
# Agregar línea:
0 12 * * * /usr/bin/certbot renew --quiet
```

### 8. Configuraciones de Seguridad

#### PHP (`php.ini`)
```ini
# Seguridad básica
expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log

# Límites
memory_limit = 256M
post_max_size = 50M
upload_max_filesize = 50M
max_execution_time = 300

# Sesiones
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
```

#### Base de Datos
```sql
-- Configurar timezone
SET time_zone = '+00:00';

-- Configurar charset (MySQL)
ALTER DATABASE papeletas_salida CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 9. Verificación de Instalación

#### 9.1 Verificar Conectividad
```bash
# Probar conexión a base de datos
php yii migrate/history

# Verificar configuración
php yii cache/flush-all
```

#### 9.2 Probar el Sistema
1. Acceder a: `http://papeletas.tudominio.com`
2. Verificar que carga la página principal
3. Probar crear una solicitud de prueba
4. Verificar logs de errores

### 10. Configuración de Monitoreo

#### Logs
```bash
# Crear directorios de logs
sudo mkdir -p /var/log/papeletas
sudo chown www-data:www-data /var/log/papeletas

# Configurar logrotate
sudo nano /etc/logrotate.d/papeletas
```

**Contenido de logrotate:**
```
/var/log/papeletas/*.log {
    daily
    missingok
    rotate 30
    compress
    notifempty
    create 0644 www-data www-data
}
```

#### Backup Automático
```bash
#!/bin/bash
# /etc/cron.daily/backup-papeletas

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/papeletas"
DB_NAME="papeletas_salida"

# Crear directorio de backup
mkdir -p $BACKUP_DIR

# Backup de base de datos
mysqldump -u papeletas_user -p'TuPassword123!' $DB_NAME > $BACKUP_DIR/db_backup_$DATE.sql

# Backup de archivos
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz /var/www/html/PapeletasSalida

# Limpiar backups antiguos (mantener 7 días)
find $BACKUP_DIR -type f -mtime +7 -delete
```

## Solución de Problemas Comunes

### Error: "Class 'PDO' not found"
```bash
# Instalar extensión PDO
sudo apt install php8.0-pdo php8.0-pdo-mysql
sudo systemctl restart apache2
```

### Error: "SQLSTATE[HY000] [2002] Connection refused"
```bash
# Verificar estado de MySQL
sudo systemctl status mysql
sudo systemctl start mysql

# Verificar configuración
mysql -u papeletas_user -p
```

### Error: "Permission denied"
```bash
# Corregir permisos
sudo chown -R www-data:www-data /var/www/html/PapeletasSalida
sudo chmod -R 755 /var/www/html/PapeletasSalida
```

### Error: "Composer command not found"
```bash
# Instalar Composer globalmente
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

## Configuración para Desarrollo

### Variables de Entorno de Desarrollo
```bash
# Habilitar debug
export YII_DEBUG=true
export YII_ENV=dev
```

### Configuración de Debug
**En `frontend/web/index.php`:**
```php
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');
```

---

*Guía de Instalación v1.0 - Julio 2025*
