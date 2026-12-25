<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id'              => ['nullable', 'exists:customers,id'],
            'status'                   => ['sometimes', 'required', 'string', 'in:pending,confirmed,partially_fulfilled,completed,cancelled'],
            'notes'                    => ['nullable', 'string'],
            // Fulfillment per-item (FASE 3B)
            'items'                    => ['sometimes', 'array', 'min:1'],
            'items.*.order_item_id'    => ['required_with:items', 'integer', 'exists:order_items,id'],
            'items.*.is_available'     => ['required_with:items', 'boolean'],
        ];
    }
}
