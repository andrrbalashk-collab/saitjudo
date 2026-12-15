<?php
// Часовий пояс, щоб дата і час були київськими
date_default_timezone_set("Europe/Kyiv");

$sent = false;   // чи збережено відповідь
$error = "";     // текст помилки, якщо щось заповнено неправильно

// Цей блок виконується тільки тоді, коли форму надіслали методом POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Отримуємо дані з форми; trim() прибирає зайві пробіли по краях
    $name  = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $q1    = $_POST["q1"] ?? "";
    $q2    = $_POST["q2"] ?? "";
    $q3    = $_POST["q3"] ?? "";
    $q4    = trim($_POST["q4"] ?? "");

    // Перевіряємо, що обов'язкові поля заповнені, а email правильний
    if ($name == "" || $q1 == "" || $q2 == "" || $q3 == "") {
        $error = "Будь ласка, заповніть усі обов'язкові поля.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введіть правильний email.";
    } else {
        // Дата і час надсилання
        $dateTime = date("d.m.Y H:i:s");            // для показу користувачу
        $fileName = date("Y-m-d_H-i-s") . ".txt";   // ім'я файлу з датою і часом

        // Текст, який запишемо у файл
        $text  = "Дата і час заповнення: " . $dateTime . "\n";
        $text .= "Ім'я: " . $name . "\n";
        $text .= "Email: " . $email . "\n";
        $text .= "1. Чи займаєтесь ви дзюдо? — " . $q1 . "\n";
        $text .= "2. Найцікавіший розділ сайту — " . $q2 . "\n";
        $text .= "3. Як часто дивитесь змагання з дзюдо? — " . $q3 . "\n";
        $text .= "4. Що додати на сайт? — " . ($q4 == "" ? "(без відповіді)" : $q4) . "\n";

        // Папка survey поруч із цим файлом; створюємо її, якщо ще немає
        $folder = __DIR__ . "/survey";
        if (!is_dir($folder)) {
            mkdir($folder);
        }

        // Записуємо відповідь у файл
        file_put_contents($folder . "/" . $fileName, $text);

        $sent = true;
    }
}

// Готуємо HTML-повідомлення для користувача
$resultHtml = "";
if ($sent) {
    $resultHtml = '<div class="message">'
        . '<p><b>Дякуємо, ' . htmlspecialchars($name) . '! Вашу відповідь збережено.</b></p>'
        . '<p>Дата і час заповнення форми: <b>' . $dateTime . '</b></p>'
        . '</div>'
        . '<p><a href="survey.php">Заповнити анкету ще раз</a></p>';
} elseif ($error != "") {
    $resultHtml = '<p class="error">' . $error . '</p>';
}

