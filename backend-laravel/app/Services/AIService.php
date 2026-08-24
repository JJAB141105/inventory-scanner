<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AIService
{
    private string $baseUrl;
    private string $token;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.ai_engine.url');
        $this->token = config('services.ai_engine.token');
        $this->timeout = 30;
    }

    public function scanImage(string $filePath, string $mimeType): array
    {
        try {
            $response = Http::withHeaders([
                'X-Internal-Token' => $this->token,
            ])
            ->timeout($this->timeout)
            ->attach('file', file_get_contents($filePath), 'image', [
                'Content-Type' => $mimeType,
            ])
            ->post($this->baseUrl . '/api/v1/scan');

            return $this->handleResponse($response);
        } catch (ConnectionException $e) {
            Log::error('AI Engine connection failed', [
                'error' => $e->getMessage(),
                'url' => $this->baseUrl,
            ]);
            throw new \RuntimeException('No se pudo conectar con el motor de IA. Intente mas tarde.');
        } catch (Throwable $e) {
            Log::error('AI Engine request failed', [
                'error' => $e->getMessage(),
            ]);
            throw new \RuntimeException('Error inesperado al procesar la imagen.');
        }
    }

    private function handleResponse(Response $response): array
    {
        if ($response->failed()) {
            $status = $response->status();
            $body = $response->json();

            Log::warning('AI Engine returned error', [
                'status' => $status,
                'body' => $body,
            ]);

            $message = match ($status) {
                400 => 'Archivo invalido o formato no soportado.',
                403 => 'Token de autenticacion invalido para el motor de IA.',
                422 => 'No se detecto ningun objeto en la imagen.',
                default => 'Error en el motor de IA: ' . ($body['error'] ?? $body['detail'] ?? 'Error desconocido'),
            };

            throw new \RuntimeException($message);
        }

        $data = $response->json();

        if (!isset($data['status']) || $data['status'] !== 'success') {
            throw new \RuntimeException('Respuesta inesperada del motor de IA.');
        }

        return $data['data'];
    }
}