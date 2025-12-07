<h2 {{ $attributes->merge([
    'class' => 'text-lg font-bold flex items-center',
]) }}>
    {{$slot??$value}}
</h2>