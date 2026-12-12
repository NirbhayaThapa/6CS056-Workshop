
@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

{{-- Course Name --}}
<x-form-input
    name="name"
    label="Name"
    :value="old('name', $course->name)"
/>

{{-- Course Description --}}
<x-form-textarea
    name="description"
    label="Description"
    :value="old('description', $course->description)"
/>

{{-- Course Duration --}}
<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="old('duration', $course->duration)"
/>

{{-- Course Fee --}}
<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="old('fee', $course->fee)"
/>

{{-- Course Difficulty --}}
<div class="form-group">
    <label for="difficulty">Difficulty</label>

    <select id="difficulty" name="difficulty">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option
                value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)
            >
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

{{-- Course Active Status --}}
<div class="form-group checkbox">

    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        @checked((bool) old('is_active', $course->is_active))
    >

    <label for="is_active">Active</label>

</div>
