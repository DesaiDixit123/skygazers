@extends('layouts.app')

@section('title', 'About Us | PANACHE Talents')

@section('content')
    <x-hero 
        title="Our Story" 
        subtitle="Seasoned professionals and experts dedicated to providing top-notch modeling services in Mumbai." 
    />

    <!-- Mission Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-panache-gold font-bold tracking-widest uppercase text-sm mb-4 block">Our Commitment</span>
                    <h2 class="text-3xl md:text-5xl font-display font-bold text-panache-black mb-8 leading-tight">Empowering Aspiring Talent Since 2014</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Panache boasts extensive experience in the field of modeling, making us one of the most trusted modeling agencies in Mumbai. We offer a diverse range of modeling services, including male modeling, female modeling, kids modeling, and fashion events.
                    </p>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Our commitment is to continually enhance our services, striving to offer the best possible support to our models. We aim to meet the evolving needs and requirements of the fashion industry.
                    </p>
                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <span class="text-4xl font-bold font-display text-panache-black block mb-2">500+</span>
                            <span class="text-gray-500 text-sm">Models Represented</span>
                        </div>
                        <div>
                            <span class="text-4xl font-bold font-display text-panache-black block mb-2">120+</span>
                            <span class="text-gray-500 text-sm">Brand Partners</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1558222218-b7b54eede3f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Our Team" class="rounded-2xl shadow-2xl">
                    <div class="absolute -bottom-10 -right-10 bg-panache-gold p-8 rounded-2xl hidden md:block">
                        <i data-lucide="award" class="h-12 w-12 text-panache-black mb-4"></i>
                        <h4 class="text-panache-black font-bold">Industry Excellence</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-display font-bold mb-16">Why We Stand Out</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="bg-white p-10 rounded-2xl shadow-sm">
                    <div class="w-16 h-16 bg-panache-black text-white rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="shield-check" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Trust & Reliability</h3>
                    <p class="text-gray-600">We are one of the most trusted modeling agencies in Mumbai, known for our professional approach and прозрачность.</p>
                </div>
                <div class="bg-white p-10 rounded-2xl shadow-sm">
                    <div class="w-16 h-16 bg-panache-black text-white rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="trending-up" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Skill Enhancement</h3>
                    <p class="text-gray-600">We provide models with guidance and training to prepare them for various occasions and fashion shows.</p>
                </div>
                <div class="bg-white p-10 rounded-2xl shadow-sm">
                    <div class="w-16 h-16 bg-panache-black text-white rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="globe" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Global Reach</h3>
                    <p class="text-gray-600">Our agency connects models with reputed, famous brands and designers from across the globe.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
