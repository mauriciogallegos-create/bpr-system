<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'evaluation_date' => ['required', 'date'],
            'period' => ['required', 'string', 'max:100'],
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.criteria_id' => ['required', 'exists:evaluation_criteria,id'],
            'criteria.*.score' => ['required', 'numeric', 'min:0'],
            'criteria.*.comments' => ['nullable', 'string', 'max:500'],
        ];
    }
}
