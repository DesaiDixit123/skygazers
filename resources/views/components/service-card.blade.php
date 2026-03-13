@props(['title', 'description', 'icon'])

<div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group">
    <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center mb-6 border border-gray-100 group-hover:bg-panache-gold group-hover:text-white transition-colors duration-300">
        <i data-lucide="{{ $icon }}" class="h-7 w-7"></i>
    </div>
    <h3 class="text-xl font-bold mb-4 text-panache-black">{{ $title }}</h3>
    <p class="text-gray-600 leading-relaxed text-sm">
        {{ $description }}
    </p>
</div>
