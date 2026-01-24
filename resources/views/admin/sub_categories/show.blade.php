@extends('layouts.app')

@section('title', $sub_category->name . ' - Sub Category')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ $sub_category->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.sub_categories.edit', $sub_category) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.sub_categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Sub Category Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Name:</th>
                            <td>{{ $sub_category->name }}</td>
                        </tr>
                        <tr>
                            <th>Category:</th>
                            <td>{{ $sub_category->category?->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug:</th>
                            <td>{{ $sub_category->slug }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $sub_category->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $sub_category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Created:</th>
                            <td>{{ $sub_category->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $sub_category->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
