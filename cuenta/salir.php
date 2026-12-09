<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    unset($_SESSION['user_id'], $_SESSION['login_next'], $_SESSION['flash']);
    session_regenerate_id(true);
    $_SESSION['logout_complete'] = true;
    redirect('/cuenta/salir.php');
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || empty($_SESSION['logout_complete'])) {
    http_response_code(405);
    header('Allow: POST');
    exit('Usá el botón para cerrar sesión.');
}
$pageTitle = 'Sesión cerrada | LaptopPro';
$pageDescription = 'Cerraste tu sesión de LaptopPro. Tu carrito sigue guardado en este navegador.';
$pageCanonical = absolute_url('/cuenta/salir.php');
$noIndex = true;
$authPage = true;
$authVisualTitle = 'Volvé cuando quieras.';
$authVisualDescription = 'Tu carrito sigue guardado en este navegador para cuando estés listo para volver.';
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main" class="auth-shell">
  <div class="auth-card">
    <section class="auth-content auth-content--logout" aria-labelledby="auth-title">
      <a class="auth-brand" href="<?= h(url('/')) ?>" aria-label="LaptopPro, inicio">
        <img src="<?= h(url('/assets/images/laptoppro-logo-brand.png')) ?>" alt="" width="794" height="192">
      </a>
      <span class="auth-success-mark" aria-hidden="true"><?= icon('check', 24) ?></span>
      <p class="auth-kicker">Sesión cerrada</p>
      <h1 id="auth-title">¡Hasta pronto!</h1>
      <p class="auth-intro">Cerraste sesión correctamente. El carrito sigue guardado en este navegador.</p>
      <div class="auth-actions">
        <a class="button button--primary button--block" href="<?= h(url('/cuenta/ingresar.php')) ?>">Volver a ingresar <span aria-hidden="true">→</span></a>
        <a class="button button--outline button--block" href="<?= h(url('/')) ?>">Ir al inicio</a>
      </div>
      <p class="auth-help">¿Necesitás ayuda? <a href="<?= h(url('/contacto/')) ?>">Contactanos</a></p>
    </section>
    <?php require dirname(__DIR__) . '/includes/auth-visual.php'; ?>
  </div>
</main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
