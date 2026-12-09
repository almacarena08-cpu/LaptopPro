<?php
use Nexora\DAO\UserDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (current_user() !== null) {
    redirect('/cuenta/');
}
$next = safe_return_path((string) ($_GET['next'] ?? $_SESSION['login_next'] ?? '/cuenta/'), '/cuenta/');
$errors = [];
$identifier = '';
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
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Ingresar', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container narrow">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Qué bueno verte de nuevo</p><h1>Ingresar</h1><p>Usá tu usuario o tu correo electrónico y contraseña.</p></header>
  <section class="contact-form-card account-form-card"><h2>Entrá a tu cuenta</h2>
    <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>No se pudo ingresar.</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form action="<?= h(url('/cuenta/ingresar.php')) ?>" method="post" class="form-grid" autocomplete="on"><?= csrf_field() ?><input type="hidden" name="next" value="<?= h($next) ?>">
      <div class="field field--full"><label for="identifier">Usuario o correo electrónico</label><input id="identifier" name="identifier" type="text" autocomplete="username" required value="<?= h($identifier) ?>"></div>
      <div class="field field--full"><label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
      <div class="field field--full"><button class="button button--primary" type="submit">Ingresar</button></div>
    </form>
    <p class="account-switch">¿Todavía no tenés cuenta? <a href="<?= h(url('/cuenta/registro.php?next=' . rawurlencode($next))) ?>">Registrate</a>.</p>
  </section>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
