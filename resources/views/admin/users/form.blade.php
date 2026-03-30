{{--
    Shared form partial — included by create.blade.php and edit.blade.php
    Expects: $user (on edit), $roles, $locations
--}}
@php $editing = isset($user); @endphp

<form method="POST"
      action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    {{-- Global error banner --}}
    @if($errors->any())
    <div class="alert alert-error fade-up mb-4">
        <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:1px;"></i>
        <div>
            <strong>Please fix {{ $errors->count() }} error(s):</strong>
            <ul style="margin:6px 0 0 16px;padding:0;">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    </div>
    @endif

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

        {{-- ── LEFT ─────────────────────────────────────────────────────────── --}}
        <div>

            {{-- Account --}}
            <div class="card fade-up mb-4">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Account</div>
                <div class="form-grid-2">

                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" name="name"
                               value="{{ old('name', $user->name ?? '') }}"
                               class="form-control {{ $errors->has('name') ? 'border-red' : '' }}"
                               placeholder="e.g. Jane Smith"
                               required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" name="username"
                               value="{{ old('username', $user->username ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('username') ? 'border-red' : '' }}"
                               placeholder="e.g. jsmith">
                        @error('username')
                            <div class="form-error">{{ $message }}</div>
                        @else
                            <div class="form-hint">Optional — used for login if set</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" name="email"
                               value="{{ old('email', $user->email ?? '') }}"
                               class="form-control {{ $errors->has('email') ? 'border-red' : '' }}"
                               placeholder="jane@company.com"
                               required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Role <span class="required">*</span></label>
                        <select name="role"
                                class="form-control {{ $errors->has('role') ? 'border-red' : '' }}"
                                required>
                            <option value="">Select role…</option>
                            @foreach($roles as $r)
                            <option value="{{ $r->name }}"
                                {{ old('role', $editing ? ($user->roles->first()?->name ?? '') : '') === $r->name ? 'selected' : '' }}>
                                {{ ucwords(str_replace('-', ' ', $r->name)) }}
                            </option>
                            @endforeach
                        </select>
                        @error('role')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Password
                            @if($editing)
                                <span style="font-weight:400;color:var(--text-muted);font-size:12px;">(leave blank to keep current)</span>
                            @else
                                <span class="required">*</span>
                            @endif
                        </label>
                        <input type="password" name="password"
                               class="form-control {{ $errors->has('password') ? 'border-red' : '' }}"
                               autocomplete="new-password"
                               {{ !$editing ? 'required' : '' }}>
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Confirm Password
                            @if(!$editing)<span class="required">*</span>@endif
                        </label>
                        <input type="password" name="password_confirmation"
                               class="form-control {{ $errors->has('password_confirmation') ? 'border-red' : '' }}"
                               autocomplete="new-password"
                               {{ !$editing ? 'required' : '' }}>
                        @error('password_confirmation')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>

            {{-- Profile --}}
            <div class="card fade-up">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Profile Details</div>
                <div class="form-grid-2">

                    <div class="form-group">
                        <label class="form-label">Department</label>
                        <input type="text" name="department"
                               value="{{ old('department', $user->department ?? '') }}"
                               class="form-control {{ $errors->has('department') ? 'border-red' : '' }}"
                               placeholder="e.g. Engineering">
                        @error('department')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title"
                               value="{{ old('job_title', $user->job_title ?? '') }}"
                               class="form-control {{ $errors->has('job_title') ? 'border-red' : '' }}"
                               placeholder="e.g. Senior Developer">
                        @error('job_title')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $user->phone ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('phone') ? 'border-red' : '' }}"
                               placeholder="+1 555 000 0000">
                        @error('phone')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Location</label>
                        <select name="location_id"
                                class="form-control {{ $errors->has('location_id') ? 'border-red' : '' }}">
                            <option value="">No location</option>
                            @foreach($locations as $l)
                            <option value="{{ $l->id }}"
                                {{ old('location_id', $user->location_id ?? '') == $l->id ? 'selected' : '' }}>
                                {{ $l->full_path }}
                            </option>
                            @endforeach
                        </select>
                        @error('location_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>

        </div>

        {{-- ── RIGHT ──────────────────────────────────────────────────────────── --}}
        <div>

            {{-- Status --}}
            <div class="card fade-up mb-4">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Account Status</div>
                <input type="hidden" name="is_active" value="0">
                <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;padding:14px;background:var(--bg-elevated);border-radius:var(--radius);border:1px solid var(--border);">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                           style="accent-color:var(--accent);width:15px;height:15px;margin-top:2px;flex-shrink:0;">
                    <div>
                        <div style="font-size:13.5px;font-weight:600;">Active account</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                            Inactive users cannot log in or be assigned assets
                        </div>
                    </div>
                </label>
            </div>

            {{-- Submit --}}
            <div class="card fade-up">
                <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:12px;font-size:14px;">
                    <i data-lucide="{{ $editing ? 'check' : 'user-plus' }}"></i>
                    {{ $editing ? 'Save Changes' : 'Create User' }}
                </button>
                <a href="{{ $editing ? route('admin.users.show', $user) : route('admin.users.index') }}"
                   class="btn btn-ghost w-full" style="justify-content:center;margin-top:8px;">
                    Cancel
                </a>
                @if($editing)
                <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);font-size:12px;color:var(--text-muted);text-align:center;">
                    Last updated {{ $user->updated_at->diffForHumans() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</form>