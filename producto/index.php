<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$slug = is_string($_GET['slug'] ?? null) ? trim($_GET['slug']) : '';
$product = $slug !== '' ? get_product_by_slug($slug) : null;
if ($product === null) {
    http_response_code(404);
    $pageTitle = 'Producto no encontrado | LaptopPro';
    $pageDescription = 'No encontramos el producto solicitado en el catálogo de demostración LaptopPro.';
    $pageCanonical = absolute_url('/catalogo/');
    $active = 'catalogo';
    $structuredData = [];
    require dirname(__DIR__) . '/includes/header.php';
    echo '<main id="main" class="container"><section class="empty-state is-visible"><p class="eyebrow">Catálogo LaptopPro</p><h1>Este producto no está disponible</h1><p>Puede que el enlace haya cambiado o que el producto ya no esté en el catálogo.</p><a class="button button--primary" href="' . h(url('/catalogo/')) . '">Volver al catálogo ' . icon('arrow-right', 18) . '</a></section></main>';
    require dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$pageTitle = $product['name'] . ' | LaptopPro';
$pageDescription = $product['name'] . ': ' . $product['short_description'] . ' Conocé sus especificaciones y sumalo al carrito de demostración LaptopPro.';
$pageCanonical = absolute_url('/producto/' . $product['slug'] . '/');
$ogType = 'product';
$active = 'catalogo';
$decodedGallery = json_decode((string) ($product['gallery_json'] ?? ''), true);
$gallery = is_array($decodedGallery)
    ? array_values(array_filter($decodedGallery, static fn($image): bool => is_array($image) && is_string($image['src'] ?? null) && $image['src'] !== '' && is_string($image['alt'] ?? null)))
    : [];
if ($gallery === []) {
    $gallery = [['src' => product_image_url($product), 'alt' => $product['image_alt']]];
}
$pageImage = $gallery[0]['src'];
$specs = json_decode($product['specs_json'], true) ?: [];
$relatedProducts = get_related_products($product, 4);
$productStock = max(0, (int) $product['stock_quantity']);
$crumbs = [
    ['label' => 'Inicio', 'path' => '/'],
    ['label' => 'Catálogo', 'path' => '/catalogo/'],
    ['label' => $product['category_name'], 'path' => '/catalogo/?category=' . $product['category_slug']],
    ['label' => $product['name'], 'path' => null],
];
$structuredData = [
    ['@type' => 'Product', 'name' => $product['name'], 'description' => $product['description'], 'image' => array_column($gallery, 'src'), 'sku' => $product['id'], 'brand' => ['@type' => 'Brand', 'name' => product_brand_name($product)], 'category' => $product['category_name'], 'offers' => ['@type' => 'Offer', 'url' => $pageCanonical, 'priceCurrency' => 'ARS', 'price' => (string) $product['price'], 'availability' => 'https://schema.org/InStock', 'seller' => ['@type' => 'Organization', 'name' => 'LaptopPro (proyecto demostrativo)']]],
    breadcrumb_schema($crumbs),
];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main"><div class="container product-page">
  <div class="product-shell">
    <?php render_breadcrumb($crumbs); ?>
    <article class="product-detail">
      <section class="product-gallery" aria-label="Imágenes de <?= h($product['name']) ?>">
        <div class="gallery-main"><img id="gallery-main-image" src="<?= h($gallery[0]['src'] ?? $pageImage) ?>" alt="<?= h($gallery[0]['alt'] ?? $product['image_alt']) ?>" width="900" height="790" fetchpriority="high" decoding="async"></div>
        <?php if (count($gallery) > 1): ?><div class="gallery-thumbs"><?php foreach ($gallery as $index => $image): ?><button type="button" class="gallery-thumb" data-gallery-image aria-label="Ver imagen <?= $index + 1 ?> de <?= h($product['name']) ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"><img src="<?= h($image['src']) ?>" alt="<?= h($image['alt']) ?>" width="300" height="200" loading="lazy" decoding="async"></button><?php endforeach; ?></div><?php endif; ?>
      </section>
      <section class="detail-copy">
        <div class="detail-heading-row"><div>
          <p class="detail-brand"><?= h(product_brand_name($product)) ?> · <?= h($product['category_name']) ?></p>
          <h1><?= h($product['name']) ?></h1>
        </div><?= wishlist_button_markup($product, 'detail') ?></div>
        <?php if (!empty($product['tag'])): ?><span class="product-tag<?= $product['compare_at'] !== null && $product['compare_at'] > $product['price'] ? ' product-tag--sale' : '' ?>"><?= h($product['tag']) ?></span><?php endif; ?>
        <p class="lead"><?= h($product['description']) ?></p>
        <div class="detail-price-box"><div class="detail-price"><span class="price-now"><?= money_ars($product['price']) ?></span><?php if ($product['compare_at'] !== null && $product['compare_at'] > $product['price']): ?><span class="price-old"><?= money_ars($product['compare_at']) ?></span><?php endif; ?><span class="price-unit">ARS</span></div><small class="demo-price-note">Precio de demostración · valores ficticios</small></div>
      </section>
      <aside class="product-purchase" aria-label="Opciones de compra">
        <div class="purchase-demo"><span class="purchase-demo-icon"><?= icon('shield', 18) ?></span><span><strong>Compra de demostración</strong><small>No se realizan cobros reales.</small></span></div>
        <div class="purchase-delivery"><?= icon('truck', 19) ?><span><strong>Opciones de envío</strong><small>Información ilustrativa para este proyecto.</small></span></div>
        <?php if ($productStock > 0): ?>
          <p class="detail-stock-note"><?= $productStock <= 3 ? 'Quedan ' . $productStock . ' unidades' : $productStock . ' unidades disponibles' ?> en el inventario de prueba.</p>
          <form class="detail-buy-row" action="<?= h(url('/carrito/')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><div class="quantity-control"><button type="button" data-quantity-step="-1" aria-label="Quitar una unidad">−</button><label class="visually-hidden" for="product-quantity">Cantidad</label><input id="product-quantity" data-quantity-value name="quantity" type="number" value="1" min="1" max="<?= min(10, $productStock) ?>" inputmode="numeric"><button type="button" data-quantity-step="1" aria-label="Agregar una unidad">+</button></div><button class="button button--primary" type="submit"><?= icon('cart', 18) ?> Agregar al carrito</button></form>
        <?php else: ?>
          <p class="detail-stock-note detail-stock-note--empty">Producto agotado por el momento.</p>
        <?php endif; ?>
        <ul class="shipping-points"><li><?= icon('shield', 19) ?><span>Compra de prueba: los precios y condiciones son ficticios.</span></li><li><?= icon('check', 19) ?><span>La disponibilidad puede variar en este catálogo demostrativo.</span></li></ul>
      </aside>
    </article>
  </div>

  <section class="specs-section" aria-labelledby="specs-title"><div class="section-heading"><div><p class="eyebrow">Detalles técnicos</p><h2 id="specs-title">Características de <?= h($product['name']) ?></h2></div></div><table class="specs-table"><tbody><?php foreach ($specs as [$label, $value]): ?><tr><th scope="row"><?= h($label) ?></th><td><?= h($value) ?></td></tr><?php endforeach; ?></tbody></table></section>
  <section class="section section--soft" aria-labelledby="related-title"><div class="section-heading"><div><p class="eyebrow">Seguí explorando</p><h2 id="related-title">También te puede interesar</h2></div><a class="text-link" href="<?= h(url('/catalogo/')) ?>">Ver catálogo <?= icon('arrow-right', 17) ?></a></div><div class="product-grid product-grid--compact"><?php foreach ($relatedProducts as $related): ?><?= product_card($related) ?><?php endforeach; ?></div></section>
</div></main>
<script type="module" src="<?= h(url('/assets/js/product.js')) ?>"></script>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