// Якщо форму надіслано через AJAX (XMLHttpRequest), повертаємо
// тільки результат у форматі JSON, а не всю сторінку
if (isset($_POST["ajax"])) {
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(["ok" => $sent, "html" => $resultHtml], JSON_UNESCAPED_UNICODE);
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета — Світ Дзюдо</title>
    <link rel="stylesheet" href="Untitled-1.css">
    <style>
        .survey-form label {
            display: block;
            font-weight: bold;
            margin: 15px 0 5px;
        }

        .survey-form input[type="text"],
        .survey-form input[type="email"],
        .survey-form textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-family: inherit;
            font-size: 15px;
        }

        .question {
            font-weight: bold;
            margin: 18px 0 6px;
        }

        .survey-form .option {
            display: block;
            font-weight: normal;
            margin: 4px 0;
        }

        .survey-form button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            background-color: #1b263b;
            color: #ffffff;
            font-size: 15px;
            cursor: pointer;
        }

        .survey-form button:hover {
            background-color: #415a77;
        }

        .message {
            background-color: #e6f4ea;
            border-left: 4px solid #2e7d32;
            padding: 12px 15px;
            border-radius: 4px;
        }

        .error {
            background-color: #fdecea;
            border-left: 4px solid #c62828;
            padding: 12px 15px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <header>
        <h1 id="site-title">Анкета</h1>
        <nav>
            <ul>
                <li><a href="index.html">Головна</a></li>
                <li><a href="history.html">Історія дзюдо</a></li>
                <li><a href="athletes.html">Відомі спортсмени</a></li>
                <li><a href="rules.html">Правила</a></li>
                <li><a href="animation.html">Анімація</a></li>
                <li><a href="survey.php" class="active">Анкета</a></li>
                <li><a href="jokes.html">Жарти</a></li>
                <li><a href="table.html">Таблиця</a></li>
                <li><a href="people.php">REST API</a></li>
                <li><a href="preview.php">Анкети (JSON)</a></li>
            </ul>
        </nav>
    </header>

    <div class="page-container">
        <aside>
            <h3>Про анкету</h3>
            <p class="fact">Відповіді зберігаються на сервері в текстові файли в папці survey. Ім'я кожного файлу містить дату й час заповнення.</p>
        </aside>

        <main>
            <h2>Опитування: дзюдо і наш сайт</h2>

            <!-- Сюди виводиться результат: повідомлення або помилка -->
            <div id="result"><?php echo $resultHtml; ?></div>

            <?php if (!$sent): ?>
                <!-- Форма надсилається через AJAX (скрипт унизу сторінки) -->
                <form id="survey-form" class="survey-form" method="post" action="survey.php">
                    <label for="name">Ваше ім'я *</label>
                    <input type="text" id="name" name="name" required>

                    <label for="email">Ваш email *</label>
                    <input type="email" id="email" name="email" required>

                    <p class="question">1. Чи займаєтесь ви дзюдо? *</p>
                    <label class="option"><input type="radio" name="q1" value="Так, займаюсь зараз" required> Так, займаюсь зараз</label>
                    <label class="option"><input type="radio" name="q1" value="Займався(-лась) раніше"> Займався(-лась) раніше</label>
                    <label class="option"><input type="radio" name="q1" value="Ні, не займаюсь"> Ні, не займаюсь</label>

                    <p class="question">2. Який розділ нашого сайту вам найцікавіший? *</p>
                    <label class="option"><input type="radio" name="q2" value="Історія дзюдо" required> Історія дзюдо</label>
                    <label class="option"><input type="radio" name="q2" value="Відомі спортсмени"> Відомі спортсмени</label>
                    <label class="option"><input type="radio" name="q2" value="Правила"> Правила</label>
                    <label class="option"><input type="radio" name="q2" value="Анімація"> Анімація</label>

                    <p class="question">3. Як часто ви дивитесь змагання з дзюдо? *</p>
                    <label class="option"><input type="radio" name="q3" value="Часто" required> Часто</label>
                    <label class="option"><input type="radio" name="q3" value="Іноді (Олімпійські ігри, чемпіонати)"> Іноді (Олімпійські ігри, чемпіонати)</label>
                    <label class="option"><input type="radio" name="q3" value="Ніколи"> Ніколи</label>

                    <label for="q4">4. Що б ви хотіли додати на наш сайт?</label>
                    <textarea id="q4" name="q4" rows="3"></textarea>

                    <button type="submit">Надіслати відповідь</button>
                </form>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Веб-сайт про Дзюдо. Всі права захищено.</p>
    </footer>

    <script>
        var form = document.getElementById("survey-form");
        var result = document.getElementById("result");

        // Форми немає, якщо відповідь уже збережено, тому спочатку перевіряємо
        if (form != null) {
            // Перехоплюємо надсилання форми
            form.onsubmit = function (event) {
                // Забороняємо звичайне надсилання з перезавантаженням сторінки
                event.preventDefault();

                // Збираємо всі поля форми в об'єкт FormData
                var data = new FormData(form);
                data.append("ajax", "1");   // позначка для PHP, що це AJAX-запит

                // Створюємо AJAX-запит до сервера
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function () {
                    // readyState 4 — відповідь отримано, status 200 — успішно
                    if (this.readyState == 4 && this.status == 200) {
                        // Сервер повертає JSON: { "ok": true або false, "html": "повідомлення" }
                        var answer = JSON.parse(xhttp.responseText);

                        // Показуємо повідомлення від сервера
                        result.innerHTML = answer.html;

                        // Якщо відповідь збережено — ховаємо форму
                        if (answer.ok) {
                            form.style.display = "none";
                        }
                    }
                };

                // POST-запит на survey.php; дані форми передаємо в send()
                xhttp.open("POST", "survey.php", true);
                xhttp.send(data);
            };
        }
    </script>

</body>
</html>
