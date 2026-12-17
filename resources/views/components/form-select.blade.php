
@props(['name', 'label', 'value' => ''])

<div class="form-group">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control @error($name) is-invalid @enderror"
        {{ $attributes }}
    >
        {{ $slot }}
    </select>

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
