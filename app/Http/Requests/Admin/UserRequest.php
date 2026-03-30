<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['super-admin', 'it-admin']);
    }

    // ── Rules ──────────────────────────────────────────────────────────────────

    public function rules(): array
    {
        $userId  = $this->route('user')?->id;
        $editing = $userId !== null;

        return [
            // ── Identity ──────────────────────────────────────────────────────
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'nullable',
                'string',
                'max:40',
                'regex:/^[a-zA-Z0-9_.\-]+$/',
                Rule::unique('users', 'username')
                    ->whereNull('deleted_at')
                    ->ignore($userId),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->whereNull('deleted_at')
                    ->ignore($userId),
            ],

            // ── Password ──────────────────────────────────────────────────────
            // Required on create; optional on update (blank = keep current)
            'password' => [
                $editing ? 'nullable' : 'required',
                'string',
                Password::min(8)->mixedCase()->numbers(),
                'confirmed',
            ],

            'password_confirmation' => [
                $editing ? 'nullable' : 'required',
                'string',
            ],

            // ── Role ──────────────────────────────────────────────────────────
            // Read via $request->role in the controller (syncRoles), so must
            // be in rules to pass validation — but excluded from validated()
            // data so it is not accidentally mass-assigned to users table
            'role' => [
                'required',
                Rule::in(['super-admin', 'it-admin', 'it-technician', 'user']),
            ],

            // ── Profile fields ────────────────────────────────────────────────
            'phone'      => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:100'],
            'job_title'  => ['nullable', 'string', 'max:100'],

            'location_id' => [
                'nullable',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],

            // ── Flags ─────────────────────────────────────────────────────────
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    // ── Extra: prevent self-demotion / super-admin role restriction ────────────

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $targetUser = $this->route('user');
            $newRole    = $this->input('role');

            // Prevent non-super-admins from assigning the super-admin role
            if ($newRole === 'super-admin' && ! $this->user()->hasRole('super-admin')) {
                $validator->errors()->add(
                    'role',
                    'Only a Super Admin can assign the Super Admin role.'
                );
            }

            // Prevent an admin from changing their own role
            if ($targetUser && $targetUser->id === $this->user()->id) {
                $currentRole = $this->user()->roles->first()?->name;
                if ($newRole !== $currentRole) {
                    $validator->errors()->add(
                        'role',
                        'You cannot change your own role.'
                    );
                }
            }
        });
    }

    // ── Messages ───────────────────────────────────────────────────────────────

    public function messages(): array
    {
        return [
            'name.required'         => 'Full name is required.',
            'email.required'        => 'Email address is required.',
            'email.email'           => 'Please enter a valid email address.',
            'email.unique'          => 'This email address is already registered.',
            'username.unique'       => 'This username is already taken.',
            'username.regex'        => 'Username may only contain letters, numbers, underscores, dots and hyphens.',
            'password.required'     => 'Password is required.',
            'password.confirmed'    => 'Password confirmation does not match.',
            'password.min'          => 'Password must be at least 8 characters.',
            'role.required'         => 'Please assign a role to this user.',
            'role.in'               => 'The selected role is invalid.',
            'location_id.exists'    => 'The selected location is invalid or inactive.',
        ];
    }

    // ── Attribute labels ───────────────────────────────────────────────────────

    public function attributes(): array
    {
        return [
            'name'        => 'full name',
            'username'    => 'username',
            'email'       => 'email address',
            'password'    => 'password',
            'password_confirmation' => 'password confirmation',
            'role'        => 'role',
            'phone'       => 'phone number',
            'department'  => 'department',
            'job_title'   => 'job title',
            'location_id' => 'location',
        ];
    }

    // ── Prepare: normalise is_active checkbox, null-out empty username ─────────

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active', true),
        ]);

        if ($this->input('username') === '') {
            $this->merge(['username' => null]);
        }

        // Treat blank password on update as "no change"
        if ($this->isMethod('PUT') && $this->input('password') === '') {
            $this->merge([
                'password'              => null,
                'password_confirmation' => null,
            ]);
        }
    }
}