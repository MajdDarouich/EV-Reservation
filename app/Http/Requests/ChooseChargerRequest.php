<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChooseChargerRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'vehicle_name' => [
                'required',
                'string',
                Rule::exists('vehicles', 'model')->where(
                    fn ($query) => $query->where('user_id', $this->user('api')->id)
                ),
            ],
            'station_name' => ['required', 'string', 'exists:stations,name'],
            'power_input' => ['required', 'string', 'in:AC,DC,ac,dc'],
        ];
    }
}
