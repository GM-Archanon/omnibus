<?php
require_once 'auth.php';

$auth = new AdminAuth();
$result = $auth->logout();

header('Content-Type: application/json');
echo json_encode($result);
?>
