/**
 * DNature ShadeFinder Widget
 * 
 * Embedded widget for skin tone analysis and product matching.
 * Compatible with modern browsers (Chrome, Firefox, Safari, Edge).
 * 
 * Usage:
 * <div data-dnature-shadefinder data-product-handle="foundation-product"></div>
 * <script src="https://your-domain.com/widget.js"></script>
 */

(function() {
  'use strict';
  
  // Configuración
  const CONFIG = {
    apiBaseUrl: window.SHADEFINDER_API_URL || 'http://localhost:8000/api',
    maxImageSize: 640,
    jpegQuality: 0.85,
    errorDisplayTime: 5000,
    styles: `
      /* ShadeFinder Widget Styles */
      .dnature-sf { 
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        max-width: 500px; 
        margin: 20px auto; 
        padding: 20px; 
        border: 1px solid #e0e0e0; 
        border-radius: 8px; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        background: #fff;
      }
      .dnature-sf h3 {
        margin: 0 0 20px 0;
        font-size: 1.5rem;
        color: #333;
        text-align: center;
      }
      .dnature-sf .sf-controls {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 15px;
      }
      .dnature-sf button { 
        background: #000; 
        color: #fff; 
        padding: 12px 20px; 
        border: none; 
        border-radius: 4px; 
        cursor: pointer; 
        font-size: 1rem;
        transition: background 0.3s;
      }
      .dnature-sf button:hover:not(:disabled) {
        background: #333;
      }
      .dnature-sf button:disabled { 
        background: #ccc; 
        cursor: not-allowed; 
        opacity: 0.6;
      }
      .dnature-sf input[type=file] { 
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        cursor: pointer;
      }
      .dnature-sf video, .dnature-sf canvas { 
        max-width: 100%; 
        border-radius: 4px; 
        margin: 10px 0;
        display: block;
        border: 1px solid #ddd;
      }
      .dnature-sf .sf-consent {
        margin: 15px 0;
        padding: 10px;
        background: #f9f9f9;
        border-radius: 4px;
      }
      .dnature-sf .sf-consent label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 0.9rem;
        color: #666;
      }
      .dnature-sf .sf-consent input[type=checkbox] {
        cursor: pointer;
      }
      .dnature-sf .sf-result { 
        margin-top: 20px; 
      }
      .dnature-sf .sf-card { 
        border: 1px solid #ddd; 
        padding: 15px; 
        margin: 10px 0; 
        border-radius: 4px; 
        display: flex; 
        align-items: center; 
        gap: 15px;
        transition: transform 0.2s, box-shadow 0.2s;
      }
      .dnature-sf .sf-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      }
      .dnature-sf .sf-swatch { 
        width: 60px; 
        height: 60px; 
        border-radius: 50%; 
        border: 2px solid #ddd; 
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      .dnature-sf .sf-info { 
        flex: 1; 
      }
      .dnature-sf .sf-info h4 {
        margin: 0 0 5px 0;
        font-size: 1.1rem;
        color: #333;
      }
      .dnature-sf .sf-info p {
        margin: 3px 0;
        font-size: 0.9rem;
        color: #666;
      }
      .dnature-sf .sf-match {
        display: inline-block;
        padding: 2px 8px;
        background: #e8f5e9;
        color: #2e7d32;
        border-radius: 3px;
        font-size: 0.85rem;
        font-weight: 600;
      }
      .dnature-sf .sf-cta { 
        background: #000; 
        color: #fff; 
        padding: 8px 16px; 
        text-decoration: none; 
        border-radius: 4px; 
        display: inline-block;
        font-size: 0.9rem;
        transition: background 0.3s;
      }
      .dnature-sf .sf-cta:hover {
        background: #333;
      }
      .dnature-sf .sf-loading { 
        text-align: center; 
        padding: 20px; 
      }
      .dnature-sf .sf-loading::after {
        content: '...';
        animation: sf-dots 1.5s infinite;
      }
      @keyframes sf-dots {
        0%, 20% { content: '.'; }
        40% { content: '..'; }
        60%, 100% { content: '...'; }
      }
      .dnature-sf .sf-error { 
        background: #fee; 
        color: #c00; 
        padding: 12px; 
        border-radius: 4px; 
        margin: 10px 0;
        border-left: 4px solid #c00;
      }
      .dnature-sf .sf-detected {
        background: #f0f7ff;
        padding: 15px;
        border-radius: 4px;
        margin: 15px 0;
        text-align: center;
      }
      .dnature-sf .sf-detected h4 {
        margin: 0 0 10px 0;
        color: #333;
      }
      .dnature-sf .sf-lab-values {
        display: flex;
        justify-content: center;
        gap: 15px;
        font-size: 0.9rem;
        color: #666;
      }
      .dnature-sf .sf-explanation { 
        background: #f8f9ff;
        border-left: 4px solid #667eea;
        color: #333; 
        padding: 20px; 
        border-radius: 8px; 
        margin-bottom: 20px; 
        display: flex; 
        gap: 15px; 
        align-items: start;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      }
      .dnature-sf .sf-ai-icon { 
        font-size: 24px; 
        flex-shrink: 0;
        color: #667eea;
      }
      .dnature-sf .sf-explanation p { 
        margin: 0; 
        line-height: 1.6; 
        font-size: 15px;
        color: #444;
      }
      .dnature-sf .sf-badge { 
        background: #4CAF50; 
        color: white; 
        padding: 4px 8px; 
        border-radius: 4px; 
        font-size: 12px; 
        font-weight: bold;
        margin-left: 8px;
        display: inline-block;
      }
      .dnature-sf .sf-meta { 
        font-size: 14px; 
        color: #666; 
        margin-top: 5px; 
      }
      @media (max-width: 600px) {
        .dnature-sf {
          margin: 10px;
          padding: 15px;
        }
        .dnature-sf .sf-card {
          flex-direction: column;
          text-align: center;
        }
      }
    `
  };

  // Clase principal
  class ShadeFinderWidget {
    constructor(mountElement) {
      this.mount = mountElement;
      this.productHandle = mountElement.dataset.productHandle || '';
      this.canvas = null;
      this.video = null;
      this.stream = null;
      this.elements = {};
      this.init();
    }

    init() {
      this.injectStyles();
      this.render();
      this.attachEventListeners();
    }

    injectStyles() {
      if (!document.getElementById('dnature-sf-styles')) {
        const style = document.createElement('style');
        style.id = 'dnature-sf-styles';
        style.textContent = CONFIG.styles;
        document.head.appendChild(style);
      }
    }

    render() {
      this.mount.innerHTML = `
        <div class="dnature-sf">
          <h3>🎨 Encuentra tu tono perfecto</h3>
          <div class="sf-controls">
            <button id="sf-camera-btn">📷 Usar cámara</button>
            <input type="file" id="sf-file-input" accept="image/*" />
          </div>
          <video id="sf-video" autoplay playsinline style="display:none;"></video>
          <button id="sf-capture-btn" style="display:none;">📸 Capturar foto</button>
          <canvas id="sf-canvas" style="display:none;"></canvas>
          <div class="sf-consent">
            <label>
              <input type="checkbox" id="sf-consent-check" />
              Autorizo el análisis de mi imagen para recomendación de tono
            </label>
          </div>
          <button id="sf-analyze-btn" disabled>✨ Analizar mi tono</button>
          <div id="sf-result"></div>
        </div>
      `;
    }

    attachEventListeners() {
      // Obtener referencias a elementos
      this.elements = {
        cameraBtn: this.mount.querySelector('#sf-camera-btn'),
        fileInput: this.mount.querySelector('#sf-file-input'),
        video: this.mount.querySelector('#sf-video'),
        captureBtn: this.mount.querySelector('#sf-capture-btn'),
        canvas: this.mount.querySelector('#sf-canvas'),
        consentCheck: this.mount.querySelector('#sf-consent-check'),
        analyzeBtn: this.mount.querySelector('#sf-analyze-btn'),
        result: this.mount.querySelector('#sf-result')
      };

      // Verificar que los elementos existen
      if (!this.elements.cameraBtn || !this.elements.analyzeBtn) {
        console.error('ShadeFinder: Required elements not found');
        return;
      }

      // Event listeners
      this.elements.cameraBtn.addEventListener('click', () => this.requestCamera());
      this.elements.fileInput.addEventListener('change', (e) => this.handleFileUpload(e));
      this.elements.captureBtn.addEventListener('click', () => this.capturePhoto());
      this.elements.consentCheck.addEventListener('change', () => this.toggleAnalyzeButton());
      this.elements.analyzeBtn.addEventListener('click', () => this.analyzeShade());

      // Referencias para uso posterior
      this.video = this.elements.video;
      this.canvas = this.elements.canvas;
    }

    async requestCamera() {
      try {
        // Verificar soporte de getUserMedia
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
          this.showError('Tu navegador no soporta acceso a la cámara');
          return;
        }

        // Solicitar acceso a la cámara
        this.stream = await navigator.mediaDevices.getUserMedia({
          video: {
            facingMode: 'user',
            width: { ideal: 640 },
            height: { ideal: 480 }
          }
        });

        // Configurar video
        this.video.srcObject = this.stream;
        
        // Mostrar video y botón de captura
        this.video.style.display = 'block';
        this.elements.captureBtn.style.display = 'block';
        
        // Ocultar botón de cámara y canvas
        this.elements.cameraBtn.style.display = 'none';
        this.canvas.style.display = 'none';

      } catch (error) {
        console.error('Camera error:', error);
        
        if (error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError') {
          this.showError('Permiso de cámara denegado. Por favor, permite el acceso a la cámara.');
        } else if (error.name === 'NotFoundError') {
          this.showError('No se encontró ninguna cámara en tu dispositivo.');
        } else {
          this.showError('Error al acceder a la cámara: ' + error.message);
        }
      }
    }

    capturePhoto() {
      if (!this.video || !this.canvas) {
        this.showError('Error: elementos de video/canvas no encontrados');
        return;
      }

      // Obtener dimensiones del video
      const videoWidth = this.video.videoWidth;
      const videoHeight = this.video.videoHeight;

      if (videoWidth === 0 || videoHeight === 0) {
        this.showError('Error: el video no está listo');
        return;
      }

      // Configurar canvas con las dimensiones del video
      this.canvas.width = videoWidth;
      this.canvas.height = videoHeight;

      // Dibujar frame actual en canvas
      const ctx = this.canvas.getContext('2d');
      ctx.drawImage(this.video, 0, 0, videoWidth, videoHeight);

      // Detener stream
      if (this.stream) {
        this.stream.getTracks().forEach(track => track.stop());
        this.stream = null;
      }

      // Actualizar UI
      this.video.style.display = 'none';
      this.elements.captureBtn.style.display = 'none';
      this.canvas.style.display = 'block';
      this.elements.cameraBtn.style.display = 'block';
      this.elements.cameraBtn.textContent = '🔄 Tomar otra foto';

      // Habilitar botón de análisis si hay consentimiento
      this.toggleAnalyzeButton();
    }

    handleFileUpload(event) {
      const file = event.target.files[0];
      
      if (!file) {
        return;
      }

      // Verificar que sea imagen
      if (!file.type.startsWith('image/')) {
        this.showError('Por favor, selecciona un archivo de imagen válido');
        return;
      }

      // Leer archivo
      const reader = new FileReader();
      
      reader.onload = (e) => {
        const img = new Image();
        
        img.onload = () => {
          // Calcular dimensiones manteniendo aspect ratio
          let width = img.width;
          let height = img.height;
          
          if (width > CONFIG.maxImageSize || height > CONFIG.maxImageSize) {
            if (width > height) {
              height = (height / width) * CONFIG.maxImageSize;
              width = CONFIG.maxImageSize;
            } else {
              width = (width / height) * CONFIG.maxImageSize;
              height = CONFIG.maxImageSize;
            }
          }

          // Configurar canvas
          this.canvas.width = width;
          this.canvas.height = height;

          // Dibujar imagen en canvas
          const ctx = this.canvas.getContext('2d');
          ctx.drawImage(img, 0, 0, width, height);

          // Mostrar canvas
          this.canvas.style.display = 'block';
          
          // Ocultar video si está visible
          if (this.video) {
            this.video.style.display = 'none';
          }

          // Habilitar botón de análisis si hay consentimiento
          this.toggleAnalyzeButton();

          // Liberar objeto URL
          URL.revokeObjectURL(img.src);
        };

        img.onerror = () => {
          this.showError('Error al cargar la imagen. Intenta con otra imagen.');
        };

        img.src = e.target.result;
      };

      reader.onerror = () => {
        this.showError('Error al leer el archivo');
      };

      reader.readAsDataURL(file);
    }

    toggleAnalyzeButton() {
      const hasConsent = this.elements.consentCheck.checked;
      const hasImage = this.canvas && this.canvas.width > 0;
      
      this.elements.analyzeBtn.disabled = !(hasConsent && hasImage);
    }

    async analyzeShade() {
      try {
        // Verificar que hay imagen en canvas
        if (!this.canvas || this.canvas.width === 0) {
          this.showError('Por favor, captura o sube una imagen primero');
          return;
        }

        // Obtener base64 de la imagen
        const imageBase64 = this.canvas.toDataURL('image/jpeg', CONFIG.jpegQuality);

        // Mostrar loading
        this.elements.result.innerHTML = '<div class="sf-loading">Analizando tu tono de piel</div>';
        this.elements.analyzeBtn.disabled = true;
        this.elements.analyzeBtn.textContent = '⏳ Analizando...';

        // Preparar datos para el API
        const requestData = {
          image_base64: imageBase64,
          product_handle: this.productHandle
        };

        // Hacer petición al API
        const response = await fetch(`${CONFIG.apiBaseUrl}/shade/analyze`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(requestData)
        });

        const data = await response.json();

        if (!response.ok) {
          throw new Error(data.error || 'Error al analizar la imagen');
        }

        // Renderizar resultados
        this.renderResults(data);

      } catch (error) {
        console.error('Analysis error:', error);
        this.showError(error.message || 'Error al analizar tu tono. Por favor, intenta nuevamente.');
      } finally {
        // Restaurar botón
        this.elements.analyzeBtn.disabled = false;
        this.elements.analyzeBtn.textContent = '✨ Analizar mi tono';
      }
    }

    renderResults(data) {
      if (!data.candidates || data.candidates.length === 0) {
        this.elements.result.innerHTML = '<div class="sf-error">No se encontraron productos matching. Intenta con otra imagen.</div>';
        return;
      }

      let html = '';

      // Mensaje de IA primero (si existe)
      if (data.message) {
        html += `
          <div class="sf-explanation">
            <div class="sf-ai-icon">✨</div>
            <p>${this.escapeHtml(data.message)}</p>
          </div>
        `;
      }

      // Mostrar información del tono detectado
      if (data.detected_lab) {
        html += `
          <div class="sf-detected">
            <h4>Tu tono detectado</h4>
            <p><strong>Subtono:</strong> ${this.formatUndertone(data.detected_undertone)}</p>
            <div class="sf-lab-values">
              <span>L: ${data.detected_lab.L}</span>
              <span>a: ${data.detected_lab.a}</span>
              <span>b: ${data.detected_lab.b}</span>
            </div>
          </div>
        `;
      }

      // Título de recomendaciones
      html += '<h4 style="margin: 20px 0 10px 0;">Tus mejores opciones:</h4>';

      // Renderizar cada candidato
      data.candidates.forEach((candidate, index) => {
        const matchQuality = this.getMatchQuality(candidate.deltaE);
        const matchPercent = Math.max(0, 100 - candidate.deltaE).toFixed(0);
        const productUrl = this.buildShopifyUrl(candidate.product_handle, candidate.shopify_variant_id);
        
        html += `
          <div class="sf-card">
            <div class="sf-swatch" style="background-color: ${candidate.hex};"></div>
            <div class="sf-info">
              <h4>${this.escapeHtml(candidate.shade_name)} ${index === 0 ? '<span class="sf-badge">Recomendado</span>' : ''}</h4>
              <p><strong>${this.escapeHtml(candidate.variant_title)}</strong></p>
              <div class="sf-meta">
                Subtono: ${this.formatUndertone(candidate.undertone)} | 
                Precisión: ${matchPercent}%
              </div>
              <p class="sf-match">${matchQuality} Match (ΔE: ${candidate.deltaE})</p>
              <p style="font-size: 1.1rem; font-weight: bold; color: #000; margin: 5px 0;">$${candidate.price}</p>
              ${productUrl ? `<a href="${productUrl}" class="sf-cta" target="_blank">Ver producto →</a>` : ''}
            </div>
          </div>
        `;
      });

      this.elements.result.innerHTML = html;
    }

    getMatchQuality(deltaE) {
      if (deltaE < 5) return '🌟 Excelente';
      if (deltaE < 10) return '✨ Muy bueno';
      if (deltaE < 15) return '👍 Bueno';
      return '👌 Aceptable';
    }

    formatUndertone(undertone) {
      const undertones = {
        'warm': '☀️ Cálido',
        'cool': '❄️ Frío',
        'neutral': '⚖️ Neutro',
        'olive': '🌿 Oliva'
      };
      return undertones[undertone] || undertone;
    }

    buildShopifyUrl(productHandle, variantId) {
      if (!productHandle) return null;
      
      // Intentar construir URL de Shopify
      // Formato: https://tu-tienda.myshopify.com/products/handle?variant=id
      const shopDomain = window.Shopify?.shop || this.mount.dataset.shopDomain;
      
      if (shopDomain) {
        return `https://${shopDomain}/products/${productHandle}?variant=${variantId}`;
      }
      
      // Fallback: URL relativa si estamos en la tienda
      return `/products/${productHandle}?variant=${variantId}`;
    }

    escapeHtml(text) {
      const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      };
      return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    showError(message) {
      const errorDiv = document.createElement('div');
      errorDiv.className = 'sf-error';
      errorDiv.textContent = message;
      
      this.elements.result.innerHTML = '';
      this.elements.result.appendChild(errorDiv);

      // Auto-ocultar después de 5 segundos
      setTimeout(() => {
        if (errorDiv.parentNode === this.elements.result) {
          errorDiv.style.transition = 'opacity 0.5s';
          errorDiv.style.opacity = '0';
          setTimeout(() => errorDiv.remove(), 500);
        }
      }, CONFIG.errorDisplayTime);
    }

    cleanup() {
      // Detener stream si existe
      if (this.stream) {
        this.stream.getTracks().forEach(track => track.stop());
        this.stream = null;
      }

      // Limpiar referencias
      this.video = null;
      this.canvas = null;
      this.elements = {};
    }

    // Método público para destruir el widget
    destroy() {
      this.cleanup();
      if (this.mount) {
        this.mount.innerHTML = '';
      }
    }
  }

  // Auto-inicialización cuando el DOM está listo
  function initWidgets() {
    const widgets = document.querySelectorAll('[data-dnature-shadefinder]');
    widgets.forEach(el => {
      // Evitar inicialización múltiple
      if (!el._shadeFinderWidget) {
        el._shadeFinderWidget = new ShadeFinderWidget(el);
      }
    });
  }

  // Inicializar cuando el DOM esté listo
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWidgets);
  } else {
    initWidgets();
  }

  // Exponer API global
  window.DNatureShadeFinderWidget = ShadeFinderWidget;
  
  // Exponer función de inicialización manual
  window.initShadeFinder = initWidgets;

})();
