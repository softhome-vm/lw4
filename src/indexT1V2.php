<?php

require 'vendor/autoload.php';

use Lw4\NumberFilter;

$filter = new NumberFilter();

$n = (int) readline('Сколько чисел? ');
for ($i = 0; $i < $n; $i++) {
    $filter->addNumber((float) readline('Число: '));
}

$x = (float) readline('Больше какого числа показать? ');

echo 'Чётные: ' . implode(', ', $filter->getEven()) . "\n";
echo 'Нечётные: ' . implode(', ', $filter->getOdd()) . "\n";
echo 'Больше ' . $x . ': ' . implode(', ', $filter->getGreaterThan($x)) . "\n";
