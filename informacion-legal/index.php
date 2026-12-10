<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle = 'Privacidad y condiciones de uso | LaptopPro';
$pageDescription = 'Información sobre el uso de datos y las condiciones de la tienda de demostración LaptopPro.';
$pageCanonical = absolute_url('/informacion-legal/');
$noIndex = true;
$active = 'legal';
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Información legal', 'path' => null]];
require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main" class="legal-page">
  <div class="container legal-container">
    <?php render_breadcrumb($crumbs); ?>
    <header class="legal-hero">
      <div>
        <p class="eyebrow"><?= icon('shield', 16) ?> Información importante</p>
        <h1>Privacidad y uso de la demo</h1>
        <p>Te contamos, en palabras simples, cómo funciona esta experiencia de prueba.</p>
      </div>
      <nav class="legal-quick-links" aria-label="Secciones de información legal">
        <a href="#privacidad">Privacidad <?= icon('arrow-right', 15) ?></a>
        <a href="#condiciones">Condiciones de uso <?= icon('arrow-right', 15) ?></a>
      </nav>
    </header>
    <div class="legal-sections">
      <section class="legal-card" id="privacidad" aria-labelledby="privacy-title">
        <span class="legal-card-icon" aria-hidden="true"><?= icon('shield', 21) ?></span>
        <p class="eyebrow">Tus datos</p>
        <h2 id="privacy-title">Privacidad</h2>
        <p>LaptopPro es una tienda de demostración. La información que ingreses se guarda en la base de datos de esta instalación para poder probar las funciones del sitio.</p>
        <ul>
          <li>Se pueden guardar datos de cuenta, direcciones, pedidos simulados y mensajes enviados desde el formulario de contacto.</li>
          <li>Usá datos ficticios y no ingreses información sensible o de pago.</li>
          <li>Si la administración habilita el acceso con Google, se usan datos básicos del perfil y un identificador de cuenta para vincular el acceso.</li>
        </ul>
        <p class="legal-note">Esta página describe el comportamiento de la demo y no reemplaza una política de privacidad para una tienda real.</p>
      </section>
      <section class="legal-card" id="condiciones" aria-labelledby="terms-title">
        <span class="legal-card-icon" aria-hidden="true"><?= icon('cart', 21) ?></span>
        <p class="eyebrow">La experiencia</p>
        <h2 id="terms-title">Condiciones de uso</h2>
        <p>El catálogo permite explorar y probar el recorrido de compra, pero no ofrece productos reales.</p>
        <ul>
          <li>Productos, imágenes, precios, disponibilidad y reseñas son ilustrativos.</li>
          <li>El carrito y el checkout generan pedidos de prueba; no se procesa ningún pago ni se envía mercadería.</li>
          <li>No se concreta una venta ni se genera una obligación de entrega o garantía.</li>
        </ul>
        <p class="legal-note">Estas condiciones describen el uso de una experiencia de prueba.</p>
      </section>
      <section class="legal-card" id="envios" aria-labelledby="shipping-title">
        <span class="legal-card-icon" aria-hidden="true"><?= icon('truck', 21) ?></span>
        <p class="eyebrow">Entregas</p>
        <h2 id="shipping-title">Envíos</h2>
        <p>Los costos y mensajes de envío que aparecen en el carrito son orientativos y forman parte de la demostración.</p>
        <ul>
          <li>No se preparan ni despachan pedidos reales.</li>
          <li>No hay seguimiento de paquetes ni fechas de entrega reales.</li>
          <li>El checkout solo registra un pedido de prueba en esta instalación.</li>
        </ul>
        <p class="legal-note">No ingreses datos reales de entrega para probar el sitio.</p>
      </section>
      <section class="legal-card" id="cambios-garantia" aria-labelledby="warranty-title">
        <span class="legal-card-icon" aria-hidden="true"><?= icon('refresh', 21) ?></span>
        <p class="eyebrow">Soporte</p>
        <h2 id="warranty-title">Cambios y garantía</h2>
        <p>Como no hay ventas ni productos reales, esta demo no ofrece cambios, devoluciones ni garantías comerciales.</p>
        <ul>
          <li>Los productos y sus datos son ilustrativos.</li>
          <li>El formulario de contacto sirve para probar la experiencia y guardar consultas localmente.</li>
        </ul>
        <p class="legal-note">¿Tenés una consulta sobre el sitio? <a href="<?= h(url('/contacto/#contact-form')) ?>">Escribinos desde el formulario.</a></p>
      </section>
    </div>
  </div>
</main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
