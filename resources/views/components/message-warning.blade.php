<div {{ $attributes->merge([
    'class' => 'text-center text-yellow-600 bg-yellow-50 p-4 rounded-lg dark:bg-amber-600 dark:text-yellow-100',
]) }}>
   {{ $value ?? $slot}}
</div>