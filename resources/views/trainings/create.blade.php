@extends('Partials.app', ['activeMenu' => 'questions'])

@section('title')
    {{ config('app.name') }} 
@endsection

@section('page_title')
    Add Question
@endsection

@section('content')
<div class="content">
    <div class="page-header">
        <h1 class="page-title">Create Training</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trainings.index') }}">Trainings</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-plus-circle me-2"></i>Training Information
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('trainings.store') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Training Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Batch No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="batch_no" value="{{ old('batch_no') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" value="{{ old('category') }}" placeholder="e.g., Technical, Soft Skills, Management">
                            <small class="text-muted">Used to group related trainings and questions</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date & Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="start_date_time" value="{{ old('start_date_time') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date & Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="end_date_time" value="{{ old('end_date_time') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mode <span class="text-danger">*</span></label>
                                <select class="form-select" name="mode" required>
                                    <option value="">Select Mode</option>
                                    <option value="online" {{ old('mode') == 'online' ? 'selected' : '' }}>Online</option>
                                    <option value="offline" {{ old('mode') == 'offline' ? 'selected' : '' }}>Offline</option>
                                    <option value="hybrid" {{ old('mode') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" value="{{ old('location') }}" placeholder="Physical location or URL">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Trainer <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="trainer" value="{{ old('trainer') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Outline</label>
                            <textarea class="form-control" name="outline" rows="4">{{ old('outline') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Summary</label>
                            <textarea class="form-control" name="summary" rows="3">{{ old('summary') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Training
                            </button>
                            <a href="{{ route('trainings.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection