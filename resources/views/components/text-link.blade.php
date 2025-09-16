<a
    {{ $attributes->merge(['class' => 'text-indigo-600 hover:text-indigo-800 underline decoration-indigo-300 underline-offset-2 transition-colors duration-200']) }}
    wire:navigate
>
    {{ $slot }}
</a>
