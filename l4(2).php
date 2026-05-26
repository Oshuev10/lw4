<?php
class OrderManager
{
    private array $orders = [];
    private int $nextId = 1;
    public function createOrder(float $amount): int
    {
        $id = $this->nextId++;
        $this->orders[$id] = [
            'id' => $id,
            'amount' => $amount,
            'status' => 'новый'
        ];
        return $id;
    }
    public function setStatus(int $id, string $status): bool
    {
        if (!isset($this->orders[$id])) {
            return false;
        }
        $allowedStatuses = ['новый', 'в работе', 'завершённый'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        $this->orders[$id]['status'] = $status;
        return true;
    }
    public function getOrdersByStatus(string $status): array
    {
        return array_filter($this->orders, fn($order) => $order['status'] === $status);
    }
}