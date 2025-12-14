@extends('layout.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Business Unit Details</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="form-group">
                <label><strong>Name:</strong></label>
                <p>{{ $businessUnit->name }}</p>
            </div>
            <div class="form-group">
                <label><strong>Status:</strong></label>
                <p>
                    @if($businessUnit->status)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-secondary">Nonaktif</span>
                    @endif
                </p>
            </div>
            <a href="{{ route('business-units.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection