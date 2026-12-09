<?php
use Nexora\DAO\AddressDAO;
use Nexora\DAO\OrderDAO;
use Nexora\DAO\ProductDAO;
use Nexora\Services\CheckoutService;

require_once dirname(__DIR__) . '/includes/bootstrap.php';
$user = require_login('/checkout/index.php');
$cart = get_cart_snapshot();
if ($cart['items'] === []) {
    set_flash('Tu carrito está vacío.', 'error');
    redirect('/carrito/');
}
$addressDao = new AddressDAO(db());
$addresses = $addressDao->findActiveByUser((int) $user['id']);
$errors = [];
$addressChoice = $addresses !== [] ? 'saved-' . (int) $addresses[0]['id'] : 'new';
$paymentMethod = 'mercado_pago_demo';
$paymentLabels = [
    'mercado_pago_demo' => 'Mercado Pago · demostración',
    'transfer_demo' => 'Transferencia · demostración',
    'delivery_demo' => 'Pago al recibir · demostración',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $addressChoice = (string) ($_POST['address_choice'] ?? 'new');
    $paymentMethod = (string) ($_POST['payment_method'] ?? '');
    if (!isset($paymentLabels[$paymentMethod])) {
        $errors[] = 'Elegí uno de los métodos de pago disponibles.';
    }
    $addressId = null;
    $newAddress = null;
    if (preg_match('/^saved-(\d+)$/', $addressChoice, $matches)) {
        $addressId = (int) $matches[1];
    } elseif ($addressChoice === 'new') {
        [$newAddress, $addressErrors] = validate_address_fields(address_fields_from_post());
        $errors = array_merge($errors, $addressErrors);
    } else {
        $errors[] = 'Elegí una dirección de entrega.';
    }
    if ($errors === []) {
        try {
            $service = new CheckoutService(db(), $addressDao, new ProductDAO(db()), new OrderDAO(db()));
            $result = $service->placeOrder((int) $user['id'], $cart['quantities'], $addressId, $newAddress, $paymentMethod);
            $_SESSION['cart'] = [];
            set_flash('Pedido guardado. El pago es solo una demostración; no se realizó ningún cobro.');
            redirect('/cuenta/pedido.php?id=' . $result['order_id']);
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        } catch (Throwable $exception) {
            $errors[] = 'No pudimos guardar el pedido. Revisá los datos e intentá nuevamente.';
        }
    }
}

