<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('transactions')->paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:customers,name',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:customers,email',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $customer = Customer::create($request->all());
        
        ActivityLogService::logCreate($customer, "Created customer: {$customer->name}");
        
        return redirect()->route('customers.index')->with('success', 'Customer created successfully!');
    }

    public function update(Request $request, Customer $customer)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:customers,name,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $oldValues = $customer->getAttributes();
        $customer->update($request->all());
        
        ActivityLogService::logUpdate($customer, "Updated customer: {$customer->name}", $oldValues, $customer->getAttributes());
        
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully!');
    }

    public function destroy(Customer $customer)
    {
        $customerName = $customer->name;
        $customer->delete();
        
        ActivityLogService::logDelete($customer, "Deleted customer: {$customerName}");
        
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully!');
    }
}
