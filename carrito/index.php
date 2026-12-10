<?php
use Nexora\DAO\ProductDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$wishlistView = ($_GET['vista'] ?? '') === 'deseos';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    require_login($action === 'wishlist-toggle' ? '/carrito/?vista=deseos' : '/carrito/');
    require_valid_csrf();
    $productId = is_string($_POST['product_id'] ?? null) ? trim($_POST['product_id']) : '';
    $_SESSION['cart'] = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];

    if ($action === 'wishlist-toggle') {
        $product = $productId !== '' ? (new ProductDAO(db()))->findActiveById($productId) : null;
        $acceptsJson = str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');
        if ($product === null) {
            http_response_code(404);
            $saved = false;
            $message = 'Ese producto ya no está disponible.';
            $count = count(get_wishlist_ids());
        } else {
            $saved = !in_array($productId, get_wishlist_ids(), true);
            $count = set_wishlist_saved($productId, $saved);
            $message = $saved ? 'Se agregó a tu lista de deseos.' : 'Se quitó de tu lista de deseos.';
        }

        if ($acceptsJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $product !== null, 'saved' => $saved, 'count' => $count, 'message' => $message], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }
        set_flash($message, $product === null ? 'error' : 'success');
        $returnTo = safe_return_path((string) ($_POST['return_to'] ?? '/carrito/?vista=deseos'), '/carrito/?vista=deseos');
        redirect($returnTo);
    } elseif ($action === 'add') {
        $availableProduct = (new ProductDAO(db()))->findActiveById($productId);
        if (!$availableProduct) {
            set_flash('Ese producto ya no está disponible.', 'error');
        } elseif ((int) $availableProduct['stock_quantity'] < 1) {
            set_flash('Ese producto está agotado por el momento.', 'error');
        } else {
            $quantity = is_numeric($_POST['quantity'] ?? null) ? (int) $_POST['quantity'] : 1;
            $current = (int) ($_SESSION['cart'][$productId] ?? 0);
            $requested = max(1, $current + $quantity);
            $limit = min(10, (int) $availableProduct['stock_quantity']);
            $_SESSION['cart'][$productId] = min($limit, $requested);
            set_flash($requested > $limit ? 'Producto agregado. Se ajustó la cantidad a las unidades disponibles.' : 'Producto agregado al carrito.');
        }
    } elseif ($action === 'update') {
        if (isset($_SESSION['cart'][$productId])) {
            $quantity = is_numeric($_POST['quantity'] ?? null) ? (int) $_POST['quantity'] : 1;
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$productId]);
                set_flash('Producto quitado del carrito.');
            } else {
                $availableProduct = (new ProductDAO(db()))->findActiveById($productId);
                if (!$availableProduct || (int) $availableProduct['stock_quantity'] < 1) {
                    unset($_SESSION['cart'][$productId]);
                    set_flash('El producto se agotó y se quitó del carrito.', 'error');
                } else {
                    $stock = (int) $availableProduct['stock_quantity'];
                    $_SESSION['cart'][$productId] = min(10, (int) $stock, max(1, $quantity));
                    set_flash($quantity > $stock ? 'La cantidad se ajustó a las unidades disponibles.' : 'Cantidad actualizada.');
                }
            }
        }
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$productId]);
        set_flash('Producto quitado del carrito.');
    } elseif ($action === 'checkout-demo') {
        set_flash('Simulación: no se procesó ningún pago ni se enviaron datos.');
    } else {
        set_flash('No pudimos actualizar el carrito.', 'error');
    }
    redirect('/carrito/');
}

require_login($wishlistView ? '/carrito/?vista=deseos' : '/carrito/');

$cart = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
$cartItems = [];
foreach ($cart as $id => $quantity) {
    if (!is_string($id) || !is_numeric($quantity) || (int) $quantity < 1) {
        unset($_SESSION['cart'][$id]);
        continue;
    }
    $cartItems[$id] = min(10, max(1, (int) $quantity));
}
$_SESSION['cart'] = $cartItems;

$productsById = [];
if ($cartItems !== []) {
    $productsById = (new ProductDAO(db()))->findActiveByIds(array_keys($cartItems));
    foreach (array_keys($cartItems) as $id) {
        if (!isset($productsById[$id])) {
            unset($_SESSION['cart'][$id]);
            unset($cartItems[$id]);
        }
    }
}

