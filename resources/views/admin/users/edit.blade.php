@extends('layouts.app')
@section('title', 'Edit — '.$user->name)
@section('breadcrumb-root', 'Users')
@section('breadcrumb', 'Edit — '.$user->name)

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Edit User</div>
        <div class="page-subtitle">{{ $user->name }} &middot; {{ $user->email }}</div>
    </div>
    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">
        <i data-lucide="arrow-left"></i> Back to Profile
    </a>
</div>

@include('admin.users.form')
@endsection