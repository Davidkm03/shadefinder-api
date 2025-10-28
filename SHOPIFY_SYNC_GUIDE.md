# Guía de Sincronización con Shopify

Esta guía explica cómo sincronizar productos de maquillaje desde Shopify a ShadeFinder API.

## Configuración Inicial

### 1. Crear Custom App en Shopify

1. En tu tienda Shopify, ve a **Settings** → **Apps and sales channels**
2. Haz clic en **Develop apps**
3. Clic en **Create an app**
4. Dale un nombre: "ShadeFinder Sync"
5. En la pestaña **Configuration**, haz clic en **Configure Admin API scopes**
6. Selecciona los siguientes permisos:
   - ✅ `read_products`
   - ✅ `read_product_listings`
   - ✅ `read_metafields`
7. Guarda los cambios
8. En la pestaña **API credentials**, haz clic en **Install app**
9. Copia el **Admin API access token** (comienza con `shpat_`)

### 2. Configurar Variables de Entorno

Edita tu archivo `.env`:

```bash
SHOPIFY_SHOP_DOMAIN=tu-tienda.myshopify.com
SHOPIFY_ACCESS_TOKEN=shpat_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
SHOPIFY_API_VERSION=2024-10
```

**Importante:**
- `SHOPIFY_SHOP_DOMAIN` debe ser tu dominio completo de myshopify.com
- `SHOPIFY_ACCESS_TOKEN` es el token que copiaste en el paso anterior
- `SHOPIFY_API_VERSION` usa la versión más reciente de la API de Shopify

## Métodos de Mapeo de Tonos

ShadeFinder soporta dos métodos para mapear tonos de maquillaje:

### Método 1: Metafields de Shopify (Recomendado)

Este método es automático y se actualiza cada vez que sincronizas.

#### Configurar Metafields en Shopify

1. En Shopify Admin, ve a **Settings** → **Custom data**
2. Selecciona **Variants**
3. Crea tres definiciones de metafield:

**Metafield 1: Nombre del Tono**
- Namespace y key: `tone.name`
- Tipo: Single line text
- Descripción: Nombre del tono de maquillaje

