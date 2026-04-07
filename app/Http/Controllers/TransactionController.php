<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Supplier;
use App\Services\ActivityLogService;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['customer', 'supplier', 'user'])
            ->latest()
            ->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->pluck('name', 'id');
        $suppliers = Supplier::where('is_active', true)->pluck('name', 'id');
        return view('transactions.create', compact('customers', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:sale,purchase,return_sale,return_purchase',
            'customer_id' => 'nullable|exists:customers,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'payment_method' => 'nullable|in:cash,transfer,card,digital_wallet',
            'notes' => 'nullable|string',
        ]);

        // Generate transaction code
        $code = 'TRX-' . date('Ymd') . '-' . str_pad(Transaction::count() + 1, 4, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'code' => $code,
            'type' => $request->type,
            'total_amount' => 0,
            'discount' => 0,
            'tax' => 0,
            'grand_total' => 0,
            'paid_amount' => 0,
            'change_amount' => 0,
            'payment_status' => 'pending',
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'customer_id' => $request->customer_id,
            'supplier_id' => $request->supplier_id,
            'user_id' => auth()->id(),
        ]);

        ActivityLogService::logCreate($transaction);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'supplier', 'user', 'transactionDetails.product']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $customers = Customer::where('is_active', true)->pluck('name', 'id');
        $suppliers = Supplier::where('is_active', true)->pluck('name', 'id');
        return view('transactions.edit', compact('transaction', 'customers', 'suppliers'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,partial,overdue',
            'payment_method' => 'nullable|in:cash,transfer,card,digital_wallet',
            'notes' => 'nullable|string',
        ]);

        $oldValues = $transaction->getAttributes();
        $transaction->update($request->all());
        ActivityLogService::logUpdate($transaction, $oldValues);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        ActivityLogService::logDelete($transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}
