@extends('layout.app')

@section('title', 'Menus')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Menus</h6>
        </div>
        <div class="card-body">
            <a href="{{ route('menus.create') }}" class="btn btn-primary mb-3">Add Menu</a>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                         <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>URL</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $menu)
                            <tr>
                                <td>{{ $menu->id }}</td>
                                <td>{{ $menu->name }}</td>
                                <td>{{ $menu->url }}</td>
                                <td>
                                    <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-info btn-sm">Show</a>
                                    <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                               </td>
                            </tr>
                            @if ($menu->children->count())
                                @foreach ($menu->children as $child)
                                    <tr>
                                        <td>{{ $child->id }}</td>
                                        <td class="pl-4">- {{ $child->name }}</td>
                                        <td>{{ $child->url }}</td>
                                        <td>
                                            <a href="{{ route('menus.show', $child->id) }}" class="btn btn-info btn-sm">Show</a>
                                            <a href="{{ route('menus.edit', $child->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('menus.destroy', $child->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection