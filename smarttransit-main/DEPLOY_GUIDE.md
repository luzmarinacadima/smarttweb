# 🚀 Guía Completa de Despliegue - SmartTransit en DigitalOcean

## 📋 Tabla de Contenido
1. [Arquitectura del Despliegue](#arquitectura)
2. [Preparación del Droplet](#preparacion-droplet)
3. [Configuración del Servidor](#configuracion-servidor)
4. [Despliegue de Laravel](#despliegue-laravel)
5. [Configuración de WebSockets](#configuracion-websockets)
6. [Configuración de Servicios](#configuracion-servicios)
7. [SSL y Dominio](#ssl-dominio)
8. [Configuración de Flutter](#configuracion-flutter)
9. [Variables de Entorno](#variables-entorno)
10. [Monitoreo y Mantenimiento](#monitoreo)
11. [Troubleshooting](#troubleshooting)

---

## 🏗️ Arquitectura del Despliegue {#arquitectura}

### ¿Por qué Droplet y no App Platform?

**Droplet es la mejor opción porque:**
- ✅ Control total sobre servicios (Nginx, Supervisor, Cron)
- ✅ WebSockets (Laravel Reverb) necesita conexiones persistentes
- ✅ Queue Workers requieren procesos en background
- ✅ Task Scheduler necesita cron jobs
- ✅ Múltiples puertos (80, 443, 8080 para WebSockets)
- ✅ Configuración personalizada de PHP y extensiones

**App Platform tendría limitaciones:**
- ❌ No soporta conexiones WebSocket persistentes
- ❌ No permite queue workers en background
- ❌ Limitaciones en cron jobs
- ❌ No control sobre configuración del servidor

### Arquitectura Final

```
[Internet] 
    ↓
[DigitalOcean Droplet - Ubuntu 22.04]
    ├── Nginx (Puerto 80/443) → Laravel API
    ├── Laravel Reverb (Puerto 8080) → WebSockets
    ├── Supervisor → Queue Workers
    ├── Cron → Task Scheduler
    └── MySQL Database
    
[Flutter Apps] ↔ [API: https://tudominio.com/api]
                ↔ [WebSockets: wss://tudominio.com:8080]
```

---

## 🛠️ Preparación del Droplet {#preparacion-droplet}

### 1. Crear Droplet en DigitalOcean

**Especificaciones recomendadas:**
- **Imagen:** Ubuntu 22.04 LTS
- **Plan:** Basic Droplet - $12/mes (2GB RAM, 1 vCPU, 50GB SSD)
- **Región:** Closest to your users (ej. New York para América)
- **Autenticación:** SSH Key (más seguro que password)

### 2. Configuración inicial de seguridad

```bash
# Conectar al droplet
ssh root@YOUR_DROPLET_IP

# Actualizar sistema
apt update && apt upgrade -y

# Crear usuario no-root
adduser smarttransit
usermod -aG sudo smarttransit

# Configurar SSH para el nuevo usuario
mkdir -p /home/smarttransit/.ssh
cp ~/.ssh/authorized_keys /home/smarttransit/.ssh/
chown -R smarttransit:smarttransit /home/smarttransit/.ssh
chmod 700 /home/smarttransit/.ssh
chmod 600 /home/smarttransit/.ssh/authorized_keys

# Configurar firewall
ufw enable
ufw allow ssh
ufw allow http
ufw allow https
ufw allow 8080  # Para WebSockets
```

### 3. Desconectar y reconectar con nuevo usuario

```bash
# Desconectar
exit

# Conectar con nuevo usuario
ssh smarttransit@YOUR_DROPLET_IP
```

---

## ⚙️ Configuración del Servidor {#configuracion-servidor}

### 1. Instalar dependencias del sistema

```bash
# Instalar paquetes básicos
sudo apt install -y curl wget git unzip software-properties-common

# Agregar repositorio de PHP 8.3
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Instalar PHP 8.3 y extensiones
sudo apt install -y php8.3 php8.3-fpm php8.3-mysql php8.3-xml php8.3-curl \
    php8.3-zip php8.3-mbstring php8.3-gd php8.3-bcmath php8.3-intl \
    php8.3-redis php8.3-imagick php8.3-soap php8.3-dev php8.3-cli

# Instalar Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Instalar Node.js (para assets si es necesario)
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# Instalar Nginx
sudo apt install -y nginx

# Instalar MySQL
sudo apt install -y mysql-server
```

### 2. Configurar MySQL

```bash
# Configuración segura de MySQL
sudo mysql_secure_installation

# Crear base de datos y usuario
sudo mysql -u root -p
```

```sql
-- En MySQL
CREATE DATABASE smarttransit;
CREATE USER 'smarttransit'@'localhost' IDENTIFIED BY 'TU_PASSWORD_SEGURO';
GRANT ALL PRIVILEGES ON smarttransit.* TO 'smarttransit'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Configurar PHP

```bash
# Editar configuración de PHP-FPM
sudo nano /etc/php/8.3/fpm/php.ini
```

```ini
# Configuraciones importantes en php.ini
max_execution_time = 300
memory_limit = 512M
upload_max_filesize = 20M
post_max_size = 20M
max_file_uploads = 20
date.timezone = America/La_Paz
```

```bash
# Reiniciar PHP-FPM
sudo systemctl restart php8.3-fpm
sudo systemctl enable php8.3-fpm
```

---

## 🚀 Despliegue de Laravel {#despliegue-laravel}

### 1. Clonar y configurar el proyecto

```bash
# Crear directorio para el proyecto
sudo mkdir -p /var/www/smarttransit
sudo chown smarttransit:smarttransit /var/www/smarttransit

# Clonar el proyecto (ajusta la URL de tu repositorio)
cd /var/www/smarttransit
git clone https://github.com/TU_USUARIO/smarttransit-backend.git .

# Instalar dependencias
composer install --optimize-autoloader --no-dev

# Configurar permisos
sudo chown -R smarttransit:www-data /var/www/smarttransit
sudo chmod -R 755 /var/www/smarttransit
sudo chmod -R 775 /var/www/smarttransit/storage
sudo chmod -R 775 /var/www/smarttransit/bootstrap/cache
```

### 2. Configurar variables de entorno

```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Editar variables de entorno
nano .env
```

```env
# .env para producción
APP_NAME="SmartTransit API"
APP_ENV=production
APP_KEY=  # Se genera después
APP_DEBUG=false
APP_TIMEZONE=America/La_Paz
APP_URL=https://tudominio.com

# Base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smarttransit
DB_USERNAME=smarttransit
DB_PASSWORD=TU_PASSWORD_SEGURO

# Broadcasting (Laravel Reverb)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=smarttransit
REVERB_APP_KEY=smarttransit-key
REVERB_APP_SECRET=tu-reverb-secret-muy-seguro
REVERB_HOST=tudominio.com
REVERB_PORT=8080
REVERB_SCHEME=wss

# Queue
QUEUE_CONNECTION=database

# Cache
CACHE_STORE=file
SESSION_DRIVER=file

# Logging
LOG_CHANNEL=daily
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error
```

### 3. Finalizar configuración de Laravel

```bash
# Generar clave de aplicación
php artisan key:generate

# Ejecutar migraciones
php artisan migrate --force

# Ejecutar seeders si los tienes
php artisan db:seed --force

# Limpiar y optimizar caché
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Crear enlace simbólico para storage
php artisan storage:link
```

---

## 🔌 Configuración de WebSockets {#configuracion-websockets}

### 1. Configurar Laravel Reverb para producción

```bash
# Publicar configuración de Reverb
php artisan vendor:publish --provider="Laravel\Reverb\ReverbServiceProvider"

# Editar configuración
nano config/reverb.php
```

```php
<?php
// config/reverb.php
return [
    'default' => env('REVERB_SERVER', 'reverb'),
    
    'servers' => [
        'reverb' => [
            'host' => env('REVERB_HOST', '0.0.0.0'),
            'port' => env('REVERB_PORT', 8080),
            'hostname' => env('REVERB_HOSTNAME', 'localhost'),
            'options' => [
                'tls' => [
                    'local_cert' => env('REVERB_TLS_CERT'),
                    'local_pk' => env('REVERB_TLS_KEY'),
                    'verify_peer' => false,
                ],
            ],
            'max_request_size' => 10000,
            'scaling' => [
                'enabled' => env('REVERB_SCALING_ENABLED', false),
                'channel' => env('REVERB_SCALING_CHANNEL', 'reverb'),
                'server' => [
                    'url' => env('REDIS_URL'),
                    'host' => env('REDIS_HOST', '127.0.0.1'),
                    'port' => env('REDIS_PORT', 6379),
                    'username' => env('REDIS_USERNAME'),
                    'password' => env('REDIS_PASSWORD'),
                    'database' => env('REDIS_DB', 0),
                ],
            ],
            'pulse_ingest_interval' => 15,
            'telescope_ingest_interval' => 15,
        ],
    ],
    
    'apps' => [
        'provider' => 'config',
        'apps' => [
            [
                'app_id' => env('REVERB_APP_ID'),
                'app_key' => env('REVERB_APP_KEY'),
                'app_secret' => env('REVERB_APP_SECRET'),
                'host' => null,
                'port' => null,
                'scheme' => null,
                'allowed_origins' => ['*'],
                'ping_interval' => env('REVERB_PING_INTERVAL', 30),
                'max_message_size' => 10000,
            ],
        ],
    ],
];
```

---

## 🔧 Configuración de Servicios {#configuracion-servicios}

### 1. Configurar Nginx

```bash
# Crear configuración del sitio
sudo nano /etc/nginx/sites-available/smarttransit
```

```nginx
# /etc/nginx/sites-available/smarttransit
server {
    listen 80;
    server_name tudominio.com www.tudominio.com;
    root /var/www/smarttransit/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    
    charset utf-8;
    
    # Laravel API routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}

# WebSocket proxy para Laravel Reverb
server {
    listen 8080;
    server_name tudominio.com;
    
    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_cache_bypass $http_upgrade;
        proxy_connect_timeout 60s;
        proxy_send_timeout 60s;
        proxy_read_timeout 60s;
    }
}
```

```bash
# Activar el sitio
sudo ln -s /etc/nginx/sites-available/smarttransit /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default

# Verificar configuración
sudo nginx -t

# Reiniciar Nginx
sudo systemctl restart nginx
sudo systemctl enable nginx
```

### 2. Configurar Supervisor para Queue Workers

```bash
# Instalar Supervisor
sudo apt install -y supervisor

# Crear configuración para Queue Worker
sudo nano /etc/supervisor/conf.d/smarttransit-queue.conf
```

```ini
; /etc/supervisor/conf.d/smarttransit-queue.conf
[program:smarttransit-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/smarttransit/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=smarttransit
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/smarttransit/storage/logs/queue-worker.log
stopwaitsecs=3600
```

```bash
# Crear configuración para Laravel Reverb
sudo nano /etc/supervisor/conf.d/smarttransit-reverb.conf
```

```ini
; /etc/supervisor/conf.d/smarttransit-reverb.conf
[program:smarttransit-reverb]
command=php /var/www/smarttransit/artisan reverb:start
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=smarttransit
redirect_stderr=true
stdout_logfile=/var/www/smarttransit/storage/logs/reverb.log
stopwaitsecs=60
```

```bash
# Recargar configuración de Supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start smarttransit-queue:*
sudo supervisorctl start smarttransit-reverb
```

### 3. Configurar Cron para Task Scheduler

```bash
# Editar crontab del usuario
crontab -e

# Agregar línea para Laravel Scheduler
* * * * * cd /var/www/smarttransit && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🔐 SSL y Dominio {#ssl-dominio}

### 1. Configurar dominio

**En tu proveedor de dominio (Namecheap, GoDaddy, etc.):**
- Apuntar registro A: `tudominio.com` → `IP_DEL_DROPLET`
- Apuntar registro A: `www.tudominio.com` → `IP_DEL_DROPLET`

### 2. Instalar SSL con Let's Encrypt

```bash
# Instalar Certbot
sudo apt install -y certbot python3-certbot-nginx

# Obtener certificado SSL
sudo certbot --nginx -d tudominio.com -d www.tudominio.com

# Verificar renovación automática
sudo certbot renew --dry-run
```

### 3. Actualizar configuración de Nginx para HTTPS

Certbot automáticamente actualiza la configuración, pero verifica que incluya:

```nginx
# El servidor HTTP ahora redirige a HTTPS
server {
    listen 80;
    server_name tudominio.com www.tudominio.com;
    return 301 https://$server_name$request_uri;
}

# Servidor HTTPS
server {
    listen 443 ssl http2;
    server_name tudominio.com www.tudominio.com;
    
    # Certificados SSL
    ssl_certificate /etc/letsencrypt/live/tudominio.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/tudominio.com/privkey.pem;
    
    # ... resto de la configuración ...
}

# WebSocket con SSL
server {
    listen 8080 ssl;
    server_name tudominio.com;
    
    ssl_certificate /etc/letsencrypt/live/tudominio.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/tudominio.com/privkey.pem;
    
    location / {
        proxy_pass http://127.0.0.1:8080;
        # ... resto de configuración WebSocket ...
    }
}
```

---

## 📱 Configuración de Flutter {#configuracion-flutter}

### 1. Actualizar AppConfig para producción

```dart
// lib/config/app_config.dart
class AppConfig {
  // URLs de producción
  static const String baseUrl = 'https://tudominio.com';
  static const String apiUrl = '$baseUrl/api';
  
  // Configuración de Laravel Reverb para producción
  static const String reverbHost = 'tudominio.com';
  static const int reverbPort = 8080;
  static const String reverbAppId = 'smarttransit';
  static const String reverbAppKey = 'smarttransit-key';
  static const String reverbAppSecret = 'tu-reverb-secret-muy-seguro';
  static const String reverbScheme = 'wss'; // WebSocket Seguro
}
```

### 2. Actualizar configuraciones específicas

```dart
// En WebSocketService - actualizar URL de conexión
final wsUrl = '${AppConfig.reverbScheme}://${AppConfig.reverbHost}:${AppConfig.reverbPort}/app/${AppConfig.reverbAppKey}?protocol=7&client=flutter&version=1.0';
```

### 3. Configurar build para producción

```bash
# Build para Android
flutter build apk --release

# Build para iOS (si tienes Mac)
flutter build ios --release

# Build para web
flutter build web --release
```

### 4. Configuración de red para Android

```xml
<!-- android/app/src/main/res/xml/network_security_config.xml -->
<?xml version="1.0" encoding="utf-8"?>
<network-security-config>
    <domain-config cleartextTrafficPermitted="false">
        <domain includeSubdomains="true">tudominio.com</domain>
    </domain-config>
</network-security-config>
```

```xml
<!-- android/app/src/main/AndroidManifest.xml -->
<application
    android:networkSecurityConfig="@xml/network_security_config"
    ...>
```

---

## 🔧 Variables de Entorno {#variables-entorno}

### Resumen de cambios necesarios:

#### **Laravel (.env)**
```env
# CAMBIAR
APP_URL=https://tudominio.com
REVERB_HOST=tudominio.com
REVERB_SCHEME=wss

# MANTENER IGUAL
REVERB_APP_ID=smarttransit
REVERB_APP_KEY=smarttransit-key
REVERB_PORT=8080
```

#### **Flutter (AppConfig.dart)**
```dart
// CAMBIAR
static const String baseUrl = 'https://tudominio.com';
static const String reverbHost = 'tudominio.com';
static const String reverbScheme = 'wss';

// MANTENER IGUAL
static const String reverbAppId = 'smarttransit';
static const String reverbAppKey = 'smarttransit-key';
static const int reverbPort = 8080;
```

---

## 📊 Monitoreo y Mantenimiento {#monitoreo}

### 1. Comandos útiles para verificar estado

```bash
# Verificar servicios
sudo systemctl status nginx
sudo systemctl status php8.3-fpm
sudo systemctl status mysql
sudo supervisorctl status

# Verificar logs
tail -f /var/www/smarttransit/storage/logs/laravel.log
tail -f /var/www/smarttransit/storage/logs/queue-worker.log
tail -f /var/www/smarttransit/storage/logs/reverb.log
tail -f /var/log/nginx/error.log

# Verificar procesos
ps aux | grep php
ps aux | grep reverb
```

### 2. Scripts de mantenimiento

```bash
# Crear script de actualización
nano /home/smarttransit/update-app.sh
```

```bash
#!/bin/bash
# update-app.sh

cd /var/www/smarttransit

# Activar modo mantenimiento
php artisan down

# Actualizar código
git pull origin main

# Actualizar dependencias
composer install --optimize-autoloader --no-dev

# Ejecutar migraciones
php artisan migrate --force

# Limpiar y reconstruir cachés
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Reiniciar queue workers
sudo supervisorctl restart smarttransit-queue:*

# Desactivar modo mantenimiento
php artisan up

echo "Actualización completada"
```

```bash
# Hacer ejecutable
chmod +x /home/smarttransit/update-app.sh
```

### 3. Backup automático

```bash
# Crear script de backup
nano /home/smarttransit/backup.sh
```

```bash
#!/bin/bash
# backup.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/home/smarttransit/backups"
mkdir -p $BACKUP_DIR

# Backup de base de datos
mysqldump -u smarttransit -p'TU_PASSWORD' smarttransit > "$BACKUP_DIR/db_$DATE.sql"

# Backup de archivos subidos
tar -czf "$BACKUP_DIR/storage_$DATE.tar.gz" /var/www/smarttransit/storage/app/public

# Eliminar backups antiguos (más de 7 días)
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete

echo "Backup completado: $DATE"
```

```bash
# Agregar a crontab para backup diario
crontab -e

# Agregar línea
0 2 * * * /home/smarttransit/backup.sh >> /home/smarttransit/backup.log 2>&1
```

---

## 🔍 Troubleshooting {#troubleshooting}

### Problemas comunes y soluciones:

#### 1. **WebSockets no conectan**
```bash
# Verificar que Reverb esté corriendo
sudo supervisorctl status smarttransit-reverb

# Verificar puerto 8080
sudo netstat -tlnp | grep :8080

# Verificar logs
tail -f /var/www/smarttransit/storage/logs/reverb.log
```

#### 2. **Queue jobs no se procesan**
```bash
# Verificar queue workers
sudo supervisorctl status smarttransit-queue:*

# Reiniciar workers
sudo supervisorctl restart smarttransit-queue:*

# Verificar trabajos en cola
php artisan queue:work --once
```

#### 3. **Cron jobs no funcionan**
```bash
# Verificar crontab
crontab -l

# Verificar logs del scheduler
tail -f /var/www/smarttransit/storage/logs/laravel.log | grep schedule
```

#### 4. **Permisos de archivos**
```bash
# Restaurar permisos correctos
sudo chown -R smarttransit:www-data /var/www/smarttransit
sudo chmod -R 755 /var/www/smarttransit
sudo chmod -R 775 /var/www/smarttransit/storage
sudo chmod -R 775 /var/www/smarttransit/bootstrap/cache
```

#### 5. **SSL no funciona**
```bash
# Verificar certificados
sudo certbot certificates

# Renovar certificados
sudo certbot renew

# Verificar configuración SSL
sudo nginx -t
```

---

## ✅ Lista de Verificación Final

### Antes del lanzamiento:
- [ ] Droplet creado y configurado
- [ ] Usuario no-root configurado
- [ ] Firewall configurado (puertos 22, 80, 443, 8080)
- [ ] PHP 8.3 y extensiones instaladas
- [ ] MySQL configurado con base de datos
- [ ] Nginx configurado y funcionando
- [ ] Proyecto Laravel desplegado
- [ ] Variables de entorno configuradas
- [ ] Migraciones ejecutadas
- [ ] Supervisor configurado (Queue + Reverb)
- [ ] Cron jobs configurados
- [ ] Dominio apuntando al droplet
- [ ] SSL configurado con Let's Encrypt
- [ ] Flutter configurado para producción
- [ ] Pruebas de conectividad realizadas

### URLs finales:
- **API:** `https://tudominio.com/api`
- **WebSockets:** `wss://tudominio.com:8080`
- **Admin:** `https://tudominio.com/admin` (si lo implementas)

---

## 💰 Costos Estimados

### DigitalOcean:
- **Droplet:** $12/mes (2GB RAM, 1 vCPU, 50GB SSD)
- **Dominio:** $10-15/año (según proveedor)
- **Total:** ~$155/año

### Alternativas de escalamiento:
- **4GB RAM:** $24/mes (para mayor tráfico)
- **Load Balancer:** $12/mes (si necesitas alta disponibilidad)
- **Managed Database:** $15/mes (si prefieres base de datos externa)

---

¡Con esta guía tendrás SmartTransit completamente desplegado y funcionando en producción! 🚀
