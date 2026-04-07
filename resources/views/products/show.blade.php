@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Product Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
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
                        <i class="fas fa-box"></i>
                        {{ $product->name }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Product Information</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Product Code</th>
                                            <td>{{ $product->code }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Product Name</th>
                                            <td>{{ $product->name }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Category</th>
                                            <td>{{ $product->category ? $product->category->name : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Supplier</th>
                                            <td>{{ $product->supplier ? $product->supplier->name : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Price</th>
                                            <td>{{ number_format($product->price, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Status</th>
                                            <td>
                                                <span class="badge badge-{{ $product->is_active ? 'success' : 'danger' }}">
                                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-info card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Stock Information</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Current Stock</th>
                                            <td>
                                                <span class="badge badge-{{ $product->stock <= $product->min_stock ? 'danger' : 'success' }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th width="150">Minimum Stock</th>
                                            <td>{{ $product->min_stock }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Stock Status</th>
                                            <td>
                                                @if($product->stock <= $product->min_stock)
                                                    <span class="badge badge-danger">Low Stock</span>
                                                @else
                                                    <span class="badge badge-success">In Stock</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th width="150">Created At</th>
                                            <td>{{ $product->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <th width="150">Updated At</th>
                                            <td>{{ $product->updated_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($product->description)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card card-secondary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Description</h3>
                                </div>
                                <div class="card-body">
                                    <p>{{ $product->description }}</p>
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
