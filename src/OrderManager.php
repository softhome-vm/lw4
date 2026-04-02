<?php

namespace Lw4;

class OrderManager
{
    private array $orders = [];

    private int $nextId = 1;

    public function createOrder(float $amount): array
    {
        $order = [
            'id' => $this->nextId,
            'сумма' => $amount,
            'статус' => 'новый',
        ];
        $this->orders[] = $order;
        $this->nextId++;

        return $order;
    }

    public function setStatus(int $id, string $status): void
    {
        foreach ($this->orders as $i => $order) {
            if ($order['id'] === $id) {
                $this->orders[$i]['статус'] = $status;
                break;
            }
        }
    }

    public function getOrdersByStatus(string $status): array
    {
        $result = [];
        foreach ($this->orders as $order) {
            if ($order['статус'] === $status) {
                $result[] = $order;
            }
        }

        return $result;
    }
}
