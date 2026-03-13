@extends('layouts.app')

@section('title', 'Our Services | PANACHE Talents')

@section('content')
    <x-hero 
        title="Our Services" 
        subtitle="Comprehensive solutions for models, actors, and brands in the fashion industry." 
    />

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <x-service-card 
                    icon="smile" 
                    title="Female Modeling" 
                    description="Representing a diverse range of female models for fashion, editorial, and commercial work."
                />
                <x-service-card 
                    icon="user" 
                    title="Male Modeling" 
                    description="Managing talented male models for high-fashion runways to local commercial advertisements."
                />
                <x-service-card 
                    icon="baby" 
                    title="Kids Modeling" 
                    description="Professional representation for young talent in television, print, and fashion shows."
                />
                <x-service-card 
                    icon="camera" 
                    title="Modeling Portfolios" 
                    description="Creating stunning portfolios with professional photographers to launch your modeling career."
                />
                <x-service-card 
                    icon="megaphone" 
                    title="Advertisements" 
                    description="Providing the perfect faces for national and international brand advertisement campaigns."
                />
                <x-service-card 
                    icon="zap" 
                    title="Fashion Events" 
                    description="Organizing and managing models for fashion shows, hair events, and makeup showcases."
                />
                <x-service-card 
                    icon="book-open" 
                    title="Model Training" 
                    description="Comprehensive grooming and training sessions to prepare aspiring models for the industry."
                />
                <x-service-card 
                    icon="heart" 
                    title="Influencer Management" 
                    description="Bridging the gap between creative influencers and brands for authentic collaborations."
                />
                <x-service-card 
                    icon="award" 
                    title="Celebrity Management" 
                    description="Handling professional engagements and endorsements for established celebrities."
                />
            </div>
        </div>
    </section>

    <!-- Detailed Service Highlight -->
    <section class="py-24 bg-panache-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2">
                    <h2 class="text-4xl font-display font-bold mb-8">Complete Talent Package</h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">
                        Reputed as the Top Modeling Agency in Mumbai, we offer comprehensive solutions and a complete package for career opportunities. Our support extends to providing guidance, training, and assistance in acquiring the best skills and knowledge.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3">
                            <i data-lucide="check-circle" class="text-panache-gold h-6 w-6"></i>
                            <span>Updated on latest fashion trends</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="check-circle" class="text-panache-gold h-6 w-6"></i>
                            <span>Renowned designers' assistance</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="check-circle" class="text-panache-gold h-6 w-6"></i>
                            <span>Professional grooming & makeover</span>
                        </li>
                    </ul>
                </div>
                <div class="lg:w-1/2 rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Modeling Services" class="w-full h-[500px] object-cover">
                </div>
            </div>
        </div>
    </section>
@endsection
