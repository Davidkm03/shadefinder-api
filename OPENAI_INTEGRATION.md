# 🤖 Integración de OpenAI - ShadeFinder API

## Descripción

El servicio de OpenAI genera **explicaciones personalizadas** sobre por qué un tono de maquillaje es adecuado para el usuario, basándose en el análisis colorimétrico de su piel.

---

## 📦 Instalación

El SDK de OpenAI ya está instalado:

```bash
composer require openai-php/client
```

---

## ⚙️ Configuración

### 1. Agregar API Key al archivo `.env`

```env
OPENAI_API_KEY=sk-proj-your-api-key-here
```

### 2. Obtener tu API Key

1. Ve a [OpenAI Platform](https://platform.openai.com/)
2. Crea una cuenta o inicia sesión
3. Ve a **API Keys** en el menú
4. Crea una nueva API key
5. Copia la key y pégala en tu `.env`

---

## 🔧 Uso del Servicio

### Desde el ShadeController

El servicio se integra automáticamente en el endpoint `/api/shade/analyze`:

```php
// El controlador llama al servicio automáticamente
$openAIService = app(OpenAIService::class);
$aiExplanation = $openAIService->explainShadeMatch(
    $avgLab,              // ['L' => 70, 'a' => 8, 'b' => 22]
    $detectedUndertone,   // 'warm', 'cool', 'neutral', 'olive'
    $topCandidates        // Array de top 3 matches
);
```

### Respuesta del API

```json
{
  "detected_lab": {
    "L": 70.5,
    "a": 8.2,
    "b": 22.1
  },
  "detected_undertone": "warm",
  "candidates": [
    {
      "shade_name": "Beige Natural",
      "hex": "#d4a594",
      "undertone": "warm",
      "deltaE": 3.5,
      "variant_title": "Beige Natural",
      "price": "29.99"
    }
  ],
  "ai_explanation": "El tono Beige Natural es perfecto para ti debido a tu subtono cálido y luminosidad media-alta (L: 70.5). Este tono se adaptará naturalmente a tu piel sin oxidarse. Para un acabado más duradero, considera usar un primer mate bajo la base."
}
```

---

## 🎨 Visualización en el Widget

El widget automáticamente muestra la explicación de IA con un diseño atractivo:

```html
<div class="sf-ai-explanation">
  ✨ Recomendación personalizada
  [Texto generado por OpenAI]
</div>
```

El box tiene:
- Gradiente morado/azul
- Icono de estrella ✨
- Texto en blanco sobre fondo oscuro
- Border radius y sombra

---

## 🧪 Probar el Servicio

### 1. Con el Widget

```bash
# Asegúrate de que el servidor esté corriendo
php artisan serve --port=8001

# Abre en tu navegador
http://localhost:8001/widget-demo

# Configura tu API key en .env
# Analiza una imagen
# Verás la explicación de IA automáticamente
```

### 2. Con Tinker

```bash
php artisan tinker
```

```php
$service = app(\App\Services\OpenAIService::class);

$detectedLab = ['L' => 70, 'a' => 8, 'b' => 22];
$undertone = 'warm';
$candidates = [
    [
        'shade_name' => 'Beige Natural',
        'hex' => '#d4a594',
        'undertone' => 'warm',
        'deltaE' => 3.5,
    ]
];

$explanation = $service->explainShadeMatch($detectedLab, $undertone, $candidates);
echo $explanation;
```

### 3. Con cURL

```bash
curl -X POST http://localhost:8001/api/shade/analyze \
  -H "Content-Type: application/json" \
  -d '{
    "image_base64": "data:image/jpeg;base64,/9j/4AAQSkZJRg...",
    "product_handle": "base-maquillaje-liquida-hd"
  }'
```

---

## 💰 Costos de OpenAI

### Modelo: gpt-4o-mini (recomendado)

- **Input**: $0.150 por 1M tokens
- **Output**: $0.600 por 1M tokens
- **Tokens promedio por request**: ~500 tokens total
- **Costo por análisis**: ~$0.0003 USD (menos de 1 centavo)

### Modelo: gpt-4o (mayor calidad)

- **Input**: $2.50 por 1M tokens  
- **Output**: $10.00 por 1M tokens
- **Costo por análisis**: ~$0.005 USD (medio centavo)

Para cambiar el modelo, edita `app/Services/OpenAIService.php`:

```php
$response = $this->client->chat()->create([
    'model' => 'gpt-4o',  // Cambiar aquí
    // ...
]);
```

---

## 🛡️ Manejo de Errores

El servicio tiene manejo de errores robusto:

### Si no hay API Key configurada

```php
// Lanza excepción en el constructor
throw new \Exception('OpenAI API key no configurada');
```

### Si OpenAI falla

```php
// El controlador captura la excepción y continúa sin explicación
try {
    $aiExplanation = $openAIService->explainShadeMatch(...);
} catch (\Exception $e) {
    Log::warning('OpenAI explanation failed', ['error' => $e->getMessage()]);
    // La API retorna ai_explanation: null
}
```

### En el Widget

```javascript
// El widget solo muestra el box si hay explicación
if (data.ai_explanation) {
  // Renderizar box de IA
}
```

---

## 🎯 Prompt Engineering

### System Message

```
Eres una consultora experta en belleza y colorimetría. 
Tu rol es explicar de forma clara, amigable y concisa (2-3 oraciones) 
por qué un tono de foundation es adecuado para el cliente, 
considerando su subtono de piel detectado.
```

### User Message (template)

```
Se ha detectado un tono de piel con estas características:
- Luminosidad (L*): {L}
- Componente a*: {a} (rojo-verde)
- Componente b*: {b} (amarillo-azul)
- Subtono estimado: {undertone}

Los 3 tonos más cercanos de nuestro catálogo son:
1. {shade_name} (ΔE: {deltaE}, subtono: {undertone})
2. {shade_name} (ΔE: {deltaE}, subtono: {undertone})
3. {shade_name} (ΔE: {deltaE}, subtono: {undertone})

Por favor explica brevemente (máximo 3 oraciones):
- Por qué el primer tono es el más adecuado
- Qué considerar sobre el subtono de la persona
- Algún tip adicional (acabado mate/luminoso, oxidación, etc.)
```

### Parámetros de la API

```php
[
    'model' => 'gpt-4o-mini',
    'messages' => [...],
    'max_tokens' => 300,    // Limita la longitud de respuesta
    'temperature' => 0.7,   // Balance creatividad/consistencia
]
```

---

## 📊 Ejemplos de Respuestas

### Ejemplo 1: Piel Clara Cálida

**Input:**
- L: 80, a: 6, b: 18
- Undertone: warm
- Best match: Marfil (ΔE: 2.5)

**Output:**
> "El tono Marfil es ideal para tu piel clara con subtono cálido, ya que su base amarilla se fusionará perfectamente sin crear un efecto grisáceo. Con tu luminosidad alta (L: 80), este tono te dará un acabado natural y radiante. Te recomiendo aplicarlo con esponja húmeda para un acabado más luminoso que complemente tu tono natural."

### Ejemplo 2: Piel Oscura Cálida

**Input:**
- L: 45, a: 13, b: 32
- Undertone: warm
- Best match: Chocolate (ΔE: 3.2)

**Output:**
> "El tono Chocolate es perfecto para tu piel con subtono cálido intenso, ya que tiene la profundidad necesaria (L: 45) sin oxidarse. Este tono respetará tus subtonos dorados naturales y se verá uniforme durante todo el día. Para evitar un efecto plano, añade un iluminador en puntos altos del rostro."

---

## 🔒 Seguridad

### API Key

- **Nunca** commitees tu API key al repositorio
- Usa siempre variables de entorno (`.env`)
- Rota tu API key periódicamente
- Limita permisos en OpenAI dashboard

### Rate Limiting (Opcional)

Considera agregar rate limiting para prevenir abuso:

```php
// En routes/api.php
Route::post('/shade/analyze', [ShadeController::class, 'analyze'])
    ->middleware('throttle:10,1'); // 10 requests por minuto
```

---

## 🚀 Próximos Pasos

### Mejoras Posibles

1. **Cache de respuestas** - Guardar explicaciones para evitar llamadas duplicadas
2. **A/B Testing** - Probar diferentes prompts
3. **Personalización** - Agregar preferencias del usuario al contexto
4. **Multiidioma** - Detectar idioma del usuario y responder en consecuencia
5. **Fine-tuning** - Entrenar un modelo custom con tus datos

### Ejemplo de Cache

```php
$cacheKey = "ai_explain_" . md5(json_encode([$detectedLab, $undertone, $candidates]));

$aiExplanation = Cache::remember($cacheKey, 3600, function() use ($service, $detectedLab, $undertone, $candidates) {
    return $service->explainShadeMatch($detectedLab, $undertone, $candidates);
});
```

---

## 📚 Recursos

- [OpenAI API Documentation](https://platform.openai.com/docs)
- [PHP Client GitHub](https://github.com/openai-php/client)
- [OpenAI Pricing](https://openai.com/api/pricing/)
- [Best Practices](https://platform.openai.com/docs/guides/production-best-practices)

---

## 🐛 Troubleshooting

### Error: "OpenAI API key no configurada"

```bash
# Verifica que existe en .env
cat .env | grep OPENAI

# Limpia caché de config
php artisan config:clear
```

### Error: "Insufficient quota"

- Verifica tu saldo en OpenAI dashboard
- Agrega método de pago
- Revisa límites de rate

### Respuestas vacías o null

```bash
# Revisa los logs
tail -f storage/logs/laravel.log | grep OpenAI
```

---

¡Listo! Ahora tienes un asistente de IA personalizado explicando matches de tonos. 🎨✨
