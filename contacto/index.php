<?php
use Nexora\DAO\ContactMessageDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle = 'Contacto | LaptopPro';
$pageDescription = 'Contactá a LaptopPro y conocé los canales de consulta de esta tienda de demostración.';
$pageCanonical = absolute_url('/contacto/');
$active = 'contacto';
$topics = ['Asesoramiento sobre productos', 'Envíos y entregas', 'Garantía y soporte', 'Otra consulta'];
$values = ['name' => '', 'email' => '', 'topic' => '', 'message' => ''];
$errors = [];
$structuredData = [
    ['@type' => 'ContactPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageCanonical],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach ($values as $field => $_value) {
        $values[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }
    if (mb_strlen($values['name'], 'UTF-8') < 2 || mb_strlen($values['name'], 'UTF-8') > 80) {
        $errors[] = 'Escribí tu nombre (entre 2 y 80 caracteres).';
    }
    if (strlen($values['email']) > 160 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Ingresá un correo electrónico válido.';
    }
    if (!in_array($values['topic'], $topics, true)) {
        $errors[] = 'Elegí un tema para tu consulta.';
    }
    if (mb_strlen($values['message'], 'UTF-8') < 10 || mb_strlen($values['message'], 'UTF-8') > 1000) {
        $errors[] = 'El mensaje debe tener entre 10 y 1.000 caracteres.';
    }
    if ($errors === []) {
        (new ContactMessageDAO(db()))->create($values);
        set_flash('Tu mensaje quedó guardado en la base de datos local de esta demo.');
        redirect('/contacto/');
    }
}

require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main" class="lp-contact-page">
  <section class="lp-contact-hero" aria-labelledby="contact-page-title">
    <div class="lp-contact-hero-content"><p class="eyebrow">Estamos para ayudarte</p><h1 id="contact-page-title">Contacto</h1><p>En LaptopPro estamos listos para ayudarte con tus consultas.</p></div>
  </section>
  <div class="lp-contact-shell">
    <div class="lp-contact-panel">
      <aside class="lp-contact-info" aria-labelledby="contact-info-title">
        <h2 id="contact-info-title">Conectemos</h2><p>Elegí el canal que te resulte más cómodo. Los datos son ilustrativos y forman parte de esta demostración.</p>
        <div class="contact-list">
          <div class="contact-item"><span class="contact-item-icon"><?= icon('mail', 20) ?></span><div><b>Escribinos</b><a href="mailto:support@laptoppro.example">support@laptoppro.example</a></div></div>
          <div class="contact-item"><span class="contact-item-icon"><?= icon('phoneCall', 19) ?></span><div><b>Llamanos</b><a href="tel:+541100000000">+54 11 0000 0000</a></div></div>
          <div class="contact-item"><span class="contact-item-icon"><?= icon('pin', 20) ?></span><div><b>Ubicación ilustrativa</b><span>Buenos Aires, Argentina</span></div></div>
          <div class="contact-item"><span class="contact-item-icon"><?= icon('clock', 20) ?></span><div><b>Horario de referencia</b><span>Lunes a viernes · 9:00 a 18:00</span></div></div>
        </div>
        <p class="lp-contact-demo-note">LaptopPro es una tienda de demostración. No hay una oficina física ni atención telefónica real.</p>
      </aside>
      <section class="lp-contact-form-card" aria-labelledby="contact-form-title"><h2 id="contact-form-title">Mandanos un mensaje</h2><p>Completá el formulario y probá la experiencia de contacto.</p>
      <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>Revisá estos campos:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <form id="contact-form" action="<?= h(url('/contacto/')) ?>" method="post"><?= csrf_field() ?><div class="form-grid">
        <div class="field"><label for="contact-name">Nombre</label><input id="contact-name" name="name" type="text" value="<?= h($values['name']) ?>" autocomplete="name" minlength="2" maxlength="80" required></div>
        <div class="field"><label for="contact-email">Correo electrónico</label><input id="contact-email" name="email" type="email" value="<?= h($values['email']) ?>" autocomplete="email" maxlength="160" required></div>
        <div class="field field--full"><label for="contact-topic">¿En qué podemos ayudarte?</label><select id="contact-topic" name="topic" required><option value=""<?= $values['topic'] === '' ? ' selected' : '' ?> disabled>Elegí un tema</option><?php foreach ($topics as $topic): ?><option value="<?= h($topic) ?>"<?= $values['topic'] === $topic ? ' selected' : '' ?>><?= h($topic) ?></option><?php endforeach; ?></select></div>
        <div class="field field--full"><label for="contact-message">Tu mensaje</label><textarea id="contact-message" name="message" minlength="10" maxlength="1000" required><?= h($values['message']) ?></textarea></div>
      </div><button class="button button--primary" type="submit">Enviar mensaje <?= icon('arrow-right', 18) ?></button></form>
      <p class="lp-contact-form-note">El mensaje se guarda en la base local de esta demo; no se envía por correo.</p>
      </section>
    </div>
  </div>
  <section class="lp-contact-map" id="contact-location" aria-labelledby="contact-map-title">
    <h2 id="contact-map-title" class="visually-hidden">Mapa ilustrativo de Buenos Aires</h2>
    <iframe title="Mapa ilustrativo de Buenos Aires, sin ubicación de una sucursal real" src="https://www.openstreetmap.org/export/embed.html?bbox=-58.46%2C-34.64%2C-58.34%2C-34.56&amp;layer=mapnik&amp;marker=-34.6037%2C-58.3816" loading="lazy" referrerpolicy="no-referrer"></iframe>
    <p>Mapa ilustrativo de Buenos Aires · no representa una sucursal real.</p>
  </section>
</main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
