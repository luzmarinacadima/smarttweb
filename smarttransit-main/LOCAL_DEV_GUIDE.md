# 🛠️ Guía de Desarrollo Local - SmartTransit

## 📋 Tabla de Contenido
1. [Comandos de Laravel](#comandos-laravel)
2. [Comandos de Flutter](#comandos-flutter)
3. [Scripts de Automatización](#scripts-automatizacion)
4. [Verificación del Sistema](#verificacion-sistema)
5. [Troubleshooting Local](#troubleshooting-local)
6. [Configuración de IP Local](#configuracion-ip)

---

## 🐘 Comandos de Laravel {#comandos-laravel}

### 🚀 Inicio Rápido (4 Terminales)

#### **Terminal 1: Servidor Principal**
```bash
cd "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\proyecto\smarttransit"
php artisan serve --host=172.23.48.1 --port=8000
```
**Resultado:** `🌐 Laravel API corriendo en http://192.168.1.X:8000`

#### **Terminal 2: Laravel Reverb (WebSockets)**
```bash
cd "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\proyecto\smarttransit"
php artisan reverb:start --host=172.23.48.1 --port=8080
```
**Resultado:** `🔌 WebSockets corriendo en ws://192.168.1.X:8080`

#### **Terminal 3: Queue Worker**
```bash
cd "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\proyecto\smarttransit"
php artisan queue:work --verbose
```
**Resultado:** `📨 Queue Worker procesando broadcasts y eventos`

#### **Terminal 4: Task Scheduler (Turnos Abandonados)**
```bash
cd "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\proyecto\smarttransit"
php artisan schedule:work
```
**Resultado:** `⏰ Scheduler ejecutando cada minuto el comando de turnos abandonados`

### 🔍 Orden de Inicio (Importante)

1. **Primero:** Terminal 1 (Servidor principal)
2. **Segundo:** Terminal 2 (WebSockets)
3. **Tercero:** Terminal 3 (Queue Worker)
4. **Cuarto:** Terminal 4 (Scheduler)

### 📱 URLs Finales para Flutter

```dart
// Configuración local en AppConfig.dart
static const String baseUrl = 'http://192.168.1.X:8000';  // Cambiar X por tu IP
static const String reverbHost = '192.168.1.X';           // Tu IP local
static const String reverbScheme = 'ws';                  // Sin SSL en local
```

### 🧪 Comandos de Prueba

```bash
# Verificar que la API responde
curl http://192.168.1.X:8000/api/test

# Probar comando de turnos abandonados manualmente
php artisan turnos:finalizar-abandonados

# Ver trabajos en cola
php artisan queue:work --once

# Limpiar cachés si hay problemas
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 📊 Comandos de Base de Datos

```bash
# Si necesitas resetear la BD
php artisan migrate:fresh --seed

# Solo ejecutar migraciones nuevas
php artisan migrate

# Ver estado de migraciones
php artisan migrate:status

# Ejecutar seeders específicos
php artisan db:seed --class=UserSeeder
```

---

## 📱 Comandos de Flutter {#comandos-flutter}

### 🚀 Inicio Rápido

#### **Terminal Flutter: Aplicación Principal**
```bash
cd "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\app_movil\smarttransit"
flutter run --debug
```

### 🔧 Comandos de Mantenimiento

```bash
# Limpiar caché (cuando hay problemas raros)
flutter clean
flutter pub get

# Ver dispositivos disponibles
flutter devices

# Ejecutar en dispositivo específico
flutter run -d 1eefd2  # ID del dispositivo

# Build para release (pruebas)
flutter build apk --debug
```

### 📝 Configuración de IP Local

**Encontrar tu IP local:**
```cmd
# En Command Prompt o PowerShell
ipconfig
# Buscar "Dirección IPv4" en tu adaptador WiFi
# Ejemplo: 192.168.1.105
```

**Actualizar AppConfig.dart:**
```dart
// lib/config/app_config.dart
class AppConfig {
  // ⚠️ CAMBIAR ESTA IP POR LA TUYA
  static const String baseUrl = 'http://192.168.1.105:8000';
  static const String apiUrl = '$baseUrl/api';
  
  // Configuración de Laravel Reverb LOCAL
  static const String reverbHost = '192.168.1.105';  // TU IP AQUÍ
  static const int reverbPort = 8080;
  static const String reverbAppId = 'smarttransit';
  static const String reverbAppKey = 'smarttransit-key';
  static const String reverbAppSecret = 'tu-reverb-secret-muy-seguro';
  static const String reverbScheme = 'ws'; // SIN SSL en local
}
```

---

## 🤖 Scripts de Automatización {#scripts-automatizacion}

### 📄 Script para Windows (start-smarttransit.bat)

```batch
@echo off
echo 🚀 Iniciando SmartTransit - Desarrollo Local
echo.

REM Cambiar a directorio de Laravel
cd /d "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\proyecto\smarttransit"

echo 📍 Obteniendo IP local...
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    set IP=%%a
)
set IP=%IP: =%
echo IP Local detectada: %IP%

echo.
echo 🔧 Iniciando servicios de Laravel...
echo.

echo 1️⃣ Iniciando servidor Laravel...
start "Laravel Server" cmd /k "php artisan serve --host=0.0.0.0 --port=8000"
timeout /t 3

echo 2️⃣ Iniciando Laravel Reverb (WebSockets)...
start "Laravel Reverb" cmd /k "php artisan reverb:start --host=0.0.0.0 --port=8080"
timeout /t 3

echo 3️⃣ Iniciando Queue Worker...
start "Queue Worker" cmd /k "php artisan queue:work --verbose"
timeout /t 2

echo 4️⃣ Iniciando Task Scheduler...
start "Task Scheduler" cmd /k "php artisan schedule:work"
timeout /t 2

echo.
echo ✅ Todos los servicios iniciados!
echo.
echo 📱 URLs para Flutter:
echo    API: http://%IP%:8000/api
echo    WebSockets: ws://%IP%:8080
echo.
echo 🔗 Actualiza tu AppConfig.dart con la IP: %IP%
echo.
pause
```

### 📄 Script de Parada (stop-smarttransit.bat)

```batch
@echo off
echo 🛑 Deteniendo SmartTransit...

echo Cerrando Laravel Server...
taskkill /fi "windowtitle eq Laravel Server*" /f /t 2>nul

echo Cerrando Laravel Reverb...
taskkill /fi "windowtitle eq Laravel Reverb*" /f /t 2>nul

echo Cerrando Queue Worker...
taskkill /fi "windowtitle eq Queue Worker*" /f /t 2>nul

echo Cerrando Task Scheduler...
taskkill /fi "windowtitle eq Task Scheduler*" /f /t 2>nul

echo.
echo ✅ Todos los servicios detenidos!
pause
```

### 📄 Script para Flutter (start-flutter.bat)

```batch
@echo off
echo 📱 Iniciando Flutter - SmartTransit
echo.

cd /d "C:\Users\tengo\OneDrive\Documentos\amarina\Taller de Grado\app_movil\smarttransit"

echo 🔍 Dispositivos disponibles:
flutter devices
echo.

echo 🚀 Iniciando Flutter en modo debug...
flutter run --debug

pause
```

### 🐧 Scripts para Linux/Mac

**start-smarttransit.sh:**
```bash
#!/bin/bash
echo "🚀 Iniciando SmartTransit - Desarrollo Local"

# Obtener IP local
IP=$(hostname -I | awk '{print $1}')
echo "IP Local detectada: $IP"

# Cambiar al directorio del proyecto
cd "/path/to/your/proyecto/smarttransit"

echo "🔧 Iniciando servicios de Laravel..."

# Iniciar servicios en background
gnome-terminal --title="Laravel Server" -- bash -c "php artisan serve --host=0.0.0.0 --port=8000; exec bash"
sleep 2

gnome-terminal --title="Laravel Reverb" -- bash -c "php artisan reverb:start --host=0.0.0.0 --port=8080; exec bash"
sleep 2

gnome-terminal --title="Queue Worker" -- bash -c "php artisan queue:work --verbose; exec bash"
sleep 2

gnome-terminal --title="Task Scheduler" -- bash -c "php artisan schedule:work; exec bash"

echo "✅ Todos los servicios iniciados!"
echo "📱 URLs para Flutter:"
echo "   API: http://$IP:8000/api"
echo "   WebSockets: ws://$IP:8080"
```

---

## ✅ Verificación del Sistema {#verificacion-sistema}

### 🔍 Lista de Verificación

#### **1. Verificar que Laravel esté corriendo:**
- [ ] Abrir: `http://192.168.1.X:8000` → Debe mostrar página de Laravel
- [ ] Probar API: `http://192.168.1.X:8000/api/test` → Debe responder

#### **2. Verificar WebSockets:**
- [ ] Ver logs en terminal de Reverb → Debe mostrar "Server started"
- [ ] Puerto 8080 debe estar libre

#### **3. Verificar Queue Worker:**
- [ ] Ver logs en terminal → Debe mostrar "Processing jobs"
- [ ] No debe mostrar errores

#### **4. Verificar Scheduler:**
- [ ] Ver logs → Debe ejecutar comando cada minuto
- [ ] Mostrar: "Running scheduled tasks"

#### **5. Verificar Flutter:**
- [ ] App debe conectar a la API
- [ ] WebSockets deben conectar
- [ ] Real-time debe funcionar

### 🧪 Comandos de Prueba Rápida

```bash
# Probar API
curl http://192.168.1.X:8000/api/auth/test

# Probar base de datos
php artisan tinker
>>> User::count()

# Probar queue
php artisan queue:work --once

# Probar scheduler
php artisan schedule:run
```

---

## 🚨 Troubleshooting Local {#troubleshooting-local}

### ❌ Problemas Comunes

#### **1. "No se puede conectar a la API"**
```bash
# Verificar que el servidor esté corriendo
netstat -an | findstr :8000

# Verificar IP en AppConfig.dart
# Debe coincidir con ipconfig
```

#### **2. "WebSockets no conectan"**
```bash
# Verificar puerto 8080
netstat -an | findstr :8080

# Verificar que Reverb esté corriendo
# Terminal debe mostrar "Reverb server started"

# Verificar IP en Flutter
# reverbHost debe ser tu IP local, no localhost
```

#### **3. "Queue jobs no se procesan"**
```bash
# Reiniciar queue worker
# Ctrl+C en terminal y volver a ejecutar:
php artisan queue:work --verbose

# Verificar base de datos
php artisan queue:table
php artisan migrate
```

#### **4. "Scheduler no ejecuta comandos"**
```bash
# Ejecutar manualmente
php artisan schedule:run

# Verificar comando específico
php artisan turnos:finalizar-abandonados
```

#### **5. "Flutter no compila"**
```bash
# Limpiar caché
flutter clean
flutter pub get

# Verificar AppConfig.dart
# IP debe ser correcta
```

### 🔧 Comandos de Reparación

```bash
# Limpiar todo Laravel
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Regenerar autoload
composer dump-autoload

# Resetear base de datos (⚠️ CUIDADO: Borra datos)
php artisan migrate:fresh --seed
```

---

## 🌐 Configuración de IP Local {#configuracion-ip}

### 📋 Pasos para cambiar IP

#### **1. Obtener IP actual:**
```cmd
ipconfig
# Buscar "Adaptador de LAN inalámbrica Wi-Fi"
# Ejemplo: 192.168.1.105
```

#### **2. Actualizar Laravel (.env):**
```env
# No necesita cambios, usa 0.0.0.0
APP_URL=http://localhost:8000
REVERB_HOST=0.0.0.0
REVERB_PORT=8080
```

#### **3. Actualizar Flutter (AppConfig.dart):**
```dart
// CAMBIAR SOLO ESTAS LÍNEAS:
static const String baseUrl = 'http://192.168.1.105:8000';  // TU IP
static const String reverbHost = '192.168.1.105';           // TU IP
```

#### **4. Reiniciar servicios:**
```bash
# Parar todo (Ctrl+C en cada terminal)
# Volver a ejecutar en orden:
# 1. php artisan serve --host=0.0.0.0 --port=8000
# 2. php artisan reverb:start --host=0.0.0.0 --port=8080
# 3. php artisan queue:work --verbose
# 4. php artisan schedule:work
```

---

## 📱 URLs de Referencia Rápida

### 🔗 Laravel (Cambiar IP)
- **API:** `http://192.168.1.X:8000/api`
- **WebSockets:** `ws://192.168.1.X:8080`
- **Laravel Welcome:** `http://192.168.1.X:8000`

### 🔗 Endpoints Útiles
- **Test API:** `GET /api/test`
- **Login:** `POST /api/auth/login`
- **Profile:** `GET /api/auth/profile`
- **WebSocket Test:** Conectar a `ws://192.168.1.X:8080/app/smarttransit-key`

---

## 💡 Tips de Desarrollo

### ⚡ Comandos Frecuentes
```bash
# Laravel
php artisan route:list | grep api
php artisan tinker
php artisan queue:flush  # Limpiar cola

# Flutter
flutter clean && flutter pub get
flutter run --hot-reload
flutter logs
```

### 🎯 Atajos de Teclado
- **Ctrl+C:** Parar comando actual
- **Ctrl+Shift+C:** Copiar en terminal
- **Ctrl+Shift+V:** Pegar en terminal
- **R:** Hot reload en Flutter
- **r:** Hot restart en Flutter

### 📊 Monitoreo
```bash
# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Ver procesos PHP
tasklist | findstr php

# Ver puertos ocupados
netstat -an | findstr ":8000\|:8080"
```

---

## 📚 Archivo de Configuración Rápida

**Crear archivo:** `quick-config.txt`
```
=== SMARTTRANSIT DESARROLLO LOCAL ===

MI IP ACTUAL: 192.168.1.X  (Actualizar según ipconfig)

TERMINALES A ABRIR:
1. php artisan serve --host=0.0.0.0 --port=8000
2. php artisan reverb:start --host=0.0.0.0 --port=8080  
3. php artisan queue:work --verbose
4. php artisan schedule:work

FLUTTER CONFIG:
- baseUrl: http://192.168.1.X:8000
- reverbHost: 192.168.1.X
- reverbScheme: ws

URLS DE PRUEBA:
- API: http://192.168.1.X:8000/api
- WebSocket: ws://192.168.1.X:8080

COMANDOS DE EMERGENCIA:
- Limpiar caché: php artisan config:clear
- Reset BD: php artisan migrate:fresh --seed
- Flutter clean: flutter clean && flutter pub get
```

---

¡Con esta guía nunca más olvidarás cómo iniciar tu entorno de desarrollo! 🚀

**Orden recomendado:**
1. Ejecutar scripts `.bat` (Windows) o usar comandos manuales
2. Verificar que todos los servicios estén corriendo
3. Actualizar IP en Flutter si cambió
4. Iniciar Flutter
5. ¡Desarrollar! 🎉
