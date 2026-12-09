<?php
use Nexora\DAO\AddressDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';
$user = require_login('/cuenta/direcciones.php');
$addressDao = new AddressDAO(db());
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'add') {
        [$address, $errors] = validate_address_fields(address_fields_from_post());
        if ($errors === []) {
            $addressDao->create((int) $user['id'], $address, isset($_POST['is_default']) || $addressDao->countActiveByUser((int) $user['id']) === 0);
            set_flash('La dirección se guardó en tu cuenta.');
            redirect('/cuenta/direcciones.php');
        }
    } elseif ($action === 'set-default') {
        $addressId = filter_var($_POST['address_id'] ?? null, FILTER_VALIDATE_INT);
        if ($addressId) {
            $pdo = db();
            $pdo->beginTransaction();
            if ($addressDao->setDefault((int) $addressId, (int) $user['id'])) {
                $pdo->commit();
                set_flash('Actualizamos tu dirección principal.');
                redirect('/cuenta/direcciones.php');
            }
            $pdo->rollBack();
        }
        $errors[] = 'No encontramos esa dirección activa.';
    } elseif ($action === 'archive') {
        $addressId = filter_var($_POST['address_id'] ?? null, FILTER_VALIDATE_INT);
        if ($addressId) {
            $pdo = db();
            $pdo->beginTransaction();
            if ($addressDao->archive((int) $addressId, (int) $user['id'])) {
                $addressDao->promoteFirstActive((int) $user['id']);
                $pdo->commit();
                set_flash('La dirección pasó al historial.');
                redirect('/cuenta/direcciones.php');
            }
            $pdo->rollBack();
        }
        $errors[] = 'No encontramos esa dirección activa.';
    } else {
        $errors[] = 'No pudimos actualizar las direcciones.';
    }
}
$addresses = $addressDao->findActiveByUser((int) $user['id']);
$addressHistory = $addressDao->findArchivedByUser((int) $user['id']);
$pageTitle = 'Mis direcciones | LaptopPro';
$pageDescription = 'Guardá y organizá tus direcciones de entrega de LaptopPro.';
$pageCanonical = absolute_url('/cuenta/direcciones.php');
$noIndex = true;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Mi cuenta', 'path' => '/cuenta/'], ['label' => 'Direcciones', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Entrega</p><h1>Mis direcciones</h1><p>Guardá direcciones para elegirlas rápido al hacer un pedido. Las que archives permanecen en tu historial hasta que elimines tu cuenta.</p></header>
  <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>Revisá los datos.</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <section class="account-section"><h2>Direcciones guardadas</h2>
    <?php if ($addresses === []): ?><div class="account-empty"><p>Todavía no guardaste una dirección. Para probar, podés ingresar datos ficticios.</p></div><?php else: ?><div class="address-grid"><?php foreach ($addresses as $address): ?><article class="address-card<?= (int) $address['is_default'] === 1 ? ' address-card--default' : '' ?>"><div class="address-card-top"><span class="account-card-kicker"><?= h($address['label']) ?></span><?php if ((int) $address['is_default'] === 1): ?><span class="address-default-badge">Principal</span><?php endif; ?></div><h3><?= h($address['recipient_name']) ?></h3><p><?= h($address['street']) ?> <?= h($address['street_number']) ?><?= $address['floor'] ? ', piso ' . h($address['floor']) : '' ?><?= $address['apartment'] ? ', depto. ' . h($address['apartment']) : '' ?><br><?= h($address['postal_code']) ?> · <?= h($address['city']) ?>, <?= h($address['province']) ?><br><?= h($address['phone']) ?></p><?php if ($address['delivery_notes']): ?><small>Nota: <?= h($address['delivery_notes']) ?></small><?php endif; ?><div class="address-actions"><?php if ((int) $address['is_default'] !== 1): ?><form action="<?= h(url('/cuenta/direcciones.php')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="set-default"><input type="hidden" name="address_id" value="<?= (int) $address['id'] ?>"><button class="button button--outline" type="submit">Hacer principal</button></form><?php endif; ?><form action="<?= h(url('/cuenta/direcciones.php')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="archive"><input type="hidden" name="address_id" value="<?= (int) $address['id'] ?>"><button class="text-button danger-text" type="submit">Archivar</button></form></div></article><?php endforeach; ?></div><?php endif; ?>
  </section>
  <section class="contact-form-card address-form-card"><h2>Agregar dirección</h2><p>Completá los datos de entrega. Usá datos de ejemplo mientras probás el sitio.</p>
    <form action="<?= h(url('/cuenta/direcciones.php')) ?>" method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="action" value="add">
      <div class="field"><label for="label">Etiqueta</label><input id="label" name="label" type="text" maxlength="40" placeholder="Casa, trabajo..."></div>
      <div class="field"><label for="recipient-name">Nombre de quien recibe</label><input id="recipient-name" name="recipient_name" type="text" maxlength="100" autocomplete="name" required></div>
      <div class="field"><label for="phone">Teléfono de contacto</label><input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel" required></div>
      <div class="field"><label for="postal-code">Código postal</label><input id="postal-code" name="postal_code" type="text" maxlength="16" autocomplete="postal-code" required></div>
      <div class="field"><label for="street">Calle</label><input id="street" name="street" type="text" maxlength="120" autocomplete="address-line1" required></div>
      <div class="field"><label for="street-number">Número</label><input id="street-number" name="street_number" type="text" maxlength="20" required></div>
      <div class="field"><label for="floor">Piso (opcional)</label><input id="floor" name="floor" type="text" maxlength="12"></div>
      <div class="field"><label for="apartment">Departamento (opcional)</label><input id="apartment" name="apartment" type="text" maxlength="12"></div>
      <div class="field"><label for="neighborhood">Barrio (opcional)</label><input id="neighborhood" name="neighborhood" type="text" maxlength="80"></div>
      <div class="field"><label for="city">Localidad / ciudad</label><input id="city" name="city" type="text" maxlength="80" autocomplete="address-level2" required></div>
      <div class="field"><label for="province">Provincia</label><input id="province" name="province" type="text" maxlength="80" autocomplete="address-level1" required></div>
      <div class="field field--full"><label for="delivery-notes">Indicaciones para la entrega (opcional)</label><textarea id="delivery-notes" name="delivery_notes" maxlength="240" rows="3" placeholder="Por ejemplo: tocar timbre de la entrada"></textarea></div>
      <div class="field field--full"><label class="checkbox-label"><input type="checkbox" name="is_default" value="1"> Marcar como dirección principal</label></div>
      <div class="field field--full"><button class="button button--primary" type="submit">Guardar dirección</button></div>
    </form>
  </section>
  <?php if ($addressHistory !== []): ?><section class="account-section"><h2>Historial de direcciones archivadas</h2><div class="address-history"><?php foreach ($addressHistory as $address): ?><article><strong><?= h($address['label']) ?> · <?= h($address['street']) ?> <?= h($address['street_number']) ?></strong><span><?= h($address['postal_code']) ?> · <?= h($address['city']) ?>, <?= h($address['province']) ?></span><small>Archivada <?= h(date('d/m/Y', strtotime($address['archived_at'] ?: $address['created_at']))) ?></small></article><?php endforeach; ?></div></section><?php endif; ?>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
