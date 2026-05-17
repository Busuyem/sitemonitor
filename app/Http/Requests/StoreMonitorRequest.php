<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMonitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'url', 'regex:/^https?:\/\//i', Rule::unique('monitors', 'url')],
            'check_interval' => ['sometimes', 'integer', 'min:1', 'max:60'],
            'threshold' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
