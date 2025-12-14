@extends('layout.app')

@section('title', 'Add Menu Role')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Add Menu Role</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('menu-roles.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="menu_id">Menu</label>
                    <select name="menu_id" id="menu_id" class="form-control" required>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" class="form-control" required>
                        @foreach($roles as $role)
                            <option value="{{ $role }}">{{ $role }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Permissions</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="can_create" id="can_create" value="1">
                        <label class="form-check-label" for="can_create">
                            Create
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="can_read" id="can_read" value="1" checked>
                        <label class="form-check-label" for="can_read">
                            Read
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="can_update" id="can_update" value="1">
                        <label class="form-check-label" for="can_update">
                            Update
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="can_delete" id="can_delete" value="1">
                        <label class="form-check-label" for="can_delete">
                            Delete
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('menu-roles.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection