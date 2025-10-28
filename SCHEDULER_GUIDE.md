# Guía de Configuración del Scheduler

Esta guía explica cómo configurar y gestionar las tareas programadas (scheduler) de ShadeFinder API.

## Tareas Programadas

ShadeFinder API ejecuta automáticamente dos tareas:

### 1. Sincronización con Shopify (`sync:shopify`)

**Frecuencia**: Cada 5 minutos  
**Función**: Sincroniza productos, variantes y tonos desde Shopify  
**Cron Expression**: `*/5 * * * *`

**Configuración especial:**
- ✅ `withoutOverlapping()`: Evita que se ejecute si aún está corriendo
- ✅ `onOneServer()`: Solo se ejecuta en un servidor (importante en clusters)
- ✅ `appendOutputTo()`: Guarda logs en `storage/logs/shopify-sync.log`

### 2. Limpieza de Logs (`matches:cleanup`)

**Frecuencia**: Diariamente a medianoche  
**Función**: Elimina registros de MatchLog con más de 30 días  
**Cron Expression**: `0 0 * * *`

**Objetivo**: Mantener la base de datos optimizada y evitar crecimiento excesivo.

## Configuración en Diferentes Entornos

### 🖥️ Servidor Local (Desarrollo)

Para desarrollo, puedes ejecutar el scheduler manualmente o usar un observador:

```bash
# Opción 1: Ejecutar manualmente
php artisan schedule:run

# Opción 2: Ejecutar en bucle (simula cron)
watch -n 60 php artisan schedule:run
```

### 🌐 cPanel (Hosting Compartido)

#### Paso 1: Acceder a Cron Jobs

1. Inicia sesión en cPanel
2. Busca y haz clic en **"Cron Jobs"** (en la sección "Advanced")

#### Paso 2: Configurar el Cron Job

**Configuración recomendada:**

| Campo | Valor |
|-------|-------|
| Minute | `*` |
| Hour | `*` |
| Day | `*` |
| Month | `*` |
| Weekday | `*` |

**Comando:**
```bash
cd /home/usuario/shadefinder-api && php artisan schedule:run >> /dev/null 2>&1
```

**Importante:**
- Reemplaza `/home/usuario/shadefinder-api` con tu ruta real
- Para encontrar la ruta, ejecuta `pwd` en el terminal SSH de tu proyecto

#### Paso 3: Configurar Email de Notificaciones (Opcional)

En cPanel, puedes configurar un email para recibir notificaciones:
- Deja en blanco para no recibir emails
- O ingresa tu email para recibir alertas si hay errores

#### Paso 4: Guardar

Haz clic en **"Add New Cron Job"**

### 🐧 Servidor Linux (VPS/Dedicated)

#### Via crontab

```bash
# Editar crontab del usuario actual
crontab -e

# Agregar esta línea al final:
* * * * * cd /var/www/shadefinder-api && php artisan schedule:run >> /dev/null 2>&1

# Guardar y salir (Ctrl+X, luego Y, luego Enter)
```

#### Verificar que el cron está activo

```bash
# Listar cron jobs actuales
crontab -l

# Ver logs del cron (Ubuntu/Debian)
grep CRON /var/log/syslog

# Ver logs del cron (CentOS/RHEL)
grep CRON /var/log/cron
```

#### Como usuario web server (www-data, nginx, apache)

```bash
# Editar crontab del usuario www-data
sudo crontab -u www-data -e

# Agregar:
* * * * * cd /var/www/shadefinder-api && php artisan schedule:run >> /dev/null 2>&1
```

### ☁️ Servicios Cloud

#### Laravel Forge

Forge configura automáticamente el scheduler. Solo asegúrate de que esté habilitado:
1. Ve a tu servidor en Forge
2. Haz clic en el sitio
3. En la pestaña "Scheduler", verifica que esté "Enabled"

#### Heroku

Usa Heroku Scheduler addon:

```bash
# Instalar addon
heroku addons:create scheduler:standard

# Configurar tarea
heroku addons:open scheduler
```

En el dashboard, agrega:
- **Frequency**: Every 10 minutes
- **Command**: `php artisan schedule:run`

#### AWS EC2

Sigue las instrucciones de "Servidor Linux" arriba.

#### DigitalOcean

Sigue las instrucciones de "Servidor Linux" arriba.

### 🔧 Hosting sin soporte para Cron

Si tu hosting no permite configurar cron jobs, usa un servicio externo:

#### EasyCron

1. Regístrate en https://www.easycron.com/
2. Crea un nuevo cron job:
   - **URL**: `https://tu-dominio.com/run-scheduler` (crear endpoint)
   - **Frequency**: Every 1 minute

#### Cron-job.org

1. Regístrate en https://cron-job.org/
2. Crea un nuevo cron job:
   - **URL**: `https://tu-dominio.com/run-scheduler`
   - **Schedule**: `* * * * *` (cada minuto)

#### Endpoint personalizado (routes/web.php)

```php
Route::get('/run-scheduler', function () {
    // Validar token de seguridad
    if (request('token') !== config('app.scheduler_token')) {
        abort(403);
    }
    
    Artisan::call('schedule:run');
    return 'Scheduler executed';
})->middleware('throttle:10,1'); // Máximo 10 peticiones por minuto
```

