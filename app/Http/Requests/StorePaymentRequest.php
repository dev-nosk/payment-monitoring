<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('payments.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'reference'  => ['required', 'string', 'max:64', 'unique:payments,reference'],
            'payer_name' => ['required', 'string', 'max:255'],
            'amount'     => ['required', 'numeric', 'min:0'],
            'currency'   => ['required', 'string', 'size:3'],
            'status'     => ['required', Rule::in(Payment::statuses())],
            'method'     => ['nullable', 'string', 'max:64'],
            'paid_at'    => ['nullable', 'date'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ];
    }
}
