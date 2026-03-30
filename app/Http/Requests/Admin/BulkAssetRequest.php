<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BulkAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    public function rules(): array
    {
        return [
            'ids'   => ['required', 'array', 'min:1', 'max:500'],
            'ids.*' => ['required', 'integer', 'exists:assets,id'],
            'force' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'No assets were selected.',
            'ids.min'      => 'Please select at least one asset.',
            'ids.max'      => 'You can bulk-delete a maximum of 500 assets at once.',
            'ids.*.exists' => 'One or more selected assets could not be found.',
        ];
    }
}