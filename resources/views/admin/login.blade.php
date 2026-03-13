<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Panache Talents</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-panache-gray h-screen flex items-center justify-center font-sans antialiased">
    <div class="max-w-md w-full px-8 pb-12 pt-16 bg-white rounded-3xl shadow-xl border border-gray-100">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-display font-bold text-panache-black">PANACHE<span class="text-panache-gold">Admin</span></h1>
            <p class="text-gray-500 mt-2">Welcome back! Please enter your details.</p>
        </div>

        <form action="#" method="GET" class="space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Email Address</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <i data-lucide="mail" class="h-5 w-5"></i>
                    </span>
                    <input type="email" placeholder="admin@panachetalents.com" class="w-full pl-12 pr-6 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all">
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Password</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <i data-lucide="lock" class="h-5 w-5"></i>
                    </span>
                    <input type="password" placeholder="••••••••" class="w-full pl-12 pr-6 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all">
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox" class="rounded border-gray-300 text-panache-gold focus:ring-panache-gold">
                    <span class="text-gray-600">Remember me</span>
                </label>
                <a href="#" class="text-panache-gold font-bold">Forgot password?</a>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="w-full inline-flex items-center justify-center py-4 px-6 bg-panache-black text-white rounded-xl font-bold hover:bg-panache-gold hover:text-panache-black transition-all shadow-lg mt-4">
                Sign In
            </a>
        </form>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
      lucide.createIcons();
    </script>
</body>
</html>
