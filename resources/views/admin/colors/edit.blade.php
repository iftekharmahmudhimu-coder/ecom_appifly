@extends('layouts.app')

@section('title', 'Edit Color')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-0">Edit Color</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.colors.update', $color) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Color Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $color->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="hex_code" class="form-label">Hex Code <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="color" class="form-control form-control-color @error('hex_code') is-invalid @enderror" 
                               id="hex_code" name="hex_code" value="{{ old('hex_code', $color->hex_code) }}" required>
                        <input type="text" class="form-control @error('hex_code') is-invalid @enderror" 
                               id="hex_code_text" name="hex_code_text" placeholder="#000000" 
                               value="{{ old('hex_code', $color->hex_code) }}" required>
                    </div>
                    @error('hex_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" 
                               name="is_active" value="1" {{ old('is_active', $color->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Color</button>
                    <a href="{{ route('admin.colors.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#hex_code').on('change', function() {
    $('#hex_code_text').val(this.value);
});
$('#hex_code_text').on('change', function() {
    $('#hex_code').val(this.value);
});
</script>
@endsection
