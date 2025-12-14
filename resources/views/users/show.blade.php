@extends('layout.app')

@section('title', 'Show User')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Show User</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="form-group">
                <strong>Name:</strong>
                {{ $user->name }}
            </div>
            <div class="form-group">
                <strong>Email:</strong>
                {{ $user->email }}
            </div>
            <div class="form-group">
                <strong>Role:</strong>
                {{ $user->role }}
            </div>
            <div class="form-group">
                <strong>Status:</strong>
                {{ $user->is_active ? 'Active' : 'Inactive' }}
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection