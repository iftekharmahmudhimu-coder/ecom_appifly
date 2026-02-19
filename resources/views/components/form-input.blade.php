@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'hint' => null,
    'rows' => null,
])

@if ($type === 'textarea')
    <x-input
        :name="$name"
        :label="$label"
        type="textarea"
        :value="$value"
        :placeholder="$placeholder"
        :required="$required"
        :disabled="$disabled"
        :readonly="$readonly"
        :help_text="$hint"
        :rows="$rows ?? 4"
        {{ $attributes }}
    />
@elseif ($type === 'select')
    <x-input
        :name="$name"
        :label="$label"
        type="select"
        :required="$required"
        :disabled="$disabled"
        :readonly="$readonly"
        :help_text="$hint"
        {{ $attributes }}
    >
        {{ $slot }}
    </x-input>
@else
    <x-input
        :name="$name"
        :label="$label"
        :type="$type"
        :value="$value"
        :placeholder="$placeholder"
        :required="$required"
        :disabled="$disabled"
        :readonly="$readonly"
        :help_text="$hint"
        {{ $attributes }}
    />
@endif
