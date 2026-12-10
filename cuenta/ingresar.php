<?php
use Nexora\DAO\UserDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (current_user() !== null) {
    redirect('/cuenta/');
}
$next = safe_return_path((string) ($_GET['next'] ?? $_SESSION['login_next'] ?? '/cuenta/'), '/cuenta/');
$errors = [];
$identifier = '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_SESSION['google_auth_error'])) {
    $errors[] = (string) $_SESSION['google_auth_error'];
    unset($_SESSION['google_auth_error']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $next = safe_return_path((string) ($_POST['next'] ?? $_SESSION['login_next'] ?? '/cuenta/'), '/cuenta/');
    $account = (new UserDAO(db()))->findForAuthentication($identifier);
    if (!$account || !password_verify($password, $account['password_hash'])) {
        $errors[] = 'El usuario/correo o la contraseña no coinciden.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $account['id'];
        merge_guest_wishlist((int) $account['id']);
        unset($_SESSION['login_next']);
        set_flash('Ingresaste a tu cuenta.');
        redirect($next);
    }
}
$pageTitle = 'Ingresar | LaptopPro';
$pageDescription = 'Ingresá a tu cuenta LaptopPro para consultar direcciones y pedidos.';
$pageCanonical = absolute_url('/cuenta/ingresar.php');
$noIndex = true;
$authPage = true;
$authMode = 'login';
$loginErrors = $errors;
$registerErrors = [];
$registerValues = ['username' => '', 'email' => '', 'full_name' => ''];
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require dirname(__DIR__) . '/includes/auth-switcher.php'; ?>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
