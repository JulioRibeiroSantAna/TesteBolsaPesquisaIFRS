<?php
$clientId = "sp-dominio-a";
$realm = "dominio-a";
$redirectUri = "http://localhost:8000/callback.php";

$authUrl = "http://localhost:8081/realms/$realm/protocol/openid-connect/auth";

$params = http_build_query([
    "client_id" => $clientId,
    "response_type" => "code",
    "scope" => "openid",
    "redirect_uri" => $redirectUri
]);

header("Location: $authUrl?$params");
exit;

