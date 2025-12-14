@extends('layout.app')

@section('title', 'Edit Menu')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Menu</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('menus.update', $menu->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="url">URL</label>
                    <input type="text" name="url" id="url" class="form-control" value="{{ old('url', $menu->url) }}" required>
                </div>

                <div class="form-group">
                    <label for="parent_id">Parent Menu</label>
                    <select name="parent_id" id="parent_id" class="form-control">
                        <option value="">None</option>
                        @foreach($menus as $parentMenu)
                            <option value="{{ $parentMenu->id }}" @if($parentMenu->id == $menu->parent_id) selected @endif>{{ $parentMenu->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Roles</label>
                    @foreach($roles as $role)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role }}" id="role_{{ $role }}" @if(in_array($role, $assignedRoles)) checked @endif>
                            <label class="form-check-label" for="role_{{ $role }}">
                                {{ $role }}
                            </label>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('menus.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection