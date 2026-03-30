<?php

namespace App\Http\Requests\Admin;

use App\Models\CategoryAttribute;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryAttributeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    // ── Rules ──────────────────────────────────────────────────────────────────

    public function rules(): array
    {
        // Route model: {assetCategory} and {attribute} (null on create)
        $categoryId  = $this->route('assetCategory')?->id;
        $attributeId = $this->route('attribute')?->id;

        return [
            // ── Identity ──────────────────────────────────────────────────────
            'name' => [
                'required',
                'string',
                'max:100',
                // Name unique per category, ignoring self on update
                Rule::unique('category_attributes', 'name')
                    ->where('category_id', $categoryId)
                    ->ignore($attributeId),
            ],

            // Auto-generated in booted() if omitted; validated only when
            // explicitly submitted (e.g. advanced form mode)
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9_]+$/',
                // Unique constraint mirrors the DB: [category_id, slug]
                Rule::unique('category_attributes', 'slug')
                    ->where('category_id', $categoryId)
                    ->ignore($attributeId),
            ],

            // ── Type ──────────────────────────────────────────────────────────
            'type' => [
                'required',
                Rule::in(array_keys(CategoryAttribute::TYPES)),
            ],

            // ── Options (only meaningful for select / multiselect) ─────────────
            // Accepted as a newline/comma-delimited string from the textarea
            // or as an already-parsed array (API / test usage)
            'options' => [
                Rule::requiredIf(fn () => in_array($this->input('type'), ['select', 'multiselect'])),
                'nullable',
                'present_if:type,select',
                'present_if:type,multiselect',
            ],

            // ── Metadata ──────────────────────────────────────────────────────
            'unit'          => ['nullable', 'string', 'max:20'],
            'default_value' => ['nullable', 'string', 'max:255'],
            'sort_order'    => ['nullable', 'integer', 'min:0', 'max:9999'],

            // ── Flags ─────────────────────────────────────────────────────────
            'is_required'   => ['nullable', 'boolean'],
            'is_searchable' => ['nullable', 'boolean'],
            'show_in_list'  => ['nullable', 'boolean'],
        ];
    }

    // ── Extra: validate options content when type is select/multiselect ────────

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $type = $this->input('type');

            if (! in_array($type, ['select', 'multiselect'])) {
                return;
            }

            $options = $this->getParsedOptions();

            if (empty($options)) {
                $validator->errors()->add(
                    'options',
                    'At least one option is required for ' . ucfirst($type) . ' type attributes.'
                );
                return;
            }

            // Each individual option must be a non-empty string ≤ 100 chars
            foreach ($options as $i => $option) {
                if (! is_string($option) || trim($option) === '') {
                    $validator->errors()->add('options', 'Option #' . ($i + 1) . ' cannot be empty.');
                } elseif (strlen($option) > 100) {
                    $validator->errors()->add('options', 'Option "' . $option . '" exceeds 100 characters.');
                }
            }

            // Warn on duplicates
            $trimmed    = array_map('trim', $options);
            $duplicates = array_filter(array_count_values($trimmed), fn ($c) => $c > 1);
            if ($duplicates) {
                $validator->errors()->add(
                    'options',
                    'Duplicate options found: ' . implode(', ', array_keys($duplicates)) . '.'
                );
            }
        });
    }

    // ── Messages ───────────────────────────────────────────────────────────────

    public function messages(): array
    {
        return [
            'name.required'      => 'Attribute name is required.',
            'name.unique'        => 'This category already has an attribute with that name.',
            'slug.unique'        => 'This slug is already used by another attribute in this category.',
            'slug.regex'         => 'Slug may only contain lowercase letters, numbers and underscores.',
            'type.required'      => 'Please select an attribute type.',
            'type.in'            => 'The selected type is invalid.',
            'options.required_if'=> 'Options are required for Select and Multi-select attributes.',
            'unit.max'           => 'Unit label must be 20 characters or fewer (e.g. GB, kg, inch).',
            'default_value.max'  => 'Default value must be 255 characters or fewer.',
        ];
    }

    // ── Attribute labels ───────────────────────────────────────────────────────

    public function attributes(): array
    {
        return [
            'name'          => 'attribute name',
            'slug'          => 'slug',
            'type'          => 'attribute type',
            'options'       => 'options',
            'unit'          => 'unit',
            'default_value' => 'default value',
            'sort_order'    => 'sort order',
            'is_required'   => 'required flag',
            'is_searchable' => 'searchable flag',
            'show_in_list'  => 'show in list flag',
        ];
    }

    // ── Prepare: normalise booleans, null-out empty slug ──────────────────────

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_required'   => $this->boolean('is_required'),
            'is_searchable' => $this->boolean('is_searchable'),
            'show_in_list'  => $this->boolean('show_in_list'),
        ]);

        if ($this->input('slug') === '') {
            $this->merge(['slug' => null]);
        }

        // Normalise options into an array here so withValidator and
        // the controller both receive a consistent format
        if ($this->filled('options') && is_string($this->input('options'))) {
            $parsed = collect(preg_split('/[\r\n,]+/', $this->input('options')))
                ->map(fn ($o) => trim($o))
                ->filter()
                ->values()
                ->toArray();

            $this->merge(['options' => $parsed]);
        }
    }

    // ── Convenience: always returns options as array (never raw string) ────────

    public function getParsedOptions(): array
    {
        $raw = $this->input('options');

        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }

        if (is_string($raw) && $raw !== '') {
            return collect(preg_split('/[\r\n,]+/', $raw))
                ->map(fn ($o) => trim($o))
                ->filter()
                ->values()
                ->toArray();
        }

        return [];
    }
}