@blaze

@props([
    'container' => null,
])


@php
$classes = Flux::classes('[grid-area:main]')
    ->add('p-[20px]')                      
    ->add('flex flex-col flex-1 min-h-0')  
    ->add('h-[calc(100vh-40px)]')          
    ->add('[[data-flux-container]_&]:px-0')
    ->add($container ? 'mx-auto w-full [:where(&)]:max-w-7xl' : '');
@endphp

<div {{ $attributes->class($classes) }} data-flux-main>
    {{ $slot }}
</div>
