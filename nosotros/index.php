<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle = 'Sobre LaptopPro | Tecnología con ideas';
$pageDescription = 'Conocé la idea detrás de LaptopPro: una experiencia de demostración pensada para elegir tecnología con claridad y criterio.';
$pageCanonical = absolute_url('/nosotros/');
$active = 'nosotros';
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Nosotros', 'path' => null]];
$sampleReviews = [
  ['name' => 'Lucía R.', 'avatar' => 'reviewer-1.jpeg', 'rating' => 5, 'quote' => 'Me resultó fácil encontrar la categoría que buscaba. Las fichas muestran la información sin hacerte saltar de una página a otra.'],
  ['name' => 'Tomás G.', 'avatar' => 'reviewer-2.jpeg', 'rating' => 4, 'quote' => 'Pude comparar las notebooks con calma y guardar una en favoritos. El recorrido se entiende rápido.'],
  ['name' => 'Valentina M.', 'avatar' => 'reviewer-3.jpeg', 'rating' => 5, 'quote' => 'Me gustó poder ver las fotos en detalle. Encontré enseguida lo que quería revisar del catálogo.'],
  ['name' => 'Mateo F.', 'avatar' => 'reviewer-4.jpeg', 'rating' => 4, 'quote' => 'Probé la página desde el celular y pude recorrer las categorías sin perderme. Se siente ordenada.'],
];
$structuredData = [['@type' => 'AboutPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageCanonical], breadcrumb_schema($crumbs)];

require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main">
  <section class="lp-about-hero" aria-labelledby="about-title">
    <div class="lp-container lp-about-breadcrumb"><?php render_breadcrumb($crumbs); ?></div>
    <div class="lp-container lp-about-hero-inner">
      <div class="lp-about-hero-copy">
        <p class="lp-eyebrow">TECNOLOGÍA PARA LO QUE VIENE</p>
        <h1 id="about-title">Cada idea merece <span>un gran equipo.</span></h1>
        <p>LaptopPro es una tienda de demostración para explorar tecnología, comparar detalles y encontrar opciones que acompañen tu día.</p>
        <div class="lp-about-actions"><a class="lp-button lp-button--primary" href="<?= h(url('/catalogo/')) ?>">Explorar el catálogo <?= icon('arrow-right', 18) ?></a><a class="lp-about-secondary-link" href="#que-encontraras">Conocé la experiencia <span aria-hidden="true">↓</span></a></div>
        <p class="lp-about-demo-note"><?= icon('spark', 17) ?><span>Proyecto de demostración · No se procesan pagos reales</span></p>
      </div>
      <div class="lp-about-visual"><img class="lp-about-hero-image" src="<?= h(url('/assets/images/about/office-building.jpeg')) ?>" alt="Edificio de LaptopPro iluminado al atardecer" width="1365" height="768" fetchpriority="high" decoding="async"></div>
    </div>
  </section>

  <section class="lp-about-story" aria-labelledby="story-title">
    <div class="lp-container lp-about-story-grid">
      <div class="lp-about-story-copy">
        <p class="lp-eyebrow">SOBRE LAPTOPPRO</p>
        <h2 id="story-title">Una experiencia simple para elegir <span>con más claridad.</span></h2>
        <p>Creemos que encontrar tecnología no debería sentirse complicado. Por eso reunimos categorías, imágenes y datos de producto en un recorrido fácil de explorar.</p>
        <p>Esta tienda es una demostración: podés conocer el catálogo y probar sus funciones, sin compras ni pagos reales.</p>
        <div class="lp-about-facts" aria-label="Datos de la experiencia LaptopPro">
          <div><strong>Varias</strong><span>categorías para explorar</span></div>
          <div><strong>Galerías</strong><span>en productos seleccionados</span></div>
          <div><strong>0</strong><span>pagos reales</span></div>
        </div>
      </div>
      <div class="lp-about-story-visual">
        <img src="<?= h(url('/assets/images/about/team.jpeg')) ?>" alt="Equipo de LaptopPro conversando alrededor de una mesa con computadoras" width="1024" height="682" loading="lazy" decoding="async">
        <div class="lp-about-story-note"><span><?= icon('check', 17) ?></span><div><strong>Tecnología que acompaña tus ideas</strong><small>Una experiencia pensada para explorar</small></div></div>
      </div>
    </div>
  </section>

  <section class="lp-about-features" id="que-encontraras" aria-labelledby="features-title">
    <div class="lp-container">
      <header class="lp-about-features-heading"><p class="lp-eyebrow">UNA EXPERIENCIA PENSADA PARA VOS</p><h2 id="features-title">Todo lo que necesitás para explorar a tu manera.</h2><p>Un recorrido claro, desde la primera búsqueda hasta tus favoritos.</p></header>
      <div class="lp-about-features-grid">
        <article class="lp-about-feature-card"><span class="lp-about-feature-icon"><?= icon('search', 21) ?></span><h3>Explorá por categoría</h3><p>Encontrá notebooks, celulares, audio y más en un catálogo ordenado.</p><a href="<?= h(url('/catalogo/')) ?>">Ver categorías <?= icon('arrow-right', 16) ?></a></article>
        <article class="lp-about-feature-card"><span class="lp-about-feature-icon"><?= icon('target', 21) ?></span><h3>Compará con contexto</h3><p>Revisá imágenes, precios y especificaciones de cada producto.</p><a href="<?= h(url('/catalogo/')) ?>">Conocer productos <?= icon('arrow-right', 16) ?></a></article>
        <article class="lp-about-feature-card"><span class="lp-about-feature-icon"><?= icon('heart', 21) ?></span><h3>Guardá tus favoritos</h3><p>Usá la lista de deseos para tener a mano lo que te interesa.</p><a href="<?= h(url('/carrito/?vista=deseos')) ?>">Ver lista de deseos <?= icon('arrow-right', 16) ?></a></article>
        <article class="lp-about-feature-card"><span class="lp-about-feature-icon"><?= icon('cart', 21) ?></span><h3>Probá el recorrido</h3><p>Sumá productos al carrito y conocé cómo funciona la experiencia.</p><a href="<?= h(url('/catalogo/')) ?>">Empezar a explorar <?= icon('arrow-right', 16) ?></a></article>
      </div>
    </div>
  </section>

  <section class="lp-about-gallery" aria-labelledby="gallery-title">
    <div class="lp-container">
      <header class="lp-about-gallery-heading"><p class="lp-eyebrow">EL UNIVERSO LAPTOPPRO</p><h2 id="gallery-title">Ideas, tecnología y conocimiento.</h2><p>Una mirada visual a los espacios que inspiran nuestra experiencia.</p></header>
      <div class="lp-about-gallery-grid">
        <figure class="lp-about-gallery-card lp-about-gallery-card--wide"><img src="<?= h(url('/assets/images/about/workspace.jpeg')) ?>" alt="Espacio de trabajo LaptopPro con una notebook y accesorios" width="1024" height="682" loading="lazy" decoding="async"><figcaption><strong>Un lugar para crear</strong><span>Herramientas para cada proyecto</span></figcaption></figure>
        <figure class="lp-about-gallery-card"><img src="<?= h(url('/assets/images/about/technology.jpeg')) ?>" alt="Puesto de trabajo con monitores y equipos tecnológicos" width="1152" height="768" loading="lazy" decoding="async"><figcaption><strong>La tecnología en acción</strong><span>Opciones para distintos desafíos</span></figcaption></figure>
        <figure class="lp-about-gallery-card"><img src="<?= h(url('/assets/images/about/technical-service.jpeg')) ?>" alt="Área de servicio técnico con herramientas y equipos de diagnóstico" width="1152" height="768" loading="lazy" decoding="async"><figcaption><strong>Conocimiento técnico</strong><span>Atención al detalle en cada equipo</span></figcaption></figure>
      </div>
      <p class="lp-about-gallery-note">Imágenes ilustrativas de la experiencia LaptopPro.</p>
    </div>
  </section>

  <section class="lp-about-promise" aria-labelledby="promise-title">
    <div class="lp-container">
      <header class="lp-about-promise-heading"><p class="lp-eyebrow">RESEÑAS DE MUESTRA</p><h2 id="promise-title">Así se siente la experiencia.</h2><p>Comentarios y perfiles de muestra; las fotos de Pexels son ilustrativas y no corresponden a clientes reales.</p></header>
      <div class="lp-about-review-grid">
        <?php foreach ($sampleReviews as $review): ?>
          <article class="lp-about-review-card">
            <header class="lp-about-review-person">
              <span class="lp-about-review-avatar"><img src="<?= h(url('/assets/images/about/' . $review['avatar'])) ?>" alt="" width="56" height="56" loading="lazy" decoding="async"></span>
              <span class="lp-about-review-identity"><strong><?= h($review['name']) ?></strong><small>Perfil de demostración</small></span>
              <span class="lp-about-review-stars" role="img" aria-label="Calificación de ejemplo: <?= h((string) $review['rating']) ?> de 5 estrellas"><?= str_repeat('★', (int) $review['rating']) . str_repeat('☆', 5 - (int) $review['rating']) ?></span>
            </header>
            <blockquote><?= h($review['quote']) ?></blockquote>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
