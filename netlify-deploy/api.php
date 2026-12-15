<?php
// Проміжний PHP-скрипт (проксі) для сторінки table.html.
// Браузер може заборонити JavaScript напряму звертатися до іншого сайту (правило CORS),
// тому сторінка може взяти дані через наш сервер: PHP завантажує їх і віддає сторінці.

$url = "http://lab.vntu.org/api-server/lab7.php";

// Чекаємо відповідь не довше 10 секунд
$context = stream_context_create(["http" => ["timeout" => 10]]);
$data = @file_get_contents($url, false, $context);

header("Content-Type: application/json; charset=utf-8");

if ($data === false) {
    // Сервер лабораторії не відповів або повернув помилку
    http_response_code(502);
    echo json_encode(["error" => "Сервер lab.vntu.org недоступний"], JSON_UNESCAPED_UNICODE);
} else {
    echo $data;
}
