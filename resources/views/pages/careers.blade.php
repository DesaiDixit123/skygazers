@extends('layouts.app')

@section('title', 'Careers | PANACHE Talents')

@section('content')
    <x-hero 
        title="Join Our Talent" 
        subtitle="Embark on an exciting journey in the world of glamour and fashion." 
    />

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-4xl font-display font-bold mb-6">Start Your Career</h2>
                <p class="text-gray-600 leading-relaxed">
                    The modelling industry is both glamorous and exciting, offering excellent opportunities for models and actors to develop a career and explore various prospects.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Why Join -->
                <div class="space-y-12">
                    <div class="flex gap-8">
                        <div class="w-16 h-16 shrink-0 bg-panache-gray rounded-2xl flex items-center justify-center">
                            <i data-lucide="briefcase" class="h-8 w-8 text-panache-gold"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-3">Endless Opportunities</h3>
                            <p class="text-gray-600">Explore various prospects in advertisements, films, TV, fashion events, and more.</p>
                        </div>
                    </div>
                    <div class="flex gap-8">
                        <div class="w-16 h-16 shrink-0 bg-panache-gray rounded-2xl flex items-center justify-center">
                            <i data-lucide="graduation-cap" class="h-8 w-8 text-panache-gold"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-3">Professional Training</h3>
                            <p class="text-gray-600">Receive expert guidance and grooming training to prepare you for the highest level of fashion events.</p>
                        </div>
                    </div>
                    <div class="flex gap-8">
                        <div class="w-16 h-16 shrink-0 bg-panache-gray rounded-2xl flex items-center justify-center">
                            <i data-lucide="users" class="h-8 w-8 text-panache-gold"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-3">Global Collaboration</h3>
                            <p class="text-gray-600">Get representated by a Top Modeling Agency and work with globally recognized brands.</p>
                        </div>
                    </div>
                </div>

                <!-- Application Info -->
                <div class="bg-gray-50 p-12 rounded-3xl border border-gray-100">
                    <h3 class="text-2xl font-bold mb-8">How to Apply?</h3>
                    <div class="space-y-6 mb-12">
                        <div class="relative pl-10">
                            <span class="absolute left-0 top-0 w-6 h-6 bg-panache-black text-white text-[10px] font-bold rounded-full flex items-center justify-center">01</span>
                            <p class="font-bold">Prepare Your Photos</p>
                            <p class="text-sm text-gray-500 mt-1">Include at least 3 clear, unedited shots (Face-on, Profile, Full-length).</p>
                        </div>
                        <div class="relative pl-10">
                            <span class="absolute left-0 top-0 w-6 h-6 bg-panache-black text-white text-[10px] font-bold rounded-full flex items-center justify-center">02</span>
                            <p class="font-bold">Provide Your Details</p>
                            <p class="text-sm text-gray-500 mt-1">Basic info, measurements, and any prior experience.</p>
                        </div>
                        <div class="relative pl-10">
                            <span class="absolute left-0 top-0 w-6 h-6 bg-panache-black text-white text-[10px] font-bold rounded-full flex items-center justify-center">03</span>
                            <p class="font-bold">Submit Application</p>
                            <p class="text-sm text-gray-500 mt-1">Send your details through our submission form or email.</p>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="w-full inline-flex items-center justify-center px-8 py-4 bg-panache-gold text-panache-black rounded-full font-bold hover:shadow-lg transition-all">
                        Go to Submission Form
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
