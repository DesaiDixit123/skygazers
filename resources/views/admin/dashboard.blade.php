<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Panache Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased text-panache-black flex">
    
    <!-- Sidebar -->
    <aside class="w-64 h-screen bg-white border-r border-gray-100 flex-col hidden lg:flex">
        <div class="p-8">
            <span class="text-2xl font-display font-bold">PANACHE<span class="text-panache-gold">Admin</span></span>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 bg-panache-gold/10 text-panache-gold rounded-xl font-bold">
                <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl transition-colors">
                <i data-lucide="users" class="h-5 w-5"></i>
                Models
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl transition-colors">
                <i data-lucide="briefcase" class="h-5 w-5"></i>
                Inquiries
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl transition-colors">
                <i data-lucide="settings" class="h-5 w-5"></i>
                Settings
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                <i data-lucide="log-out" class="h-5 w-5"></i>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-20 flex items-center justify-between px-8 sticky top-0 z-10">
            <h1 class="text-xl font-bold">Admin Dashboard</h1>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold">Admin User</p>
                    <p class="text-xs text-gray-400">Super Admin</p>
                </div>
                <div class="w-10 h-10 bg-panache-gold rounded-full flex items-center justify-center font-bold">A</div>
            </div>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-3xl border border-gray-100 p-24 text-center">
                <div class="w-20 h-20 bg-panache-gray rounded-full flex items-center justify-center mx-auto mb-8">
                    <i data-lucide="cog" class="h-10 w-10 text-gray-400 animate-spin-slow"></i>
                </div>
                <h2 class="text-3xl font-display font-bold mb-4">Admin Dashboard – Under Development</h2>
                <p class="text-gray-500 max-w-md mx-auto">We're building something great. This area will soon contain all your management tools for models, inquiries and more.</p>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
      lucide.createIcons();
    </script>
    <style>
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 8s linear infinite;
        }
    </style>
</body>
</html>