$pageTitle = 'Finalizar pedido | LaptopPro';
$pageDescription = 'Elegí una dirección de entrega y un método de pago de demostración.';
$pageCanonical = absolute_url('/checkout/');
$noIndex = true;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Carrito', 'path' => '/carrito/'], ['label' => 'Finalizar pedido', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Último paso</p><h1>Finalizar pedido</h1><p>Elegí dónde recibir tu compra y cómo querés que figure el pago en este pedido de prueba.</p></header>
  <nav class="checkout-steps" aria-label="Progreso de compra"><ol><li class="checkout-step checkout-step--complete"><span>1</span><span>Carrito</span></li><li class="checkout-step checkout-step--current" aria-current="step"><span>2</span><span>Entrega y pago</span></li><li class="checkout-step"><span>3</span><span>Confirmación</span></li></ol></nav>
  <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>No se pudo completar el pedido.</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form action="<?= h(url('/checkout/index.php')) ?>" method="post" class="checkout-layout"><?= csrf_field() ?>
    <div class="checkout-main-column">
      <section class="contact-form-card checkout-card"><h2>Dirección de entrega</h2><p>Los domicilios que agregues desde acá también quedan guardados para próximos pedidos.</p>
        <?php if ($addresses !== []): ?><div class="field"><label for="address-choice">Elegí una dirección guardada o agregá otra</label><select id="address-choice" name="address_choice"><?php foreach ($addresses as $addressOption): ?><option value="saved-<?= (int) $addressOption['id'] ?>"<?= $addressChoice === 'saved-' . $addressOption['id'] ? ' selected' : '' ?>><?= h($addressOption['label']) ?> — <?= h($addressOption['street']) ?> <?= h($addressOption['street_number']) ?>, <?= h($addressOption['city']) ?><?= (int) $addressOption['is_default'] === 1 ? ' (principal)' : '' ?></option><?php endforeach; ?><option value="new"<?= $addressChoice === 'new' ? ' selected' : '' ?>>Agregar una nueva dirección</option></select></div><?php else: ?><input type="hidden" name="address_choice" value="new"><p class="account-private-note">Todavía no hay direcciones guardadas; completá estos datos para continuar.</p><?php endif; ?>
        <fieldset class="form-grid checkout-address-fields" data-new-address><legend>Datos del domicilio</legend>
          <div class="field"><label for="label">Etiqueta</label><input id="label" name="label" type="text" maxlength="40" placeholder="Casa, trabajo..." value="<?= h($_POST['label'] ?? '') ?>"></div>
          <div class="field"><label for="recipient-name">Nombre de quien recibe</label><input id="recipient-name" name="recipient_name" type="text" maxlength="100" autocomplete="name" value="<?= h($_POST['recipient_name'] ?? '') ?>"></div>
          <div class="field"><label for="phone">Teléfono de contacto</label><input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel" value="<?= h($_POST['phone'] ?? '') ?>"></div>
          <div class="field"><label for="postal-code">Código postal</label><input id="postal-code" name="postal_code" type="text" maxlength="16" autocomplete="postal-code" value="<?= h($_POST['postal_code'] ?? '') ?>"></div>
          <div class="field"><label for="street">Calle</label><input id="street" name="street" type="text" maxlength="120" autocomplete="address-line1" value="<?= h($_POST['street'] ?? '') ?>"></div>
          <div class="field"><label for="street-number">Número</label><input id="street-number" name="street_number" type="text" maxlength="20" value="<?= h($_POST['street_number'] ?? '') ?>"></div>
          <div class="field"><label for="floor">Piso (opcional)</label><input id="floor" name="floor" type="text" maxlength="12" value="<?= h($_POST['floor'] ?? '') ?>"></div>
          <div class="field"><label for="apartment">Departamento (opcional)</label><input id="apartment" name="apartment" type="text" maxlength="12" value="<?= h($_POST['apartment'] ?? '') ?>"></div>
          <div class="field"><label for="neighborhood">Barrio (opcional)</label><input id="neighborhood" name="neighborhood" type="text" maxlength="80" value="<?= h($_POST['neighborhood'] ?? '') ?>"></div>
          <div class="field"><label for="city">Localidad / ciudad</label><input id="city" name="city" type="text" maxlength="80" autocomplete="address-level2" value="<?= h($_POST['city'] ?? '') ?>"></div>
          <div class="field"><label for="province">Provincia</label><input id="province" name="province" type="text" maxlength="80" autocomplete="address-level1" value="<?= h($_POST['province'] ?? '') ?>"></div>
          <div class="field field--full"><label for="delivery-notes">Indicaciones para la entrega (opcional)</label><textarea id="delivery-notes" name="delivery_notes" maxlength="240" rows="3"><?= h($_POST['delivery_notes'] ?? '') ?></textarea></div>
        </fieldset>
      </section>
      <section class="contact-form-card checkout-card"><h2>Método de pago</h2><p>El sitio guarda qué opción elegiste, pero no se conecta a una entidad ni procesa pagos.</p>
        <div class="payment-options">
          <label class="payment-option"><input type="radio" name="payment_method" value="mercado_pago_demo"<?= $paymentMethod === 'mercado_pago_demo' ? ' checked' : '' ?>><span><strong>Mercado Pago</strong><small>Opción ilustrativa; no abre una cuenta ni cobra.</small></span></label>
          <label class="payment-option"><input type="radio" name="payment_method" value="transfer_demo"<?= $paymentMethod === 'transfer_demo' ? ' checked' : '' ?>><span><strong>Transferencia</strong><small>Sin CBU ni datos bancarios reales.</small></span></label>
          <label class="payment-option"><input type="radio" name="payment_method" value="delivery_demo"<?= $paymentMethod === 'delivery_demo' ? ' checked' : '' ?>><span><strong>Pago al recibir</strong><small>Solo queda registrado como preferencia de prueba.</small></span></label>
        </div>
        <p class="contact-demo-note">No ingreses números de tarjeta, claves bancarias ni códigos de seguridad. Para aceptar pagos reales, el sitio necesita integrarse con una pasarela de pago autorizada.</p>
      </section>
    </div>
    <aside class="cart-summary checkout-summary"><h2>Resumen de compra</h2><?php foreach ($cart['quantities'] as $id => $quantity): $product = $cart['items'][$id]; ?><div class="checkout-product-row"><img src="<?= h(product_image_url($product)) ?>" alt="" width="54" height="54" loading="lazy"><span><?= h($product['name']) ?><small>Cantidad: <?= (int) $quantity ?></small></span><strong><?= money_ars((float) $product['price'] * $quantity) ?></strong></div><?php endforeach; ?><div class="summary-row"><span>Subtotal</span><strong><?= money_ars($cart['subtotal']) ?></strong></div><div class="summary-row"><span>Envío estimado</span><strong><?= $cart['shipping'] === 0.0 ? 'Sin cargo' : money_ars($cart['shipping']) ?></strong></div><div class="summary-row summary-total"><span>Total</span><strong><?= money_ars($cart['total']) ?></strong></div><button class="button button--primary button--block" type="submit">Confirmar pedido de prueba <?= icon('arrow-right', 18) ?></button><p class="checkout-note">El pedido se guardará en tu cuenta. No se realizará ningún cobro.</p></aside>
  </form>
</div></main>
<script>
(() => {
  const choice = document.getElementById('address-choice');
  const fields = document.querySelector('[data-new-address]');
  if (!choice || !fields) return;
  const sync = () => {
    const isNew = choice.value === 'new';
    fields.hidden = !isNew;
    fields.querySelectorAll('input, textarea').forEach((input) => { input.disabled = !isNew; });
  };
  choice.addEventListener('change', sync);
  sync();
})();
</script>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
