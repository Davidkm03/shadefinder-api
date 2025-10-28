<?php

namespace App\Services;

use App\Models\Setting;
use OpenAI;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    protected $client;
    protected $model;
    protected $enabled;

    public function __construct()
    {
        $apiKey = Setting::get('openai_api_key') ?: config('services.openai.api_key');
        $this->model = Setting::get('openai_model', 'gpt-4o-mini') ?: config('services.openai.model', 'gpt-4o-mini');
        $this->enabled = Setting::get('openai_enabled', 'true') === 'true';

        if (empty($apiKey)) {
            Log::warning('OpenAI API key no configurada');
            $this->enabled = false;
            return;
        }

        try {
            $this->client = OpenAI::client($apiKey);
        } catch (\Exception $e) {
            Log::error('OpenAI client initialization failed: ' . $e->getMessage());
            $this->enabled = false;
        }
    }

    /**
     * Genera una explicación personalizada del match usando OpenAI
     *
     * @param array $detectedLab Array con valores L, a, b del tono detectado
     * @param string $detectedUndertone Subtono detectado (cool, neutral, warm, olive)
     * @param array $candidates Array de los 3 mejores matches
     * @param array $context Contexto adicional opcional
     * @return string|null Explicación generada o null si falla
     */
    public function explainShadeMatch($detectedLab, $detectedUndertone, $candidates, $context = [])
    {
        if (!$this->enabled || !$this->client) {
            return null;
        }

        try {
            // Construir mensaje del sistema
            $systemMessage = "Eres una consultora experta en belleza y colorimetría. Tu rol es explicar de forma clara, amigable y concisa (2-3 oraciones) por qué un tono de foundation es adecuado para el cliente, considerando su subtono de piel detectado.";

            // Construir mensaje del usuario con los datos
            $candidatesText = '';
            foreach ($candidates as $index => $candidate) {
                $num = $index + 1;
                $candidatesText .= "\n{$num}. {$candidate['shade_name']} (ΔE: " . number_format($candidate['deltaE'], 1) . ", subtono: {$candidate['undertone']})";
            }

            $userMessage = "Se ha detectado un tono de piel con estas características:
- Luminosidad (L*): " . number_format($detectedLab['L'], 1) . "
- Componente a*: " . number_format($detectedLab['a'], 1) . " (rojo-verde)
- Componente b*: " . number_format($detectedLab['b'], 1) . " (amarillo-azul)
- Subtono estimado: {$detectedUndertone}

Los 3 tonos más cercanos de nuestro catálogo son:{$candidatesText}

Por favor explica brevemente (máximo 3 oraciones):
- Por qué el primer tono es el más adecuado
- Qué considerar sobre el subtono de la persona
- Algún tip adicional (acabado mate/luminoso, oxidación, etc.)";

            // Llamar a OpenAI
            $response = $this->client->chat()->create([
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemMessage],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'max_tokens' => 300,
                'temperature' => 0.7,
            ]);

            // Extraer respuesta
            $message = $response->choices[0]->message->content;

            return trim($message);

        } catch (\Exception $e) {
            Log::error('OpenAI explain failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Verifica la conexión con OpenAI
     *
     * @return array Array con status y mensaje
     */
    public function healthCheck()
    {
        if (!$this->enabled || !$this->client) {
            return [
                'status' => 'disabled',
                'message' => 'OpenAI está deshabilitado o no configurado'
            ];
        }

        try {
            $response = $this->client->chat()->create([
                'model' => $this->model,
                'messages' => [
                    ['role' => 'user', 'content' => 'Test'],
                ],
                'max_tokens' => 5,
            ]);

            return [
                'status' => 'ok',
                'message' => 'Conexión exitosa con OpenAI',
                'model' => $this->model,
            ];

        } catch (\Exception $e) {
            Log::error('OpenAI health check failed: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }
}
