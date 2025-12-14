<?php
namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class BusinessUnitController extends Controller
{
    public function index()
    {
        $businessUnits = BusinessUnit::latest()->paginate(5);
        return view('business_units.index', compact('businessUnits'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('business_units.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        BusinessUnit::create($request->all());

        return redirect()->route('business-units.index')->with('success', 'Business Unit created successfully.');
    }

    public function show(BusinessUnit $businessUnit)
    {
        return view('business_units.show', compact('businessUnit'));
    }

    public function edit(BusinessUnit $businessUnit)
    {
        return view('business_units.edit', compact('businessUnit'));
    }

    public function update(Request $request, BusinessUnit $businessUnit)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        $businessUnit->update($request->all());

        return redirect()->route('business-units.index')->with('success', 'Business Unit updated successfully');
    }

    public function destroy(BusinessUnit $businessUnit)
    {
        $businessUnit->delete();
        return redirect()->route('business-units.index')->with('success', 'Business Unit deleted successfully');
    }
}