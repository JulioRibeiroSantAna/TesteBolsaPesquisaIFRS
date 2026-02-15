<?php
session_start();

if (!isset($_GET['code'])) {
    http_response_code(400);
    exit("Code não recebido");
}

$tokenUrl = "http://keycloak-dominio-a:8080/realms/dominio-a/protocol/openid-connect/token";

$data = http_build_query([
    "grant_type" => "authorization_code",
    "client_id" => "sp-dominio-a",
    "client_secret" => "RxfSW6Qp9v3ndwa1vGoHJLfJeE1x9xES",
    "code" => $_GET['code'],
    "redirect_uri" => "http://localhost:8000/callback.php"
]);

$options = [
    "http" => [
        "method" => "POST",
        "header" => "Content-Type: application/x-www-form-urlencoded",
        "content" => $data
    ]
];

$response = file_get_contents($tokenUrl, false, stream_context_create($options));
if (!$response) exit("Erro ao trocar code por token");

$token = json_decode($response, true);
$_SESSION['access_token'] = $token['access_token'];

header("Location: index.php");
exit;
