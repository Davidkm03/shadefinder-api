# 📊 Datos de Prueba - ShadeFinder API

## Resumen
- ✅ **3 productos** de maquillaje
- ✅ **20 variantes** (diferentes tonos)
- ✅ **20 shades** con valores LAB calibrados

---

## 🎨 Productos Disponibles

### 1. Base de Maquillaje Líquida HD
**Handle:** `base-maquillaje-liquida-hd`  
**Precio:** $29.99  
**Variantes:** 10 tonos

| Tono | LAB L | LAB a | LAB b | Undertone |
|------|-------|-------|-------|-----------|
| Porcelana | 85 | 5 | 15 | neutral |
| Marfil | 80 | 6 | 18 | neutral |
| Beige Claro | 75 | 7 | 20 | neutral |
| Beige Natural | 70 | 8 | 22 | neutral |
| Beige Medio | 65 | 9 | 24 | neutral |
| Tan | 60 | 10 | 26 | warm |
| Caramelo | 55 | 11 | 28 | warm |
| Moka | 50 | 12 | 30 | warm |
| Chocolate | 45 | 13 | 32 | warm |
| Espresso | 40 | 14 | 34 | warm |

### 2. Base Compacta Mate
**Handle:** `base-compacta-mate`  
**Precio:** $24.99  
**Variantes:** 6 tonos

| Tono | LAB L | LAB a | LAB b | Undertone |
|------|-------|-------|-------|-----------|
| Fair | 82 | 4 | 16 | neutral |
| Light | 73 | 7 | 21 | neutral |
| Medium | 63 | 10 | 25 | warm |
| Tan | 58 | 11 | 27 | warm |
| Deep | 48 | 13 | 31 | warm |
| Ebony | 38 | 15 | 35 | warm |

### 3. BB Cream SPF 30
**Handle:** `bb-cream-spf-30`  
**Precio:** $19.99  
**Variantes:** 4 tonos

| Tono | LAB L | LAB a | LAB b | Undertone |
|------|-------|-------|-------|-----------|
| Light | 78 | 6 | 19 | neutral |
| Medium | 67 | 9 | 23 | neutral |
| Medium-Dark | 57 | 11 | 28 | warm |
| Dark | 47 | 13 | 32 | warm |

---

## 🧪 Cómo Usar

### Probar el Widget
1. Abre `http://localhost:8001/widget-demo.html` en tu navegador
2. Acepta el checkbox de consentimiento
3. Toma una foto con la cámara o sube una imagen
4. Haz clic en "Analizar mi tono"
5. Verás los 3 mejores matches de estos productos

### Probar la API Directamente

```bash
# Listar todos los productos
curl http://localhost:8001/api/products

# Filtrar por handle
curl http://localhost:8001/api/products?handle=base-maquillaje-liquida-hd

# Analizar una imagen (requiere imagen en base64)
curl -X POST http://localhost:8001/api/shade/analyze \
  -H "Content-Type: application/json" \
  -d '{"image": "data:image/jpeg;base64,...", "consent": true}'
```

### Verificar Datos en la Base de Datos

```bash
php artisan tinker

# Contar registros
>>> \App\Models\Product::count()
=> 3

>>> \App\Models\Shade::count()
=> 20

# Ver todos los tonos
>>> \App\Models\Shade::all(['shade_name', 'hex', 'undertone'])

# Ver productos con sus variantes
>>> \App\Models\Product::with('variants.shade')->get()
```

---

## 🔄 Recrear Datos

Si necesitas resetear los datos:

```bash
# Resetear base de datos y recrear datos
php artisan migrate:fresh --seed

# Solo ejecutar el seeder de datos de prueba
php artisan db:seed --class=ShadeFinderSeeder
```

---

## 📝 Notas Técnicas

### Valores LAB
- **L (Lightness)**: 0-100 (oscuro a claro)
- **a**: verde (-) a rojo (+)
- **b**: azul (-) a amarillo (+)

### Undertones
- **cool**: Tonos fríos (más rojos)
- **neutral**: Balance entre cálido y frío
- **warm**: Tonos cálidos (más amarillos)
- **olive**: Tonos oliva (no usado en estos datos de prueba)

### Rangos Calibrados
Los valores LAB están calibrados para representar tonos de piel reales:
- **Pieles claras**: L 75-85
- **Pieles medias**: L 55-75
- **Pieles oscuras**: L 35-55

Esto asegura que el algoritmo CIEDE2000 encuentre matches precisos.
