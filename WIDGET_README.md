# ShadeFinder Widget - Documentación

Widget JavaScript embebible para análisis de tono de piel y matching de productos de maquillaje.

## 🚀 Inicio Rápido

### 1. Instalación

#### Opción A: Desde CDN o servidor propio

```html
<!-- En tu página HTML -->
<div data-dnature-shadefinder data-product-handle="foundation"></div>
<script src="https://tu-dominio.com/widget.js"></script>
```

#### Opción B: En Shopify Theme

1. Sube `widget.js` a los assets de tu tema
2. En `product.liquid` o donde quieras mostrar el widget:

```liquid
<div 
  data-dnature-shadefinder 
  data-product-handle="{{ product.handle }}"
  data-shop-domain="{{ shop.domain }}"
></div>

{{ 'widget.js' | asset_url | script_tag }}
```

### 2. Configuración

Antes de cargar el script, configura la URL del API:

```html
<script>
  window.SHADEFINDER_API_URL = 'https://tu-api.com/api';
</script>
<script src="widget.js"></script>
```

## 📋 Atributos del Contenedor

| Atributo | Requerido | Descripción |
|----------|-----------|-------------|
| `data-dnature-shadefinder` | ✅ Sí | Inicializa el widget en este elemento |
| `data-product-handle` | ❌ No | Handle del producto para filtrar resultados |
| `data-shop-domain` | ❌ No | Dominio de la tienda Shopify (para links) |

### Ejemplos

```html
<!-- Widget básico -->
<div data-dnature-shadefinder></div>

<!-- Widget con producto específico -->
<div 
  data-dnature-shadefinder 
  data-product-handle="liquid-foundation"
></div>

<!-- Widget completo para Shopify -->
<div 
  data-dnature-shadefinder 
  data-product-handle="liquid-foundation"
  data-shop-domain="mi-tienda.myshopify.com"
></div>
```

## 🎨 Características

- ✅ **Captura desde cámara** (requiere HTTPS en producción)
- ✅ **Subida de imagen** desde galería
- ✅ **Análisis de tono de piel** con algoritmo CIEDE2000
- ✅ **Matching de productos** basado en valores LAB
- ✅ **Responsive** y optimizado para móviles
- ✅ **Compatible** con iOS Safari y Chrome Android
- ✅ **Sin dependencias** externas
- ✅ **Consentimiento del usuario** requerido

## 🔧 API JavaScript

### Inicialización Automática

El widget se inicializa automáticamente cuando el DOM está listo.

```javascript
// Ya incluido en widget.js
document.addEventListener('DOMContentLoaded', () => {
  window.initShadeFinder();
});
```

### Inicialización Manual

```javascript
// Crear widget programáticamente
const container = document.querySelector('#mi-contenedor');
const widget = new DNatureShadeFinderWidget(container);

// Destruir widget
widget.destroy();
```

### Re-inicializar Widgets

```javascript
// Útil después de cargar contenido dinámicamente
window.initShadeFinder();
```

## 🎛️ Configuración Avanzada

### Modificar Configuración Global

Edita `widget.js` para cambiar la configuración:

```javascript
const CONFIG = {
  apiBaseUrl: 'https://tu-api.com/api',  // URL del API
  maxImageSize: 640,                      // Máximo tamaño de imagen
  jpegQuality: 0.85,                      // Calidad JPEG (0-1)
  errorDisplayTime: 5000,                 // Tiempo de error (ms)
  styles: `/* Tus estilos personalizados */`
};
```

### Personalizar Estilos

El widget usa clases CSS con prefijo `dnature-sf-`:

```css
/* Personalizar en tu CSS */
.dnature-sf {
  max-width: 600px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.dnature-sf button {
  background: #your-brand-color;
}

.dnature-sf .sf-card:hover {
  transform: scale(1.02);
}
```

## 📱 Compatibilidad

### Navegadores Soportados

| Navegador | Desktop | Mobile | Cámara |
|-----------|---------|--------|--------|
| Chrome | ✅ 90+ | ✅ 90+ | ✅ |
| Firefox | ✅ 88+ | ✅ 88+ | ✅ |
| Safari | ✅ 14+ | ✅ 14+ | ✅ |
| Edge | ✅ 90+ | ✅ 90+ | ✅ |

### Requisitos

- **HTTPS**: Requerido en producción para acceso a cámara
- **getUserMedia API**: Soportado en todos los navegadores modernos
- **Canvas API**: Para procesamiento de imágenes
- **Fetch API**: Para comunicación con el backend

## 🔒 Seguridad y Privacidad

### Consentimiento del Usuario

El widget requiere que el usuario marque explícitamente una casilla de consentimiento antes de analizar la imagen.

### Procesamiento de Imágenes

- Las imágenes se procesan localmente en el navegador antes de enviarlas al API
- Se redimensionan automáticamente a máximo 640px
- Se comprimen en JPEG con calidad configurable (85% por defecto)

### CORS

Asegúrate de que tu API tenga CORS configurado:

```php
// config/cors.php
'allowed_origins' => [
    'https://*.myshopify.com',
    'https://tu-dominio.com',
],
```

## 🐛 Solución de Problemas

### La cámara no funciona

