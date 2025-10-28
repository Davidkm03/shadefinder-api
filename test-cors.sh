#!/bin/bash

# Test CORS Configuration for ShadeFinder API
# Este script prueba que CORS esté configurado correctamente para Shopify

echo "🧪 Testing CORS Configuration for ShadeFinder API"
echo "=================================================="
echo ""

# Configuración
API_URL="http://localhost:8000"
SHOPIFY_ORIGIN="https://test-store.myshopify.com"

echo "API URL: $API_URL"
echo "Testing with Shopify Origin: $SHOPIFY_ORIGIN"
echo ""

# Test 1: OPTIONS Preflight Request para /api/products
echo "📋 Test 1: OPTIONS Preflight Request (GET /api/products)"
echo "-----------------------------------------------------------"
curl -X OPTIONS "${API_URL}/api/products" \
  -H "Origin: ${SHOPIFY_ORIGIN}" \
  -H "Access-Control-Request-Method: GET" \
  -H "Access-Control-Request-Headers: Content-Type" \
  -i -s | grep -E "HTTP|Access-Control"
echo ""
echo ""

# Test 2: OPTIONS Preflight Request para /api/shade/analyze
echo "📋 Test 2: OPTIONS Preflight Request (POST /api/shade/analyze)"
echo "----------------------------------------------------------------"
curl -X OPTIONS "${API_URL}/api/shade/analyze" \
  -H "Origin: ${SHOPIFY_ORIGIN}" \
  -H "Access-Control-Request-Method: POST" \
  -H "Access-Control-Request-Headers: Content-Type" \
  -i -s | grep -E "HTTP|Access-Control"
echo ""
echo ""

# Test 3: GET Request real con Origin
echo "📋 Test 3: GET Request con Origin header (/api/products)"
echo "-----------------------------------------------------------"
curl -X GET "${API_URL}/api/products" \
  -H "Origin: ${SHOPIFY_ORIGIN}" \
  -H "Content-Type: application/json" \
  -i -s | grep -E "HTTP|Access-Control"
echo ""
echo ""

# Test 4: Verificar que rechace orígenes no permitidos
echo "📋 Test 4: Verificar rechazo de origen no permitido"
echo "-----------------------------------------------------"
INVALID_ORIGIN="https://malicious-site.com"
echo "Testing with invalid origin: $INVALID_ORIGIN"
curl -X GET "${API_URL}/api/products" \
  -H "Origin: ${INVALID_ORIGIN}" \
  -H "Content-Type: application/json" \
  -i -s | grep -E "HTTP|Access-Control"
echo ""
echo ""

echo "✅ CORS Tests Completed!"
echo ""
echo "Expected Results:"
echo "- Tests 1-3 should show 'Access-Control-Allow-Origin: ${SHOPIFY_ORIGIN}'"
echo "- Test 4 should NOT show Access-Control-Allow-Origin header"
echo ""
echo "💡 Tips:"
echo "- Make sure the Laravel server is running: php artisan serve"
echo "- Check config/cors.php for CORS configuration"
echo "- Valid Shopify origins match pattern: https://*.myshopify.com"
