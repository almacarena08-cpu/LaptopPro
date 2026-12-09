<?php
$pageTitle = $pageTitle ?? 'LaptopPro | Tecnología para tus ideas';
$pageDescription = $pageDescription ?? 'Encontrá notebooks, computadoras, celulares y accesorios en LaptopPro.';
$pageCanonical = $pageCanonical ?? absolute_url('/');
$pageImage = $pageImage ?? absolute_url('/assets/images/hero-laptop-photo.png');
$active = $active ?? '';
$structuredData = $structuredData ?? [];
if (empty($authPage)) {
    unset($_SESSION['logout_complete']);
}
$cartQuantity = array_sum(array_map('intval', $_SESSION['cart'] ?? []));
$wishlistQuantity = count(get_wishlist_ids());
$headerUser = current_user();
$headerQuery = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$headerCategory = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';
$navItems = [
    ['Inicio', '/', $active === 'inicio'],
    ['Notebooks', '/catalogo/?category=notebooks', $active === 'catalogo' && $headerCategory === 'notebooks'],
    ['Marcas', '/#brands', false],
    ['Accesorios', '/catalogo/?category=perifericos', $active === 'catalogo' && $headerCategory === 'perifericos'],
    ['Ofertas', '/#deals', false],
    ['Computadoras', '/catalogo/?category=computadoras', $active === 'catalogo' && $headerCategory === 'computadoras'],
    ['Nosotros', '/nosotros/', $active === 'nosotros'],
    ['Contacto', '/contacto/', $active === 'contacto'],
];
?>
<!doctype html>
<html lang="es-AR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#ffffff">
  <meta name="description" content="<?= h($pageDescription) ?>">
  <?php if (!empty($noIndex)): ?><meta name="robots" content="noindex,follow"><?php endif; ?>
  <link rel="canonical" href="<?= h($pageCanonical) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= h(url('/assets/images/laptoppro-mark.svg')) ?>">
  <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="<?= h(url('/assets/css/site.css')) ?>?v=<?= (int) filemtime(dirname(__DIR__) . '/assets/css/site.css') ?>">
  <title><?= h($pageTitle) ?></title>
  <meta property="og:type" content="<?= isset($ogType) ? h($ogType) : 'website' ?>">
  <meta property="og:locale" content="es_AR">
  <meta property="og:site_name" content="<?= h(APP_NAME) ?>">
  <meta property="og:title" content="<?= h($pageTitle) ?>">
  <meta property="og:description" content="<?= h($pageDescription) ?>">
  <meta property="og:url" content="<?= h($pageCanonical) ?>">
  <meta property="og:image" content="<?= h($pageImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= h($pageTitle) ?>">
  <meta name="twitter:description" content="<?= h($pageDescription) ?>">
  <meta name="twitter:image" content="<?= h($pageImage) ?>">
  <?php if ($structuredData !== []): ?><script type="application/ld+json"><?= json_ld($structuredData) ?></script><?php endif; ?>
