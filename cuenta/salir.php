<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Usá el botón para cerrar sesión.');
}
require_valid_csrf();
unset($_SESSION['user_id'], $_SESSION['login_next']);
session_regenerate_id(true);
set_flash('Cerraste sesión. El carrito sigue guardado en este navegador.');
redirect('/');
