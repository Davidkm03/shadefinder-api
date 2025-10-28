<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // CONFIGURACIÓN GENERAL
            [
                'key' => 'app_name',
                'value' => 'Shade Finder',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nombre de la Aplicación',
                'description' => 'Nombre que aparecerá en el dashboard',
                'is_secret' => false,
            ],
            [
                'key' => 'company_name',
                'value' => 'D\'Nature',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nombre de la Empresa',
                'description' => 'Tu nombre comercial',
                'is_secret' => false,
            ],
            [
                'key' => 'support_email',
                'value' => 'support@dnature.com',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Email de Soporte',
                'description' => 'Email para contacto de usuarios',
                'is_secret' => false,
            ],

            // CONFIGURACIÓN DE SHOPIFY
            [
                'key' => 'shopify_store_domain',
                'value' => '',
                'type' => 'text',
                'group' => 'shopify',
                'label' => 'Dominio de Tienda Shopify',
                'description' => 'Ejemplo: tu-tienda.myshopify.com',
                'is_secret' => false,
            ],
            [
                'key' => 'shopify_admin_token',
                'value' => '',
                'type' => 'password',
                'group' => 'shopify',
                'label' => 'Admin API Token',
                'description' => 'Token de acceso de tu Custom App en Shopify',
                'is_secret' => true,
            ],
            [
                'key' => 'shopify_storefront_url',
                'value' => '',
                'type' => 'text',
                'group' => 'shopify',
                'label' => 'URL de Tienda Pública',
                'description' => 'Ejemplo: https://tu-tienda.com',
                'is_secret' => false,
            ],
            [
                'key' => 'shopify_sync_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'shopify',
                'label' => 'Sincronización Automática',
                'description' => 'Habilitar sincronización automática cada 5 minutos',
                'is_secret' => false,
            ],
            [
                'key' => 'shopify_product_filter',
                'value' => 'foundation,base',
                'type' => 'text',
                'group' => 'shopify',
                'label' => 'Filtro de Productos',
                'description' => 'Palabras clave separadas por comas para filtrar productos',
                'is_secret' => false,
            ],

            // CONFIGURACIÓN DE OPENAI
            [
                'key' => 'openai_api_key',
                'value' => '',
                'type' => 'password',
                'group' => 'openai',
                'label' => 'OpenAI API Key',
                'description' => 'Tu API key de OpenAI (sk-...)',
                'is_secret' => true,
            ],
            [
                'key' => 'openai_model',
                'value' => 'gpt-4o-mini',
                'type' => 'select',
                'group' => 'openai',
                'label' => 'Modelo de OpenAI',
                'description' => 'Opciones: gpt-4o-mini, gpt-4o, gpt-3.5-turbo',
                'is_secret' => false,
            ],
            [
                'key' => 'openai_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'openai',
                'label' => 'Habilitar Explicaciones IA',
                'description' => 'Usar OpenAI para generar explicaciones personalizadas',
                'is_secret' => false,
            ],

            // CONFIGURACIÓN DEL WIDGET
            [
                'key' => 'widget_title',
                'value' => 'Encuentra tu tono perfecto',
                'type' => 'text',
                'group' => 'widget',
                'label' => 'Título del Widget',
                'description' => 'Título que verán los usuarios',
                'is_secret' => false,
            ],
            [
                'key' => 'widget_primary_color',
                'value' => '#000000',
                'type' => 'color',
                'group' => 'widget',
                'label' => 'Color Principal',
                'description' => 'Color de botones y elementos principales',
                'is_secret' => false,
            ],
            [
                'key' => 'widget_button_text',
                'value' => 'Analizar mi tono',
                'type' => 'text',
                'group' => 'widget',
                'label' => 'Texto del Botón de Análisis',
                'description' => 'Texto del botón principal',
                'is_secret' => false,
            ],
            [
                'key' => 'widget_show_camera',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'widget',
                'label' => 'Mostrar Opción de Cámara',
                'description' => 'Permitir captura con cámara web/móvil',
                'is_secret' => false,
            ],
            [
                'key' => 'widget_show_upload',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'widget',
                'label' => 'Mostrar Opción de Subir Foto',
                'description' => 'Permitir subir imagen desde dispositivo',
                'is_secret' => false,
            ],
            [
                'key' => 'widget_consent_text',
                'value' => 'Autorizo el análisis de mi imagen para recomendación de tono',
                'type' => 'textarea',
                'group' => 'widget',
                'label' => 'Texto de Consentimiento',
                'description' => 'Mensaje de privacidad que verá el usuario',
                'is_secret' => false,
            ],
            [
                'key' => 'widget_show_ai_explanation',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'widget',
                'label' => 'Mostrar Explicación IA',
                'description' => 'Mostrar la explicación generada por OpenAI',
                'is_secret' => false,
            ],

            // CONFIGURACIÓN DE PRIVACIDAD
            [
                'key' => 'privacy_store_images',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'privacy',
                'label' => 'Almacenar Imágenes',
                'description' => 'Guardar selfies (no recomendado por privacidad)',
                'is_secret' => false,
            ],
            [
                'key' => 'privacy_store_ip',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'privacy',
                'label' => 'Almacenar IP',
                'description' => 'Guardar IP del usuario para estadísticas',
                'is_secret' => false,
            ],
            [
                'key' => 'privacy_retention_days',
                'value' => '30',
                'type' => 'number',
                'group' => 'privacy',
                'label' => 'Días de Retención de Logs',
                'description' => 'Días antes de eliminar logs antiguos',
                'is_secret' => false,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
