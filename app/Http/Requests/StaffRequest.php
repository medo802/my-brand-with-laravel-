<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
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
            "name" => "required|string|min:3" ,
            "email" => "required|email|min:2|unique:staff,email" ,
            "phone" => "required" ,
            "password" => "required|string|min:2|confirmed" ,
            "birthday" => "required|date" ,
            "gender" => "required"  ,
            "hireDate" => "required|date" ,
            "role" => "required" ,
            "department" => "required|string" ,
            "employmentType" => "required|string" ,
            "salary" => "required|integer" ,
            "address"  => "required|string" ,
            'admin_image' => 'nullable|image|mimes:jpg,jpeg,png',
        ];
    }
}
