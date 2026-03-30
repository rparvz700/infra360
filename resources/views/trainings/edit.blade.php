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
        <h1 class="page-title">Edit Training</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trainings.index') }}">Trainings</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-edit me-2"></i>Update Training Information
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('trainings.update', $training) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Training Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $training->name) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Batch No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="batch_no" value="{{ old('batch_no', $training->batch_no) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" value="{{ old('category', $training->category) }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date & Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="start_date_time" value="{{ old('start_date_time', $training->start_date_time->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date & Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="end_date_time" value="{{ old('end_date_time', $training->end_date_time->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mode <span class="text-danger">*</span></label>
                                <select class="form-select" name="mode" required>
                                    <option value="online" {{ old('mode', $training->mode) == 'online' ? 'selected' : '' }}>Online</option>
                                    <option value="offline" {{ old('mode', $training->mode) == 'offline' ? 'selected' : '' }}>Offline</option>
                                    <option value="hybrid" {{ old('mode', $training->mode) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" value="{{ old('location', $training->location) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Trainer <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="trainer" value="{{ old('trainer', $training->trainer) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">{{ old('description', $training->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Outline</label>
                            <textarea class="form-control" name="outline" rows="4">{{ old('outline', $training->outline) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Summary</label>
                            <textarea class="form-control" name="summary" rows="3">{{ old('summary', $training->summary) }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Training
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