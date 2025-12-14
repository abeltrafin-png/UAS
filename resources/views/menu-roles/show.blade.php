@extends('layout.app')

@extends('layout.app')

@section('title', 'Show Menu Role')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Show Menu Role</h1>

   <div class="card shadow mb-4">
        <div class="card-body">
            <div class="form-group">
                <strong>Menu:</strong>
                {{ $menuRole->menu->title ?? 'N/A' }}
            </div>
            <div class="form-group">
                <strong>Role:</strong>
                {{ $menuRole->role }}
            </div>
            <div class="form-group">
                <strong>Permissions:</strong>
                <ul class="list-unstyled">
                    <li>
                        @if($menuRole->can_create)
                            <i class="fas fa-check-circle text-success"></i> Create
                        @else
                            <i class="fas fa-times-circle text-danger"></i> Create
                        @endif
                    </li>
                    <li>
                        @if($menuRole->can_read)
                            <i class="fas fa-check-circle text-success"></i> Read
                        @else
                            <i class="fas fa-times-circle text-danger"></i> Read
                        @endif
                    </li>
                    <li>
                        @if($menuRole->can_update)
                            <i class="fas fa-check-circle text-success"></i> Update
                        @else
                            <i class="fas fa-times-circle text-danger"></i> Update
                        @endif
                    </li>
                    <li>
                        @if($menuRole->can_delete)
                            <i class="fas fa-check-circle text-success"></i> Delete
                        @else
                            <i class="fas fa-times-circle text-danger"></i> Delete
                        @endif
                    </li>
                </ul>
            </div>
            <a href="{{ route('menu-roles.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection