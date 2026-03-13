<footer class="bg-panache-black text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="col-span-1 md:col-span-1">
                <a href="{{ route('home') }}" class="text-2xl font-display font-bold tracking-tighter text-white mb-6 block">
                    PANACHE<span class="text-panache-gold">Talents</span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed">
                    One of the most trusted modeling agencies in Mumbai, connecting models with reputed brands and providing top-notch career opportunities.
                </p>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-6">Quick Links</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-panache-gold transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-panache-gold transition-colors">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-panache-gold transition-colors">Services</a></li>
                    <li><a href="{{ route('clients') }}" class="hover:text-panache-gold transition-colors">Clients</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-6">Talents</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-panache-gold transition-colors">Female Models</a></li>
                    <li><a href="#" class="hover:text-panache-gold transition-colors">Male Models</a></li>
                    <li><a href="#" class="hover:text-panache-gold transition-colors">International Models</a></li>
                    <li><a href="#" class="hover:text-panache-gold transition-colors">Actors</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-6">Contact Us</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li class="flex items-start">
                        <i data-lucide="map-pin" class="h-5 w-5 mr-3 text-panache-gold shrink-0"></i>
                        <span>Goregaon West, Mumbai</span>
                    </li>
                    <li class="flex items-center">
                        <i data-lucide="phone" class="h-5 w-5 mr-3 text-panache-gold shrink-0"></i>
                        <span>+91 9004672311</span>
                    </li>
                    <li class="flex items-center">
                        <i data-lucide="mail" class="h-5 w-5 mr-3 text-panache-gold shrink-0"></i>
                        <span>info@panachetalents.com</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-8 flex flex-col md:row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} PANACHE Talents. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-panache-gold transition-colors"><i data-lucide="instagram" class="h-5 w-5"></i></a>
                <a href="#" class="hover:text-panache-gold transition-colors"><i data-lucide="facebook" class="h-5 w-5"></i></a>
                <a href="#" class="hover:text-panache-gold transition-colors"><i data-lucide="linkedin" class="h-5 w-5"></i></a>
            </div>
        </div>
    </div>
</footer>
