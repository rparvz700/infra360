<?php

namespace App\Http\Requests\Admin;

use App\Models\AssetCategory;
use App\Models\CategoryAttribute;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin', 'it-technician']);
    }

    // ── Rules ──────────────────────────────────────────────────────────────────

    public function rules(): array
    {
        $assetId = $this->route('asset')?->id;

        return [
            // ── Core identity ─────────────────────────────────────────────────
            'name' => ['required', 'string', 'max:255'],

            'asset_tag' => [
                'nullable',
                'string',
                'max:100',
                // Unique within non-deleted assets, ignore self on update
                Rule::unique('assets', 'asset_tag')
                    ->whereNull('deleted_at')
                    ->ignore($assetId),
            ],

            'serial_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('assets', 'serial_number')
                    ->whereNull('deleted_at')
                    ->ignore($assetId),
            ],

            'manufacturer' => ['nullable', 'string', 'max:150'],
            'model'        => ['nullable', 'string', 'max:150'],

            // ── Classification ────────────────────────────────────────────────
            'category_id' => [
                'nullable',
                Rule::exists('asset_categories', 'id')->where('is_active', true),
            ],

            'stock_status_id' => [
                'required',
                Rule::exists('stock_statuses', 'id')->where('is_active', true),
            ],

            'vendor_id' => [
                'nullable',
                Rule::exists('vendors', 'id')->where('is_active', true),
            ],

            'location_id' => [
                'nullable',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],

            // ── Purchase / Finance ────────────────────────────────────────────
            'purchase_date' => ['nullable', 'date', 'before_or_equal:today'],

            'purchase_cost' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],

            'purchase_order_number' => ['nullable', 'string', 'max:100'],

            'purchase_requisition_number' => ['nullable', 'string', 'max:100'],

            'work_completion_certificate_number' => ['nullable', 'string', 'max:100'],

            'invoice_number' => ['nullable', 'string', 'max:100'],

            // ── Lifecycle ─────────────────────────────────────────────────────
            'warranty_expiry' => [
                'nullable',
                'date',
                // Warn if expiry is before purchase, but don't block (amended below via after)
                'after_or_equal:' . ($this->purchase_date ?? '1970-01-01'),
            ],

            'eol_date' => ['nullable', 'date'],

            'expected_lifespan' => ['nullable', 'integer', 'min:1', 'max:30'],

            // ── Notes ─────────────────────────────────────────────────────────
            'notes' => ['nullable', 'string', 'max:5000'],

            // ── Flags ─────────────────────────────────────────────────────────
            'is_active' => ['nullable', 'boolean'],

            // ── Dynamic custom attributes ─────────────────────────────────────
            // The form posts as attributes[<attribute_id>] = value
            // We validate the container, then apply per-attribute rules below
            'attributes'   => ['nullable', 'array'],
            'attributes.*' => ['nullable'],
        ];
    }

    // ── After-validation: dynamic attribute rules ─────────────────────────────

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $categoryId = $this->input('category_id');

            if (! $categoryId) {
                return;
            }

            $category = AssetCategory::with('attributes')->find($categoryId);

            if (! $category) {
                return;
            }

            $submittedAttributes = $this->input('attributes', []);

            foreach ($category->attributes as $attr) {
                $rawValue = $submittedAttributes[$attr->id] ?? null;
                $field    = "attributes.{$attr->id}";
                $label    = $attr->name;

                // ── Required check ────────────────────────────────────────
                if ($attr->is_required && ($rawValue === null || $rawValue === '')) {
                    $validator->errors()->add($field, "{$label} is required.");
                    continue;
                }

                // Skip further checks if empty and not required
                if ($rawValue === null || $rawValue === '') {
                    continue;
                }

                // ── Type-specific validation ───────────────────────────────
                match ($attr->type) {
                    'number' => $this->validateNumber($validator, $rawValue, $field, $label),
                    'date'   => $this->validateDate($validator, $rawValue, $field, $label),
                    'datetime' => $this->validateDatetime($validator, $rawValue, $field, $label),
                    'email'  => $this->validateEmail($validator, $rawValue, $field, $label),
                    'url'    => $this->validateUrl($validator, $rawValue, $field, $label),
                    'boolean' => $this->validateBoolean($validator, $rawValue, $field, $label),
                    'select' => $this->validateSelect($validator, $rawValue, $field, $label, $attr),
                    'multiselect' => $this->validateMultiselect($validator, $rawValue, $field, $label, $attr),
                    default  => null, // text, textarea — any string is fine
                };
            }
        });
    }

    // ── Messages ───────────────────────────────────────────────────────────────

    public function messages(): array
    {
        return [
            'name.required'              => 'Asset name is required.',
            'stock_status_id.required'   => 'Please select a stock status.',
            'stock_status_id.exists'     => 'The selected stock status is invalid or inactive.',
            'asset_tag.unique'           => 'This asset tag is already used by another asset.',
            'serial_number.unique'       => 'This serial number is already registered to another asset.',
            'purchase_date.before_or_equal' => 'Purchase date cannot be in the future.',
            'purchase_cost.min'          => 'Purchase cost cannot be negative.',
            'purchase_cost.max'          => 'Purchase cost seems unusually high — please double-check.',
            'warranty_expiry.after_or_equal' => 'Warranty expiry should be on or after the purchase date.',
            'expected_lifespan.min'      => 'Expected lifespan must be at least 1 year.',
            'expected_lifespan.max'      => 'Expected lifespan cannot exceed 30 years.',
        ];
    }

    // ── Attribute labels (used by default Laravel messages) ───────────────────

    public function attributes(): array
    {
        return [
            'name'                  => 'asset name',
            'asset_tag'             => 'asset tag',
            'serial_number'         => 'serial number',
            'category_id'           => 'category',
            'stock_status_id'       => 'stock status',
            'vendor_id'             => 'vendor',
            'location_id'           => 'location',
            'purchase_date'         => 'purchase date',
            'purchase_cost'         => 'purchase cost',
            'purchase_order_number' => 'PO number',
            'work_completion_certificate_number' => 'WCC number',
            'purchase_requisition_number' => 'PR number',
            'invoice_number'        => 'invoice number',
            'warranty_expiry'       => 'warranty expiry',
            'eol_date'              => 'end-of-life date',
            'expected_lifespan'     => 'expected lifespan',
        ];
    }

    // ── Prepare for validation: cast checkbox ─────────────────────────────────

    protected function prepareForValidation(): void
    {
        // Checkbox comes as "1" or absent — normalise to boolean
        $this->merge([
            'is_active' => $this->boolean('is_active', true),
        ]);

        // Trim blanks so unique checks work correctly
        if ($this->asset_tag === '') {
            $this->merge(['asset_tag' => null]);
        }
        if ($this->serial_number === '') {
            $this->merge(['serial_number' => null]);
        }
    }

    // ── Private: per-type validators ──────────────────────────────────────────

    private function validateNumber($v, mixed $val, string $field, string $label): void
    {
        if (! is_numeric($val)) {
            $v->errors()->add($field, "{$label} must be a number.");
        }
    }

    private function validateDate($v, mixed $val, string $field, string $label): void
    {
        if (! strtotime($val)) {
            $v->errors()->add($field, "{$label} must be a valid date (YYYY-MM-DD).");
        }
    }

    private function validateDatetime($v, mixed $val, string $field, string $label): void
    {
        if (! strtotime($val)) {
            $v->errors()->add($field, "{$label} must be a valid date and time.");
        }
    }

    private function validateEmail($v, mixed $val, string $field, string $label): void
    {
        if (! filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $v->errors()->add($field, "{$label} must be a valid email address.");
        }
    }

    private function validateUrl($v, mixed $val, string $field, string $label): void
    {
        if (! filter_var($val, FILTER_VALIDATE_URL)) {
            $v->errors()->add($field, "{$label} must be a valid URL (include https://).");
        }
    }

    private function validateBoolean($v, mixed $val, string $field, string $label): void
    {
        $accepted = ['1', '0', 'true', 'false', 'yes', 'no', true, false, 1, 0];
        if (! in_array($val, $accepted, true)) {
            $v->errors()->add($field, "{$label} must be Yes or No.");
        }
    }

    private function validateSelect(
        $v, mixed $val, string $field, string $label, CategoryAttribute $attr
    ): void {
        $options = $attr->options ?? [];
        if (! in_array($val, $options, true)) {
            $v->errors()->add($field, "{$label} must be one of: " . implode(', ', $options) . '.');
        }
    }

    private function validateMultiselect(
        $v, mixed $val, string $field, string $label, CategoryAttribute $attr
    ): void {
        $options  = $attr->options ?? [];
        $selected = is_array($val) ? $val : (json_decode($val, true) ?? [$val]);

        foreach ($selected as $item) {
            if (! in_array($item, $options, true)) {
                $v->errors()->add(
                    $field,
                    "{$label} contains an invalid option: \"{$item}\". Allowed: " . implode(', ', $options) . '.'
                );
                return;
            }
        }
    }
}