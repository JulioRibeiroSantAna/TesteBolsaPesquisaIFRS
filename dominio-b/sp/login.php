<?php
$clientId = "sp-dominio-b";
$realm = "dominio-b";
$redirectUri = "http://localhost:8001/callback.php";

$authUrl = "http://localhost:8082/realms/$realm/protocol/openid-connect/auth";

$params = http_build_query([
    "client_id" => $clientId,
    "response_type" => "code",
    "scope" => "openid",
    "redirect_uri" => $redirectUri
]);

header("Location: $authUrl?$params");
exit;

