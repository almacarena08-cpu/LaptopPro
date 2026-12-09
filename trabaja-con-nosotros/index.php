<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

use Nexora\DAO\ContactMessageDAO;

$pageTitle = 'Trabajá con nosotros | LaptopPro';
$pageDescription = 'Conocé la cultura de LaptopPro y explorá oportunidades de empleo y franquicia ilustrativas en esta experiencia de demostración.';
$pageCanonical = absolute_url('/trabaja-con-nosotros/');
$active = 'nosotros';
$careerRoles = ['Asesor/a de ventas', 'Especialista en tecnología', 'Líder de tienda', 'Operaciones y logística'];
$careerAreas = ['San Isidro', 'Boulogne', 'Martínez', 'Olivos', 'Vicente López', 'Palermo', 'Otra zona'];
$careerBranches = [
    'san-isidro' => 'LaptopPro San Isidro',
    'boulogne' => 'LaptopPro Boulogne',
    'martinez' => 'LaptopPro Martínez',
    'palermo' => 'LaptopPro Palermo',
];
$workValues = ['name' => '', 'email' => '', 'interest' => '', 'role' => '', 'home_area' => '', 'branch' => '', 'message' => ''];
$workErrors = [];
$workSuccess = false;
$crumbs = [['label' => 'Inicio', 'path' => '/'], ['label' => 'Trabajá con nosotros', 'path' => null]];
$structuredData = [
    ['@type' => 'WebPage', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageCanonical],
    breadcrumb_schema($crumbs),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['work_application'] ?? '') === '1') {
    require_valid_csrf();
    foreach ($workValues as $field => $_value) {
        $workValues[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }

    $validInterests = ['Trabajar en una sucursal', 'Proponer una franquicia'];
    if (mb_strlen($workValues['name'], 'UTF-8') < 2 || mb_strlen($workValues['name'], 'UTF-8') > 80) {
        $workErrors[] = 'Escribí tu nombre completo.';
    }
    if (!filter_var($workValues['email'], FILTER_VALIDATE_EMAIL) || strlen($workValues['email']) > 160) {
        $workErrors[] = 'Ingresá un correo electrónico válido.';
    }
    if (!in_array($workValues['interest'], $validInterests, true)) {
        $workErrors[] = 'Elegí si querés trabajar en una sucursal o proponer una franquicia.';
    }
    if ($workValues['interest'] === 'Trabajar en una sucursal' && !in_array($workValues['role'], $careerRoles, true)) {
        $workErrors[] = 'Elegí un puesto de interés.';
    }
    if (!in_array($workValues['home_area'], $careerAreas, true)) {
        $workErrors[] = 'Elegí tu zona de residencia.';
    }
    if (!array_key_exists($workValues['branch'], $careerBranches)) {
        $workErrors[] = 'Elegí una sucursal de referencia en el mapa.';
    }
    if (mb_strlen($workValues['message'], 'UTF-8') < 10 || mb_strlen($workValues['message'], 'UTF-8') > 1000) {
        $workErrors[] = 'Contanos un poco más en 10 a 1.000 caracteres.';
    }
    if (($_POST['demo_acknowledged'] ?? '') !== '1') {
        $workErrors[] = 'Confirmá que entendés el carácter ficticio de esta experiencia.';
    }

    $cvAttachment = '';
    if (isset($_FILES['cv']) && is_array($_FILES['cv']) && ($_FILES['cv']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $cv = $_FILES['cv'];
        $extension = strtolower(pathinfo((string) ($cv['name'] ?? ''), PATHINFO_EXTENSION));
        $fileSize = (int) ($cv['size'] ?? 0);
        if (($cv['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $workErrors[] = 'No pudimos recibir el archivo.';
        } elseif (!in_array($extension, ['pdf', 'doc'], true) || $fileSize < 1 || $fileSize > 5 * 1024 * 1024 || !is_uploaded_file($cv['tmp_name'] ?? '')) {
            $workErrors[] = 'Adjuntá un CV en PDF o DOC de hasta 5 MB.';
        } else {
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($cv['tmp_name']);
            $validDocument = $extension === 'pdf' && $mimeType === 'application/pdf'
                || $extension === 'doc' && in_array($mimeType, ['application/msword', 'application/x-ole-storage'], true);
            if ($extension === 'pdf') {
                $validDocument = $validDocument && file_get_contents($cv['tmp_name'], false, null, 0, 5) === '%PDF-';
            } elseif ($extension === 'doc') {
                $validDocument = $validDocument && file_get_contents($cv['tmp_name'], false, null, 0, 8) === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1";
            }
            if (!$validDocument) {
                $workErrors[] = 'El contenido del archivo no parece ser un documento PDF o DOC válido.';
            } elseif ($workErrors === []) {
                $uploadDir = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'laptoppro-private' . DIRECTORY_SEPARATOR . 'cv';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0700, true) && !is_dir($uploadDir)) {
                    $workErrors[] = 'No pudimos preparar el almacenamiento privado de CV.';
                } else {
                    $fileName = 'cv-' . date('Ymd-His') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
                    if (!move_uploaded_file($cv['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $fileName)) {
                        $workErrors[] = 'No pudimos guardar el CV.';
                    } else {
                        $cvAttachment = 'CV guardado en almacenamiento privado: ' . $fileName;
                    }
                }
            }
        }
    }

    if ($workErrors === []) {
        $role = $workValues['role'] !== '' ? $workValues['role'] : 'No especificado';
        $message = "Interés: {$workValues['interest']}\nPuesto: {$role}\nZona de residencia: {$workValues['home_area']}\nSucursal de referencia: {$careerBranches[$workValues['branch']]}\n\n{$workValues['message']}";
        if ($cvAttachment !== '') {
            $message .= "\n\n" . $cvAttachment;
        }
        $contactMessageDao = new ContactMessageDAO(db());
        $contactMessageDao->create([
            'name' => $workValues['name'],
            'email' => $workValues['email'],
            'topic' => $workValues['interest'],
            'message' => $message,
        ]);
        $workSuccess = true;
        $workValues = ['name' => '', 'email' => '', 'interest' => '', 'role' => '', 'home_area' => '', 'branch' => '', 'message' => ''];
    }
}

require dirname(__DIR__) . '/includes/header.php';
?>
<main id="main">
  <div class="container"><?php render_breadcrumb($crumbs); ?></div>
  <section class="lp-careers" aria-labelledby="careers-title">
    <div class="lp-container">
      <header class="lp-careers-heading">
        <div><p class="lp-eyebrow">CARRERAS EN LAPTOPPRO</p><h1 id="careers-title">La tecnología cambia. Las buenas ideas empiezan con las personas.</h1></div>
        <p>Conocé nuestra cultura, elegí un puesto de interés y explorá en el mapa las sucursales ficticias. Una experiencia de carrera creada para esta demo.</p>
      </header>
      <div class="lp-careers-disclaimer"><span><?= icon('spark', 17) ?></span><p><strong>Proyecto conceptual, no una empresa contratante.</strong> LaptopPro, sus sucursales y oportunidades de empleo son ficticias. Los formularios no se envían a empleadores ni representan búsquedas laborales activas.</p></div>

      <section class="lp-career-story" aria-labelledby="career-story-title">
        <div class="lp-career-story-copy">
          <p class="lp-career-kicker">NUESTRA HISTORIA, EN BREVE</p>
          <h2 id="career-story-title">Nacimos de una pregunta simple: ¿y si elegir tecnología fuera más humano?</h2>
          <p>LaptopPro es una marca imaginaria construida alrededor de una idea real: escuchar primero, explicar con claridad y ayudar a que cada persona encuentre herramientas para lo que quiere hacer.</p>
        </div>
        <div class="lp-career-values" aria-label="Valores de la marca">
          <article><span>01</span><div><h3>Curiosidad</h3><p>Aprendemos antes de recomendar.</p></div></article>
          <article><span>02</span><div><h3>Cercanía</h3><p>La tecnología también se trata de personas.</p></div></article>
          <article><span>03</span><div><h3>Progreso</h3><p>Hacemos lugar a nuevas ideas y caminos.</p></div></article>
        </div>
      </section>

      <section class="lp-career-application" id="postulacion" aria-labelledby="career-form-title">
        <div class="lp-career-application-heading">
          <div><p class="lp-career-kicker">TU PRÓXIMO PASO</p><h2 id="career-form-title">Elegí una zona. Encontrá tu lugar.</h2></div>
          <p>Marcá dónde vivís y seleccioná una sucursal de referencia. Los puntos del mapa son locales imaginarios de esta experiencia.</p>
        </div>
        <div class="lp-career-application-grid">
          <div class="lp-career-map-card" data-career-map>
            <div class="lp-career-map-toolbar">
              <div><span class="lp-career-live-dot"></span><span class="lp-career-map-title" data-map-title>Tu zona de residencia</span></div>
              <div class="lp-career-map-tabs" role="group" aria-label="Qué querés elegir en el mapa">
                <button type="button" data-map-mode="home" aria-pressed="true">Mi zona</button>
                <button type="button" data-map-mode="branch" aria-pressed="false">Sucursales</button>
              </div>
            </div>
            <div class="lp-career-map-canvas">
              <svg class="lp-career-map-art" viewBox="0 0 720 440" role="img" aria-labelledby="career-map-svg-title career-map-svg-desc" preserveAspectRatio="xMidYMid slice">
                <title id="career-map-svg-title">Mapa ilustrativo de Buenos Aires y zona norte</title>
                <desc id="career-map-svg-desc">Mapa esquemático con barrios y localidades de ejemplo. No indica direcciones reales.</desc>
                <path class="lp-map-river" d="M470 0H720V440H535c-24-54-13-83-33-126-17-37-4-70-19-113-13-39-5-81-13-113Z"/>
                <path class="lp-map-land" d="M0 0h470c8 32 0 74 13 113 15 43 2 76 19 113 20 43 9 72 33 126l-3 88H0Z"/>
                <path class="lp-map-green" d="M80 44c48-28 79-4 111 22 17 14 15 34-4 45-31 18-68 9-91-6-27-17-48-43-16-61Zm208 272c28-22 70-12 77 13 7 24-32 48-64 34-26-12-34-31-13-47Z"/>
                <g class="lp-map-streets">
                  <path d="M-20 92 485 335M-10 175 462 405M36 0 338 440M157 0 420 426M304-10 458 330M0 369 469 150M0 287 457 90M32 428 477 238M114 0 70 440M238 0 188 440M375 0 292 440"/>
                </g>
                <path class="lp-map-route" d="M45 391c90-75 137-104 207-142s97-60 151-101"/>
                <text x="34" y="34" class="lp-map-label">ZONA OESTE</text><text x="268" y="72" class="lp-map-label">ZONA NORTE</text><text x="355" y="403" class="lp-map-label">CABA</text><text x="565" y="75" class="lp-map-water-label">RÍO DE LA PLATA</text>
              </svg>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="San Isidro" style="--x:61%;--y:20%" aria-label="Elegir San Isidro"><span></span><b>San Isidro</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="Boulogne" style="--x:47%;--y:26%" aria-label="Elegir Boulogne"><span></span><b>Boulogne</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="Martínez" style="--x:57%;--y:32%" aria-label="Elegir Martínez"><span></span><b>Martínez</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="Olivos" style="--x:60%;--y:46%" aria-label="Elegir Olivos"><span></span><b>Olivos</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="Vicente López" style="--x:67%;--y:60%" aria-label="Elegir Vicente López"><span></span><b>Vicente López</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="Palermo" style="--x:49%;--y:77%" aria-label="Elegir Palermo"><span></span><b>Palermo</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--home" data-map-kind="home" data-map-value="Otra zona" style="--x:20%;--y:48%" aria-label="Elegir otra zona"><span></span><b>Otra zona</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--branch" data-map-kind="branch" data-map-value="san-isidro" style="--x:75%;--y:19%" aria-label="Elegir sucursal imaginaria LaptopPro San Isidro"><span>LP</span><b>San Isidro</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--branch" data-map-kind="branch" data-map-value="boulogne" style="--x:37%;--y:30%" aria-label="Elegir sucursal imaginaria LaptopPro Boulogne"><span>LP</span><b>Boulogne</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--branch" data-map-kind="branch" data-map-value="martinez" style="--x:72%;--y:37%" aria-label="Elegir sucursal imaginaria LaptopPro Martínez"><span>LP</span><b>Martínez</b></button>
              <button type="button" class="lp-map-pin lp-map-pin--branch" data-map-kind="branch" data-map-value="palermo" style="--x:41%;--y:70%" aria-label="Elegir sucursal imaginaria LaptopPro Palermo"><span>LP</span><b>Palermo</b></button>
            </div>
            <div class="lp-career-map-key"><span><i class="lp-map-legend-home"></i>Zona donde vivís</span><span><i class="lp-map-legend-branch">LP</i>Sucursal ficticia</span></div>
            <p class="lp-career-map-note" data-map-note aria-live="polite">Elegí una localidad en el mapa o en el selector.</p>
          </div>

          <section class="lp-career-form-card" aria-label="Formulario de postulación de demostración">
            <?php if ($workSuccess): ?>
              <div class="lp-careers-success" role="status"><?= icon('check', 18) ?><div><strong>Formulario enviado</strong><span>Los datos quedaron guardados en la base local de esta demo; nadie los recibe como postulación laboral real.</span></div></div>
            <?php endif; ?>
            <?php if ($workErrors !== []): ?>
              <div class="form-errors" role="alert"><strong>Revisá estos campos:</strong><ul><?php foreach ($workErrors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form class="lp-careers-form" action="<?= h(url('/trabaja-con-nosotros/#postulacion')) ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <input type="hidden" name="work_application" value="1">
              <div class="lp-career-form-title"><p>FORMULARIO DE INTERÉS</p><h3>Contanos sobre vos</h3></div>
              <div class="form-grid">
                <div class="field field--full"><label for="work-interest">Me interesa</label><select id="work-interest" name="interest" required><option value="" disabled<?= $workValues['interest'] === '' ? ' selected' : '' ?>>Elegí una opción</option><option value="Trabajar en una sucursal"<?= $workValues['interest'] === 'Trabajar en una sucursal' ? ' selected' : '' ?>>Trabajar en una sucursal</option><option value="Proponer una franquicia"<?= $workValues['interest'] === 'Proponer una franquicia' ? ' selected' : '' ?>>Proponer una franquicia</option></select></div>
                <div class="field field--full" data-role-field><label for="work-role">Puesto de interés</label><select id="work-role" name="role"><option value="">Elegí un rol de ejemplo</option><?php foreach ($careerRoles as $role): ?><option value="<?= h($role) ?>"<?= $workValues['role'] === $role ? ' selected' : '' ?>><?= h($role) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label for="work-home-area">Zona donde vivís</label><select id="work-home-area" name="home_area" required><option value="" disabled<?= $workValues['home_area'] === '' ? ' selected' : '' ?>>Elegí una localidad</option><?php foreach ($careerAreas as $area): ?><option value="<?= h($area) ?>"<?= $workValues['home_area'] === $area ? ' selected' : '' ?>><?= h($area) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label for="work-branch">Sucursal de referencia</label><select id="work-branch" name="branch" required><option value="" disabled<?= $workValues['branch'] === '' ? ' selected' : '' ?>>Elegí en el mapa</option><?php foreach ($careerBranches as $branchId => $branchName): ?><option value="<?= h($branchId) ?>"<?= $workValues['branch'] === $branchId ? ' selected' : '' ?>><?= h($branchName) ?> · ficticia</option><?php endforeach; ?></select></div>
                <div class="field"><label for="work-name">Nombre y apellido</label><input id="work-name" name="name" type="text" autocomplete="name" minlength="2" maxlength="80" value="<?= h($workValues['name']) ?>" required></div>
                <div class="field"><label for="work-email">Correo electrónico</label><input id="work-email" name="email" type="email" autocomplete="email" maxlength="160" value="<?= h($workValues['email']) ?>" required></div>
                <div class="field field--full"><label for="work-message">Experiencia o propuesta</label><textarea id="work-message" name="message" minlength="10" maxlength="1000" rows="4" placeholder="Contanos qué te gustaría aportar..." required><?= h($workValues['message']) ?></textarea></div>
                <div class="field field--full"><label for="work-cv">CV <span>(opcional · PDF o DOC · máximo 5 MB)</span></label><input id="work-cv" name="cv" type="file" accept=".pdf,.doc,application/pdf,application/msword"></div>
                <label class="lp-career-consent field--full"><input type="checkbox" name="demo_acknowledged" value="1" required><span>Entiendo que LaptopPro, las vacantes y las sucursales son ficticias y que mis datos no se envían a una empresa real.</span></label>
              </div>
              <button class="lp-button lp-button--primary" type="submit">Enviar interés de demostración <?= icon('arrow-right', 18) ?></button>
              <p class="lp-career-privacy">El CV se almacena fuera de la carpeta pública del sitio. No uses información sensible en este formulario de demostración.</p>
            </form>
          </section>
        </div>
      </section>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
