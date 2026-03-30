<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    // ── Rules ──────────────────────────────────────────────────────────────────

    public function rules(): array
    {
        // On update the route model is bound as {assetCategory}
        $categoryId = $this->route('assetCategory')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                // Name must be unique among non-deleted categories,
                // but ignore the record being edited on update
                Rule::unique('asset_categories', 'name')
                    ->whereNull('deleted_at')
                    ->ignore($categoryId),
            ],

            // Slug is auto-generated from name in the model's booted() hook,
            // so it is optional here — only validate if explicitly submitted
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('asset_categories', 'slug')
                    ->whereNull('deleted_at')
                    ->ignore($categoryId),
            ],

            // Parent cannot be the category itself, and cannot be one of its
            // own descendants (checked via withValidator below)
            'parent_id' => [
                'nullable',
                Rule::exists('asset_categories', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'description' => ['nullable', 'string', 'max:500'],

            // Lucide icon name, e.g. "monitor", "server"
            'icon' => ['nullable', 'string', 'max:60'],

            // Hex colour, e.g. #3B82F6
            'color' => [
                'nullable',
                'string',
                'regex:/^#([0-9A-Fa-f]{6})$/',
            ],

            // Asset tag prefix, e.g. "LAP-", "MON-"
            'asset_tag_prefix' => [
                'nullable',
                'string',
                'max:10',
                'regex:/^[A-Z0-9\-]+$/',
                Rule::unique('asset_categories', 'asset_tag_prefix')
                    ->whereNull('deleted_at')
                    ->ignore($categoryId),
            ],

            'is_active'  => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    // ── Extra: prevent circular parent reference ───────────────────────────────

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $category = $this->route('assetCategory'); // null on create
            $parentId = $this->input('parent_id');

            if (! $category || ! $parentId) {
                return;
            }

            // Reject if trying to set a descendant as parent (circular tree)
            if ($this->isDescendant($category->id, (int) $parentId)) {
                $validator->errors()->add(
                    'parent_id',
                    'A category cannot be its own parent or ancestor — this would create a circular hierarchy.'
                );
            }
        });
    }

    // ── Messages ───────────────────────────────────────────────────────────────

    public function messages(): array
    {
        return [
            'name.required'                   => 'Category name is required.',
            'name.unique'                      => 'A category with this name already exists.',
            'slug.unique'                      => 'This slug is already taken by another category.',
            'slug.regex'                       => 'Slug may only contain lowercase letters, numbers and hyphens (e.g. laptop-computers).',
            'color.regex'                      => 'Color must be a valid hex code (e.g. #3B82F6).',
            'asset_tag_prefix.regex'           => 'Prefix may only contain uppercase letters, numbers and hyphens (e.g. LAP-).',
            'asset_tag_prefix.unique'          => 'This asset tag prefix is already used by another category.',
            'asset_tag_prefix.max'             => 'Asset tag prefix must be 10 characters or fewer.',
            'parent_id.exists'                 => 'The selected parent category does not exist or is inactive.',
            'sort_order.min'                   => 'Sort order must be a positive number.',
        ];
    }

    // ── Attribute labels ───────────────────────────────────────────────────────

    public function attributes(): array
    {
        return [
            'name'             => 'category name',
            'slug'             => 'slug',
            'parent_id'        => 'parent category',
            'color'            => 'colour',
            'asset_tag_prefix' => 'asset tag prefix',
            'sort_order'       => 'sort order',
        ];
    }

    // ── Prepare: normalise checkbox and trim prefix ────────────────────────────

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active', true),
        ]);

        // Uppercase and trim the prefix so "lap-" becomes "LAP-"
        if ($this->filled('asset_tag_prefix')) {
            $this->merge([
                'asset_tag_prefix' => strtoupper(trim($this->asset_tag_prefix)),
            ]);
        }

        // Null out empty string parent_id so the nullable rule works correctly
        if ($this->input('parent_id') === '') {
            $this->merge(['parent_id' => null]);
        }

        // Null out empty slug so the model's booted() auto-generates it
        if ($this->input('slug') === '') {
            $this->merge(['slug' => null]);
        }
    }

    // ── Helper: walk descendants to detect circular reference ─────────────────

    private function isDescendant(int $categoryId, int $parentId): bool
    {
        // Check if $parentId is equal to $categoryId or is a descendant of it
        $descendantIds = $this->collectDescendantIds($categoryId);
        return in_array($parentId, $descendantIds, true);
    }

    private function collectDescendantIds(int $id): array
    {
        $ids      = [$id];
        $children = \App\Models\AssetCategory::where('parent_id', $id)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->collectDescendantIds($childId));
        }

        return $ids;
    }
}