</head>
<body<?= !empty($authPage) ? ' class="auth-page"' : '' ?>>
  <a class="skip-link" href="#main">Saltar al contenido</a>
  <div class="lp-topbar">
    <div class="lp-container lp-topbar-inner">
      <span class="lp-topbar-item"><?= icon('pin', 14) ?> Envíos de muestra en Argentina</span>
      <span class="lp-topbar-item lp-topbar-promo"><?= icon('truck', 14) ?> Comprá con confianza · tienda de demostración</span>
      <span class="lp-topbar-links"><a href="<?= h(url('/cuenta/pedidos.php')) ?>">Mis pedidos</a><a href="<?= h(url('/contacto/')) ?>">Ayuda</a></span>
    </div>
  </div>
  <header class="lp-site-header">
    <div class="lp-container lp-header-main">
      <a class="lp-brand" href="<?= h(url('/')) ?>" aria-label="Inicio de LaptopPro">
        <img src="<?= h(url('/assets/images/laptoppro-logo-brand.png')) ?>" alt="" width="794" height="192">
      </a>
      <form class="lp-search" action="<?= h(url('/catalogo/')) ?>" method="get" role="search" aria-label="Buscar productos">
        <label class="visually-hidden" for="search-desktop">Buscar productos</label>
        <input id="search-desktop" type="search" name="q" placeholder="Buscá notebooks, accesorios y más..." value="<?= h($headerQuery) ?>" autocomplete="off">
        <label class="visually-hidden" for="search-category">Categoría de productos</label>
        <select id="search-category" name="category">
          <option value="">Todas las categorías</option>
          <option value="notebooks"<?= $headerCategory === 'notebooks' ? ' selected' : '' ?>>Notebooks</option>
          <option value="computadoras"<?= $headerCategory === 'computadoras' ? ' selected' : '' ?>>Computadoras</option>
          <option value="celulares"<?= $headerCategory === 'celulares' ? ' selected' : '' ?>>Celulares</option>
          <option value="monitores"<?= $headerCategory === 'monitores' ? ' selected' : '' ?>>Monitores</option>
          <option value="componentes"<?= $headerCategory === 'componentes' ? ' selected' : '' ?>>Componentes</option>
          <option value="perifericos"<?= $headerCategory === 'perifericos' ? ' selected' : '' ?>>Periféricos</option>
          <option value="audio"<?= $headerCategory === 'audio' ? ' selected' : '' ?>>Audio</option>
        </select>
        <button type="submit" aria-label="Buscar"><?= icon('search', 19) ?></button>
      </form>
      <div class="lp-header-tools">
        <a class="lp-tool lp-tool--compare" href="<?= h(url('/catalogo/')) ?>"><?= icon('compare', 19) ?><span>Catálogo</span></a>
        <a class="lp-tool lp-tool--wishlist" href="<?= h(url('/carrito/?vista=deseos')) ?>" aria-label="Lista de deseos<?= $wishlistQuantity > 0 ? ', ' . $wishlistQuantity . ' productos' : '' ?>"><?= icon('heart', 19) ?><span>Favoritos</span><span class="lp-wishlist-badge" data-wishlist-count<?= $wishlistQuantity === 0 ? ' hidden' : '' ?>><?= $wishlistQuantity ?></span></a>
        <a class="lp-tool lp-tool--cart" href="<?= h(url('/carrito/')) ?>" aria-label="Carrito<?= $cartQuantity > 0 ? ', ' . $cartQuantity . ' productos' : ', vacío' ?>"><?= icon('cart', 20) ?><span>Carrito</span><span class="lp-cart-badge" data-cart-count<?= $cartQuantity === 0 ? ' hidden' : '' ?>><?= $cartQuantity ?></span></a>
        <a class="lp-tool lp-tool--signin" href="<?= h(url($headerUser ? '/cuenta/' : '/cuenta/ingresar.php')) ?>"><?= icon('user', 19) ?><span><?= $headerUser ? 'Mi cuenta' : 'Ingresar' ?></span></a>
        <button class="lp-icon-button lp-search-toggle" id="search-mobile-toggle" type="button" aria-label="Abrir búsqueda" aria-expanded="false" aria-controls="mobile-search"><?= icon('search', 20) ?></button>
        <button class="lp-icon-button lp-menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-nav"><?= icon('menu', 21) ?></button>
      </div>
    </div>
    <div class="lp-container lp-nav-row">
      <a class="lp-category-button" href="<?= h(url('/catalogo/')) ?>"><?= icon('menu', 17) ?><span>TODAS LAS CATEGORÍAS</span><?= icon('chevron-right', 15) ?></a>
      <nav class="lp-nav" id="main-nav" aria-label="Navegación principal">
        <?php foreach ($navItems as [$label, $path, $isCurrent]): ?><a href="<?= h(url($path)) ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>><?= h($label) ?></a><?php endforeach; ?>
      </nav>
    </div>
    <div class="lp-mobile-search" id="mobile-search" hidden>
      <form class="lp-search" action="<?= h(url('/catalogo/')) ?>" method="get" role="search" aria-label="Buscar productos">
        <label class="visually-hidden" for="search-mobile">Buscar productos</label>
        <input id="search-mobile" type="search" name="q" placeholder="Buscá notebooks, accesorios y más..." value="<?= h($headerQuery) ?>" autocomplete="off">
        <?php if ($headerCategory !== ''): ?><input type="hidden" name="category" value="<?= h($headerCategory) ?>"><?php endif; ?>
        <button type="submit" aria-label="Buscar"><?= icon('search', 19) ?></button>
      </form>
    </div>
  </header>
