# Guía de Implementación y Pruebas - Sistema de Ubicación en Tiempo Real

## 📋 Estado Actual

✅ **Frontend (Flutter) Completo:**
- Modelos: `UserModel`, `TurnoModel`, `UbicacionModel`, `VehiculoModel`
- Servicios: `ApiService`, `WebSocketService`, `LocationService`
- Providers: `AuthProvider`, `TurnoProvider`, `ConductorProvider`
- Pantallas: Login, Conductor (turnos), Pasajero (líneas, mapa)
- Navegación y lógica de negocio implementada

❗ **Backend (Laravel) Pendiente:**
- Endpoints de conductor sin implementar (usando mocks en Flutter)
- Necesita implementación real de los controladores

## 🎯 Próximos Pasos

### 1. Implementar Backend Real

#### A. Copiar archivos del backend:

1. **ConductorController:**
   ```bash
   cp backend/ConductorController.php app/Http/Controllers/Api/ConductorController.php
   ```

2. **Middleware EsConductor:**
   ```bash
   cp backend/EsConductorMiddleware.php app/Http/Middleware/EsConductor.php
   ```

3. **Actualizar rutas:**
   ```bash
   cp backend/api_routes_updated.php routes/api.php
   ```

4. **Registrar middleware en `app/Http/Kernel.php`:**
   ```php
   protected $middlewareAliases = [
       // ... otros middlewares
       'conductor' => \App\Http\Middleware\EsConductor::class,
   ];
   ```

#### B. Crear datos de prueba:

1. **Crear seeder:**
   ```bash
   php artisan make:seeder ConductorTestDataSeeder
   ```

2. **Copiar contenido:**
   ```bash
   cp backend/ConductorTestDataSeeder.php database/seeders/ConductorTestDataSeeder.php
   ```

3. **Ejecutar seeder:**
   ```bash
   php artisan db:seed --class=ConductorTestDataSeeder
   ```

### 2. Configurar el Backend

#### A. Verificar modelos y relaciones:

**Modelo User (`app/Models/User.php`):**
```php
protected $fillable = [
    'name', 'email', 'password', 'isConductor', 'isPasajero', 'isActive'
];

protected $casts = [
    'isConductor' => 'boolean',
    'isPasajero' => 'boolean',
    'isActive' => 'boolean',
];

public function conductor()
{
    return $this->hasOne(Conductor::class);
}
```

**Modelo Conductor (`app/Models/Conductor.php`):**
```php
protected $fillable = [
    'user_id', 'ci', 'nroLicencia', 'fechaVencimientoLicencia', 
    'asociacion_id', 'isActive'
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function asociacion()
{
    return $this->belongsTo(Asociacion::class);
}

public function vehiculos()
{
    return $this->hasMany(Vehiculo::class);
}
```

**Modelo Vehiculo (`app/Models/Vehiculo.php`):**
```php
protected $fillable = [
    'modelo', 'anio', 'placa', 'color', 'capacidad',
    'fotoPlaca', 'fotoFrontalLateral', 'isActive', 'isApproved',
    'conductor_id', 'linea_id'
];

protected $casts = [
    'isActive' => 'boolean',
    'isApproved' => 'boolean',
];

public function conductor()
{
    return $this->belongsTo(Conductor::class);
}

public function linea()
{
    return $this->belongsTo(Linea::class);
}
```

#### B. Verificar campos en base de datos:

**Migración para tabla `users`:**
```php
$table->boolean('isConductor')->default(false);
$table->boolean('isPasajero')->default(true);
$table->boolean('isActive')->default(true);
```

**Migración para tabla `conductors`:**
```php
$table->string('ci')->unique();
$table->string('nroLicencia')->unique();
$table->date('fechaVencimientoLicencia')->nullable();
$table->foreignId('asociacion_id')->constrained('asociaciones');
$table->boolean('isActive')->default(true);
```

**Migración para tabla `vehiculos`:**
```php
$table->boolean('isActive')->default(true);
$table->boolean('isApproved')->default(false);
$table->foreignId('conductor_id')->constrained('conductors');
$table->foreignId('linea_id')->constrained('lineas');
```

**Migración para tabla `asociaciones`:**
```php
$table->boolean('isActive')->default(true);
```

**Migración para tabla `rutas`:**
```php
$table->boolean('isActive')->default(true);
```

### 3. Probar el Sistema Completo

#### A. Iniciar servicios:

