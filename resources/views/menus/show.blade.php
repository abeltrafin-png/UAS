@extends('layout.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Menu Details</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="form-group">
                <strong>Name:</strong>
                {{ $menu->name }}
            </div>
            <div class="form-group">
                <strong>URL:</strong>
                {{ $menu->url }}
            </div>
            <div class="form-group">
                <strong>Parent Menu:</strong>
                {{ $menu->parent->name ?? 'None' }}
            </div>
            <div class="form-group">
                <strong>Roles:</strong>
                @foreach($menu->roles as $role)
                    <span class="badge badge-primary">{{ $role->role }}</span>
                @endforeach
            </div>
            <a href="{{ route('menus.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection