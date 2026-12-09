<?php
use Nexora\DAO\OrderDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';
$user = require_login('/cuenta/pedidos.php');
$orders = (new OrderDAO(db()))->findForUser((int) $user['id']);
$pageTitle = 'Mis pedidos | LaptopPro';
$pageDescription = 'Consultá los pedidos de demostración que guardaste en LaptopPro.';
$pageCanonical = absolute_url('/cuenta/pedidos.php');
$noIndex = true;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Mi cuenta', 'path' => '/cuenta/'], ['label' => 'Mis pedidos', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Historial</p><h1>Mis pedidos</h1><p>Los pedidos quedan asociados a tu cuenta para que puedas volver a consultar el detalle.</p></header>
  <?php if ($orders === []): ?><div class="account-empty"><h2>Todavía no hay pedidos</h2><p>Cuando completes el checkout de demostración, tu pedido va a aparecer acá.</p><a class="button button--primary" href="<?= h(url('/catalogo/')) ?>">Explorar catálogo</a></div><?php else: ?><div class="order-list order-list--full"><?php foreach ($orders as $order): ?><a class="order-row" href="<?= h(url('/cuenta/pedido.php?id=' . (int) $order['id'])) ?>"><span><b><?= h($order['order_number']) ?></b><small><?= h(date('d/m/Y H:i', strtotime($order['created_at']))) ?> · <?= h(str_replace('_', ' ', $order['payment_method'])) ?></small></span><span class="order-status"><?= h(str_replace('_', ' ', $order['order_status'])) ?><small>Pago: <?= h(str_replace('_', ' ', $order['payment_status'])) ?></small></span><strong><?= money_ars($order['total']) ?></strong></a><?php endforeach; ?></div><?php endif; ?>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
