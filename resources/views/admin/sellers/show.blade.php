@extends('layouts.app')

@section('title', $seller->shop_name . ' - Seller')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ $seller->shop_name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.sellers.edit', $seller) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.sellers.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Shop Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Shop Name:</th>
                            <td>{{ $seller->shop_name }}</td>
                        </tr>
                        <tr>
                            <th>Shop Slug:</th>
                            <td>{{ $seller->shop_slug }}</td>
                        </tr>
                        <tr>
                            <th>Owner:</th>
                            <td>{{ $seller->user?->name }}</td>
                        </tr>
                        <tr>
                            <th>Commission Rate:</th>
                            <td>{{ $seller->commission_rate }}%</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($seller->shop_description)
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Description</h5>
                        <p>{{ $seller->shop_description }}</p>
                    </div>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Contact Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Contact Person:</th>
                            <td>{{ $seller->contact_person ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $seller->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>{{ $seller->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Address:</th>
                            <td>{{ $seller->address ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>City:</th>
                            <td>{{ $seller->city ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>State:</th>
                            <td>{{ $seller->state ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Postal Code:</th>
                            <td>{{ $seller->postal_code ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Country:</th>
                            <td>{{ $seller->country ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Banking Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Account Holder:</th>
                            <td>{{ $seller->bank_account_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Bank Name:</th>
                            <td>{{ $seller->bank_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Account Number:</th>
                            <td>{{ $seller->bank_account_number ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Status</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Active:</th>
                            <td><span class="badge {{ $seller->is_active ? 'bg-success' : 'bg-danger' }}">{{ $seller->is_active ? 'Yes' : 'No' }}</span></td>
                        </tr>
                        <tr>
                            <th>Verified:</th>
                            <td><span class="badge {{ $seller->is_verified ? 'bg-success' : 'bg-warning' }}">{{ $seller->is_verified ? 'Yes' : 'No' }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>Performance</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Total Products:</th>
                            <td><strong>{{ $seller->total_products }}</strong></td>
                        </tr>
                        <tr>
                            <th>Total Orders:</th>
                            <td><strong>{{ $seller->total_orders }}</strong></td>
                        </tr>
                        <tr>
                            <th>Total Earnings:</th>
                            <td><strong>${{ number_format($seller->total_earnings, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <th>Rating:</th>
                            <td>
                                <strong>{{ number_format($seller->rating, 2) }}/5.00</strong>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar bg-success" style="width: {{ ($seller->rating / 5) * 100 }}%"></div>
                                </div>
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
                            <td>{{ $seller->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $seller->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
