@props(['title', 'subtitle', 'image' => null])

<section class="relative h-[90vh] flex items-center overflow-hidden bg-panache-black">
    @if($image)
        <div class="absolute inset-0 z-0">
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-r from-panache-black via-panache-black/40 to-transparent"></div>
        </div>
    @else
        <div class="absolute inset-0 z-0 bg-[url('https://images.unsplash.com/photo-1492724441997-5dc865305da7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')] bg-cover bg-center opacity-40"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-panache-black via-panache-black/60 to-transparent"></div>
    @endif

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="max-w-3xl">
            <h1 class="text-5xl md:text-7xl font-display font-bold text-white mb-6 leading-tight animate-fade-in-up">
                {{ $title }}
            </h1>
            <p class="text-xl text-gray-300 mb-10 leading-relaxed animate-fade-in-up delay-100">
                {{ $subtitle }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up delay-200">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent rounded-full text-base font-medium text-white bg-panache-gold hover:bg-white hover:text-panache-black transition-all duration-300 shadow-lg shadow-panache-gold/20">
                    Explore Models
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-white/30 rounded-full text-base font-medium text-white hover:bg-white/10 backdrop-blur-sm transition-all duration-300">
                    Our Story
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fade-in-up 1s ease-out forwards;
    }
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
</style>
