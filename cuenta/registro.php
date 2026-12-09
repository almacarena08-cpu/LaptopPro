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
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Ingresar', 'path' => '/cuenta/ingresar.php'], ['label' => 'Crear cuenta', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container narrow">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Tu espacio LaptopPro</p><h1>Crear cuenta</h1><p>Guardá tus direcciones y encontrá el historial de tus pedidos en un solo lugar.</p></header>
  <section class="contact-form-card account-form-card"><h2>Registrate</h2><p>Usá un correo y una contraseña que puedas recordar. La contraseña se guarda protegida.</p>
    <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>Revisá estos datos:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form action="<?= h(url('/cuenta/registro.php')) ?>" method="post" class="form-grid" autocomplete="on"><?= csrf_field() ?><input type="hidden" name="next" value="<?= h($next) ?>">
      <div class="field"><label for="full-name">Nombre y apellido</label><input id="full-name" name="full_name" type="text" maxlength="100" autocomplete="name" required value="<?= h($values['full_name']) ?>"></div>
      <div class="field"><label for="username">Nombre de usuario</label><input id="username" name="username" type="text" minlength="3" maxlength="30" pattern="[A-Za-z0-9_.-]{3,30}" autocomplete="username" required value="<?= h($values['username']) ?>"><small>3–30 caracteres, sin espacios.</small></div>
      <div class="field field--full"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" maxlength="160" autocomplete="email" required value="<?= h($values['email']) ?>"></div>
      <div class="field"><label for="password">Contraseña</label><input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required><small>Al menos 10 caracteres.</small></div>
      <div class="field"><label for="password-confirmation">Repetí la contraseña</label><input id="password-confirmation" name="password_confirmation" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
      <div class="field field--full"><button class="button button--primary" type="submit">Crear mi cuenta</button></div>
    </form>
    <p class="account-switch">¿Ya tenés cuenta? <a href="<?= h(url('/cuenta/ingresar.php?next=' . rawurlencode($next))) ?>">Ingresá</a>.</p>
  </section>
  <p class="account-private-note">Para probar la tienda, usá datos ficticios. Las direcciones se guardan en la base local de XAMPP.</p>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
