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
    
    // Transform breadcrumb format from title/url to label/url
    $breadcrumb_items = [];
    if (is_array($breadcrumb) && count($breadcrumb) > 0) {
        $breadcrumb_items[] = ['label' => 'Dashboard', 'url' => route('dashboard')];
        foreach ($breadcrumb as $item) {
            if (is_array($item)) {
                $breadcrumb_items[] = [
                    'label' => $item['title'] ?? $item['label'] ?? 'Item',
                    'url' => $item['url'] ?? null
                ];
            }
        }
    } else {
        $breadcrumb_items = [['label' => 'Dashboard', 'url' => route('dashboard')]];
    }
@endphp

<x-admin-layout>
    <x-breadcrumb :items="$breadcrumb_items" />
    
    <div class="max-w-2xl">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $form_title ?? 'Form' }}</h1>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ $action }}" method="{{ $method ?? 'POST' }}" class="space-y-6 {{ $form_class ?? '' }}">
                @csrf
                @if($method === 'PUT' || $method === 'PATCH')
                    @method($method)
                @endif

                <!-- Form Fields Slot -->
                <div class="space-y-6">
                    {{ $slot }}
                </div>

                <!-- Form Actions -->
                <div class="flex gap-2 pt-6 border-t border-gray-200">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-{{ $submit_color }}-600 text-white rounded-lg font-medium hover:bg-{{ $submit_color }}-700 transition">
                        <i class="fas fa-{{ $submit_icon ?? 'save' }} mr-2"></i>{{ $submit_text ?? 'Submit' }}
                    </button>
                    @if($show_cancel ?? true)
                        <a href="{{ $cancel_url ?? route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-lg font-medium hover:bg-gray-300 transition">
                            <i class="fas fa-times mr-2"></i>{{ $cancel_text ?? 'Cancel' }}
                        </a>
                    @endif
                </div>
            </form>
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