Agrega a `.env`:
```bash
SCHEDULER_TOKEN=tu-token-secreto-aleatorio-aqui
```

Configura el servicio externo para llamar:
```
https://tu-dominio.com/run-scheduler?token=tu-token-secreto-aleatorio-aqui
```

## Verificación

### Ver tareas programadas

```bash
php artisan schedule:list
```

**Salida esperada:**
```
  */5 * * * *  php artisan sync:shopify ....... Next Due: 2 minutes from now
  0   0 * * *  php artisan matches:cleanup ... Next Due: 4 hours from now
```

### Ejecutar manualmente

```bash
# Ejecutar todas las tareas que estén programadas para "ahora"
php artisan schedule:run

# Ejecutar tarea específica
php artisan sync:shopify
php artisan matches:cleanup

# Ejecutar con confirmación
php artisan matches:cleanup --no-interaction
```

### Ver logs

```bash
# Log de sincronización Shopify
tail -f storage/logs/shopify-sync.log

# Log general de Laravel
tail -f storage/logs/laravel.log

# Últimas 100 líneas
tail -n 100 storage/logs/shopify-sync.log
```

## Solución de Problemas

### El scheduler no se ejecuta

**Causa posible:** Cron job no configurado o ruta incorrecta

**Solución:**
1. Verifica que el cron esté activo: `crontab -l`
2. Verifica la ruta en el comando cron
3. Ejecuta manualmente: `php artisan schedule:run`
4. Revisa logs del cron del sistema

### Las tareas se ejecutan múltiples veces

**Causa posible:** Múltiples cron jobs configurados

**Solución:**
1. Revisa crontab: `crontab -l`
2. Elimina duplicados: `crontab -e`
3. Asegúrate de usar `onOneServer()` en las tareas

### Error: "withoutOverlapping requires cache"

**Causa posible:** Cache no configurado

**Solución:**
```bash
# Configurar cache en .env
CACHE_DRIVER=file  # o database, redis

# Si usas database, ejecutar migración
php artisan cache:table
php artisan migrate
```

### Log de Shopify no se crea

**Causa posible:** Permisos de escritura

**Solución:**
```bash
# Dar permisos a storage
chmod -R 775 storage
chown -R www-data:www-data storage  # o usuario de tu web server
```

### Las tareas no aparecen en schedule:list

**Causa posible:** Archivo console.php no se está leyendo

**Solución:**
1. Limpiar cache: `php artisan config:clear`
2. Verificar que `routes/console.php` tenga el código correcto
3. Reiniciar servidor: `php artisan config:cache`

## Personalización

### Cambiar frecuencia de sincronización

Edita `routes/console.php`:

```php
// De cada 5 minutos a cada 15 minutos
Schedule::command('sync:shopify')
    ->everyFifteenMinutes()  // Cambiar aquí
    ->withoutOverlapping()
    ->onOneServer()
    ->appendOutputTo(storage_path('logs/shopify-sync.log'));
```

**Opciones disponibles:**
- `->everyMinute()` - Cada minuto
- `->everyFiveMinutes()` - Cada 5 minutos
- `->everyTenMinutes()` - Cada 10 minutos
- `->everyFifteenMinutes()` - Cada 15 minutos
- `->everyThirtyMinutes()` - Cada 30 minutos
- `->hourly()` - Cada hora
- `->daily()` - Diariamente
- `->weekly()` - Semanalmente
- `->monthly()` - Mensualmente

### Cambiar días de retención de logs

```bash
# En lugar de 30 días, mantener 60 días
php artisan matches:cleanup --days=60
```

O editar el scheduler en `routes/console.php`:

```php
Schedule::command('matches:cleanup --days=60')
    ->daily()
    ->description('Limpia logs de matches antiguos (>60 días)');
```

### Agregar notificaciones por email

```php
use Illuminate\Support\Facades\Mail;

Schedule::command('sync:shopify')
    ->everyFiveMinutes()
    ->onFailure(function () {
        Mail::raw('Sync failed!', function ($message) {
            $message->to('admin@example.com')
                   ->subject('Shopify Sync Failed');
        });
    })
    ->onSuccess(function () {
        Log::info('Shopify sync completed successfully');
    });
```

## Mejores Prácticas

1. ✅ **Monitorea los logs** regularmente
2. ✅ **Configura alertas** para errores críticos
3. ✅ **Usa `withoutOverlapping()`** para tareas largas
4. ✅ **Usa `onOneServer()`** si tienes múltiples servidores
5. ✅ **Mantén logs rotativos** para no llenar el disco
6. ✅ **Prueba el scheduler** en desarrollo antes de producción
7. ✅ **Documenta cambios** en la frecuencia de las tareas

## Rotación de Logs

Para evitar que los logs crezcan infinitamente, configura rotación:

### Opción 1: Laravel Log Rotation (config/logging.php)

```php
'daily' => [
    'driver' => 'daily',
    'path' => storage_path('logs/laravel.log'),
    'level' => env('LOG_LEVEL', 'debug'),
    'days' => 14,  // Mantener últimos 14 días
],
```

### Opción 2: logrotate (Linux)

Crea `/etc/logrotate.d/shadefinder`:

```
/var/www/shadefinder-api/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    missingok
    create 0640 www-data www-data
}
```

---

¿Necesitas ayuda? Revisa los logs en `storage/logs/` o contacta al equipo de desarrollo.
