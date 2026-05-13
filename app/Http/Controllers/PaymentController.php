<?php

namespace App\Http\Controllers;

use App\DataTables\PaymentsDataTable;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Payment;
use App\Services\Contracts\PaymentServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentServiceInterface $service) {}

    public function index()
    {
        return view('payments.index', ['statuses' => Payment::statuses()]);
    }

    public function data(PaymentsDataTable $dt)
    {
        return $dt->json();
    }

    public function show(Payment $payment): JsonResponse
    {
        return response()->json($payment);
    }

    public function store(StorePaymentRequest $request): JsonResponse
    {
        $payment = $this->service->create($request->user(), $request->validated());
        return response()->json(['message' => 'Payment created', 'payment' => $payment], 201);
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): JsonResponse
    {
        $payment = $this->service->update($request->user(), $payment, $request->validated());
        return response()->json(['message' => 'Payment updated', 'payment' => $payment]);
    }

    public function destroy(Request $request, Payment $payment): JsonResponse
    {
        $this->service->delete($request->user(), $payment);
        return response()->json(['message' => 'Payment deleted']);
    }
}
