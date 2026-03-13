@extends('layouts.app')

@section('title', 'Modeling Agency in Mumbai | PANACHE Talents')

@section('content')
    <x-hero 
        title="Elevate Your Glamour Quotient" 
        subtitle="Panache boasts extensive experience in the field of modeling, making us one of the most trusted modeling agencies in Mumbai." 
    />

    <!-- Welcome Section -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 relative">
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl skew-y-1">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="About Panache" class="w-full h-[600px] object-cover">
                    </div>
                    <div class="absolute -bottom-8 -right-8 w-64 h-64 bg-panache-gold/10 rounded-full -z-10 blur-3xl"></div>
                    <div class="absolute -top-8 -left-8 w-64 h-64 bg-panache-gold/5 rounded-full -z-10 blur-3xl"></div>
                </div>
                <div class="lg:w-1/2">
                    <span class="inline-block py-1 px-4 rounded-full bg-panache-gold/10 text-panache-gold text-sm font-bold tracking-widest uppercase mb-6">Welcome to Panache</span>
                    <h2 class="text-4xl md:text-5xl font-display font-bold text-panache-black mb-8 leading-tight">
                        Best Modeling Agency in Mumbai
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6 text-lg">
                        We offer a diverse range of modeling services in the city, including male modeling, female modeling, kids modeling, modeling portfolios, advertisements, and fashion events.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-10">
                        Our agency also provides training for models to prepare them for various occasions and fashion shows. Whether you're a fresher or a beginner, our services and solutions cater to everyone.
                    </p>
                    <a href="{{ route('about') }}" class="group inline-flex items-center text-panache-black font-bold hover:text-panache-gold transition-colors">
                        Learn More About Us
                        <i data-lucide="arrow-right" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-5xl font-display font-bold mb-6">Our Expertise</h2>
                <div class="w-20 h-1.5 bg-panache-gold mx-auto mb-8 rounded-full"></div>
                <p class="text-gray-600">As seasoned professionals and experts in the industry, we are dedicated to providing our models with top-notch services and a remarkable experience.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <x-service-card 
                    icon="users" 
                    title="Model Placement" 
                    description="We connect our models with top brands, production houses, and fashion industry leaders globally."
                />
                <x-service-card 
                    icon="camera" 
                    title="Portfolio Shoots" 
                    description="Professional photo shoots designed to highlight your versatility and unique features for potential clients."
                />
                <x-service-card 
                    icon="star" 
                    title="Talent Management" 
                    description="Comprehensive career guidance, branding, and management for actors, models, and influencers."
                />
            </div>
        </div>
    </section>

    <!-- Featured Models -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:row justify-between items-end mb-16 gap-8 text-center md:text-left">
                <div class="max-w-lg">
                    <h2 class="text-3xl md:text-5xl font-display font-bold mb-4">Our Talent</h2>
                    <p class="text-gray-600">Meet some of the faces that represent the excellence and diversity of Panache Talents.</p>
                </div>
                <a href="#" class="px-8 py-3 border-2 border-panache-black rounded-full font-bold hover:bg-panache-black hover:text-white transition-all duration-300">
                    View All Models
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                @php
                    $models = [
                        ['name' => 'Apeksha', 'type' => 'Female', 'img' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                        ['name' => 'Aagaz', 'type' => 'Male', 'img' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                        ['name' => 'Abhishek', 'type' => 'Male', 'img' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                        ['name' => 'Jayati', 'type' => 'Female', 'img' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                    ];
                @endphp
                @foreach($models as $model)
                    <div class="group relative overflow-hidden rounded-2xl aspect-[3/4]">
                        <img src="{{ $model['img'] }}" alt="{{ $model['name'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-panache-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                            <span class="text-panache-gold text-xs font-bold uppercase tracking-widest mb-1">{{ $model['type'] }}</span>
                            <h4 class="text-white text-xl font-bold">{{ $model['name'] }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Brands -->
    <section class="py-20 bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h4 class="text-center text-sm font-bold text-gray-400 uppercase tracking-[0.2em] mb-12">Brands We've Collaborated With</h4>
            <div class="flex flex-wrap justify-center items-center gap-12 md:gap-20 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                <span class="text-2xl font-bold font-display italic">L'Oréal</span>
                <span class="text-2xl font-bold font-display tracking-widest uppercase">ZARA</span>
                <span class="text-2xl font-bold font-display">VOGUE</span>
                <span class="text-2xl font-bold font-display tracking-tighter">GUCCI</span>
                <span class="text-2xl font-bold font-display italic">Lakmé</span>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-24 bg-panache-black text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-display font-bold mb-8 leading-tight">Why Choose Scaling Success with Panache?</h2>
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div class="w-12 h-12 shrink-0 bg-panache-gold rounded-full flex items-center justify-center text-panache-black">
                                <i data-lucide="check" class="h-6 w-6"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Skill Development</h4>
                                <p class="text-gray-400">We focus on essential features and functions to assist models including skill development and personality maintenance.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="w-12 h-12 shrink-0 bg-panache-gold rounded-full flex items-center justify-center text-panache-black">
                                <i data-lucide="check" class="h-6 w-6"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Global Network</h4>
                                <p class="text-gray-400">Our agency connects models with reputed and famous brands, helping them establish valuable contacts and prospects.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="w-12 h-12 shrink-0 bg-panache-gold rounded-full flex items-center justify-center text-panache-black">
                                <i data-lucide="check" class="h-6 w-6"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Expert Guidance</h4>
                                <p class="text-gray-400">Our professionals stay updated on latest trends, grooming models with new styles and knowledge.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="rounded-2xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1488161628813-244aa2f8ceee?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Modeling Career" class="w-full h-[500px] object-cover">
                    </div>
                    <div class="absolute -top-10 -left-10 bg-panache-gold text-panache-black p-8 rounded-2xl hidden md:block">
                        <span class="text-5xl font-bold block mb-1">10+</span>
                        <span class="text-sm font-bold uppercase tracking-widest">Years of<br>Excellence</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-panache-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-display font-bold text-panache-black mb-6">Ready to Start Your Journey?</h2>
            <p class="text-xl text-panache-black/80 mb-10 max-w-2xl mx-auto">We are always on the lookout for new talent and fresh faces. Join the most prestigious modeling agency in Mumbai.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-10 py-4 border-2 border-panache-black rounded-full text-lg font-bold text-panache-black hover:bg-panache-black hover:text-white transition-all duration-300">
                Apply Now
            </a>
        </div>
    </section>
@endsection
