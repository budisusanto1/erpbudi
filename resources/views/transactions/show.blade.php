@extends('layouts.app')

@section('title', 'Transaction Details')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Transaction Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transactions</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shopping-cart"></i>
                        {{ $transaction->code }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('transactions.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Transaction Information</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Transaction Code</th>
                                            <td>{{ $transaction->code }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Type</th>
                                            <td>
                                                <span class="badge badge-{{ $transaction->type === 'sale' ? 'success' : ($transaction->type === 'purchase' ? 'info' : 'warning') }}">
                                                    {{ strtoupper($transaction->type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th width="150">Customer</th>
                                            <td>{{ $transaction->customer ? $transaction->customer->name : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Payment Method</th>
                                            <td>{{ ucfirst($transaction->payment_method) }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Payment Status</th>
                                            <td>
                                                <span class="badge badge-{{ $transaction->payment_status === 'paid' ? 'success' : ($transaction->payment_status === 'partial' ? 'warning' : 'danger') }}">
                                                    {{ strtoupper($transaction->payment_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th width="150">Created At</th>
                                            <td>{{ $transaction->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Updated At</th>
                                            <td>{{ $transaction->updated_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-info card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Financial Details</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Total Amount</th>
                                            <td>{{ number_format($transaction->total_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Discount</th>
                                            <td>{{ number_format($transaction->discount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Tax</th>
                                            <td>{{ number_format($transaction->tax, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Grand Total</th>
                                            <td><strong>{{ number_format($transaction->grand_total, 2) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th width="150">Paid Amount</th>
                                            <td>{{ number_format($transaction->paid_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Change Amount</th>
                                            <td>{{ number_format($transaction->change_amount, 2) }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($transaction->notes)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card card-secondary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Notes</h3>
                                </div>
                                <div class="card-body">
                                    <p>{{ $transaction->notes }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
