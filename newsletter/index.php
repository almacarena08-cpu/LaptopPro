<?php
use Nexora\DAO\NewsletterDAO;

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}
require_valid_csrf();
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
$consent = ($_POST['consent'] ?? '') === '1';
$returnPath = safe_return_path(is_string($_POST['return_to'] ?? null) ? $_POST['return_to'] : '/', '/');

if (!$consent || strlen($email) > 160 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('Ingresá un correo válido y aceptá la suscripción para continuar.', 'error');
    redirect($returnPath);
}

(new NewsletterDAO(db()))->subscribe($email);
set_flash('La suscripción quedó guardada en la base local de esta demo.');
redirect($returnPath);
