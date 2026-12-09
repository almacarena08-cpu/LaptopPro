<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'LaptopPro | Tecnología para tus ideas';
$pageDescription = 'Encontrá notebooks, computadoras, celulares y accesorios para trabajar, crear y disfrutar.';
$pageCanonical = absolute_url('/');
$pageImage = absolute_url('/assets/images/banners/notebooks-computadoras.jpeg');
$active = 'inicio';
$categories = get_categories();
$allProducts = get_products(['sort' => 'popular'], 100);
$featuredProducts = array_slice($allProducts, 0, 4);
$heroSlides = [
    [
        'image' => '/assets/images/banners/notebooks-computadoras.jpeg',
        'alt' => 'Banner azul de notebooks y computadoras con equipos de escritorio, portátiles y accesorios.',
        'href' => '/catalogo/?category=notebooks',
        'label' => 'Explorar notebooks y computadoras',
    ],
    [
        'image' => '/assets/images/banners/camaras-drones.jpeg',
        'alt' => 'Banner azul de cámaras, drones y accesorios para fotografía y video.',
        'href' => '/catalogo/',
        'label' => 'Explorar el catálogo de tecnología',
    ],
    [
        'image' => '/assets/images/banners/gaming-accesorios.jpeg',
        'alt' => 'Banner azul de consolas, controles, auriculares y accesorios gaming.',
        'href' => '/catalogo/?category=perifericos',
        'label' => 'Explorar periféricos y accesorios',
    ],
    [
        'image' => '/assets/images/banners/smartphones-audio.jpeg',
        'alt' => 'Banner azul de smartphones, auriculares, relojes inteligentes y parlantes.',
        'href' => '/catalogo/?category=celulares',
        'label' => 'Explorar celulares y tecnología',
    ],
];
$productsByCategory = [];
foreach ($allProducts as $product) {
    if (!isset($productsByCategory[$product['category_slug']])) {
        $productsByCategory[$product['category_slug']] = $product;
    }
}
$categoryCards = [
    ['slug' => 'notebooks', 'title' => 'Notebooks', 'subtitle' => 'Para cada desafío'],
    ['slug' => 'computadoras', 'title' => 'Computadoras', 'subtitle' => 'Potencia a tu medida'],
    ['slug' => 'celulares', 'title' => 'Celulares', 'subtitle' => 'Siempre conectado'],
    ['slug' => 'monitores', 'title' => 'Monitores', 'subtitle' => 'Cada detalle cuenta'],
    ['slug' => 'perifericos', 'title' => 'Periféricos', 'subtitle' => 'Completá tu espacio'],
    ['slug' => 'audio', 'title' => 'Audio', 'subtitle' => 'Escuchá la diferencia'],
];
$categorySlugs = array_column($categories, 'slug');
$categoryCards = array_values(array_filter($categoryCards, static fn(array $item): bool => in_array($item['slug'], $categorySlugs, true) && isset($productsByCategory[$item['slug']])));
$dealProduct = $productsByCategory['computadoras'] ?? ($featuredProducts[0] ?? null);
$structuredData = [
    ['@type' => 'Organization', '@id' => absolute_url('/#organization'), 'name' => APP_NAME, 'url' => absolute_url('/'), 'logo' => absolute_url('/assets/images/laptoppro-logo-brand.png'), 'description' => 'Technology retail portfolio demonstration.'],
    ['@type' => 'WebSite', '@id' => absolute_url('/#website'), 'url' => absolute_url('/'), 'name' => APP_NAME, 'inLanguage' => 'es-AR', 'publisher' => ['@id' => absolute_url('/#organization')], 'potentialAction' => ['@type' => 'SearchAction', 'target' => absolute_url('/catalogo/') . '?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
    ['@type' => 'WebPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => absolute_url('/')],
];
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="lp-home">
  <section class="lp-hero" aria-label="Productos destacados">
    <div class="lp-container lp-hero-carousel" data-carousel aria-roledescription="carrusel">
      <?php if ($heroSlides !== []): ?>
        <div class="lp-hero-slides">
          <?php foreach ($heroSlides as $slideIndex => $slide): ?>
            <article class="lp-hero-inner lp-hero-slide" data-carousel-item role="group" aria-roledescription="diapositiva" aria-label="<?= $slideIndex + 1 ?> de <?= count($heroSlides) ?>"<?= $slideIndex > 0 ? ' hidden' : '' ?>>
              <a class="lp-hero-banner" href="<?= h(url($slide['href'])) ?>" aria-label="<?= h($slide['label']) ?>">
                <img src="<?= h(url($slide['image'])) ?>" alt="<?= h($slide['alt']) ?>" width="1365" height="768"<?= $slideIndex === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?> decoding="async">
              </a>
            </article>
          <?php endforeach; ?>
        </div>
        <?php if (count($heroSlides) > 1): ?>
          <div class="lp-carousel-controls" role="group" aria-label="Controles del carrusel">
            <button type="button" data-carousel-prev aria-label="Banner anterior">‹</button>
            <div class="lp-carousel-dots">
              <?php foreach ($heroSlides as $slideIndex => $slide): ?><button type="button" data-carousel-to="<?= $slideIndex ?>" aria-label="Ver banner <?= $slideIndex + 1 ?>" aria-current="<?= $slideIndex === 0 ? 'true' : 'false' ?>"></button><?php endforeach; ?>
            </div>
            <button type="button" data-carousel-next aria-label="Banner siguiente">›</button>
            <button type="button" data-carousel-toggle aria-label="Pausar carrusel" aria-pressed="false">Ⅱ</button>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="lp-hero-inner lp-hero-slide">
          <div class="lp-hero-copy"><p class="lp-eyebrow">TECNOLOGÍA PARA TODOS LOS DÍAS</p><h1>Encontrá tu próximo equipo.</h1><p class="lp-hero-description">Explorá el catálogo LaptopPro y descubrí tecnología para trabajar, estudiar y disfrutar.</p><div class="lp-hero-actions"><a class="lp-button lp-button--primary" href="<?= h(url('/catalogo/')) ?>">Ver productos <?= icon('arrow-right', 17) ?></a></div></div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="lp-section lp-categories" aria-labelledby="categories-title">
    <div class="lp-container">
      <div class="lp-section-heading"><div><p class="lp-eyebrow">ENCONTRÁ LO QUE BUSCÁS</p><h2 id="categories-title">Explorá por categoría</h2><p>Elegí entre nuestras categorías y encontrá el equipo ideal para vos.</p></div><a class="lp-text-link" href="<?= h(url('/catalogo/')) ?>">Ver todo el catálogo <?= icon('arrow-right', 16) ?></a></div>
      <div class="lp-category-grid">
        <?php foreach ($categoryCards as $category): $categoryProduct = $productsByCategory[$category['slug']]; ?>
          <a class="lp-category-card" href="<?= h(url('/catalogo/?category=' . rawurlencode($category['slug']))) ?>">
            <span class="lp-category-image"><img src="<?= h(product_image_url($categoryProduct)) ?>" alt="<?= h($categoryProduct['image_alt']) ?>" width="260" height="180" loading="lazy" decoding="async"></span>
            <strong><?= h($category['title']) ?></strong><small><?= h($category['subtitle']) ?></small>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="lp-deal-section" id="deals" aria-labelledby="deal-title">
    <div class="lp-container lp-deal-inner">
      <div class="lp-deal-copy"><p class="lp-eyebrow">TECNOLOGÍA PARA VOS</p><h2 id="deal-title">Tecnología para llegar más lejos</h2><p>Encontrá el equipo ideal para acompañarte en cada proyecto.</p><a class="lp-button lp-button--light" href="<?= h(url('/catalogo/')) ?>">Ver productos <?= icon('arrow-right', 17) ?></a></div>
      <?php if ($dealProduct !== null): ?><div class="lp-deal-image"><img src="<?= h(product_image_url($dealProduct)) ?>" alt="<?= h($dealProduct['image_alt']) ?>" width="420" height="300" loading="lazy" decoding="async"></div><?php endif; ?>
      <div class="lp-deal-brands" id="brands" aria-label="Marcas destacadas"><span>MARCAS DESTACADAS</span><b>DELL</b><b>hp</b><b>Lenovo</b><b>ASUS</b><b>acer</b><b>msi</b></div>
    </div>
  </section>

  <section class="lp-section lp-popular" aria-labelledby="popular-title">
    <div class="lp-container">
      <div class="lp-section-heading"><div><p class="lp-eyebrow">LO MÁS ELEGIDO</p><h2 id="popular-title">Productos destacados</h2><p>Conocé algunos de nuestros productos más populares.</p></div><a class="lp-text-link" href="<?= h(url('/catalogo/')) ?>">Ver catálogo <?= icon('arrow-right', 16) ?></a></div>
      <?php if ($featuredProducts !== []): ?><div class="lp-product-grid"><?php foreach ($featuredProducts as $product): ?><?= product_card($product) ?><?php endforeach; ?></div><?php else: ?><p class="lp-empty-products">Todavía no hay productos destacados.</p><?php endif; ?>
    </div>
  </section>

  <section class="lp-benefits" aria-label="Detalles de compra">
    <div class="lp-container lp-benefit-grid">
      <div><?= icon('truck', 24) ?><span><strong>Envíos de muestra</strong><small>Condiciones ilustrativas</small></span></div>
      <div><?= icon('shield', 24) ?><span><strong>Compra de prueba</strong><small>No se realizan cobros</small></span></div>
      <div><?= icon('refresh', 24) ?><span><strong>Compra simple</strong><small>Todo en un mismo lugar</small></span></div>
      <div><?= icon('headset', 24) ?><span><strong>Atención cercana</strong><small>Estamos para ayudarte</small></span></div>
    </div>
  </section>

  <section class="lp-newsletter" aria-labelledby="newsletter-title">
    <div class="lp-container lp-newsletter-inner">
      <div><p class="lp-eyebrow">MANTENETE AL DÍA</p><h2 id="newsletter-title">Novedades y recomendaciones</h2><p>Recibí novedades, ofertas y recomendaciones de productos.</p></div>
      <form class="lp-newsletter-form" action="<?= h(url('/newsletter.php')) ?>" method="post">
        <?= csrf_field() ?><input type="hidden" name="return_to" value="<?= h(safe_return_path($_SERVER['REQUEST_URI'] ?? '/', '/')) ?>">
        <label class="visually-hidden" for="newsletter-email">Correo electrónico</label><input id="newsletter-email" type="email" name="email" placeholder="Tu correo electrónico" autocomplete="email" maxlength="160" required>
        <button class="lp-button lp-button--primary" type="submit">Sumarme <?= icon('arrow-right', 16) ?></button>
        <label class="lp-newsletter-consent"><input type="checkbox" name="consent" value="1" required> Acepto recibir novedades de esta demostración local.</label>
      </form>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
