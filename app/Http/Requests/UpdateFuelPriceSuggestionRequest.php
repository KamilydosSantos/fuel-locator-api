<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFuelPriceSuggestionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $suggestion = $this->route('suggestion');

        return $suggestion
            && $suggestion->user_id === auth()->id();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fuel_id' => 'sometimes|exists:fuels,id',
            'suggested_price' => 'sometimes|numeric|min:0',
            'collected_at' => 'sometimes|date',
            'photo' => 'sometimes|image|mimes:jpeg,png,jpg|max:5120',
        ];
    }
}
