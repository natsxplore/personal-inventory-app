<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:items,name'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Item Name is required',
            'name.string' => 'Item Name must be a string',
            'name.max' => 'Item Name must be less than 255 characters',
            'name.unique' => 'Item Name must be unique',
            'price.required' => 'Price is required',
            'price.numeric' => 'Price must be a number',
            'price.min' => 'Price must be greater than 0',
            'stock.required' => 'Stock is required',
            'stock.integer' => 'Stock must be an integer',
            'stock.min' => 'Stock must be greater than 0',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Item Name',   
            'price' => 'Price',
            'stock' => 'Stock',
        ];
    }
}
