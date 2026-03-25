<?php

$matrix = [
    [3, 8, 1, 5],
    [9, 2, 7, 4],
    [6, 0, 11, 10],
    [12, 3, 4, 1]
];

$maxElement = $matrix[0][0];
$maxRow = 0;
$maxCol = 0;

foreach ($matrix as $rowIndex => $row) {
    foreach ($row as $colIndex => $value) {
        if ($value > $maxElement) {
            $maxElement = $value;
            $maxRow = $rowIndex;
            $maxCol = $colIndex;
        }
    }
}

echo "=== Задание 2: Максимальный элемент в матрице ===\n";
echo "Матрица:\n";
foreach ($matrix as $row) {
    echo "[ ";
    foreach ($row as $value) {
        echo str_pad($value, 4, " ", STR_PAD_LEFT) . " ";
    }
    echo "]\n";
}

echo "\nМаксимальный элемент: $maxElement\n";
echo "Позиция: строка " . ($maxRow + 1) . ", столбец " . ($maxCol + 1) . "\n";