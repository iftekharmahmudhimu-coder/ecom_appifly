<x-admin 
    :title="$title"
    :breadcrumb="$breadcrumb"
>
    <div class="row">
        <div class="col-md-8">
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0">{{ $brand->name }}</h1>
                    <div class="gap-2 d-flex">
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3">Brand Information</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 30%;">Name:</th>
                                    <td>{{ $brand->name }}</td>
                                </tr>
                                <tr>
                                    <th>Slug:</th>
                                    <td>{{ $brand->slug }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge {{ $brand->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $brand->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3">Meta Information</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 30%;">Created:</th>
                                    <td>{{ $brand->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated:</th>
                                    <td>{{ $brand->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($brand->description)
                        <div class="mb-3">
                            <h5 class="text-muted mb-2">Description</h5>
                            <p>{{ $brand->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin>

                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $brand->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($brand->description)
                <div class="row">
                    <div class="col-md-12">
                        <h5>Description</h5>
                        <p>{{ $brand->description }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
