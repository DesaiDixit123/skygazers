@extends('layouts.app')

@section('title', 'Our Clients | PANACHE Talents')

@section('content')
    <x-hero 
        title="Our Clients" 
        subtitle="Proudly collaborating with world-renowned brands and fashion houses." 
    />

    <!-- Brand Grid -->
    <section class="py-24 bg-white text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-display font-bold mb-16">Brands That Trust Us</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-0.5 bg-gray-100 rounded-3xl overflow-hidden border border-gray-100">
                @php
                    $brands = [
                        ['name' => 'L\'Oréal', 'font' => 'font-display italic'],
                        ['name' => 'ZARA', 'font' => 'font-display tracking-widest uppercase'],
                        ['name' => 'VOGUE', 'font' => 'font-display'],
                        ['name' => 'GUCCI', 'font' => 'font-display tracking-tighter'],
                        ['name' => 'Lakmé', 'font' => 'font-display italic'],
                        ['name' => 'CHANEL', 'font' => 'font-display tracking-[0.3em]'],
                        ['name' => 'NIKE', 'font' => 'font-sans italic font-black uppercase'],
                        ['name' => 'ADIDAS', 'font' => 'font-sans font-black uppercase'],
                        ['name' => 'DIOR', 'font' => 'font-display uppercase'],
                        ['name' => 'PRADA', 'font' => 'font-display tracking-[0.2em]'],
                    ];
                @endphp
                @foreach($brands as $brand)
                    <div class="bg-white py-16 flex items-center justify-center grayscale hover:grayscale-0 transition-all duration-300">
                        <span class="text-2xl md:text-3xl font-bold text-gray-500 hover:text-panache-black transition-colors {{ $brand['font'] ?? '' }}">
                            {{ $brand['name'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Collaboration Section -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <div class="lg:w-1/2 order-2 lg:order-1">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1544441893-675973e31985?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Photoshoot Collaboration" class="rounded-2xl shadow-xl">
                        <div class="absolute -top-6 -left-6 w-32 h-32 bg-panache-gold rounded-full opacity-20 blur-2xl"></div>
                    </div>
                </div>
                <div class="lg:w-1/2 order-1 lg:order-2">
                    <h2 class="text-4xl font-display font-bold mb-8">Connecting Brands with Iconic Talent</h2>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Our agency connects models with reputed and famous brands, helping them establish valuable contacts and prospects. We offer a platform based on individual skills and talents, ensuring models are noticed by brands and receive work opportunities aligned with their abilities.
                    </p>
                    <p class="text-gray-600 mb-10 leading-relaxed">
                        As specialists in the modeling and fashion industry, we understand the specific services required for models and beginners. We provide models with new opportunities to build their future.
                    </p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-3 bg-panache-black text-white rounded-full font-bold hover:bg-panache-gold hover:text-panache-black transition-all">
                        Work with us
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
