<?php
header("Content-Type: application/json");

$webhook = "https://discord.com/api/webhooks/1413890162701766716/oKAgkuyOn3kMiEyYvVU5ROe6tlNJgKYPHfFy6pqnr9FEwefALlV69LGBM0YusredxoZJ";

$data = json_decode(file_get_contents("php://input"), true);
$ip = $_SERVER['REMOTE_ADDR'];

$file = "ips.json";
$ips = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

if (in_array($ip, $ips)) {
    echo json_encode(["message" => "❌ Już oddałeś głos z tego urządzenia"]);
    exit;
}

$ips[] = $ip;
file_put_contents($file, json_encode($ips));

$embed = [
    "title" => "🏆 Nowa nominacja – Złote Michałki",
    "color" => 16766720,
    "fields" => [
        ["name" => "👤 Nominowany", "value" => $data["nominee"]],
        ["name" => "🏷️ Kategoria", "value" => $data["category"]],
        ["name" => "📝 Uzasadnienie", "value" => $data["reason"]],
        ["name" => "🌐 IP", "value" => $ip]
    ],
    "timestamp" => date("c")
];

$payload = json_encode(["embeds" => [$embed]]);

$ch = curl_init($webhook);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);
curl_close($ch);

echo json_encode(["message" => "✅ Głos oddany!"]);
