@props(['value'])

<!-- Enhanced black and white label styling -->
<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-black mb-2']) }}>
    {{ $value ?? $slot }}
</label>
