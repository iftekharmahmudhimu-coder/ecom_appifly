@extends('layouts.app')

@section('title', 'Edit ' . ucfirst($group) . ' Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-0">{{ ucfirst($group) }} Settings</h1>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Validation Error:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                @foreach($groups as $g)
                    <a href="{{ route('admin.cms_settings.edit', $g) }}" 
                       class="btn {{ $g === $group ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ ucfirst($g) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.cms_settings.update', $group) }}" method="POST">
                @csrf
                @method('PUT')

                @foreach($settings as $setting)
                    @if($setting->is_editable)
                        @if($setting->setting_type === 'textarea')
                            <div class="mb-3">
                                <label for="{{ $setting->setting_key }}" class="form-label">
                                    {{ $setting->description ?? ucfirst(str_replace('_', ' ', $setting->setting_key)) }}
                                </label>
                                <textarea class="form-control" id="{{ $setting->setting_key }}" 
                                          name="{{ $setting->setting_key }}" rows="4">{{ $setting->setting_value }}</textarea>
                            </div>
                        @elseif($setting->setting_type === 'boolean')
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="{{ $setting->setting_key }}" 
                                           name="{{ $setting->setting_key }}" value="true" 
                                           {{ ($setting->setting_value === 'true' || $setting->setting_value === '1') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $setting->setting_key }}">
                                        {{ $setting->description ?? ucfirst(str_replace('_', ' ', $setting->setting_key)) }}
                                    </label>
                                </div>
                            </div>
                        @elseif($setting->setting_type === 'number')
                            <div class="mb-3">
                                <label for="{{ $setting->setting_key }}" class="form-label">
                                    {{ $setting->description ?? ucfirst(str_replace('_', ' ', $setting->setting_key)) }}
                                </label>
                                <input type="number" step="any" class="form-control" id="{{ $setting->setting_key }}" 
                                       name="{{ $setting->setting_key }}" value="{{ $setting->setting_value }}">
                            </div>
                        @else
                            <div class="mb-3">
                                <label for="{{ $setting->setting_key }}" class="form-label">
                                    {{ $setting->description ?? ucfirst(str_replace('_', ' ', $setting->setting_key)) }}
                                </label>
                                <input type="text" class="form-control" id="{{ $setting->setting_key }}" 
                                       name="{{ $setting->setting_key }}" value="{{ $setting->setting_value }}">
                            </div>
                        @endif
                    @else
                        <div class="mb-3">
                            <label for="{{ $setting->setting_key }}" class="form-label">
                                {{ $setting->description ?? ucfirst(str_replace('_', ' ', $setting->setting_key)) }}
                            </label>
                            <input type="text" class="form-control" id="{{ $setting->setting_key }}" 
                                   value="{{ $setting->setting_value }}" disabled>
                            <small class="text-muted">This setting is read-only</small>
                        </div>
                    @endif
                @endforeach

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                    <a href="{{ route('admin.cms_settings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
