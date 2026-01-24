<div class="space-y-2">
    <x-label :name="$name" :label="$label ?? ''" :required="$required ?? false" :help="$help ?? false" />
    
    <select 
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition @error($name) border-red-500 @enderror"
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        {{ $disabled ?? false ? 'disabled' : '' }}
        {{ $required ?? false ? 'required' : '' }}
        {{ $multiple ?? false ? 'multiple' : '' }}
        {{ $attributes }}
    >
        @if(!($multiple ?? false))
            <option value="">{{ $placeholder ?? '-- Select ' . ($label ?? ucfirst($name)) . ' --' }}</option>
        @endif
        
        @if($options ?? false)
            @foreach($options as $key => $option)
                @if(is_array($option))
                    <option value="{{ $option['value'] ?? $key }}" 
                        @if(in_array($option['value'] ?? $key, (array) old($name, $value ?? []))) selected @endif>
                        {{ $option['label'] ?? $option['text'] ?? $key }}
                    </option>
                @else
                    <option value="{{ $key }}" 
                        @if(in_array($key, (array) old($name, $value ?? []))) selected @endif>
                        {{ $option }}
                    </option>
                @endif
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>
    
    @error($name)
        <div class="text-red-600 text-sm flex items-center gap-1">
            <i class="fas fa-exclamation-circle"></i>{{ $message }}
        </div>
    @enderror
    
    @if($help_text ?? false)
        <small class="form-text text-muted d-block mt-1">{{ $help_text }}</small>
    @endif
</div>
