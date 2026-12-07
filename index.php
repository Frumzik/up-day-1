<?php
// Задание 1. Конвертер валют
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;
$commission = 0.02;

$usd = round($rub / $usdRate * (1 - $commission), 2);
$eur = round($rub / $eurRate * (1 - $commission), 2);

echo "<h2>Задание 1</h2>";
echo "$rub руб. = $usd долларов (с учётом комиссии)<br>";
echo "$rub руб. = $eur евро (с учётом комиссии)<br>";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена<br>";
}

// Задание 2. FizzBuzz
echo "<h2>Задание 2</h2>";
$fizzCount = 0;

for ($i = 1; $i <= 30; $i++) {
    if ($i % 15 == 0) {
        $value = "FizzBuzz";
    } elseif ($i % 3 == 0) {
        $value = "Fizz";
        $fizzCount++;
    } elseif ($i % 5 == 0) {
        $value = "Buzz";
    } else {
        $value = $i;
    }

    $parity = $i % 2 == 0 ? "чётное" : "нечётное";
    echo "$value ($parity)<br>";
}

echo "Fizz напечатано: $fizzCount раз";
