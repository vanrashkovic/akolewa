<?php
// marchand.php
// ==> Garde ce fichier côté serveur uniquement. Ne jamais exposer ces clés côté client.

$marchand = array(
    // Mode : "TEST" ou "PRODUCTION"
    "mode"       => "PRODUCTION",

    // Identifiants factices pour tester — remplace par les tiens en production
    "apikey"     => "9201594268bccc2b0df5c9.71946471",
    "site_id"    => "105906201",
    "secret_key" => "17519890068bccca634b0a7.56486852",

    // URLs de callback / retour (change par ton domaine)
    "notify_url" => "https://ophthalmometric-anthracotic-mozella.ngrok-free.dev/akolewa/notify.php",
    "return_url" => "https://ophthalmometric-anthracotic-mozella.ngrok-free.dev/akolewa/return.php",
    "cancel_url" => "https://ophthalmometric-anthracotic-mozella.ngrok-free.dev/akolewa/cancel.php",
);