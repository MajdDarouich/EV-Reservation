<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DetachVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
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
        ];
    }
}
