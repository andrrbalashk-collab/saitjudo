<?php
// ЛР8, бонус: виводить усі анкети з ЛР6 у форматі JSON.
// Анкети зберігаються в текстових файлах у папці survey, тому кожен файл розбираємо (парсимо).

// Значення після роздільника, наприклад "Ім'я: Андрій" -> "Андрій"
function valueAfter($line, $separator)
{
    $parts = explode($separator, $line, 2);
    return isset($parts[1]) ? trim($parts[1]) : "";
}

$surveys = [];

// glob() повертає список усіх .txt файлів у папці survey
foreach (glob(__DIR__ . "/survey/*.txt") as $file) {
    // Кожна анкета — окремий елемент масиву з окремими параметрами
    $survey = [
        "date"  => "",
        "name"  => "",
        "email" => "",
        "q1"    => "",
        "q2"    => "",
        "q3"    => "",
        "q4"    => "",
    ];
    $lastField = "";

    // file() читає файл як масив рядків
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with($line, "Дата і час заповнення:")) {
            $lastField = "date";
            $survey["date"] = valueAfter($line, ":");
        } elseif (str_starts_with($line, "Ім'я:")) {
            $lastField = "name";
            $survey["name"] = valueAfter($line, ":");
        } elseif (str_starts_with($line, "Email:")) {
            $lastField = "email";
            $survey["email"] = valueAfter($line, ":");
        } elseif (preg_match('/^([1-4])\. /', $line, $match)) {
            // Рядок питання: "1. Чи займаєтесь ви дзюдо? — відповідь"
            $lastField = "q" . $match[1];
            $survey[$lastField] = valueAfter($line, " — ");
        } elseif ($lastField == "q4") {
            // Відповідь на 4-те питання може займати кілька рядків
            $survey["q4"] .= "\n" . $line;
        }
    }

    $surveys[] = $survey;
}

// Віддаємо результат у форматі JSON
header("Content-Type: application/json; charset=utf-8");
echo json_encode($surveys, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
