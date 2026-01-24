@extends('layouts.app')

@section('title', $product->name . ' - Product')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ $product->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Product Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Product Name:</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>SKU:</th>
                            <td><code>{{ $product->sku }}</code></td>
                        </tr>
                        <tr>
                            <th>Slug:</th>
                            <td>{{ $product->slug }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Pricing Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Regular Price:</th>
                            <td>${{ number_format($product->price, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Cost Price:</th>
                            <td>${{ number_format($product->cost_price, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Profit Margin:</th>
                            <td>{{ number_format($product->profit_margin, 2) }}%</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Stock Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Quantity:</th>
                            <td>
                                <span class="badge {{ $product->quantity > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->quantity }} {{ $product->unit?->name }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($product->description)
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Description</h5>
                        <p>{{ $product->description }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Categories</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Category:</th>
                            <td>{{ $product->category?->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Sub Category:</th>
                            <td>{{ $product->sub_category?->name ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Product Attributes</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Brand:</th>
                            <td>{{ $product->brand?->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Color:</th>
                            <td>
                                @if($product->color)
                                    <div style="width:20px;height:20px;background-color:{{ $product->color->hex_code }};border:1px solid #ddd;display:inline-block;border-radius:3px;"></div>
                                    {{ $product->color->name }}
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Size:</th>
                            <td>{{ $product->size?->name ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Seller</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Seller:</th>
                            <td>
                                @if($product->seller)
                                    <a href="{{ route('admin.sellers.show', $product->seller) }}">
                                        {{ $product->seller->shop_name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Meta Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Created:</th>
                            <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
