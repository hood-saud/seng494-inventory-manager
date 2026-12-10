<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['sku'] = ['required', 'string', 'regex:/^[A-Z0-9-]{3,30}$/D', Rule::unique('products', 'sku')->ignore($this->route('product'))];

        return $rules;
    }
}
