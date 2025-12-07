<p {{ $attributes->merge([
    'class' => 'text-gray-500 text-sm mt-1',
]) }}>
    {{$slot??$value}}
</p>