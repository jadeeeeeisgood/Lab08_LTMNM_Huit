@props(['label' => '', 'name', 'type' => 'text', 'value' => null])

<div class="form-group">
    @if($label)
        <label for="{{ $name }}">{{ $label }}</label>
    @endif
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'form-control']) }}>
    @error($name)
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>