<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $presence = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'city_id' => [$presence, 'required', 'integer', Rule::exists('cities', 'id')->whereNull('deleted_at')],
            'code' => [$presence, 'required', 'string', 'max:10', Rule::unique('districts', 'code')->ignore($this->route('district'))],
            'name' => [$presence, 'required', 'string', 'max:100'],
        ];
    }
}