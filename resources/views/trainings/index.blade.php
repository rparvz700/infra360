@extends('Partials.app', ['activeMenu' => 'questions'])

@section('title')
    {{ config('app.name') }}
@endsection

@section('page_title')
    Questions
@endsection

@section('content')
<div class="content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Trainings</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Trainings</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('trainings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Training
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-list me-2"></i>All Trainings
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Batch No</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Mode</th>
                            <th>Trainer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trainings as $training)
                        <tr>
                            <td class="fw-semibold">{{ $training->name }}</td>
                            <td><span class="badge bg-primary">{{ $training->category ?? 'N/A' }}</span></td>
                            <td>{{ $training->batch_no }}</td>
                            <td>{{ $training->start_date_time->format('M d, Y H:i') }}</td>
                            <td>{{ $training->end_date_time->format('M d, Y H:i') }}</td>
                            <td>
                                @if($training->mode == 'online')
                                    <span class="badge bg-info"><i class="fas fa-globe me-1"></i>Online</span>
                                @elseif($training->mode == 'offline')
                                    <span class="badge bg-success"><i class="fas fa-building me-1"></i>Offline</span>
                                @else
                                    <span class="badge bg-warning"><i class="fas fa-random me-1"></i>Hybrid</span>
                                @endif
                            </td>
                            <td>{{ $training->trainer }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('trainings.edit', $training) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('trainings.destroy', $training) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No trainings found. Create your first training!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection