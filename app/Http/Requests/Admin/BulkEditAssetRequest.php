<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkEditAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    public function rules(): array
    {
        return [
            'ids'                    => ['required', 'array', 'min:1', 'max:500'],
            'ids.*'                  => ['required', 'integer', 'exists:assets,id'],

            'fields'                 => ['required', 'array', 'min:1'],

            'fields.stock_status_id' => [
                'sometimes',
                Rule::exists('stock_statuses', 'id')->where('is_active', true),
            ],

            'fields.location_id'     => [
                'sometimes',
                'nullable',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],

            'fields.vendor_id'       => [
                'sometimes',
                'nullable',
                Rule::exists('vendors', 'id')->where('is_active', true),
            ],

            'fields.assigned_to'     => [
                'sometimes',
                'nullable',
                Rule::exists('users', 'id')->where('is_active', true),
            ],

            'fields.category_id'     => [
                'sometimes',
                'nullable',
                Rule::exists('asset_categories', 'id')->where('is_active', true),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required'                  => 'No assets were selected.',
            'ids.min'                       => 'Please select at least one asset.',
            'ids.max'                       => 'You can bulk-edit a maximum of 500 assets at once.',
            'ids.*.exists'                  => 'One or more selected assets could not be found.',
            'fields.required'               => 'No fields were selected to update.',
            'fields.min'                    => 'Please choose at least one field to update.',
            'fields.stock_status_id.exists' => 'The selected status is invalid or inactive.',
            'fields.location_id.exists'     => 'The selected location is invalid or inactive.',
            'fields.vendor_id.exists'       => 'The selected vendor is invalid or inactive.',
            'fields.assigned_to.exists'     => 'The selected user does not exist or is inactive.',
            'fields.category_id.exists'     => 'The selected category is invalid or inactive.',
        ];
    }

    /**
     * Strip out any fields keys whose value is an empty string so
     * 'sometimes' rules don't fire on blank dropdown selections.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('fields')) {
            $cleaned = array_filter(
                $this->input('fields', []),
                fn ($v) => $v !== '' && $v !== null
            );

            $this->merge(['fields' => $cleaned]);
        }
    }
}