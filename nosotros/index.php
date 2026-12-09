<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle = 'Sobre LaptopPro | Tecnología con ideas';
$pageDescription = 'Conocé la idea detrás de LaptopPro: una experiencia de demostración pensada para elegir tecnología con claridad y criterio.';
$pageCanonical = absolute_url('/nosotros/');
$active = 'nosotros';
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Nosotros', 'path' => null]];
$structuredData = [['@type' => 'AboutPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageCanonical], breadcrumb_schema($crumbs)];

require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main">
  <div class="container"><?php render_breadcrumb($crumbs); ?></div>
  <section class="lp-about-hero" aria-labelledby="about-title">
    <div class="lp-container lp-about-hero-inner">
      <div class="lp-about-hero-copy">
        <p class="lp-eyebrow">TECNOLOGÍA PARA TU PRÓXIMO CAPÍTULO</p>
        <h1 id="about-title">Elegí mejor tecnología. <span>Hacé más con tus ideas.</span></h1>
        <p>Una tienda de demostración para explorar equipos, comparar lo importante y encontrar herramientas para trabajar, estudiar o crear.</p>
        <div class="lp-about-actions"><a class="lp-button lp-button--primary" href="<?= h(url('/catalogo/')) ?>">Encontrá tu próximo equipo <?= icon('arrow-right', 18) ?></a><a class="lp-about-secondary-link" href="#recorrido">Así funciona <span aria-hidden="true">↓</span></a></div>
        <p class="lp-about-demo-note"><?= icon('spark', 17) ?><span>Proyecto de demostración · No se procesan pagos reales</span></p>
      </div>
      <div class="lp-about-visual">
        <div class="lp-about-collage" role="img" aria-label="Composición de notebook, celular y auriculares">
          <span class="lp-about-collage-orbit" aria-hidden="true"></span>
          <div class="lp-about-product lp-about-product--phone"><img src="<?= h(url('/assets/images/products/celular-orion-x5-256gb.png')) ?>" alt="" width="885" height="1600" decoding="async"></div>
          <div class="lp-about-product lp-about-product--headphones"><img src="<?= h(url('/assets/images/products/auriculares-pulse-anc-wireless.png')) ?>" alt="" width="480" height="480" decoding="async"></div>
          <div class="lp-about-product lp-about-product--laptop"><img src="<?= h(url('/assets/images/products/notebook-zenithbook-air-14.png')) ?>" alt="" width="480" height="360" decoding="async"></div>
          <span class="lp-about-image-badge"><?= icon('spark', 19) ?><span><strong>Tu próximo proyecto, en marcha</strong><small>Elegí · conectá · creá</small></span></span>
        </div>
        <span class="lp-about-image-caption">PENSADA PARA LO QUE VIENE <span aria-hidden="true">/</span> LAPTOPPRO</span>
      </div>
    </div>
  </section>

  <section class="lp-about-manifesto" aria-labelledby="manifesto-title">
    <div class="lp-container lp-about-manifesto-inner">
      <div><p class="lp-eyebrow">EL PUNTO DE PARTIDA</p><h2 id="manifesto-title">Primero, la idea. <span>Después, la herramienta.</span></h2></div>
      <p>La tecnología que sirve es la que acompaña lo que querés hacer. Por eso esta experiencia pone el foco en descubrir, entender y elegir sin vueltas.</p>
    </div>
  </section>

  <section class="lp-about-journey" id="recorrido" aria-labelledby="journey-title">
    <div class="lp-container">
      <header class="lp-about-journey-heading"><p class="lp-eyebrow">UNA TIENDA PENSADA COMO RECORRIDO</p><h2 id="journey-title">De la pregunta a la elección, sin perderte en el camino.</h2><p>Cada pantalla ayuda a resolver una parte de la decisión.</p></header>
      <div class="lp-about-journey-grid">
        <article class="lp-about-journey-card"><div class="lp-about-journey-top"><span>01</span><?= icon('search', 20) ?></div><h3>¿Qué querés hacer?</h3><p>Empezá por categorías claras y acercate rápido al tipo de equipo que estás buscando.</p><div class="lp-about-preview lp-about-preview--categories"><span>EXPLORAR POR</span><div><b>Notebooks</b><b>Audio</b><b>Celulares</b></div></div></article>
        <article class="lp-about-journey-card"><div class="lp-about-journey-top"><span>02</span><?= icon('target', 20) ?></div><h3>¿Qué te conviene?</h3><p>Revisá imágenes, precios y especificaciones para comparar con más contexto.</p><div class="lp-about-preview lp-about-preview--details"><span><?= icon('check', 14) ?> Fotos de producto</span><span><?= icon('check', 14) ?> Ficha técnica</span><span><?= icon('check', 14) ?> Precio visible</span></div></article>
        <article class="lp-about-journey-card"><div class="lp-about-journey-top"><span>03</span><?= icon('cart', 20) ?></div><h3>¿Qué sigue?</h3><p>Probá el recorrido de carrito y checkout con transparencia: es una demo, no un cobro.</p><div class="lp-about-preview lp-about-preview--demo"><span class="lp-about-demo-dot"></span><strong>Compra de demostración</strong><small>Sin pagos reales</small></div></article>
      </div>
    </div>
  </section>

  <section class="lp-about-cta-section">
    <div class="lp-container"><div class="lp-about-cta"><div><p class="lp-eyebrow">¿EMPEZAMOS?</p><h2>Tu próxima idea merece las herramientas correctas.</h2><p>Explorá el catálogo y recorré la experiencia.</p></div><a class="lp-button lp-button--light" href="<?= h(url('/catalogo/')) ?>">Ir al catálogo <?= icon('arrow-right', 18) ?></a></div></div>
  </section>
</main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
