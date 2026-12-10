<?php
use Nexora\DAO\OrderDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';
$user = require_login('/cuenta/pedidos.php');
$orderDao = new OrderDAO(db());
$orders = $orderDao->findForUser((int) $user['id']);
$paymentLabels = [
    'mercado_pago_demo' => 'Mercado Pago · demostración',
    'transfer_demo' => 'Transferencia · demostración',
    'delivery_demo' => 'Pago al recibir · demostración',
];
$orderStatusLabels = ['demo_created' => 'Pedido recibido'];
$paymentStatusLabels = ['simulated' => 'Pago simulado · sin cobro'];
$pageTitle = 'Mis pedidos | LaptopPro';
$pageDescription = 'Consultá los pedidos de demostración que guardaste en LaptopPro.';
$pageCanonical = absolute_url('/cuenta/pedidos.php');
$noIndex = true;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Mi cuenta', 'path' => '/cuenta/'], ['label' => 'Mis pedidos', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main" class="orders-page"><div class="container orders-container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="orders-hero">
    <div class="orders-hero-copy">
      <p class="eyebrow"><?= icon('clock', 16) ?> Historial de compras</p>
      <h1>Mis pedidos</h1>
      <p>Todo lo que compraste, reunido en un solo lugar. Consultá el estado y los detalles cuando quieras.</p>
    </div>
    <aside class="orders-hero-summary" aria-label="Resumen de pedidos">
      <span class="orders-hero-icon" aria-hidden="true"><?= icon('cart', 23) ?></span>
      <span class="orders-hero-count"><?= count($orders) ?></span>
      <span class="orders-hero-label"><?= count($orders) === 1 ? 'pedido en tu historial' : 'pedidos en tu historial' ?></span>
      <a href="<?= h(url('/cuenta/')) ?>">Volver a mi cuenta <?= icon('arrow-right', 15) ?></a>
    </aside>
  </header>
  <?php if ($orders === []): ?>
    <div class="account-empty orders-empty">
      <span class="orders-empty-icon" aria-hidden="true"><?= icon('cart', 26) ?></span>
      <h2>Todavía no hay pedidos</h2>
      <p>Cuando completes una compra de demostración, va a aparecer acá.</p>
      <a class="button button--primary" href="<?= h(url('/catalogo/')) ?>">Explorar catálogo</a>
    </div>
  <?php else: ?>
    <div class="order-list order-list--full">
      <?php foreach ($orders as $order):
          $paymentLabel = $paymentLabels[$order['payment_method']] ?? str_replace('_', ' ', $order['payment_method']);
          $orderStatusLabel = $orderStatusLabels[$order['order_status']] ?? str_replace('_', ' ', $order['order_status']);
          $paymentStatusLabel = $paymentStatusLabels[$order['payment_status']] ?? str_replace('_', ' ', $order['payment_status']);
      ?>
        <a class="order-row orders-order-row" href="<?= h(url('/cuenta/pedido.php?id=' . (int) $order['id'])) ?>">
          <span class="orders-order-icon" aria-hidden="true"><?= icon('cart', 20) ?></span>
          <span class="orders-order-summary">
            <b><?= h($order['order_number']) ?></b>
            <small><?= h(date('d/m/Y H:i', strtotime($order['created_at']))) ?> <span aria-hidden="true">·</span> <?= h($paymentLabel) ?></small>
          </span>
          <span class="order-status"><?= h($orderStatusLabel) ?><small><?= h($paymentStatusLabel) ?></small></span>
          <strong class="orders-order-total"><?= money_ars($order['total']) ?></strong>
          <span class="orders-order-arrow" aria-hidden="true"><?= icon('chevron-right', 19) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
