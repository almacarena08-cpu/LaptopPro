<?php
use Nexora\DAO\ContactMessageDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle = 'Contacto y preguntas frecuentes | LaptopPro';
$pageDescription = 'Contactá a LaptopPro, revisá preguntas frecuentes y consultá información demostrativa sobre esta tienda ficticia de tecnología.';
$pageCanonical = absolute_url('/contacto/');
$active = 'contacto';
$topics = ['Asesoramiento sobre productos', 'Envíos y entregas', 'Garantía y soporte', 'Otra consulta'];
$values = ['name' => '', 'email' => '', 'topic' => '', 'message' => ''];
$errors = [];
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Contacto', 'path' => null]];
$structuredData = [
    ['@type' => 'ContactPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageCanonical],
    breadcrumb_schema($crumbs),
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
<main id="main"><div class="container">
  <?php render_breadcrumb($crumbs); ?>
  <header class="page-intro"><p class="eyebrow">Estamos para ayudarte</p><h1>Hablemos de tecnología</h1><p>¿Tenés una consulta o necesitás ayuda para elegir? Escribinos y encontrá la información que necesitás.</p></header>
  <div class="contact-layout">
    <section class="contact-form-card" aria-labelledby="contact-form-title"><h2 id="contact-form-title">Dejanos tu mensaje</h2><p>Los mensajes se guardan únicamente en la base MySQL local de tu XAMPP; esta demo no los envía por correo.</p>
      <?php if ($errors !== []): ?><div class="form-errors" role="alert"><strong>Revisá estos campos:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <form id="contact-form" action="<?= h(url('/contacto/')) ?>" method="post"><?= csrf_field() ?><div class="form-grid">
        <div class="field"><label for="contact-name">Nombre</label><input id="contact-name" name="name" type="text" value="<?= h($values['name']) ?>" autocomplete="name" minlength="2" maxlength="80" required></div>
        <div class="field"><label for="contact-email">Correo electrónico</label><input id="contact-email" name="email" type="email" value="<?= h($values['email']) ?>" autocomplete="email" maxlength="160" required></div>
        <div class="field field--full"><label for="contact-topic">¿En qué podemos ayudarte?</label><select id="contact-topic" name="topic" required><option value=""<?= $values['topic'] === '' ? ' selected' : '' ?> disabled>Elegí un tema</option><?php foreach ($topics as $topic): ?><option value="<?= h($topic) ?>"<?= $values['topic'] === $topic ? ' selected' : '' ?>><?= h($topic) ?></option><?php endforeach; ?></select></div>
        <div class="field field--full"><label for="contact-message">Tu mensaje</label><textarea id="contact-message" name="message" minlength="10" maxlength="1000" required><?= h($values['message']) ?></textarea></div>
      </div><button class="button button--primary" type="submit">Guardar mensaje <?= icon('arrow-right', 18) ?></button></form>
    </section>
    <aside class="contact-info-card"><h2>Información de contacto</h2><p>Estos datos son ficticios y se muestran únicamente como parte del proyecto.</p><div class="contact-list"><div class="contact-item"><span class="contact-item-icon"><?= icon('mail', 20) ?></span><div><b>Correo de ejemplo</b><a href="mailto:support@laptoppro.example">support@laptoppro.example</a></div></div><div class="contact-item"><span class="contact-item-icon"><?= icon('phoneCall', 19) ?></span><div><b>Teléfono de ejemplo</b><a href="tel:+541100000000">+54 11 0000 0000</a></div></div><div class="contact-item"><span class="contact-item-icon"><?= icon('pin', 20) ?></span><div><b>Ubicación ilustrativa</b><span>Buenos Aires, Argentina</span></div></div><div class="contact-item"><span class="contact-item-icon"><?= icon('clock', 20) ?></span><div><b>Horario de atención de muestra</b><span>Lunes a viernes · 9:00 a 18:00</span></div></div></div><p class="contact-demo-note">Datos ficticios de demostración. No corresponden a una empresa o local real.</p></aside>
  </div>
  <section class="section" id="preguntas-frecuentes" aria-labelledby="faq-title"><div class="section-heading"><div><p class="eyebrow">Respuestas rápidas</p><h2 id="faq-title">Preguntas frecuentes</h2></div></div><div class="faq-list"><details><summary>¿LaptopPro es una tienda real?</summary><p>No. LaptopPro es una marca ficticia desarrollada para mostrar un proyecto de diseño y desarrollo web. Los datos comerciales y productos son ejemplos.</p></details><details><summary>¿Puedo completar una compra desde este sitio?</summary><p>El carrito permite agregar productos y calcular totales de demostración. No se procesan pagos ni se solicitan datos bancarios.</p></details><details><summary>¿Qué pasa con los mensajes que envío?</summary><p>Se guardan en la tabla contact_messages de la base de datos local configurada en XAMPP. No se envían a un correo o servidor externo.</p></details><details><summary>¿Los precios y la disponibilidad son reales?</summary><p>No. Los precios, promociones, stock y condiciones de envío son ficticios y se usan solo con fines demostrativos.</p></details></div></section>
</div></main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
