<?php

$allowedOrigin = "https://www.uia.no";

# Lenke til PowerAutomate api-endepunktet
$flow_url = "";

header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header("Content-Type: application/json");
if (!array_key_exists('HTTP_ORIGIN', $_SERVER)) {
    http_response_code(403);
    echo json_encode(array(
        "msg" => "Access forbidden",
        "timestamp" => time(),
    ));
} else {
    if ($_SERVER['HTTP_ORIGIN'] === $allowedOrigin) {
        $body = json_decode(file_get_contents("php://input"));
        $email = $body->email;
        $message = $body->message;

        $ch = curl_init($flow_url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'email' => $email,
                'message' => $message
            ])
        ]);

        $raw = curl_exec($ch);

        if ($raw === false) {
            http_response_code(500);
            echo json_encode([
                "msg" => curl_error($ch),
                'timestamp' => time(),
            ]);
            exit;
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $response = json_decode($raw);

        if ($status >= 400 || isset($response->error)) {
            http_response_code($status);
            echo json_encode(array(
                "msg" => $response->error->message ?? $response->error ?? "Unknown API error",
                "timestamp" => time(),
            ));
            exit;
        } else {
            http_response_code(200);
            echo json_encode(array(
                "msg" => "Message processed",
                "res" => null,
                "timestamp" => time(),
            ));
        }
    } else {
        http_response_code(403);
        echo json_encode(array(
            "msg" => "Access forbidden",
            "timestamp" => time(),
        ));
    }
}
