<?php
use Nexora\DAO\AddressDAO;
use Nexora\DAO\OrderDAO;
use Nexora\DAO\UserDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';
$user = require_login('/cuenta/');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (string) ($_POST['action'] ?? '') === 'delete-account') {
    require_valid_csrf();
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = trim((string) ($_POST['confirmation'] ?? ''));
    $userDao = new UserDAO(db());
    $hash = $userDao->findPasswordHash((int) $user['id']);
    if ($confirmation !== 'ELIMINAR') {
        $errors[] = 'Escribí ELIMINAR para confirmar.';
    }
    if (!$hash || !password_verify($password, (string) $hash)) {
        $errors[] = 'La contraseña no es correcta.';
    }
    if ($errors === []) {
        $userDao->delete((int) $user['id']);
        unset($_SESSION['user_id']);
        session_regenerate_id(true);
        set_flash('La cuenta y sus datos guardados se eliminaron.');
        redirect('/');
    }
}
$recentOrders = (new OrderDAO(db()))->findRecentForUser((int) $user['id']);
$addressCount = (new AddressDAO(db()))->countActiveByUser((int) $user['id']);
$pageTitle = 'Mi cuenta | LaptopPro';
$pageDescription = 'Administrá tu cuenta, direcciones y pedidos de demostración de LaptopPro.';
$pageCanonical = absolute_url('/cuenta/');
$noIndex = true;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Mi cuenta', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main" class="account-page"><div class="container account-container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro account-heading">
    <div><p class="eyebrow">Tu espacio personal</p><h1>Hola, <?= h($user['full_name']) ?></h1><p>Desde acá podés administrar tus datos, domicilios y compras.</p></div>
    <div class="account-heading-actions">
      <form action="<?= h(url('/cuenta/salir.php')) ?>" method="post"><?= csrf_field() ?><button class="button button--outline" type="submit">Cerrar sesión</button></form>
      <details class="account-danger-zone account-danger-zone--header"><summary>Eliminar cuenta</summary><div><p>Esto elimina tu perfil, direcciones guardadas e historial de pedidos de esta base local. Esta acción no se puede deshacer.</p>
        <form action="<?= h(url('/cuenta/')) ?>" method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="action" value="delete-account">
          <div class="field"><label for="delete-password">Confirmá tu contraseña</label><input id="delete-password" name="password" type="password" autocomplete="current-password" required></div>
          <div class="field"><label for="delete-confirmation">Escribí ELIMINAR</label><input id="delete-confirmation" name="confirmation" type="text" autocomplete="off" required></div>
          <div class="field field--full"><button class="button button--outline danger-button" type="submit">Eliminar mi cuenta</button></div>
        </form>
      </div></details>
    </div>
  </header>
  <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>No se pudo eliminar la cuenta.</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <section class="account-summary-grid" aria-label="Resumen de la cuenta">
    <article class="account-summary-card account-summary-card--profile"><span class="account-summary-icon" aria-hidden="true"><?= icon('user', 21) ?></span><span class="account-card-kicker">Mi perfil</span><h2><?= h($user['username']) ?></h2><p><?= h($user['email']) ?></p><small>Cuenta creada el <?= h(date('d/m/Y', strtotime($user['created_at']))) ?></small></article>
    <article class="account-summary-card account-summary-card--addresses"><span class="account-summary-icon" aria-hidden="true"><?= icon('home', 21) ?></span><span class="account-card-kicker">Direcciones activas</span><h2><?= $addressCount ?></h2><p>Guardá tus lugares favoritos y tenelos siempre a mano.</p><a class="text-link" href="<?= h(url('/cuenta/direcciones.php')) ?>">Administrar direcciones <?= icon('arrow-right', 16) ?></a></article>
    <article class="account-summary-card account-summary-card--orders"><span class="account-summary-icon" aria-hidden="true"><?= icon('cart', 21) ?></span><span class="account-card-kicker">Tus compras</span><h2>Pedidos</h2><p>Consultá el estado y el detalle de tus compras.</p><a class="text-link" href="<?= h(url('/cuenta/pedidos.php')) ?>">Ver mis pedidos <?= icon('arrow-right', 16) ?></a></article>
  </section>
  <section class="account-section"><div class="section-heading"><div><p class="eyebrow"><?= icon('clock', 15) ?> Actividad</p><h2>Pedidos recientes</h2></div><a class="text-link" href="<?= h(url('/cuenta/pedidos.php')) ?>">Ver historial completo <?= icon('arrow-right', 16) ?></a></div>
    <?php if ($recentOrders === []): ?><div class="account-empty"><h3>Todavía no hay pedidos</h3><p>Cuando completes un checkout de demostración, va a aparecer acá.</p><a class="button button--outline" href="<?= h(url('/catalogo/')) ?>">Explorar catálogo</a></div><?php else: ?><div class="order-list"><?php foreach ($recentOrders as $order): ?><a class="order-row" href="<?= h(url('/cuenta/pedido.php?id=' . (int) $order['id'])) ?>"><span><b><?= h($order['order_number']) ?></b><small><?= h(date('d/m/Y H:i', strtotime($order['created_at']))) ?></small></span><span class="order-status"><?= h($order['order_status'] === 'demo_created' ? 'Pedido recibido' : str_replace('_', ' ', $order['order_status'])) ?></span><strong><?= money_ars($order['total']) ?></strong></a><?php endforeach; ?></div><?php endif; ?>
  </section>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
