@extends('layout.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Edit Business Unit</h1>

<div class="card shadow">
    <div class="card-body">

        <form action="{{ route('business-units.update', $businessUnit->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Business Unit</label>
                <input type="text" name="name" class="form-control" value="{{ $businessUnit->name }}" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $businessUnit->status == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $businessUnit->status == 0 ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('business-units.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection