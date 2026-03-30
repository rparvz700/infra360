@extends('layouts.app')
@section('title', 'New User')
@section('breadcrumb-root', 'Users')
@section('breadcrumb', 'New User')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">New User</div>
        <div class="page-subtitle">Create a staff account and assign a role</div>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left"></i> Back to Users
    </a>
</div>

@include('admin.users.form')
@endsection