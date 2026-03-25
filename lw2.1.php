<?php

$users = [
    ["name" => "Ivan", "age" => 25],
    ["name" => "Petr", "age" => 17],
    ["name" => "Olga", "age" => 30]
];

$totalAge = 0;
$userCount = count($users);

foreach ($users as $user) {
    $totalAge += $user['age'];
}

$averageAge = $totalAge / $userCount;

echo "=== Задание 1: Средний возраст пользователей ===\n";
echo "Список пользователей:\n";
foreach ($users as $user) {
    echo "  {$user['name']} - {$user['age']} лет\n";
}
echo "\nСумма возрастов: $totalAge\n";
echo "Количество пользователей: $userCount\n";
echo "Средний возраст: " . round($averageAge, 2) . " лет\n";