<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Use the log out button to end your session.');
}

csrf_check();
$_SESSION = [];
session_destroy();

header('Location: ' . BASE_URL . 'index.php');
exit;
