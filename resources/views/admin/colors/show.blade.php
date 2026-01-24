@extends('layouts.app')

@section('title', $color->name . ' - Color')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ $color->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.colors.edit', $color) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.colors.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5>Color Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Name:</th>
                            <td>{{ $color->name }}</td>
                        </tr>
                        <tr>
                            <th>Color:</th>
                            <td>
                                <div style="width:60px;height:60px;background-color:{{ $color->hex_code }};border:1px solid #ddd;border-radius:4px;"></div>
                            </td>
                        </tr>
                        <tr>
                            <th>Hex Code:</th>
                            <td><code>{{ $color->hex_code }}</code></td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $color->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $color->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Meta Information</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Created:</th>
                            <td>{{ $color->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $color->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
