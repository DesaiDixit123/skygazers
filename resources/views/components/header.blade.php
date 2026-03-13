<header class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-gray-100" id="main-header">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4 md:justify-start md:space-x-10">
            <div class="flex justify-start lg:w-0 lg:flex-1">
                <a href="{{ route('home') }}" class="text-2xl font-display font-bold tracking-tighter text-panache-black">
                    PANACHE<span class="text-panache-gold">Talents</span>
                </a>
            </div>
            <div class="-mr-2 -my-2 md:hidden">
                <button type="button" class="bg-white rounded-md p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-panache-gold" aria-expanded="false" id="mobile-menu-button">
                    <span class="sr-only">Open menu</span>
                    <i data-lucide="menu"></i>
                </button>
            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-panache-gold transition-colors">Home</a>
                <div class="relative group">
                    <button type="button" class="text-gray-700 group bg-white rounded-md inline-flex items-center text-sm font-medium hover:text-panache-gold focus:outline-none transition-colors" aria-expanded="false">
                        <span>Models</span>
                        <i data-lucide="chevron-down" class="ml-1 h-4 w-4"></i>
                    </button>
                    <div class="absolute z-10 -ml-4 mt-3 transform px-2 w-48 sm:px-0 lg:ml-0 lg:left-1/2 lg:-translate-x-1/2 opacity-0 translate-y-1 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200">
                        <div class="rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 overflow-hidden">
                            <div class="relative grid gap-1 bg-white p-2">
                                <a href="#" class="p-2 flex items-start rounded-lg hover:bg-gray-50 text-sm text-gray-700">Female</a>
                                <a href="#" class="p-2 flex items-start rounded-lg hover:bg-gray-50 text-sm text-gray-700">Male</a>
                                <a href="#" class="p-2 flex items-start rounded-lg hover:bg-gray-50 text-sm text-gray-700">International</a>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('services') }}" class="text-sm font-medium text-gray-700 hover:text-panache-gold transition-colors">Services</a>
                <a href="{{ route('clients') }}" class="text-sm font-medium text-gray-700 hover:text-panache-gold transition-colors">Clients</a>
                <a href="{{ route('careers') }}" class="text-sm font-medium text-gray-700 hover:text-panache-gold transition-colors">Careers</a>
                <a href="{{ route('about') }}" class="text-sm font-medium text-gray-700 hover:text-panache-gold transition-colors">About</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium text-gray-700 hover:text-panache-gold transition-colors">Contact</a>
            </nav>
            <div class="hidden md:flex items-center justify-end md:flex-1 lg:w-0">
                <a href="{{ route('contact') }}" class="ml-8 inline-flex items-center justify-center px-6 py-2 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-panache-black hover:bg-panache-gold transition-all duration-300">
                    Get in touch
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="hidden fixed inset-0 z-50 md:hidden" id="mobile-menu">
        <div class="fixed inset-0 bg-black/50" aria-hidden="true"></div>
        <div class="fixed inset-y-0 right-0 max-w-xs w-full bg-white shadow-xl p-6 transition-transform transform translate-x-full" id="mobile-menu-container">
            <div class="flex items-center justify-between mb-8">
                <span class="text-xl font-display font-bold">PANACHE</span>
                <button type="button" class="text-gray-400 hover:text-gray-500" id="close-mobile-menu">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <nav class="space-y-4">
                <a href="{{ route('home') }}" class="block text-lg font-medium text-gray-900">Home</a>
                <a href="{{ route('about') }}" class="block text-lg font-medium text-gray-900">About</a>
                <a href="{{ route('services') }}" class="block text-lg font-medium text-gray-900">Services</a>
                <a href="{{ route('clients') }}" class="block text-lg font-medium text-gray-900">Clients</a>
                <a href="{{ route('careers') }}" class="block text-lg font-medium text-gray-900">Careers</a>
                <a href="{{ route('contact') }}" class="block text-lg font-medium text-gray-900">Contact</a>
            </nav>
        </div>
    </div>
</header>

<script>
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuContainer = document.getElementById('mobile-menu-container');
    const closeMobileMenu = document.getElementById('close-mobile-menu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.remove('hidden');
        setTimeout(() => {
            mobileMenuContainer.classList.remove('translate-x-full');
        }, 10);
    });

    closeMobileMenu.addEventListener('click', () => {
        mobileMenuContainer.classList.add('translate-x-full');
        setTimeout(() => {
            mobileMenu.classList.add('hidden');
        }, 300);
    });
</script>
