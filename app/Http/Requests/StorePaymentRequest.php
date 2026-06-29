<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function rules(): array
    {
        $methods = array_keys(config('payment_gateways.gateways', []));

        return [
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'method' => ['required', 'string', Rule::in($methods)],
        ];
    }
}
