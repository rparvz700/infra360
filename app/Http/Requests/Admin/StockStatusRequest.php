<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    // ── Rules ──────────────────────────────────────────────────────────────────

    public function rules(): array
    {
        $statusId = $this->route('stockStatus')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('stock_statuses', 'name')->ignore($statusId),
            ],

            // Slug has no booted() auto-generation on StockStatus,
            // so we derive it in prepareForValidation() if left blank
            'slug' => [
                'required',
                'string',
                'max:80',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('stock_statuses', 'slug')->ignore($statusId),
            ],

            // 6-digit hex colour
            'color' => [
                'required',
                'string',
                'regex:/^#([0-9A-Fa-f]{6})$/',
            ],

            // Lucide icon name, e.g. "package", "archive"
            'icon' => ['nullable', 'string', 'max:60'],

            'description' => ['nullable', 'string', 'max:255'],

            'is_active'  => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],

            // is_system is intentionally excluded — it is a system-only field
            // that must never be changed via a user-facing form
        ];
    }

    // ── Extra: block renaming / recolouring system statuses ───────────────────

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $stockStatus = $this->route('stockStatus');

            if (! $stockStatus) {
                return; // create — no restrictions
            }

            if (! $stockStatus->is_system) {
                return; // custom status — all fields editable
            }

            // System status: slug must not change (other systems/code may depend on it)
            if ($this->input('slug') !== $stockStatus->slug) {
                $validator->errors()->add(
                    'slug',
                    'The slug of a system status cannot be changed.'
                );
            }
        });
    }

    // ── Messages ───────────────────────────────────────────────────────────────

    public function messages(): array
    {
        return [
            'name.required'   => 'Status name is required.',
            'name.unique'     => 'A stock status with this name already exists.',
            'slug.required'   => 'Slug is required.',
            'slug.unique'     => 'This slug is already used by another status.',
            'slug.regex'      => 'Slug may only contain lowercase letters, numbers and hyphens (e.g. in-repair).',
            'color.required'  => 'Please choose a colour for this status.',
            'color.regex'     => 'Colour must be a valid 6-digit hex code (e.g. #3B82F6).',
        ];
    }

    // ── Attribute labels ───────────────────────────────────────────────────────

    public function attributes(): array
    {
        return [
            'name'       => 'status name',
            'slug'       => 'slug',
            'color'      => 'colour',
            'icon'       => 'icon',
            'sort_order' => 'sort order',
        ];
    }

    // ── Prepare: derive slug from name if blank, normalise booleans ───────────

    protected function prepareForValidation(): void
    {
        // Auto-derive slug from name when not explicitly provided
        if (blank($this->input('slug'))) {
            $this->merge([
                'slug' => \Illuminate\Support\Str::slug($this->input('name', '')),
            ]);
        }

        $this->merge([
            'is_active' => $this->boolean('is_active', true),
        ]);
    }
}