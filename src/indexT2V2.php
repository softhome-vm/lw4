<?php

require 'vendor/autoload.php';

use Lw4\OrderManager;

$manager = new OrderManager();

$k = (int) readline('Сколько заказов? ');
for ($i = 0; $i < $k; $i++) {
    $sum = (float) readline('Сумма заказа: ');
    $o = $manager->createOrder($sum);
    echo 'Заказ #' . $o['id'] . ', статус: ' . $o['статус'] . "\n";
}

$id = (int) readline('Id заказа для смены статуса: ');
$st = (string) readline('Статус (новый / в работе / завершенный): ');
$manager->setStatus($id, $st);

$need = (string) readline('Показать заказы со статусом: ');
foreach ($manager->getOrdersByStatus($need) as $order) {
    echo $order['id'] . ' | ' . $order['сумма'] . ' | ' . $order['статус'] . "\n";
}