**Problema**: El botón de cámara no hace nada o muestra error.

**Soluciones**:
1. Verifica que estés usando HTTPS (requerido en producción)
2. Confirma que diste permisos de cámara al navegador
3. Intenta en una ventana normal (no privada/incógnito)
4. Algunos navegadores bloquean cámara en iframes

**Verificar en consola**:
```javascript
navigator.mediaDevices.getUserMedia({video: true})
  .then(stream => console.log('Camera OK!'))
  .catch(err => console.error('Camera error:', err));
```

### Error de CORS

**Problema**: Error en consola: "has been blocked by CORS policy"

**Soluciones**:
1. Verifica `config/cors.php` en tu API
2. Asegúrate de incluir el dominio exacto de Shopify
3. Revisa que el middleware CORS esté activo
4. Usa patrón wildcard: `https://*.myshopify.com`

### No aparecen resultados

**Problema**: El análisis se completa pero no muestra productos.

**Soluciones**:
1. Verifica que haya productos con tonos en la base de datos:
   ```bash
   php artisan tinker
   >>> App\Models\Shade::count()
   ```
2. Sincroniza productos desde Shopify:
   ```bash
   php artisan sync:shopify
   ```
3. Revisa los logs del API:
   ```bash
   tail -f storage/logs/laravel.log
   ```

### Widget no se inicializa

**Problema**: El div `data-dnature-shadefinder` no se transforma en el widget.

**Soluciones**:
1. Verifica que `widget.js` se esté cargando correctamente
2. Revisa la consola del navegador para errores
3. Asegúrate de que el atributo esté escrito correctamente
4. Intenta inicializar manualmente:
   ```javascript
   window.initShadeFinder();
   ```

### Imagen no se captura/sube

**Problema**: No pasa nada al seleccionar imagen o capturar foto.

**Soluciones**:
1. Verifica que el archivo sea una imagen válida
2. Revisa la consola para errores de lectura
3. Intenta con otra imagen más pequeña
4. Para cámara, verifica que el video esté reproduciendo

## 🎨 Personalización

### Cambiar Textos

Edita directamente en `widget.js`:

```javascript
render() {
  this.mount.innerHTML = `
    <h3>Tu texto personalizado aquí</h3>
    <button>Tu botón personalizado</button>
    ...
  `;
}
```

### Cambiar Idioma

El widget está en español por defecto. Para cambiar a inglés:

```javascript
// Buscar y reemplazar textos en render() y otros métodos
'Encuentra tu tono perfecto' → 'Find your perfect shade'
'Usar cámara' → 'Use camera'
'Capturar foto' → 'Capture photo'
// etc.
```

### Añadir Analytics

```javascript
async analyzeShade() {
  // Tracking antes del análisis
  if (window.gtag) {
    gtag('event', 'shade_analysis_start', {
      'event_category': 'engagement',
      'product_handle': this.productHandle
    });
  }
  
  // ... código existente ...
  
  // Tracking después del análisis
  if (window.gtag) {
    gtag('event', 'shade_analysis_complete', {
      'event_category': 'engagement',
      'matches_found': data.candidates.length
    });
  }
}
```

## 📊 Eventos Personalizados

Puedes escuchar eventos del widget:

```javascript
// Escuchar cuando se completa un análisis
document.addEventListener('shadefinder:analysis-complete', (event) => {
  console.log('Análisis completado:', event.detail);
  // event.detail.candidates, event.detail.detected_lab, etc.
});
```

Para implementar eventos, modifica `widget.js`:

```javascript
renderResults(data) {
  // ... código existente ...
  
  // Emitir evento personalizado
  const event = new CustomEvent('shadefinder:analysis-complete', {
    detail: data
  });
  document.dispatchEvent(event);
}
```

## 🚀 Producción

### Checklist de Deployment

- [ ] Configurar `apiBaseUrl` con URL de producción
- [ ] Asegurar que el API está en HTTPS
- [ ] Verificar CORS para dominio de producción
- [ ] Probar en iOS Safari y Chrome Android
- [ ] Minificar `widget.js` (opcional)
- [ ] Configurar cache headers para el script
- [ ] Probar consentimiento y captura de datos

### Minificación (Opcional)

```bash
# Usando Terser
npm install -g terser
terser widget.js -o widget.min.js -c -m

# Usar widget.min.js en producción
<script src="https://tu-cdn.com/widget.min.js"></script>
```

### CDN

Para mejor performance, sube `widget.js` a un CDN:

```html
<!-- CloudFlare, AWS CloudFront, etc. -->
<script src="https://cdn.tu-dominio.com/widget.js"></script>
```

## 📝 Changelog

### v1.0.0 (2025-10-27)
- ✨ Release inicial
- ✅ Captura desde cámara
- ✅ Subida de archivos
- ✅ Análisis de tono con CIEDE2000
- ✅ Matching de productos
- ✅ Compatible con iOS y Android

## 📄 Licencia

MIT License - Ver LICENSE file para más detalles.

## 🤝 Soporte

¿Necesitas ayuda? 
- 📧 Email: support@dnature.com
- 📚 Documentación: https://docs.dnature.com
- 🐛 Issues: https://github.com/dnature/shadefinder/issues

---

Hecho con ❤️ por DNature
