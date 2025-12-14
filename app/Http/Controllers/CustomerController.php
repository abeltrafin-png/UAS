<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('businessUnit')->latest()->paginate(5);
        return view('customers.index', compact('customers'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $businessUnits = BusinessUnit::all();
        return view('customers.create', compact('businessUnits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'business_unit_id' => 'required|exists:business_units,id',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $businessUnits = BusinessUnit::all();
        return view('customers.edit', compact('customer', 'businessUnits'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,'.$customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'business_unit_id' => 'required|exists:business_units,id',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully');
    }
}