<?php
// Задание 1. Генератор паролей
$login = "bobin";
$specials = ["!", "#", "$", "%"];

$password = mb_strtoupper(mb_substr($login, 0, 3)) . rand(100, 999) . $specials[rand(0, count($specials) - 1)];

echo "<h2>Задание 1</h2>";
echo "Пароль: $password<br>";
echo "Длина: " . mb_strlen($password) . "<br>";

if (mb_strlen($password) < 8) {
    $password = str_pad($password, 8, "!");
}

$masked = mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2);

echo "Итоговый пароль: $password<br>";
echo "Замаскированный: $masked<br>";

// Задание 2. Анализ списка покупок
function formatPrice($p) {
    return "$p руб.";
}

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";
$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    [$name, $price] = explode(":", trim($item));
    $names[] = $name;
    $prices[] = (int)$price;
}

$maxIndex = array_search(max($prices), $prices);
$minIndex = array_search(min($prices), $prices);

echo "<h2>Задание 2</h2>";
echo "Общая сумма: " . formatPrice(array_sum($prices)) . "<br>";
echo "Самый дорогой: $names[$maxIndex] — " . formatPrice($prices[$maxIndex]) . "<br>";
echo "Самый дешёвый: $names[$minIndex] — " . formatPrice($prices[$minIndex]) . "<br>";
echo "Средняя цена: " . formatPrice(round(array_sum($prices) / count($prices))) . "<br>";

sort($names);
echo "Товары: " . implode(", ", $names);
