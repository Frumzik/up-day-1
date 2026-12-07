<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практическая работа №3</title>
</head>
<body>

<!-- Задание 1. Таблица умножения -->
<h2>Задание 1</h2>
<form method="get">
    <select name="n">
        <?php for ($i = 2; $i <= 9; $i++): ?>
            <option value="<?= $i ?>" <?= ($_GET['n'] ?? '') == $i ? 'selected' : '' ?>><?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit">Показать</button>
</form>

<?php if (isset($_GET['n'])): ?>
    <?php $n = (int)$_GET['n']; ?>
    <h3>Таблица умножения на <?= $n ?></h3>
    <table border="1">
        <?php for ($i = 1; $i <= 10; $i++): ?>
            <?php $res = $n * $i; ?>
            <tr <?= $res % 2 == 0 ? 'style="background:#ffe9d2"' : '' ?>>
                <td><?= $n ?> × <?= $i ?></td>
                <td><?= $res ?></td>
            </tr>
        <?php endfor; ?>
    </table>
<?php else: ?>
    <p>Выберите число и нажмите "Показать"</p>
<?php endif; ?>

<!-- Задание 2. Анкета абитуриента -->
<h2>Задание 2</h2>
<form method="post">
    <p><input type="text" name="fio" placeholder="ФИО"></p>
    <p><input type="number" name="age" placeholder="Возраст"></p>
    <p>
        <select name="lang">
            <option value="">Любимый язык</option>
            <option>PHP</option>
            <option>Python</option>
            <option>JavaScript</option>
            <option>C++</option>
        </select>
    </p>
    <p><label><input type="checkbox" name="agree"> Согласен на обработку данных</label></p>
    <button type="submit">Отправить</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = trim($_POST['fio'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $errors = [];

    if ($fio === '' || $lang === '') {
        $errors[] = "Заполните все поля";
    }
    if ($age < 14) {
        $errors[] = "Возраст не указан или меньше 14";
    }
    if (!isset($_POST['agree'])) {
        $errors[] = "Без согласия анкета не принимается";
    }

    if ($errors) {
        foreach ($errors as $e) {
            echo "<p style=\"color:red\">$e</p>";
        }
    } else {
        echo "<div style=\"border:1px solid #333; padding:10px; width:300px\">";
        echo "<b>Анкета принята!</b><br>";
        echo "Имя: " . htmlspecialchars($fio) . "<br>";
        echo "Возраст: " . htmlspecialchars($age) . "<br>";
        echo "Любимый язык: " . htmlspecialchars($lang) . "<br>";
        if ($lang === 'PHP') {
            echo "Отличный выбор!";
        }
        echo "</div>";
    }
}
?>

</body>
</html>
