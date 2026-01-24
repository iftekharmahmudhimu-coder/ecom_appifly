@props([
    'action' => '#',
    'method' => 'POST',
    'width' => 8,
    'title' => 'Form',
    'breadcrumb' => [],
    'form_class' => '',
    'form_title' => 'Form',
    'enable_validation' => true,
    'enable_auto_save' => false,
    'submit_color' => 'primary',
    'submit_icon' => 'save',
    'submit_text' => 'Submit',
    'show_cancel' => true,
    'cancel_url' => null,
    'cancel_text' => 'Cancel'
])

@php
    $width = (int) ($width ?? 8);
    $offset = (int) floor((12 - $width) / 2);
    $cancel_url = $cancel_url ?? route('dashboard');
@endphp

<x-admin-layout :breadcrumb="$breadcrumb ?? []">
    <div class="row">
        <div class="col-md-{{ $width }} {{ $width ? 'offset-md-' . $offset : 'offset-md-2' }}">
            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3 mb-3">{{ $form_title ?? 'Form' }}</h1>
            </div>

            <!-- Form Card -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ $action }}" method="{{ $method ?? 'POST' }}" @class(['needs-validation', $form_class ?? ''])>
                        @csrf
                        @if($method === 'PUT' || $method === 'PATCH')
                            @method($method)
                        @endif

                        <!-- Form Fields Slot -->
                        <div class="form-fields">
                            {{ $slot }}
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-{{ $submit_color ?? 'primary' }}">
                                <i class="fas fa-{{ $submit_icon ?? 'save' }} me-2"></i>{{ $submit_text ?? 'Submit' }}
                            </button>
                            @if($show_cancel ?? true)
                                <a href="{{ $cancel_url ?? route('dashboard') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>{{ $cancel_text ?? 'Cancel' }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    $(document).ready(function() {
        // Form validation
        const form = document.querySelector('form');
        
        @if($enable_validation ?? true)
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        @endif

        // Auto-save draft (optional)
        @if($enable_auto_save ?? false)
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    console.log('Form field changed:', this.name);
                });
            });
        @endif
    });
    </script>
    @endpush
    </div>
</x-admin-layout>
