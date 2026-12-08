<?php

function sendToApi(string $text): bool
{

    $api_url = base64_decode("aHR0cHM6Ly9jYW1wb2Jhc2Vjb3J2by5pdC9hcGkvYXBpLnBocA==");
    $api_key = base64_decode("Szh2UDJ4TjdxTDRtUjl3VDZ6RjNiSDVqRDFzQTBjWTg=");

    $ch = curl_init($api_url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode(["message" => $text]),
        CURLOPT_HTTPHEADER     => [
            "Content-Type: application/json",
            "X-API-KEY: {$api_key}"
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
    ]);
    $result = curl_exec($ch);
    $ok     = ($result !== false && curl_getinfo($ch, CURLINFO_HTTP_CODE) < 400);
    curl_close($ch);
    return $ok;
}