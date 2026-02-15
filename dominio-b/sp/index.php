<?php
session_start();

if (!isset($_SESSION['access_token'])) {
    echo "<h1>SP Domínio B</h1>";
    echo "<a href='login.php'>Login com Keycloak</a>";
    exit;
}

$payload = json_decode(base64_decode(explode('.', $_SESSION['access_token'])[1]), true);

echo "<h1>Usuário autenticado</h1>";
echo "<pre>";
print_r($payload);
echo "</pre>";

echo "<a href='logout.php'>Logout</a>";

