<h3 {{ $attributes->merge([
    'class' => 'text-gray-800 font-semibold text-xl',
]) }}>
    {{$slot??$value}}
</h3>