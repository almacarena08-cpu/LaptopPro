<?php $flash = pull_flash(); ?>
  <footer class="lp-footer">
    <div class="lp-container">
      <div class="lp-footer-grid">
        <div class="lp-footer-brand">
          <a class="lp-brand lp-brand--footer" href="<?= h(url('/')) ?>" aria-label="Inicio de LaptopPro">
            <img src="<?= h(url('/assets/images/laptoppro-mark.svg')) ?>" alt="" width="40" height="40">
            <span><strong>Laptop<span>Pro</span></strong><small>TECNOLOGÍA PARA TUS IDEAS</small></span>
          </a>
          <p>Tecnología seleccionada para que trabajes, crees y disfrutes al máximo.</p>
          <div class="lp-footer-social" aria-label="Redes sociales"><a href="<?= h(url('/contacto/')) ?>" aria-label="Facebook">f</a><a href="<?= h(url('/contacto/')) ?>" aria-label="LinkedIn">in</a><a href="<?= h(url('/contacto/')) ?>" aria-label="X">x</a></div>
        </div>
        <div class="lp-footer-column"><h2>Explorá</h2><a href="<?= h(url('/catalogo/')) ?>">Todos los productos</a><a href="<?= h(url('/catalogo/?category=notebooks')) ?>">Notebooks</a><a href="<?= h(url('/catalogo/?category=computadoras')) ?>">Computadoras</a><a href="<?= h(url('/catalogo/?category=perifericos')) ?>">Accesorios</a><a href="<?= h(url('/#brands')) ?>">Marcas destacadas</a></div>
        <div class="lp-footer-column"><h2>Atención al cliente</h2><a href="<?= h(url('/contacto/')) ?>">Contacto</a><a href="<?= h(url('/contacto/#preguntas-frecuentes')) ?>">Preguntas frecuentes</a><a href="<?= h(url('/contacto/')) ?>">Envíos</a><a href="<?= h(url('/contacto/')) ?>">Cambios y garantía</a><a href="<?= h(url('/cuenta/pedidos.php')) ?>">Mis pedidos</a></div>
        <div class="lp-footer-column"><h2>LaptopPro</h2><a href="<?= h(url('/nosotros/')) ?>">Nuestra historia</a><a href="<?= h(url('/trabaja-con-nosotros/')) ?>">Trabajá con nosotros</a><a href="<?= h(url('/contacto/')) ?>">Ubicación</a><a href="<?= h(url('/contacto/')) ?>">Privacidad</a><a href="<?= h(url('/contacto/')) ?>">Términos y condiciones</a></div>
        <div class="lp-footer-contact"><h2>¿Necesitás ayuda?</h2><p>Estamos para acompañarte.</p><a href="<?= h(url('/contacto/')) ?>"><?= icon('phoneCall', 18) ?><span>Contactá a nuestro equipo</span></a><a href="<?= h(url('/contacto/')) ?>"><?= icon('mail', 18) ?><span>Enviar una consulta</span></a><small>Lunes a viernes · 9 a 18 h</small></div>
      </div>
      <div class="lp-footer-bottom"><p>LaptopPro es una tienda de demostración: los productos, precios y datos son ficticios. No se procesan pagos reales.</p><span>&copy; <?= date('Y') ?> LaptopPro. Todos los derechos reservados.</span><span class="lp-payment-label">Compra de prueba · Sin cobros reales</span></div>
    </div>
  </footer>
  <?php if ($flash): $isError = ($flash['type'] ?? '') === 'error'; ?><div class="toast-region"><div class="toast<?= $isError ? ' toast--error' : '' ?>" role="<?= $isError ? 'alert' : 'status' ?>" aria-live="<?= $isError ? 'assertive' : 'polite' ?>"><?= icon($isError ? 'close' : 'check', 19) ?><span><?= h($flash['message']) ?></span></div></div><?php else: ?><div class="toast-region" role="status" aria-live="polite"></div><?php endif; ?>
  <script type="module" src="<?= h(url('/assets/js/site.js')) ?>?v=<?= (int) filemtime(dirname(__DIR__) . '/assets/js/site.js') ?>"></script>
</body>
</html>
