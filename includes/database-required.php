<!doctype html>
<html lang="es-AR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <link rel="stylesheet" href="<?= h(APP_BASE_PATH . '/assets/css/site.css') ?>">
  <title>Prepará la base de datos | LaptopPro</title>
</head>
<body>
  <main class="container" style="max-width:720px;padding-block:12vh">
    <p class="eyebrow">Configuración local de XAMPP</p>
    <h1>Falta conectar la base de datos</h1>
    <p class="lead">Iniciá Apache y MySQL desde XAMPP. Después importá <code>database/nexora.sql</code> en phpMyAdmin y ejecutá el seeder incluido para cargar el catálogo de ejemplo.</p>
    <p>La conexión de este proyecto está en <code>config/database.php</code>. XAMPP suele usar el usuario <code>root</code> sin contraseña en una instalación local.</p>
    <a class="button button--primary" href="http://localhost/phpmyadmin/">Abrir phpMyAdmin</a>
  </main>
</body>
</html>
