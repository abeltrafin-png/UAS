@extends('layout.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Customer Details</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="form-group">
                <label><strong>Name:</strong></label>
                <p>{{ $customer->name }}</p>
            </div>
            <div class="form-group">
                <label><strong>Email:</strong></label>
                <p>{{ $customer->email }}</p>
            </div>
            <div class="form-group">
                <label><strong>Phone:</strong></label>
                <p>{{ $customer->phone }}</p>
            </div>
            <div class="form-group">
                <label><strong>Address:</strong></label>
                <p>{{ $customer->address }}</p>
            </div>
            <div class="form-group">
                <label><strong>Business Unit:</strong></label>
                <p>{{ $customer->businessUnit->name }}</p>
            </div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection