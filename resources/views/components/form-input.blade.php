
@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="form-group">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        class="form-control @error($name) is-invalid @enderror"
        {{ $attributes }}
    >

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
