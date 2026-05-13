<?php

namespace App\Services\Contracts;

use App\Models\Payment;
use App\Models\User;

interface PaymentServiceInterface
{
    public function create(User $actor, array $data): Payment;
    public function update(User $actor, Payment $payment, array $data): Payment;
    public function delete(User $actor, Payment $payment): bool;
}
