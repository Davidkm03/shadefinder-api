<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    public function index()
    {
        // Agrupar settings por categoría
        $settingsByGroup = Setting::orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', compact('settingsByGroup'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method');

        foreach ($data as $key => $value) {
            // Los checkboxes no enviados vienen como null
            if ($value === null) {
                $setting = Setting::where('key', $key)->first();
                if ($setting && $setting->type === 'boolean') {
                    $value = 'false';
                }
            }

            Setting::set($key, $value);
        }

        // Limpiar caché de configuración
        Setting::flush();

        // Actualizar .env si es necesario
        $this->updateEnvFile([
            'SHOPIFY_STORE_DOMAIN' => Setting::get('shopify_store_domain'),
            'SHOPIFY_ADMIN_TOKEN' => Setting::get('shopify_admin_token'),
            'OPENAI_API_KEY' => Setting::get('openai_api_key'),
            'OPENAI_MODEL' => Setting::get('openai_model'),
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Configuraciones actualizadas correctamente');
    }

    public function testShopifyConnection()
    {
        try {
            Artisan::call('sync:shopify', ['--test' => true]);
            $output = Artisan::output();

            return response()->json([
                'success' => true,
                'message' => 'Conexión exitosa con Shopify',
                'output' => $output
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de conexión: ' . $e->getMessage()
            ], 422);
        }
    }

    public function testOpenAIConnection()
    {
        try {
            $openai = app(\App\Services\OpenAIService::class);
            $result = $openai->healthCheck();

            if ($result['status'] === 'ok') {
                return response()->json([
                    'success' => true,
                    'message' => 'Conexión exitosa con OpenAI',
                    'model' => $result['model']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 422);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de conexión: ' . $e->getMessage()
            ], 422);
        }
    }

    private function updateEnvFile($data)
    {
        $envFile = base_path('.env');
        
        if (!file_exists($envFile)) {
            return;
        }

        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            if (empty($value)) continue;

            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        file_put_contents($envFile, $envContent);
    }
}
