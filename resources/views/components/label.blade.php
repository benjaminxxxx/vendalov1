@props(['value'])

<label {{ $attributes->merge(['class' => 'text-left mb-2 text-sm font-medium text-gray-900 dark:text-white']) }}>
    {{ $value ?? $slot }}
</label>
