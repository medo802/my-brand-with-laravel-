<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             "product_name" => "required|string|min:3|max:20" ,
             "product_description" => "required|string|min:2|max:255" ,
             "product_price" => "required|integer" ,
             "product_sale" => "required|integer" ,
             "stock_quantity" => "required|integer" ,
             "category" => "required|string|min:3" ,
             "brand" => "required|string" ,
             "weight" => "required|string" ,
             'product_image' => 'nullable|image|mimes:jpg,jpeg,png',
        ];
    }
}