1. **Backend Laravel:**
   ```bash
   php artisan serve
   php artisan reverb:start --host=0.0.0.0 --port=8080
   ```

2. **Frontend Flutter:**
   ```bash
   flutter run
   ```

#### B. Flujo de pruebas:

1. **Login como conductor:**
   - Email: `conductor@test.com`
   - Password: `password`

2. **Verificar datos del conductor:**
   - Perfil cargado correctamente
   - Vehículos disponibles (ABC-123 activo, XYZ-789 inactivo)
   - Rutas disponibles (101A, 101B)

3. **Iniciar turno:**
   - Seleccionar vehículo ABC-123
   - Seleccionar ruta 101A
   - Verificar que inicia transmisión de ubicación

4. **Verificar transmisión WebSocket:**
   - Abrir consola del navegador en `http://localhost:8080`
   - Verificar eventos de ubicación en tiempo real

5. **Probar como pasajero:**
   - Crear cuenta de pasajero
   - Ver líneas disponibles
   - Ver unidades en tiempo real en el mapa

#### C. Casos de prueba específicos:

1. **Conductor sin asociación activa:**
   - Login: `conductor2@test.com`
   - Debe mostrar error: "Asociación inactiva"

2. **Vehículo inactivo:**
   - Intentar seleccionar vehículo XYZ-789
   - Debe estar deshabilitado en la UI

3. **Validaciones de turno:**
   - Intentar iniciar turno sin vehículo
   - Intentar iniciar turno sin ruta
   - Verificar que no permite duplicar turnos activos

### 4. Endpoints a Probar

#### A. Conductor endpoints:
```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"conductor@test.com","password":"password"}'

# Perfil del conductor
curl -X GET http://localhost:8000/api/conductor/profile \
  -H "Authorization: Bearer {token}"

# Vehículos del conductor
curl -X GET http://localhost:8000/api/conductor/vehiculos \
  -H "Authorization: Bearer {token}"

# Rutas disponibles
curl -X GET http://localhost:8000/api/conductor/rutas \
  -H "Authorization: Bearer {token}"

# Validar vehículo
curl -X GET http://localhost:8000/api/conductor/vehiculos/1/validar \
  -H "Authorization: Bearer {token}"
```

#### B. Turnos endpoints:
```bash
# Iniciar turno
curl -X POST http://localhost:8000/api/turnos/iniciar \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"vehiculo_id":1,"ruta_id":1}'

# Transmitir ubicación
curl -X POST http://localhost:8000/api/ubicacion/transmitir \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"turno_id":1,"ruta_id":1,"ubicacion":{"lat":-17.123,"lng":-65.456}}'
```

### 5. Depuración y Logs

#### A. Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

#### B. Flutter debug:
```bash
flutter logs
```

#### C. WebSocket debug:
```bash
# En navegador, consola:
const socket = new WebSocket('ws://localhost:8080');
socket.onmessage = (event) => console.log('WebSocket:', event.data);
```

## 🔧 Solución de Problemas Comunes

### 1. Error de CORS:
Verificar `config/cors.php`:
```php
'paths' => ['api/*', 'broadcasting/auth'],
'allowed_origins' => ['*'],
```

### 2. Error de WebSocket:
Verificar que Reverb esté corriendo:
```bash
php artisan reverb:start --host=0.0.0.0 --port=8080
```

### 3. Error de permisos de ubicación:
En Android, verificar permisos en `android/app/src/main/AndroidManifest.xml`:
```xml
<uses-permission android:name="android.permission.ACCESS_FINE_LOCATION" />
<uses-permission android:name="android.permission.ACCESS_COARSE_LOCATION" />
```

### 4. Error de Google Maps:
Verificar API key en `android/app/src/main/AndroidManifest.xml`:
```xml
<meta-data
    android:name="com.google.android.geo.API_KEY"
    android:value="YOUR_API_KEY" />
```

## ✅ Criterios de Éxito

1. **Conductor puede hacer login** y ver su perfil completo
2. **Vehículos y rutas se cargan** desde el backend real
3. **Validaciones de negocio funcionan** (asociación activa, vehículo aprobado)
4. **Turno se inicia correctamente** con vehículo y ruta seleccionados
5. **Ubicación se transmite** via WebSockets en tiempo real
6. **Pasajero puede ver** unidades activas en el mapa
7. **Sistema maneja errores** graciosamente (conexión, permisos, datos)

Una vez completados estos pasos, el sistema estará completamente funcional con datos reales del backend.
