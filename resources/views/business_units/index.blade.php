@extends('layout.app')

@section('title', 'Business Units')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Business Units</h6>
        </div>
        <div class="card-body">
            <a href="{{ route('business-units.create') }}" class="btn btn-primary mb-3">Add Business Unit</a>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($businessUnits as $unit)
                            <tr>
                                <td>{{ $unit->id }}</td>
                                <td>{{ $unit->name }}</td>
                                <td>{{ $unit->status ? 'Aktif' : 'Nonaktif' }}</td>
                                <td>
                                    <a href="{{ route('business-units.show', $unit->id) }}" class="btn btn-info btn-sm">Show</a>
                                    <a href="{{ route('business-units.edit', $unit->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('business-units.destroy', $unit->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection