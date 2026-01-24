<label for="{{ $name ?? '' }}" class="form-label">
    {{ $label ?? ucfirst($name ?? '') }}
    @if($required ?? false)
        <span class="text-danger">*</span>
    @endif
    @if($help ?? false)
        <span class="badge bg-info ms-2" title="{{ $help }}">
            <i class="fas fa-question-circle"></i>
        </span>
    @endif
</label>
