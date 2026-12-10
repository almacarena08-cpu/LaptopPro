<?php
declare(strict_types=1);

namespace Nexora\Services;

use JsonException;

final class GoogleOAuthService
{
    public function authorizationUrl(
        string $clientId,
        string $redirectUri,
        string $state,
        string $codeChallenge
    ): string {
        $this->assertCurlAvailable();
        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ], '', '&', PHP_QUERY_RFC3986);
        return 'https://accounts.google.com/o/oauth2/v2/auth?' . $query;
    }

    public function exchangeCode(
        string $code,
        string $clientId,
        string $clientSecret,
        string $redirectUri,
        string $codeVerifier
    ): string {
        $response = $this->request(
            'https://oauth2.googleapis.com/token',
            ['Accept: application/json', 'Content-Type: application/x-www-form-urlencoded'],
            http_build_query([
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code',
                'code_verifier' => $codeVerifier,
            ], '', '&', PHP_QUERY_RFC3986)
        );
        $accessToken = $response['access_token'] ?? null;
        if (!\is_string($accessToken) || $accessToken === '' || \strlen($accessToken) > 8192) {
            throw new GoogleOAuthException('Google no devolvió un token de acceso válido.');
        }
        return $accessToken;
    }

    public function userInfo(string $accessToken): array
    {
        if ($accessToken === '' || \strlen($accessToken) > 8192 || preg_match('/[\r\n]/', $accessToken)) {
            throw new GoogleOAuthException('Google devolvió un token de acceso inválido.');
        }
        return $this->request(
            'https://openidconnect.googleapis.com/v1/userinfo',
            ['Accept: application/json', 'Authorization: Bearer ' . $accessToken]
        );
    }

    private function request(string $url, array $headers, ?string $postBody = null): array
    {
        $this->assertCurlAvailable();
        $handle = curl_init($url);
        if ($handle === false) {
            throw new GoogleOAuthException('No se pudo iniciar la conexión segura con Google.');
        }

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => $headers,
        ];
        if ($postBody !== null) {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = $postBody;
        }
        if (!curl_setopt_array($handle, $options)) {
            throw new GoogleOAuthException('No se pudo preparar la conexión segura con Google.');
        }

        $body = curl_exec($handle);
        if (!\is_string($body)) {
            throw new GoogleOAuthException('No se pudo comunicar con Google. Intentá nuevamente.');
        }
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        if ($status < 200 || $status >= 300) {
            throw new GoogleOAuthException('Google no pudo completar el acceso. Intentá nuevamente.');
        }
        try {
            $response = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new GoogleOAuthException('Google devolvió una respuesta inválida.', 0, $exception);
        }
        if (!\is_array($response)) {
            throw new GoogleOAuthException('Google devolvió una respuesta inválida.');
        }
        return $response;
    }

    private function assertCurlAvailable(): void
    {
        if (!function_exists('curl_init')) {
            throw new GoogleOAuthException('El servidor necesita tener habilitada la extensión cURL de PHP.');
        }
    }
}
