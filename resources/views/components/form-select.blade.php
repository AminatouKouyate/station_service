@props(['name', 'label', 'options', 'value' => null, 'required' => false, 'placeholder' => '-- Sélectionner --', 'optionValue' => 'id', 'optionLabel' => 'nom'])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <select name="{{ $name }}" id="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror"
            {{ $required ? 'required' : '' }}>
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $key => $option)
            @if(is_object($option))
                <option value="{{ $option->{$optionValue} }}" {{ old($name, $value) == $option->{$optionValue} ? 'selected' : '' }}>
                    {{ $option->{$optionLabel} }}
                </option>
            @else
                <option value="{{ $key }}" {{ old($name, $value) == $key ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endif
        @endforeach
    </select>
    @error($name)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
