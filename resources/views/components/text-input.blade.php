@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'standard-input-data-1']) }}>
