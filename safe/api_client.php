<?php

/**
 * Cliente único para consumir la API de Safe Residence.
 *
 * Antes cada página hablaba con la API por su cuenta (file_get_contents o
 * curl_init) y repetía la URL fija http://api-python:8000. Este archivo
 * centraliza la configuración, la API key y el manejo de errores.
 */

function api_base_url(): string
{
    $url = getenv('API_URL');
    if ($url === false || trim($url) === '') {
        $url = 'http://api-python:8000';
    }

    return rtrim($url, '/');
}

function api_key(): string
{
    $path = '/run/secrets/api_key';
    if (is_readable($path)) {
        $key = trim((string) file_get_contents($path));
        if ($key !== '') {
            return $key;
        }
    }

    $env = getenv('API_KEY');
    return $env !== false ? trim($env) : '';
}

/**
 * Realiza una petición HTTP a la API.
 *
 * @return array{ok: bool, status: int, data: mixed, error: ?string}
 */
function api_request(string $method, string $path, ?array $payload = null): array
{
    $url = api_base_url() . '/' . ltrim($path, '/');
    $method = strtoupper($method);

    $headers = ['Accept: application/json'];
    $key = api_key();
    if ($key !== '') {
        $headers[] = 'X-API-Key: ' . $key;
    } else {
        error_log('API key no configurada: las peticiones a la API serán rechazadas');
    }

    $body = null;
    if ($payload !== null) {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $headers[] = 'Content-Type: application/json';
    }

    $attempts = $method === 'GET' ? 2 : 1;
    $response = false;
    $status = 0;
    $transportError = '';

    for ($attempt = 1; $attempt <= $attempts; $attempt++) {
        if (function_exists('curl_init')) {
            [$response, $status, $transportError] = api_transport_curl($method, $url, $headers, $body);
        } else {
            [$response, $status, $transportError] = api_transport_stream($method, $url, $headers, $body);
        }

        if ($response !== false && $status < 500) {
            break;
        }
        if ($attempt < $attempts) {
            usleep(150000);
        }
    }

    if ($response === false) {
        return [
            'ok' => false,
            'status' => 0,
            'data' => null,
            'error' => $transportError ?: 'No se pudo conectar con la API',
        ];
    }

    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $data = null;
    }

    if ($status < 200 || $status >= 300) {
        $message = 'Error de la API';
        if (is_array($data)) {
            if (isset($data['detail'])) {
                $message = is_string($data['detail']) ? $data['detail'] : json_encode($data['detail'], JSON_UNESCAPED_UNICODE);
            } elseif (isset($data['error'])) {
                $message = (string) $data['error'];
            }
        }

        return ['ok' => false, 'status' => $status, 'data' => $data, 'error' => $message];
    }

    return ['ok' => true, 'status' => $status, 'data' => $data, 'error' => null];
}

/**
 * @return array{0: string|false, 1: int, 2: string}
 */
function api_transport_curl(string $method, string $url, array $headers, ?string $body): array
{
    $ch = curl_init($url);
    if ($ch === false) {
        return [false, 0, 'No se pudo inicializar cURL'];
    }

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 5,
    ];
    if ($body !== null) {
        $options[CURLOPT_POSTFIELDS] = $body;
    }
    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [$response, $status, $error];
}

/**
 * @return array{0: string|false, 1: int, 2: string}
 */
function api_transport_stream(string $method, string $url, array $headers, ?string $body): array
{
    $http = [
        'method' => $method,
        'header' => implode("\r\n", $headers),
        'timeout' => 5,
        'ignore_errors' => true,
    ];
    if ($body !== null) {
        $http['content'] = $body;
    }

    $context = stream_context_create(['http' => $http]);
    $response = @file_get_contents($url, false, $context);

    $status = 0;
    $error = '';
    if (isset($http_response_header) && is_array($http_response_header)) {
        foreach ($http_response_header as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $matches)) {
                $status = (int) $matches[1];
                break;
            }
        }
    }
    if ($response === false) {
        $lastError = error_get_last();
        $error = $lastError['message'] ?? 'No se pudo conectar con la API';
        error_log('Error de transporte hacia la API: ' . $error);
    }

    return [$response, $status, $error];
}

function api_get(string $path, array $query = []): array
{
    if ($query !== []) {
        $path .= '?' . http_build_query($query);
    }

    return api_request('GET', $path);
}

function api_post(string $path, array $payload): array
{
    return api_request('POST', $path, $payload);
}

function api_patch(string $path, array $payload): array
{
    return api_request('PATCH', $path, $payload);
}
