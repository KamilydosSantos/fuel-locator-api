<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StationMapRequest extends FormRequest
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
            'fuel_id' => 'required|exists:fuels,id',
            'fuel_id' => 'required|integer|exists:fuels,id',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|numeric|min:3|max:100',
        ];
    }
}
