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
            'bounds.north' => 'required|numeric',
            'bounds.south' => 'required|numeric',
            'bounds.east' => 'required|numeric',
            'bounds.west' => 'required|numeric',
            'zoom' => 'required|integer|min:0|max:22',
        ];
    }
}
