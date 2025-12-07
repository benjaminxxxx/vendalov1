@props([
    'tag' => 'h1',
    'size' => 'text-3xl',   // Puedes usar: text-2xl, text-3xl, text-4xl, etc.
    'weight' => 'font-light',
    'tracking' => 'tracking-tight',
    'color' => 'text-foreground'
])

<{{ $tag }} {{ $attributes->merge([
    'class' => "$size $weight $tracking $color"
]) }}>
    {{ $slot }}
</{{ $tag }}>
