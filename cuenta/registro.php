<?php
use Nexora\DAO\UserDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (current_user() !== null) {
    redirect('/cuenta/');
}
$next = safe_return_path((string) ($_GET['next'] ?? $_SESSION['login_next'] ?? '/cuenta/'), '/cuenta/');
$errors = [];
$values = ['username' => '', 'email' => '', 'full_name' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach (array_keys($values) as $key) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');
    $next = safe_return_path((string) ($_POST['next'] ?? $_SESSION['login_next'] ?? '/cuenta/'), '/cuenta/');
    if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $values['username'])) {
        $errors[] = 'El usuario debe tener entre 3 y 30 caracteres: letras, números, punto, guion o guion bajo.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 160) {
        $errors[] = 'Ingresá un correo electrónico válido.';
    }
    if (mb_strlen($values['full_name']) < 2 || mb_strlen($values['full_name']) > 100) {
        $errors[] = 'El nombre debe tener entre 2 y 100 caracteres.';
    }
    if (strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'La contraseña debe tener entre 10 y 72 caracteres.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Las contraseñas no coinciden.';
    }
    if ($errors === []) {
        try {
            $userId = (new UserDAO(db()))->create(
                $values['username'],
                mb_strtolower($values['email']),
                $values['full_name'],
                password_hash($password, PASSWORD_DEFAULT)
            );
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            merge_guest_wishlist($userId);
            unset($_SESSION['login_next']);
            set_flash('Tu cuenta está lista. Ya podés guardar direcciones y pedidos.');
            redirect($next);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $errors[] = 'Ese nombre de usuario o correo ya está registrado.';
            } else {
                throw $exception;
            }
        }
    }
}
$pageTitle = 'Crear cuenta | LaptopPro';
$pageDescription = 'Registrate en LaptopPro para guardar direcciones y consultar tus pedidos de demostración.';
$pageCanonical = absolute_url('/cuenta/registro.php');
$noIndex = true;
$authPage = true;
$authMode = 'register';
$loginErrors = [];
$registerErrors = $errors;
$registerValues = $values;
$identifier = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require dirname(__DIR__) . '/includes/auth-switcher.php'; ?>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
