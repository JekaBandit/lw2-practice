<?php

$array = [1, 2, 3, 4, 5];

echo "=== Задание 3: Циклический сдвиг массива вправо ===\n";
echo "Исходный массив:\n";
echo "[ " . implode(", ", $array) . " ]\n";

function cyclicShiftRight(&$arr) {
    if (count($arr) <= 1) {
        return $arr;
    }
    
    $lastElement = array_pop($arr);
    array_unshift($arr, $lastElement);
    
    return $arr;
}

cyclicShiftRight($array);

echo "\nМассив после сдвига вправо на 1 позицию:\n";
echo "[ " . implode(", ", $array) . " ]\n";

echo "\n--- Дополнительные примеры ---\n";

$array2 = [10, 20, 30, 40];
echo "Исходный: [ " . implode(", ", $array2) . " ]\n";
cyclicShiftRight($array2);
echo "После сдвига: [ " . implode(", ", $array2) . " ]\n";

$array3 = [100];
echo "Массив с одним элементом: [ " . implode(", ", $array3) . " ]\n";
cyclicShiftRight($array3);
echo "После сдвига: [ " . implode(", ", $array3) . " ]\n";

$array4 = [];
echo "Пустой массив: [ ]\n";
cyclicShiftRight($array4);
echo "После сдвига: [ " . implode(", ", $array4) . " ]\n";