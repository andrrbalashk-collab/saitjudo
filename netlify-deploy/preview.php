<?php
// ЛР8, бонус: отримує анкети з json.php і показує їх у вигляді HTML-таблиці.

// Адреса першого скрипту json.php.
if (php_sapi_name() == "cli-server") {
    // Вбудований сервер PHP обробляє лише один запит за раз: поки він виконує preview.php,
    // він не може відповісти на запит до json.php. Тому json.php запитуємо в другого
    // сервера на порту 8001 (його запускає start-site.bat разом з основним).
    $jsonUrl = "http://localhost:8001/json.php";
} else {
    // Звичайний веб-сервер (Apache): json.php лежить у тій самій папці, що й preview.php
    $jsonUrl = "http://" . $_SERVER["HTTP_HOST"] . str_replace("preview.php", "json.php", $_SERVER["SCRIPT_NAME"]);
}

// Отримуємо JSON функцією file_get_contents(); чекаємо не довше 10 секунд
$context = stream_context_create(["http" => ["timeout" => 10]]);
$json = @file_get_contents($jsonUrl, false, $context);

// Перетворюємо JSON в масив об'єктів PHP
$surveys = ($json === false) ? null : json_decode($json);

// Назви стовпців таблиці для кожного параметра JSON
$columns = [
    "date"  => "Дата і час",
    "name"  => "Ім'я",
    "email" => "Email",
    "q1"    => "1. Чи займаєтесь дзюдо?",
    "q2"    => "2. Найцікавіший розділ",
    "q3"    => "3. Як часто дивитесь змагання?",
    "q4"    => "4. Що додати на сайт?",
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкети (JSON) — Світ Дзюдо</title>
    <link rel="stylesheet" href="Untitled-1.css">
    <style>
        .warning {
            background-color: #fdecea;
            border-left: 4px solid #c62828;
            padding: 12px 15px;
            border-radius: 4px;
        }

        .table-wrapper {
            overflow-x: auto;        /* якщо таблиця ширша за сторінку — з'являється прокрутка */
        }

        .table-wrapper .athletes-table {
            font-size: 14px;
        }

        .athletes-table td {
            white-space: pre-line;   /* багаторядкові відповіді показуємо з переносами */
        }
    </style>
</head>
<body>

    <header>
        <h1 id="site-title">Анкети (JSON)</h1>
        <nav>
            <ul>
                <li><a href="index.html">Головна</a></li>
                <li><a href="history.html">Історія дзюдо</a></li>
                <li><a href="athletes.html">Відомі спортсмени</a></li>
                <li><a href="rules.html">Правила</a></li>
                <li><a href="animation.html">Анімація</a></li>
                <li><a href="survey.php">Анкета</a></li>
                <li><a href="jokes.html">Жарти</a></li>
                <li><a href="table.html">Таблиця</a></li>
                <li><a href="people.php">REST API</a></li>
                <li><a href="preview.php" class="active">Анкети (JSON)</a></li>
            </ul>
        </nav>
    </header>

    <div class="page-container">
        <aside>
            <h3>Як це працює</h3>
            <p class="fact">Скрипт json.php розбирає текстові файли анкет і віддає їх у форматі JSON. Ця сторінка отримує цей JSON функцією file_get_contents() і будує з нього таблицю.</p>
        </aside>

        <main>
            <h2>Відповіді анкет з ЛР6</h2>

            <?php if ($surveys === null): ?>
                <p class="warning">Не вдалося отримати дані з <?php echo $jsonUrl; ?>. Запустіть сайт через start-site.bat, щоб працював і другий сервер.</p>
            <?php else: ?>
                <p>Отримано анкет: <b><?php echo count($surveys); ?></b>. Джерело: <a href="json.php">json.php</a></p>

                <div class="table-wrapper">
                <table class="athletes-table">
                    <thead>
                        <tr>
                            <?php foreach ($columns as $title): ?>
                                <th><?php echo $title; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($surveys as $survey): ?>
                            <tr>
                                <?php foreach ($columns as $field => $title): ?>
                                    <td><?php echo htmlspecialchars($survey->$field ?? ""); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Веб-сайт про Дзюдо. Всі права захищено.</p>
    </footer>

</body>
</html>