$subtotal = 0;
foreach ($cartItems as $id => $quantity) {
    $subtotal += (float) $productsById[$id]['price'] * $quantity;
}
$shipping = $subtotal === 0 || $subtotal >= 250000 ? 0 : 8900;
$hasItems = $cartItems !== [];
$wishlistProducts = get_wishlist_products();
$wishlistCount = count($wishlistProducts);
$cartItemCount = count($cartItems);
$pageTitle = 'Carrito de compras | LaptopPro';
$pageDescription = 'Revisá tu carrito LaptopPro. Los importes y el envío son de demostración; este sitio no procesa pagos.';
$pageCanonical = absolute_url('/carrito/');
$noIndex = true;
$active = '';
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Carrito', 'path' => null]];
$structuredData = [
    ['@type' => 'WebPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageCanonical],
    breadcrumb_schema($crumbs),
];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Tu selección LaptopPro</p><h1>Tu carrito</h1><p>Revisá los productos que agregaste. Este carrito es parte de una demostración y no procesa pagos.</p></header>
  <nav class="cart-tabs" aria-label="Carrito y lista de deseos">
    <a class="cart-tab<?= !$wishlistView ? ' is-active' : '' ?>" href="<?= h(url('/carrito/')) ?>"<?= !$wishlistView ? ' aria-current="page"' : '' ?>><?= icon('cart', 18) ?><span>Mi carrito</span><span class="cart-tab-count"><?= $cartItemCount ?></span></a>
    <a class="cart-tab<?= $wishlistView ? ' is-active' : '' ?>" href="<?= h(url('/carrito/?vista=deseos')) ?>"<?= $wishlistView ? ' aria-current="page"' : '' ?>><?= icon('heart', 18) ?><span>Lista de deseos</span><span class="cart-tab-count" data-wishlist-total><?= $wishlistCount ?></span></a>
  </nav>
  <?php if ($wishlistView): ?>
    <section class="wishlist-section" aria-labelledby="wishlist-title">
      <header class="wishlist-section-heading"><div><p class="eyebrow">Tus productos favoritos</p><h2 id="wishlist-title">Lista de deseos</h2><p>Guardá los productos que te interesan y volvé cuando quieras.</p></div><a class="button button--outline" href="<?= h(url('/catalogo/')) ?>">Seguir explorando <?= icon('arrow-right', 17) ?></a></header>
      <?php if ($wishlistProducts !== []): ?><div class="product-grid catalog-products wishlist-products"><?php foreach ($wishlistProducts as $product): ?><?= product_card($product) ?><?php endforeach; ?></div><section class="wishlist-empty-state" data-wishlist-empty hidden><span class="cart-empty-icon"><?= icon('heart', 30) ?></span><h2>Tu lista está vacía</h2><p>Cuando marques un corazón en un producto, lo vas a encontrar acá.</p><a class="button button--primary" href="<?= h(url('/catalogo/')) ?>">Explorar productos <?= icon('arrow-right', 18) ?></a></section><?php else: ?><section class="wishlist-empty-state" data-wishlist-empty><span class="cart-empty-icon"><?= icon('heart', 30) ?></span><h2>Tu lista está vacía</h2><p>Cuando marques un corazón en un producto, lo vas a encontrar acá.</p><a class="button button--primary" href="<?= h(url('/catalogo/')) ?>">Explorar productos <?= icon('arrow-right', 18) ?></a></section><?php endif; ?>
    </section>
  <?php else: ?>
    <div class="cart-layout">
      <?php if ($hasItems): ?>
        <section class="cart-panel" id="cart-panel" aria-label="Productos del carrito"><div class="cart-panel-header" aria-hidden="true"><span>Producto</span><span>Cantidad</span><span>Precio</span><span></span></div><div id="cart-items">
          <?php foreach ($cartItems as $id => $quantity): $product = $productsById[$id]; ?>
            <article class="cart-item"><div class="cart-product"><a href="<?= h(url('/producto/' . $product['slug'] . '/')) ?>" tabindex="-1" aria-hidden="true"><img src="<?= h(product_image_url($product)) ?>" alt="" width="76" height="66" loading="lazy"></a><div class="cart-product-name"><a href="<?= h(url('/producto/' . $product['slug'] . '/')) ?>"><?= h($product['name']) ?></a><small><?= h($product['category_name']) ?> · <?= h(product_brand_name($product)) ?></small></div></div>
              <form class="cart-quantity" action="<?= h(url('/carrito/')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= h($id) ?>"><label class="visually-hidden" for="quantity-<?= h($id) ?>">Cantidad de <?= h($product['name']) ?></label><input id="quantity-<?= h($id) ?>" type="number" name="quantity" value="<?= $quantity ?>" min="0" max="10" inputmode="numeric"><button type="submit" aria-label="Actualizar cantidad de <?= h($product['name']) ?>"><?= icon('check', 17) ?></button></form>
              <strong class="cart-item-price"><?= money_ars((float) $product['price'] * $quantity) ?></strong>
              <form class="cart-remove-form" action="<?= h(url('/carrito/')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= h($id) ?>"><button type="submit" class="cart-remove" aria-label="Quitar <?= h($product['name']) ?> del carrito"><?= icon('trash', 17) ?></button></form>
            </article>
          <?php endforeach; ?>
        </div></section>
        <aside class="cart-summary" id="cart-summary"><h2>Resumen del pedido</h2><div class="summary-row"><span>Subtotal</span><strong><?= money_ars($subtotal) ?></strong></div><div class="summary-row"><span>Envío estimado</span><strong><?= $shipping === 0 ? 'Sin cargo' : money_ars($shipping) ?></strong></div><div class="shipping-progress"><span><?php if ($subtotal >= 250000): ?>Este carrito alcanza el envío de demostración sin cargo.<?php else: ?>Agregá <?= money_ars(250000 - $subtotal) ?> para alcanzar el envío de demostración sin cargo.<?php endif; ?></span><div class="shipping-progress-bar" role="progressbar" aria-label="Progreso para el envío sin cargo de ejemplo" aria-valuemin="0" aria-valuemax="250000" aria-valuenow="<?= min(250000, (int) $subtotal) ?>"><span style="width:<?= $subtotal >= 250000 ? '100' : max(7, ($subtotal / 250000) * 100) ?>%"></span></div></div><div class="summary-row summary-total"><span>Total estimado</span><strong><?= money_ars($subtotal + $shipping) ?></strong></div><a class="button button--primary button--block" href="<?= h(url('/checkout/index.php')) ?>">Continuar con la compra <?= icon('arrow-right', 18) ?></a><p class="checkout-note">El pedido queda en tu cuenta. El pago es de demostración.</p></aside>
      <?php else: ?>
        <section class="cart-empty is-visible" id="cart-empty"><span class="cart-empty-icon"><?= icon('cart', 31) ?></span><h2>Tu carrito está esperando</h2><p>Explorá el catálogo y agregá algo que te inspire.</p><a class="button button--primary" href="<?= h(url('/catalogo/')) ?>">Explorar productos <?= icon('arrow-right', 18) ?></a></section>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
