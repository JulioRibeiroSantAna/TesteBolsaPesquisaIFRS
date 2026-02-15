<?php
session_start();

if (!isset($_GET['code'])) exit("Code não recebido");

$tokenUrl = "http://keycloak-dominio-b:8080/realms/dominio-b/protocol/openid-connect/token";

$data = http_build_query([
    "grant_type" => "authorization_code",
    "client_id" => "sp-dominio-b",
    "client_secret" => "GP1DSy1QabSqg8YaPZ9eRczzJ7ycG4rJ",
    "code" => $_GET['code'],
    "redirect_uri" => "http://localhost:8001/callback.php"
]);

$options = [
    "http" => [
        "method" => "POST",
        "header" => "Content-Type: application/x-www-form-urlencoded",
        "content" => $data
    ]
];

$response = file_get_contents($tokenUrl, false, stream_context_create($options));
if (!$response) exit("Erro ao trocar code");

$token = json_decode($response, true);
$_SESSION['access_token'] = $token['access_token'];

header("Location: index.php");
exit;
