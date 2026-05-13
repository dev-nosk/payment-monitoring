<?php

namespace App\Services\Contracts;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;

interface PaymentRepositoryInterface
{
    public function query(): Builder;
    public function find(int $id): ?Payment;
    public function create(array $data): Payment;
    public function update(Payment $payment, array $data): Payment;
    public function delete(Payment $payment): bool;
}
