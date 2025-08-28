<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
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
        $statusOpts = ['Activo','Inactivo'];
        return [
            'name'   => 'required|string|min:2|max:80',
            'status' => 'required|string|in:'.implode(',', $statusOpts),
            'image'  => 'nullable|image|max:1024',
        ];
    }
}
