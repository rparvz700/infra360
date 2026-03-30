<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AssetImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    public function rules(): array
    {
        return [
            'file'                    => ['required', 'file', 'mimes:csv,xlsx,xls', 'max:10240'],
            'column_mapping'          => ['sometimes', 'array'],
            'column_mapping.*'        => ['nullable', 'string', 'max:100'],
            'options'                 => ['sometimes', 'array'],
            'options.update_existing' => ['sometimes', 'boolean'],
            'options.skip_errors'     => ['sometimes', 'boolean'],
            'options.default_status'  => ['sometimes', 'exists:stock_statuses,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required'          => 'Please select a file to import.',
            'file.mimes'             => 'Only CSV, XLSX and XLS files are supported.',
            'file.max'               => 'The import file must not exceed 10 MB.',
            'options.default_status' => 'The selected default status is invalid.',
        ];
    }
}