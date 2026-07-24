@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'readonly' => false, 'step' => null, 'min' => null, 'placeholder' => null, 'autofocus' => false])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           value="{{ old($name, $value) }}"
           {{ $required ? 'required' : '' }}
           {{ $readonly ? 'readonly' : '' }}
           {{ $autofocus ? 'autofocus' : '' }}
           @if($step) step="{{ $step }}" @endif
           @if($min !== null) min="{{ $min }}" @endif
           @if($placeholder) placeholder="{{ $placeholder }}" @endif>
    @error($name)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
