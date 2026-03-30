@extends('Partials.app', ['activeMenu' => 'dashboard'])

@section('title', config('app.name') . ' - Dashboard')
@section('page_title', 'Training Survey Dashboard')

@section('content')
<div class="content">
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Home</li>
            </ol>
        </nav>
    </div>

    @role('admin')
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="block block-rounded h-80">
                <div class="block-content block-content-full">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fa fa-book fa-2x text-primary"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold">{{ \App\Models\Training::count() }}</div>
                            <div class="text-muted">Total Trainings</div>
                        </div>
                    </div>        
                </div>  
            </div>
        </div>
        <div class="col-md-3">
            <div class="block block-rounded h-80">
                <div class="block-content block-content-full">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold">{{ \App\Models\Trainee::count() }}</div>
                            <div class="text-muted">Total Trainees</div>
                        </div>
                    </div>        
                </div>  
            </div>
        </div>
        <div class="col-md-3">
            <div class="block block-rounded h-80">
                <div class="block-content block-content-full">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fas fa-clipboard-check  fa-2x text-primary"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold">{{ \App\Models\Submission::where('status_flag', true)->count() }}</div>
                            <div class="text-muted">Completed Surveys</div>
                        </div>
                    </div>        
                </div>  
            </div>
        </div>
        <div class="col-md-3">
            <div class="block block-rounded h-80">
                <div class="block-content block-content-full">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fas fa-question-circle fa-2x text-primary"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold">{{ \App\Models\SurveyQuestion::count() }}</div>
                            <div class="text-muted">Survey Questions</div>
                        </div>
                    </div>        
                </div>  
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-calendar-alt me-2"></i>Recent Trainings
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Batch</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Training::latest()->take(5)->get() as $training)
                                <tr>
                                    <td>{{ $training->name }}</td>
                                    <td><span class="badge bg-primary">{{ $training->category ?? 'N/A' }}</span></td>
                                    <td>{{ $training->batch_no }}</td>
                                    <td>{{ $training->start_date_time->format('M d, Y') }}</td>
                                    <td>
                                        @if($training->end_date_time > now())
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Completed</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-2"></i>Quick Stats
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Survey Completion Rate</span>
                            <span class="fw-bold">{{ \App\Models\Training::count() > 0 ? round((\App\Models\Submission::where('status_flag', true)->count() / \App\Models\Training::count()) * 100) : 0 }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" style="width: {{ \App\Models\Training::count() > 0 ? round((\App\Models\Submission::where('status_flag', true)->count() / \App\Models\Training::count()) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-star text-warning me-2"></i>Average Rating</span>
                        <span class="fw-bold">{{ number_format(\App\Models\Submission::avg('average_index') ?? 0, 2) }}/5</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-globe text-info me-2"></i>Online Trainings</span>
                        <span class="fw-bold">{{ \App\Models\Training::where('mode', 'online')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-building text-primary me-2"></i>Offline Trainings</span>
                        <span class="fw-bold">{{ \App\Models\Training::where('mode', 'offline')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endrole

    @role('trainee|hod')
    <div class="row">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-value">{{ \App\Models\Training::whereHas('trainees', function($q) {
                    $q->where('trainee_email', auth()->user()->email);
                })->count() }}</div>
                <div class="stat-label">Assigned Trainings</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value">{{ \App\Models\Training::whereHas('trainees', function($q) {
                    $q->where('trainee_email', auth()->user()->email);
                })->whereDoesntHave('submissions', function($q) {
                    $q->where('user_id', auth()->id());
                })->count() }}</div>
                <div class="stat-label">Pending Surveys</div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <i class="fas fa-tasks me-2"></i>My Recent Activity
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Training</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Training::whereHas('trainees', function($q) {
                            $q->where('trainee_email', auth()->user()->email);
                        })->latest()->take(5)->get() as $training)
                        @php
                            $submitted = $training->submissions()->where('user_id', auth()->id())->exists();
                        @endphp
                        <tr>
                            <td>{{ $training->name }}</td>
                            <td>{{ $training->start_date_time->format('M d, Y') }}</td>
                            <td>
                                @if($submitted)
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if(!$submitted)
                                    <a href="{{ route('surveys.take', $training) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-pencil-alt me-1"></i>Take Survey
                                    </a>
                                @else
                                    <span class="text-success"><i class="fas fa-check-circle"></i> Submitted</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endrole
</div>
@endsection