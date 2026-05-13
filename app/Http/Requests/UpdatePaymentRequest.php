<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('payments.edit') ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('payment')->id;
        return [
            'reference'  => ['required', 'string', 'max:64', Rule::unique('payments', 'reference')->ignore($id)],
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
