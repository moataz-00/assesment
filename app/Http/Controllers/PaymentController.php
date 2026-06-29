<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListPaymentsRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments)
    {
    }

    public function index(ListPaymentsRequest $request): AnonymousResourceCollection
    {
        $query = Payment::query()->with('order');

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->integer('order_id'));
        }

        return PaymentResource::collection(
            $query->latest()->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StorePaymentRequest $request): JsonResponse
    {
        $order = Order::query()->findOrFail($request->integer('order_id'));
        $payment = $this->payments->process($order, $request->string('method'));

        return (new PaymentResource($payment->load('order')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Payment $payment): PaymentResource
    {
        return new PaymentResource($payment->load('order'));
    }
}
