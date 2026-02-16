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
    $cancel_url = $cancel_url ?? route('dashboard');
    $breadcrumb_items = [];

    if (is_array($breadcrumb) && count($breadcrumb) > 0) {
        $breadcrumb_items[] = ['label' => 'Dashboard', 'url' => route('dashboard')];
        foreach ($breadcrumb as $item) {
            if (is_array($item)) {
                $breadcrumb_items[] = [
                    'label' => $item['title'] ?? $item['label'] ?? 'Item',
                    'url' => $item['url'] ?? null,
                ];
            }
        }
    } else {
        $breadcrumb_items = [['label' => 'Dashboard', 'url' => route('dashboard')]];
    }
@endphp

<x-admin-layout>
    <x-breadcrumb :items="$breadcrumb_items" />
    
    <div class="max-w-3xl">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $form_title ?? 'Form' }}</h1>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ $action }}" method="{{ in_array($method, ['PUT', 'PATCH', 'DELETE']) ? 'POST' : ($method ?? 'POST') }}" class="space-y-6 {{ $form_class ?? '' }}">
                @csrf
                @if(in_array($method, ['PUT', 'PATCH', 'DELETE']))
                    @method($method)
                @endif

                <div class="space-y-6">
                    {{ $slot }}
                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-6">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-{{ $submit_color }}-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-{{ $submit_color }}-700">
                        <i class="fas fa-{{ $submit_icon ?? 'save' }} mr-2"></i>{{ $submit_text ?? 'Submit' }}
                    </button>
                    @if($show_cancel ?? true)
                        <a href="{{ $cancel_url ?? route('dashboard') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            <i class="fas fa-times mr-2"></i>{{ $cancel_text ?? 'Cancel' }}
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
