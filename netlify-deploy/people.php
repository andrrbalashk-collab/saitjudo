<?php
// ЛР8: отримання даних у форматі JSON з REST API сервера лабораторії

// 1. Адреса API та GET-параметри user і pass
$params = ["user" => "student", "pass" => "p@ssw0rd"];
$url = "http://lab.vntu.org/api-server/lab8.php?" . http_build_query($params);

// Надсилаємо GET-запит функцією file_get_contents(); чекаємо не довше 10 секунд
$context = stream_context_create(["http" => ["timeout" => 10]]);
$json = @file_get_contents($url, false, $context);
$isTest = false;

// Якщо сервер лабораторії не відповів — беремо тестові дані з файлу
if ($json === false) {
    $json = file_get_contents(__DIR__ . "/lab8-test.json");
    $isTest = true;
}

// 2. json_decode() перетворює JSON-текст в об'єкти PHP
$data = json_decode($json);

// 3. Збираємо всі записи про людей в один масив $people.
//    Запис про людину — це об'єкт, у якому всі значення прості (текст або число).
//    Якщо об'єкт містить вкладені масиви чи об'єкти, шукаємо записи всередині них.
function collectPeople($item, &$people)
{
    if (is_array($item)) {
        foreach ($item as $value) {
            collectPeople($value, $people);
        }
    } elseif (is_object($item)) {
        $fields = get_object_vars($item);
        $isPerson = count($fields) > 0;
        foreach ($fields as $value) {
            if (is_array($value) || is_object($value)) {
                $isPerson = false;
            }
        }

        if ($isPerson) {
            $people[] = $item;                  // додаємо запис у спільний масив
        } else {
            foreach ($fields as $value) {
                collectPeople($value, $people); // шукаємо записи глибше
            }
        }
    }
}

$people = [];
collectPeople($data, $people);

// Назви стовпців таблиці — усі поля, які трапляються в записах
$columns = [];
foreach ($people as $person) {
    foreach (get_object_vars($person) as $field => $value) {
        if (!in_array($field, $columns)) {
            $columns[] = $field;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>REST API — Світ Дзюдо</title>
    <link rel="stylesheet" href="Untitled-1.css">
    <style>
        .warning {
            background-color: #fff4e5;
            border-left: 4px solid #e65100;
            padding: 12px 15px;
            border-radius: 4px;
        }

        pre {
            background-color: #f4f6f9;
            padding: 12px;
            border-radius: 4px;
            overflow-x: auto;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <header>
        <h1 id="site-title">REST API</h1>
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
                <li><a href="people.php" class="active">REST API</a></li>
                <li><a href="preview.php">Анкети (JSON)</a></li>
            </ul>
        </nav>
    </header>

    <div class="page-container">
        <aside>
            <h3>Як це працює</h3>
            <p class="fact">PHP надсилає GET-запит до REST API функцією file_get_contents(), перетворює отриманий JSON в об'єкти функцією json_decode() і збирає всіх людей в один масив.</p>
        </aside>

        <main>
            <h2>Люди з REST API</h2>

            <p>Адреса запиту: <code><?php echo htmlspecialchars($url); ?></code></p>

            <?php if ($isTest): ?>
                <p class="warning">⚠ Сервер lab.vntu.org зараз недоступний, тому показано тестові дані з файлу lab8-test.json.</p>
            <?php endif; ?>

            <?php if ($data === null): ?>
                <p class="warning">Не вдалося розібрати JSON: <?php echo json_last_error_msg(); ?></p>
            <?php else: ?>
                <p>Записів про людей: <b><?php echo count($people); ?></b></p>

                <table class="athletes-table">
                    <thead>
                        <tr>
                            <th>№</th>
                            <?php foreach ($columns as $column): ?>
                                <th><?php echo htmlspecialchars($column); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($people as $i => $person): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <?php foreach ($columns as $column): ?>
                                    <td><?php echo htmlspecialchars($person->$column ?? ""); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <details>
                <summary>Показати отриманий JSON</summary>
                <pre><?php echo htmlspecialchars($json); ?></pre>
            </details>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Веб-сайт про Дзюдо. Всі права захищено.</p>
    </footer>

</body>
</html>
