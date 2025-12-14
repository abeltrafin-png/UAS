@extends('layout.app')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Menu Role</h1>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('menu-roles.update', $menuRole->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="menu_id">Menu</label>
                        <select class="form-control" id="menu_id" name="menu_id">
                            @foreach ($menus as $menu)
                                <option value="{{ $menu->id }}" {{ $menuRole->menu_id == $menu->id ? 'selected' : '' }}>
                                    {{ $menu->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select class="form-control" id="role" name="role">
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" {{ $menuRole->role == $role ? 'selected' : '' }}>
                                    {{ $role }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Permissions</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_create" id="can_create" value="1" {{ $menuRole->can_create ? 'checked' : '' }}>
                            <label class="form-check-label" for="can_create">
                                Create
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_read" id="can_read" value="1" {{ $menuRole->can_read ? 'checked' : '' }}>
                            <label class="form-check-label" for="can_read">
                                Read
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_update" id="can_update" value="1" {{ $menuRole->can_update ? 'checked' : '' }}>
                            <label class="form-check-label" for="can_update">
                                Update
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_delete" id="can_delete" value="1" {{ $menuRole->can_delete ? 'checked' : '' }}>
                            <label class="form-check-label" for="can_delete">
                                Delete
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('menu-roles.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection