@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'textarea' => false])

<div>
    <label for="{{ $name }}" class="label">{{ $label }}@if ($required)<span class="text-rose-600"> *</span>@endif</label>

    @if ($textarea)
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" @required($required) {{ $attributes->merge(['class' => 'input']) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif @required($required) {{ $attributes->merge(['class' => 'input']) }}>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
    @enderror
</div>
