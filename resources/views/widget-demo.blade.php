<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShadeFinder Widget - Demo</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            color: #333;
        }
        header p {
            margin: 10px 0 0 0;
            color: #666;
        }
        .demo-section {
            margin-bottom: 40px;
        }
        .demo-section h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .demo-section p {
            color: #666;
            margin-bottom: 20px;
        }
        .code-block {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            margin: 15px 0;
            overflow-x: auto;
        }
        .code-block code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.9rem;
            color: #333;
        }
        .instructions {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .instructions h3 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        .instructions ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .instructions li {
            margin: 5px 0;
            color: #856404;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #666;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🎨 DNature ShadeFinder Widget</h1>
            <p>Demo del widget de análisis de tono de piel</p>
        </header>

        <div class="instructions">
            <h3>⚙️ Configuración</h3>
            <p>Antes de usar el widget, asegúrate de:</p>
            <ul>
                <li>Tener el servidor Laravel corriendo: <code>php artisan serve</code></li>
                <li>Tener productos sincronizados en la base de datos</li>
                <li>Configurar la URL del API correctamente (ver abajo)</li>
            </ul>
        </div>

        <div class="demo-section">
            <h2>📸 Widget en Acción</h2>
            <p>Prueba el widget capturando una foto con tu cámara o subiendo una imagen:</p>
            
            <!-- Widget Container -->
            <div 
                data-dnature-shadefinder 
                data-product-handle="foundation-product"
                data-shop-domain="tu-tienda.myshopify.com"
            ></div>
        </div>

        <div class="demo-section">
            <h2>📝 Cómo Integrar en Shopify</h2>
            
            <h3>Paso 1: Configurar URL del API</h3>
            <p>Edita el archivo <code>widget.js</code> y actualiza la URL del API:</p>
            <div class="code-block">
                <code>
// En widget.js, línea ~14<br>
apiBaseUrl: 'https://TU-DOMINIO.com/api',
                </code>
            </div>

            <h3>Paso 2: Subir widget.js</h3>
            <p>Sube el archivo <code>widget.js</code> a tu servidor o CDN.</p>
            <p>Alternativamente, puedes incluirlo en los assets de Shopify.</p>

            <h3>Paso 3: Agregar código a tu tema de Shopify</h3>
            <p>En tu página de producto (template: <code>product.liquid</code>):</p>
            
            <div class="code-block">
                <code>
&lt;!-- En el archivo product.liquid --&gt;<br>
&lt;div class="shadefinder-container"&gt;<br>
&nbsp;&nbsp;&lt;div <br>
&nbsp;&nbsp;&nbsp;&nbsp;data-dnature-shadefinder <br>
&nbsp;&nbsp;&nbsp;&nbsp;data-product-handle="@{{ product.handle }}"<br>
&nbsp;&nbsp;&nbsp;&nbsp;data-shop-domain="@{{ shop.domain }}"<br>
&nbsp;&nbsp;&gt;&lt;/div&gt;<br>
&lt;/div&gt;<br>
<br>
&lt;!-- Cargar el script del widget --&gt;<br>
&lt;script src="https://TU-DOMINIO.com/widget.js"&gt;&lt;/script&gt;<br>
<br>
&lt;!-- O si lo subiste a Shopify assets --&gt;<br>
&lt;script src="@{{ 'widget.js' | asset_url }}"&gt;&lt;/script&gt;
                </code>
            </div>

            <h3>Paso 4: Configurar CORS (Importante)</h3>
            <p>Asegúrate de que tu API tenga CORS configurado para permitir peticiones desde tu tienda Shopify.</p>
            <p>Esto ya está configurado en <code>config/cors.php</code> si seguiste los pasos anteriores.</p>
        </div>

        <div class="demo-section">
            <h2>🎛️ Opciones de Configuración</h2>
            
            <h3>Atributos del contenedor:</h3>
            <div class="code-block">
                <code>
data-dnature-shadefinder     &nbsp;&nbsp;(requerido) Inicializa el widget<br>
data-product-handle          &nbsp;&nbsp;(opcional) Handle del producto para filtrar resultados<br>
data-shop-domain             &nbsp;&nbsp;(opcional) Dominio de tu tienda Shopify
                </code>
            </div>

            <h3>Configuración global del API:</h3>
            <div class="code-block">
                <code>
&lt;script&gt;<br>
&nbsp;&nbsp;// Configurar antes de cargar widget.js<br>
&nbsp;&nbsp;window.SHADEFINDER_API_URL = 'https://tu-dominio.com/api';<br>
&lt;/script&gt;<br>
&lt;script src="widget.js"&gt;&lt;/script&gt;
                </code>
            </div>
        </div>

        <div class="demo-section">
            <h2>🔧 API JavaScript</h2>
            <p>Puedes inicializar widgets programáticamente:</p>
            
            <div class="code-block">
                <code>
// Inicialización automática (ya incluida)<br>
window.initShadeFinder();<br>
<br>
// Crear widget manualmente<br>
const container = document.querySelector('#my-widget');<br>
const widget = new DNatureShadeFinderWidget(container);<br>
<br>
// Destruir widget<br>
widget.destroy();
                </code>
            </div>
        </div>

        <div class="demo-section">
            <h2>📱 Compatibilidad</h2>
            <p>El widget está optimizado para funcionar en:</p>
            <ul>
                <li>✅ Chrome (Desktop & Android)</li>
                <li>✅ Firefox (Desktop & Android)</li>
                <li>✅ Safari (Desktop & iOS)</li>
                <li>✅ Edge (Desktop & Mobile)</li>
                <li>✅ Opera (Desktop & Mobile)</li>
            </ul>
            <p><strong>Nota:</strong> La funcionalidad de cámara requiere HTTPS en producción.</p>
        </div>

        <div class="demo-section">
            <h2>🐛 Solución de Problemas</h2>
            
            <h3>La cámara no funciona</h3>
            <ul>
                <li>Verifica que estés usando HTTPS (requerido por navegadores)</li>
                <li>Confirma que diste permisos de cámara al navegador</li>
                <li>Algunos navegadores bloquean cámara en iframes</li>
            </ul>

            <h3>Error de CORS</h3>
            <ul>
                <li>Verifica que <code>config/cors.php</code> incluya tu dominio de Shopify</li>
                <li>Asegúrate de que el middleware CORS esté activo</li>
                <li>Revisa la consola del navegador para mensajes específicos</li>
            </ul>

            <h3>No aparecen resultados</h3>
            <ul>
                <li>Verifica que haya productos con tonos en la base de datos</li>
                <li>Ejecuta <code>php artisan sync:shopify</code> para sincronizar</li>
                <li>Revisa los logs en <code>storage/logs/laravel.log</code></li>
            </ul>
        </div>

        <footer>
            <p>DNature ShadeFinder Widget v1.0 | <a href="https://github.com/your-repo" target="_blank">Documentación</a></p>
        </footer>
    </div>

    <!-- Widget Script -->
    <script>
        // Configurar URL del API (cambia esto por tu URL real)
        window.SHADEFINDER_API_URL = 'http://localhost:8001/api';
    </script>
    <script src="widget.js"></script>
</body>
</html>
