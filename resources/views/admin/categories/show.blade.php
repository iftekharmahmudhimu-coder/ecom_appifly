@extends('layouts.app')

@section('title', $category->name . ' - Category')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ $category->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5>Category Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Name:</th>
                            <td>{{ $category->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug:</th>
                            <td>{{ $category->slug }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total Sub-Categories:</th>
                            <td>{{ $category->sub_categories_count ?? 0 }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Meta Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Created:</th>
                            <td>{{ $category->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $category->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($category->description)
                <div class="row">
                    <div class="col-md-12">
                        <h5>Description</h5>
                        <p>{{ $category->description }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
