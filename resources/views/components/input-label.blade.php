@props(['value'])

<label {{ $attributes->merge(['class' => 'standard-label-data-1']) }}>
    {{ $value ?? $slot }}
</label>
