<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use App\Services\Contracts\PaymentRepositoryInterface;
use App\Services\Contracts\PaymentServiceInterface;
use Illuminate\Auth\Access\AuthorizationException;

final class PaymentService implements PaymentServiceInterface
{
    public function __construct(private readonly PaymentRepositoryInterface $repo) {}

    public function create(User $actor, array $data): Payment
    {
        $this->authorize($actor, 'payments.create');
        $data['created_by'] = $actor->id;
        return $this->repo->create($data);
    }

    public function update(User $actor, Payment $payment, array $data): Payment
    {
        $this->authorize($actor, 'payments.edit');
        return $this->repo->update($payment, $data);
    }

    public function delete(User $actor, Payment $payment): bool
    {
        $this->authorize($actor, 'payments.delete');
        return $this->repo->delete($payment);
    }

    private function authorize(User $actor, string $permission): void
    {
        if (! $actor->can($permission)) {
            throw new AuthorizationException("Missing permission: {$permission}");
        }
    }
}
