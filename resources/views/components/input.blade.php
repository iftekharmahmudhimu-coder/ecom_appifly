@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'id' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'help' => null,
    'help_text' => null,
    'rows' => 4,
])

@php
    $inputId = $id ?? $name;
    $inputClasses = 'w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100';
@endphp

<div class="space-y-2">
    @if($label)
        <x-label :name="$name" :label="$label" :required="$required" :help="$help" />
    @endif

    @if($type === 'textarea')
        <textarea
            id="{{ $inputId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            {{ $attributes->class([$inputClasses, 'border-red-500' => $errors->has($name)]) }}
        >{{ old($name, $value ?? '') }}</textarea>
    @elseif($type === 'select')
        <select
            id="{{ $inputId }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) disabled @endif
            {{ $attributes->class([$inputClasses, 'border-red-500' => $errors->has($name)]) }}
        >
            {{ $slot }}
        </select>
    @else
        <input
            type="{{ $type }}"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ old($name, $value ?? '') }}"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($min !== null) min="{{ $min }}" @endif
            @if($max !== null) max="{{ $max }}" @endif
            @if($step !== null) step="{{ $step }}" @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            {{ $attributes->class([$inputClasses, 'border-red-500' => $errors->has($name)]) }}
        >
    @endif

    @error($name)
        <div class="text-red-600 text-sm flex items-center gap-1">
            <i class="fas fa-exclamation-circle"></i>{{ $message }}
        </div>
    @enderror

    @if($help_text)
        <small class="text-gray-500 text-sm block">{{ $help_text }}</small>
    @endif
</div>
