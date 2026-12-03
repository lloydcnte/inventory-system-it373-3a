<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'category' => ['required', Rule::in(Item::CATEGORIES)],
            'quantity' => 'required|integer|min:0|max:1000000',
            'price'    => 'required|numeric|min:0|max:99999999.99',
        ];
    }
}
