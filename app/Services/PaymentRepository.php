<?php

namespace App\Services;

use App\Models\Payment;
use App\Services\Contracts\PaymentRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

final class PaymentRepository implements PaymentRepositoryInterface
{
    public function query(): Builder
    {
        return Payment::query()->with('creator:id,name');
    }

    public function find(int $id): ?Payment
    {
        return Payment::find($id);
    }

    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function update(Payment $payment, array $data): Payment
    {
        $payment->update($data);
        return $payment->fresh();
    }

    public function delete(Payment $payment): bool
    {
        return (bool) $payment->delete();
    }
}
