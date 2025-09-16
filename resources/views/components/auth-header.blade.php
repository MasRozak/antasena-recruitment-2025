@props([
    'title',
    'description',
])

<div class="text-center mb-6">
    <h2 class="text-2xl font-bold text-white mb-2">{{ $title }}</h2>
    <p class="text-gray-300 leading-relaxed">{{ $description }}</p>
</div>
