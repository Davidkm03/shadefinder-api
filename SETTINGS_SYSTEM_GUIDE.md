# Sistema de Configuración Dinámica - Guía Completa

## 📋 Resumen

Sistema completo de configuración dinámica para gestionar todas las configuraciones del Shade Finder desde una interfaz web.

## 🗂️ Archivos Creados

### 1. Base de Datos
- **Migration**: `database/migrations/2025_10_27_000010_create_settings_table.php`
- **Model**: `app/Models/Setting.php`
- **Seeder**: `database/seeders/SettingsSeeder.php`

### 2. Backend
- **Controller**: `app/Http/Controllers/Admin/SettingController.php`
- **Routes**: `routes/web.php` (4 rutas agregadas)
- **Service**: `app/Services/OpenAIService.php` (método `healthCheck()` agregado)

### 3. Frontend
- **View**: `resources/views/admin/settings/index.blade.php`
- **Navigation**: `resources/views/layouts/navigation.blade.php` (enlace agregado)

## 📊 Estructura de la Tabla `settings`

```sql
id                  - ID autoincremental
key                 - Clave única (ej: 'shopify_store_domain')
value               - Valor de la configuración
type                - Tipo de campo (text, textarea, boolean, color, etc.)
group               - Grupo (general, shopify, openai, widget, privacy)
label               - Etiqueta que se muestra al usuario
description         - Descripción opcional
is_secret           - Flag para datos sensibles (passwords, tokens)
created_at          - Fecha de creación
updated_at          - Fecha de actualización
```

## ⚙️ Grupos de Configuración

### 🏢 General (3 configuraciones)
- `app_name` - Nombre de la aplicación
- `company_name` - Nombre de la empresa
- `support_email` - Email de soporte

### 🛍️ Shopify (5 configuraciones)
- `shopify_store_domain` - Dominio de la tienda
- `shopify_admin_token` - Token de API (secreto)
- `shopify_storefront_url` - URL pública
- `shopify_sync_enabled` - Sincronización automática
- `shopify_product_filter` - Filtros de productos

### 🤖 OpenAI (3 configuraciones)
- `openai_api_key` - API Key (secreto)
- `openai_model` - Modelo a usar (gpt-4o-mini, gpt-4o, gpt-3.5-turbo)
- `openai_enabled` - Habilitar explicaciones IA

### 🎨 Widget (7 configuraciones)
- `widget_title` - Título del widget
- `widget_primary_color` - Color principal (#000000)
- `widget_button_text` - Texto del botón
- `widget_show_camera` - Mostrar opción de cámara
- `widget_show_upload` - Mostrar opción de subir foto
- `widget_consent_text` - Texto de consentimiento
- `widget_show_ai_explanation` - Mostrar explicación IA

### 🔒 Privacidad (3 configuraciones)
- `privacy_store_images` - Almacenar imágenes
- `privacy_store_ip` - Almacenar IP
- `privacy_retention_days` - Días de retención de logs

## 🔧 Uso del Modelo

### Obtener configuraciones
```php
use App\Models\Setting;

// Obtener con valor por defecto
$storeDomain = Setting::get('shopify_store_domain', 'mi-tienda.myshopify.com');

// Obtener sin default
$apiKey = Setting::get('openai_api_key');

// Boolean
$syncEnabled = Setting::get('shopify_sync_enabled') === 'true';
```

### Actualizar configuraciones
```php
// Actualizar un valor
Setting::set('widget_primary_color', '#FF5733');

// Actualizar múltiples
Setting::set('shopify_store_domain', 'nueva-tienda.myshopify.com');
Setting::set('shopify_admin_token', 'shpat_...');
```

### Limpiar caché
```php
// Limpiar toda la caché de configuraciones
Setting::flush();
```

## 🌐 Rutas Disponibles

```
GET     /admin/settings                    → Ver todas las configuraciones
PUT     /admin/settings                    → Guardar cambios
POST    /admin/settings/test-shopify       → Probar conexión Shopify
POST    /admin/settings/test-openai        → Probar conexión OpenAI
```

## 🎨 Tipos de Campos Soportados

1. **text** - Campo de texto simple
2. **textarea** - Área de texto multilínea
3. **password** - Campo de contraseña (oculto)
4. **boolean** - Checkbox (true/false)
5. **color** - Selector de color
6. **select** - Menú desplegable
7. **number** - Campo numérico

## 🔄 Sincronización con .env

El controlador automáticamente sincroniza estas configuraciones con el archivo `.env`:
- `SHOPIFY_STORE_DOMAIN`
- `SHOPIFY_ADMIN_TOKEN`
- `OPENAI_API_KEY`
- `OPENAI_MODEL`

## 🧪 Funciones de Prueba

### Probar Shopify
```javascript
// Llamada AJAX desde el frontend
POST /admin/settings/test-shopify

// Respuesta exitosa:
{
    "success": true,
    "message": "Conexión exitosa con Shopify",
    "output": "..."
}
```

### Probar OpenAI
```javascript
// Llamada AJAX desde el frontend
POST /admin/settings/test-openai

// Respuesta exitosa:
{
    "success": true,
    "message": "Conexión exitosa con OpenAI",
    "model": "gpt-4o-mini"
}
```

## 📝 Ejemplo de Uso Completo

```php
// En un controlador
use App\Models\Setting;

class ShadeFinderController extends Controller
{
    public function findShade(Request $request)
    {
        // Obtener configuraciones
        $openaiEnabled = Setting::get('openai_enabled') === 'true';
        $storeImages = Setting::get('privacy_store_images') === 'true';
        
        // Lógica de negocio...
        
        if ($openaiEnabled) {
            $openai = app(OpenAIService::class);
            $explanation = $openai->explainShadeMatch(...);
        }
        
        if (!$storeImages) {
            // No guardar la imagen del usuario
        }
    }
}
```

## 🔐 Seguridad

- Los campos marcados como `is_secret = true` se muestran como password
- Los valores sensibles deben manejarse con cuidado
- La caché se limpia automáticamente al actualizar
- Los checkboxes no marcados se guardan como 'false'

## 📱 Interfaz de Usuario

### Características:
- ✅ Interfaz limpia y organizada por grupos
- ✅ Validación en tiempo real
- ✅ Feedback visual de éxito/error
- ✅ Botones de prueba de conexión
- ✅ Responsive (móvil y desktop)
- ✅ Campos con descripciones claras
- ✅ Selectores de color visuales

## 🚀 Acceso

URL: `http://localhost:8000/admin/settings`

Solo accesible para usuarios con rol `admin`.

## 📌 Notas Importantes

1. **Caché**: Las configuraciones se cachean por 1 hora (3600 segundos)
2. **Boolean**: Los valores booleanos se guardan como strings 'true' o 'false'
3. **.env**: Algunos valores críticos se sincronizan automáticamente con .env
4. **Seguridad**: Los campos secretos usan type="password" en el frontend

## 🎯 Próximos Pasos

Para usar las configuraciones en tu código:

```php
// En tus servicios
$openaiKey = Setting::get('openai_api_key');
$shopifyDomain = Setting::get('shopify_store_domain');
$widgetColor = Setting::get('widget_primary_color', '#000000');

// En tus vistas
@php
    $widgetTitle = \App\Models\Setting::get('widget_title');
    $showCamera = \App\Models\Setting::get('widget_show_camera') === 'true';
@endphp
```

---

**¡Sistema de configuración completo y funcional!** 🎉
