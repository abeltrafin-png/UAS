@extends('layout.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Tambah Business Unit</h1>

<div class="card shadow">
    <div class="card-body">

        <form action="{{ route('business-units.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Business Unit</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('business-units.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
