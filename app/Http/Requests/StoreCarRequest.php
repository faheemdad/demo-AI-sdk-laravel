<?php

namespace App\Http\Requests;

use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->user() === null) {
            return false;
        }
        
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string|\Illuminate\Contracts\Validation\ValidationRule>>
     */
    public function rules(): array
    {
        $uniqueForUser = fn (string $column) => Rule::unique('cars', $column)
            ->where(fn ($query) => $query->where('user_id', $this->user()->id));

        return [
            'make' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'color' => ['nullable', 'string', 'max:50'],
            'registration_number' => ['nullable', 'string', 'max:50', 'unique:cars,user_id'],
            'vin' => ['nullable', 'string', 'size:17', 'alpha_num', 'unique:cars,user_id'],
            'mileage' => ['required', 'integer', 'min:0', 'max:2000000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'fuel_type' => ['required', 'string', Rule::in(Car::FUEL_TYPES)],
            'transmission' => ['required', 'string', Rule::in(Car::TRANSMISSION_TYPES)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
