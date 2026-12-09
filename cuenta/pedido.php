<?php
use Nexora\DAO\OrderDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';
$user = require_login('/cuenta/pedidos.php');
$orderId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$orderDao = new OrderDAO(db());
$order = $orderDao->findByIdForUser($orderId ?: 0, (int) $user['id']);
if (!$order) {
    http_response_code(404);
    set_flash('No encontramos ese pedido.', 'error');
    redirect('/cuenta/pedidos.php');
}
$items = $orderDao->findItems((int) $order['id']);
$paymentLabels = ['mercado_pago_demo' => 'Mercado Pago · demostración', 'transfer_demo' => 'Transferencia · demostración', 'delivery_demo' => 'Pago al recibir · demostración'];
$pageTitle = 'Pedido ' . $order['order_number'] . ' | LaptopPro';
$pageDescription = 'Detalle de tu pedido LaptopPro.';
$pageCanonical = absolute_url('/cuenta/pedido.php?id=' . (int) $order['id']);
$noIndex = true;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Mi cuenta', 'path' => '/cuenta/'], ['label' => 'Mis pedidos', 'path' => '/cuenta/pedidos.php'], ['label' => $order['order_number'], 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro account-heading"><div><p class="eyebrow">Detalle de pedido</p><h1><?= h($order['order_number']) ?></h1><p>Creado el <?= h(date('d/m/Y H:i', strtotime($order['created_at']))) ?> · estado: <?= h(str_replace('_', ' ', $order['order_status'])) ?></p></div><a class="button button--outline" href="<?= h(url('/cuenta/pedidos.php')) ?>">Volver a mis pedidos</a></header>
  <div class="checkout-layout"><section class="cart-panel"><div class="cart-panel-header order-item-header"><span>Producto</span><span>Cantidad</span><span>Importe</span></div><?php foreach ($items as $item): ?><div class="order-item-row"><div><strong><?= h($item['product_name']) ?></strong><small><?= money_ars($item['unit_price']) ?> por unidad</small></div><span><?= (int) $item['quantity'] ?></span><strong><?= money_ars($item['line_total']) ?></strong></div><?php endforeach; ?></section>
    <aside class="cart-summary"><h2>Entrega y pago</h2><p><strong><?= h($order['recipient_name']) ?></strong><br><?= h($order['street']) ?> <?= h($order['street_number']) ?><?= $order['floor'] ? ', piso ' . h($order['floor']) : '' ?><?= $order['apartment'] ? ', depto. ' . h($order['apartment']) : '' ?><br><?= h($order['postal_code']) ?> · <?= h($order['city']) ?>, <?= h($order['province']) ?><br><?= h($order['recipient_phone']) ?></p><div class="summary-row"><span>Método elegido</span><strong><?= h($paymentLabels[$order['payment_method']] ?? $order['payment_method']) ?></strong></div><div class="summary-row"><span>Estado del pago</span><strong>Demostración, sin cobro</strong></div><div class="summary-row"><span>Subtotal</span><strong><?= money_ars($order['subtotal']) ?></strong></div><div class="summary-row"><span>Envío</span><strong><?= (float) $order['shipping'] === 0.0 ? 'Sin cargo' : money_ars($order['shipping']) ?></strong></div><div class="summary-row summary-total"><span>Total</span><strong><?= money_ars($order['total']) ?></strong></div></aside>
  </div>
  <p class="account-private-note">Este pedido quedó guardado en la base local de XAMPP. No se realizó ningún cobro.</p>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