**Metafield 2: Color Hexadecimal**
- Namespace y key: `tone.hex`
- Tipo: Single line text
- Descripción: Color hexadecimal del tono (ej: #F5E6D3)

**Metafield 3: Subtono**
- Namespace y key: `tone.undertone`
- Tipo: Single line text
- Descripción: Subtono (warm, cool, neutral, olive)

#### Agregar Valores a las Variantes

1. Edita un producto en Shopify
2. En cada variante, busca la sección **Metafields**
3. Completa los campos:
   - **tone.name**: ej. "Light Ivory"
   - **tone.hex**: ej. "#F5E6D3" o "F5E6D3"
   - **tone.undertone**: ej. "cool"

**Ejemplo:**

| Variante | tone.name | tone.hex | tone.undertone |
|----------|-----------|----------|----------------|
| Small | Light Ivory | #F5E6D3 | cool |
| Medium | Light Beige | #F0D5B8 | neutral |
| Large | Medium Beige | #D4A574 | warm |

### Método 2: Archivo CSV Manual

Si no puedes usar metafields, usa el mapeo CSV.

#### Editar shades_mapping.csv

1. Abre `storage/app/shades_mapping.csv`
2. Agrega una fila por cada variante:

```csv
sku,shade_name,hex,undertone
FOUND-LI,Light Ivory,#F5E6D3,cool
FOUND-LB,Light Beige,#F0D5B8,neutral
FOUND-MB,Medium Beige,#D4A574,warm
FOUND-TAN,Tan,#C68642,warm
FOUND-DEP,Deep Espresso,#8D5524,warm
FOUND-RI,Rich Ivory,#EDD6BB,neutral
FOUND-HO,Honey,#DCA65A,warm
FOUND-CA,Caramel,#B88450,warm
FOUND-CH,Chestnut,#A67543,warm
FOUND-MA,Mahogany,#704228,warm
```

**Columnas:**
- `sku`: SKU exacto de la variante en Shopify
- `shade_name`: Nombre descriptivo del tono
- `hex`: Color hexadecimal (con o sin #)
- `undertone`: warm, cool, neutral, o olive

**Notas:**
- El SKU debe coincidir EXACTAMENTE con el SKU en Shopify
- Los valores de hex sin # también funcionan
- El undertone debe ser uno de: warm, cool, neutral, olive

## Ejecutar Sincronización

### Sincronización Completa

```bash
php artisan sync:shopify
```

**Salida esperada:**

```
🚀 Iniciando sincronización con Shopify...

✓ Cargadas 10 filas de mapeo desde CSV

📦 Obteniendo productos de Shopify...
✓ Se encontraron 3 productos

 3/3 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%

📊 Estadísticas de sincronización:

+-------------------------+---------+
| Métrica                 | Cantidad|
+-------------------------+---------+
| Productos sincronizados | 3       |
| Variantes procesadas    | 18      |
| Tonos mapeados          | 15      |
| Errores encontrados     | 0       |
+-------------------------+---------+

✅ Sincronización completada sin errores!
```

### Prioridad de Métodos

El comando `sync:shopify` usa este orden de prioridad:

1. **Metafields de Shopify** (namespace "tone")
   - Si existen `tone.name`, `tone.hex`, y `tone.undertone` → usa metafields
2. **Mapeo CSV** (`storage/app/shades_mapping.csv`)
   - Si no hay metafields → busca por SKU en CSV
3. **Sin mapeo**
   - Si no hay metafields ni CSV match → no crea Shade

## Verificar Resultados

### Revisar en la Base de Datos

```bash
# Ver productos sincronizados
php artisan tinker
>>> App\Models\Product::count()
=> 3

>>> App\Models\Variant::count()
=> 18

>>> App\Models\Shade::count()
=> 15

# Ver un producto con sus relaciones
>>> $product = App\Models\Product::with('variants.shade')->first();
>>> $product->title
=> "Foundation Product"
>>> $product->variants->count()
=> 6
```

### Probar API

```bash
# Listar productos
curl http://localhost:8000/api/products

# Buscar producto específico
curl "http://localhost:8000/api/products?handle=foundation-product"
```

## Solución de Problemas

### Error: "Shopify no está configurado"

**Causa:** Variables de entorno no configuradas

**Solución:**
1. Verifica que `.env` tenga `SHOPIFY_SHOP_DOMAIN` y `SHOPIFY_ACCESS_TOKEN`
2. El dominio debe incluir `.myshopify.com`
3. El token debe comenzar con `shpat_`

### Error: "No se encontraron productos"

**Causa:** No hay productos con "foundation" o "base" en el título

**Solución:**
1. Verifica que tus productos tengan "foundation" o "base" en el título
2. O modifica el filtro en `app/Console/Commands/SyncShopifyProducts.php`:

```php
$products = $this->shopify->getAllProducts([
    'title_contains' => ['foundation', 'base', 'corrector', 'concealer'],
]);
```

### Tonos no se mapean automáticamente

**Causa:** Metafields no configurados y CSV no coincide con SKUs

**Solución:**
1. Revisa los logs en `storage/logs/laravel.log`
2. Verifica que los SKUs en CSV coincidan exactamente con Shopify
3. Considera usar metafields para automatización completa

### Hex inválido en CSV

**Causa:** Formato de color hexadecimal incorrecto

**Solución:**
- Formato correcto: `#F5E6D3` o `F5E6D3`
- Debe tener exactamente 6 caracteres hexadecimales (0-9, A-F)
- Ejemplo incorrecto: `#FFF` (muy corto), `GHIJKL` (no hexadecimal)

## Programar Sincronización Automática

Para sincronizar automáticamente cada noche:

### 1. Agregar a Schedule (Laravel Task Scheduler)

Edita `app/Console/Kernel.php` o `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('sync:shopify')->daily();
```

### 2. Configurar Cron Job

En tu servidor, agrega:

```bash
crontab -e
```

Agrega la línea:

```
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Mejores Prácticas

### 1. Usa Metafields para Automatización

✅ **Recomendado:** Configurar metafields en Shopify
- Sincronización automática
- Sin mantenimiento manual del CSV
- Actualizaciones en tiempo real

❌ **No recomendado:** Solo CSV
- Requiere edición manual
- Propenso a errores de tipeo
- Hay que actualizar después de agregar productos

### 2. Valida Colores Hexadecimales

Antes de sincronizar, asegúrate de que los colores hex sean válidos:
- Usa herramientas como [ColorPicker](https://htmlcolorcodes.com/)
- Copia el código hex exacto del color del producto
- Prueba con pocos productos primero

### 3. Nombra los Tonos Consistentemente

Usa nombres descriptivos y consistentes:
- ✅ "Light Ivory", "Medium Beige", "Deep Espresso"
- ❌ "LI", "Shade 2", "Tono oscuro"

### 4. Documenta los Subtonos

Mantén consistencia en undertones:
- `warm` - Tonos amarillos/dorados
- `cool` - Tonos rosados/rojizos
- `neutral` - Balance entre warm y cool
- `olive` - Tonos verdosos/oliváceos

## Flujo de Trabajo Recomendado

1. **Configuración inicial:**
   - Crear custom app en Shopify
   - Configurar metafields
   - Agregar credenciales a `.env`

2. **Primera sincronización:**
   - Ejecutar `php artisan sync:shopify`
   - Verificar resultados en la base de datos
   - Probar con API

3. **Agregar tonos a variantes existentes:**
   - Editar metafields en Shopify
   - Re-ejecutar sincronización

4. **Mantenimiento:**
   - Programar sincronización diaria
   - Revisar logs ocasionalmente
   - Actualizar metafields cuando agregues productos nuevos

---

¿Necesitas ayuda? Revisa los logs en `storage/logs/laravel.log` o contacta al equipo de desarrollo.
