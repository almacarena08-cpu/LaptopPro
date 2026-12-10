<?php
use Nexora\DAO\UserDAO;
use Nexora\Services\GoogleOAuthException;
use Nexora\Services\GoogleOAuthService;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit('Usá el botón de Google para iniciar sesión.');
}
if (current_user() !== null) {
    redirect('/cuenta/');
}

$next = safe_return_path((string) ($_GET['next'] ?? $_SESSION['login_next'] ?? '/cuenta/'), '/cuenta/');
$clientId = (string) ($appConfig['google_oauth_client_id'] ?? '');
$clientSecret = (string) ($appConfig['google_oauth_client_secret'] ?? '');
$redirectUri = (string) ($appConfig['google_oauth_redirect_uri'] ?? '');
if ($redirectUri === '') {
    $redirectUri = absolute_url('/cuenta/google.php');
}
$redirectParts = parse_url($redirectUri);
$redirectHost = is_array($redirectParts) ? strtolower((string) ($redirectParts['host'] ?? '')) : '';
$redirectScheme = is_array($redirectParts) ? strtolower((string) ($redirectParts['scheme'] ?? '')) : '';
$isSecureRedirect = $redirectScheme === 'https';
$isLocalHttpRedirect = is_array($redirectParts)
    && $redirectScheme === 'http'
    && in_array($redirectHost, ['localhost', '127.0.0.1'], true);
$validRedirectUri = is_array($redirectParts)
    && ($isSecureRedirect || $isLocalHttpRedirect)
    && rtrim((string) ($redirectParts['path'] ?? ''), '/') === url('/cuenta/google.php')
    && !isset($redirectParts['user'])
    && !isset($redirectParts['pass'])
    && !isset($redirectParts['query'])
    && !isset($redirectParts['fragment']);
$failGoogleLogin = static function (string $message, string $returnPath): never {
    unset($_SESSION['google_oauth_pending']);
    $_SESSION['google_auth_error'] = $message;
    redirect('/cuenta/ingresar.php?next=' . rawurlencode($returnPath));
};

if ($clientId === '' || $clientSecret === '' || !$validRedirectUri) {
    $failGoogleLogin(
        'El acceso con Google requiere credenciales y una URI de redirección válidas en la configuración del sitio.',
        $next
    );
}

$googleOAuth = new GoogleOAuthService();
$hasCallback = isset($_GET['code']) || isset($_GET['error']);
if (!$hasCallback) {
    $state = bin2hex(random_bytes(32));
    $codeVerifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');
    $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');
    $_SESSION['google_oauth_pending'] = [
        'state' => $state,
        'code_verifier' => $codeVerifier,
        'created_at' => time(),
        'next' => $next,
    ];

    try {
        $authorizationUrl = $googleOAuth->authorizationUrl($clientId, $redirectUri, $state, $codeChallenge);
    } catch (GoogleOAuthException $exception) {
        $failGoogleLogin($exception->getMessage(), $next);
    }
    header('Location: ' . $authorizationUrl, true, 302);
    exit;
}

$pending = $_SESSION['google_oauth_pending'] ?? null;
unset($_SESSION['google_oauth_pending']);
$providerState = (string) ($_GET['state'] ?? '');
$pendingCreatedAt = is_array($pending) ? ($pending['created_at'] ?? null) : null;
$pendingAge = is_int($pendingCreatedAt) ? time() - $pendingCreatedAt : -1;
if (
    !is_array($pending)
    || !is_string($pending['state'] ?? null)
    || !is_string($pending['code_verifier'] ?? null)
    || $pendingAge < 0
    || $pendingAge > 600
    || $providerState === ''
    || !hash_equals($pending['state'], $providerState)
) {
    $failGoogleLogin('No se pudo validar la respuesta de Google. Intentá nuevamente.', $next);
}
$next = safe_return_path((string) ($pending['next'] ?? $next), '/cuenta/');

if (isset($_GET['error'])) {
    $message = (string) $_GET['error'] === 'access_denied'
        ? 'Cancelaste el acceso con Google.'
        : 'Google no pudo completar el inicio de sesión.';
    $failGoogleLogin($message, $next);
}

$authorizationCode = (string) ($_GET['code'] ?? '');
if ($authorizationCode === '' || strlen($authorizationCode) > 2048) {
    $failGoogleLogin('Google no devolvió un código de acceso válido.', $next);
}

try {
    $accessToken = $googleOAuth->exchangeCode(
        $authorizationCode,
        $clientId,
        $clientSecret,
        $redirectUri,
        $pending['code_verifier']
    );
    $googleUser = $googleOAuth->userInfo($accessToken);
} catch (GoogleOAuthException $exception) {
    $failGoogleLogin($exception->getMessage(), $next);
}

$googleSub = $googleUser['sub'] ?? null;
$email = $googleUser['email'] ?? null;
$emailVerified = $googleUser['email_verified'] ?? false;
if (
    !is_string($googleSub)
    || $googleSub === ''
    || strlen($googleSub) > 255
    || !is_string($email)
    || strlen($email) > 160
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || $emailVerified !== true
) {
    $failGoogleLogin('Google debe proporcionar una dirección de correo verificada para iniciar sesión.', $next);
}
$fullName = is_string($googleUser['name'] ?? null) ? trim($googleUser['name']) : '';

try {
    $userDao = new UserDAO(db());
    $userId = $userDao->resolveGoogleAccount(
        $googleSub,
        mb_strtolower($email, 'UTF-8'),
        $fullName
    );
} catch (DomainException $exception) {
    $failGoogleLogin($exception->getMessage(), $next);
}

session_regenerate_id(true);
$_SESSION['user_id'] = $userId;
merge_guest_wishlist($userId);
unset($_SESSION['login_next'], $_SESSION['google_auth_error']);
set_flash('Iniciaste sesión con Google.');
redirect($next);
