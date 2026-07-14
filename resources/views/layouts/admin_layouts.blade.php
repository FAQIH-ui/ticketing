<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#1e3a5f] shadow-lg flex flex-col fixed inset-y-0 left-0">
            <div class="p-6 flex items-center gap-3 border-b border-white/10">
                <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-white font-bold text-sm">
                    B
                </div>
                <span class="text-white font-bold text-lg tracking-tight">BengTix Admin</span>
            </div>

            <!-- Sidebar Menu -->
            <ul class="flex-1 px-4 py-6 space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs('dashboard') ? 'bg-white text-[#1e3a5f]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-5 h-5 mr-3 flex-shrink-0">
                            <path fill="currentColor" d="M6 19h3v-5q0-.425.288-.712T10 13h4q.425 0 .713.288T15 14v5h3v-9l-6-4.5L6 10zm-2 0v-9q0-.475.213-.9t.587-.7l6-4.5q.525-.4 1.2-.4t1.2.4l6 4.5q.375.275.588.7T20 10v9q0 .825-.588 1.413T18 21h-4q-.425 0-.712-.288T13 20v-5h-2v5q0 .425-.288.713T10 21H6q-.825 0-1.412-.587T4 19m8-6.75" />
                        </svg>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('categories.index') }}"
                       class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs('categories.*') ? 'bg-white text-[#1e3a5f]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-5 h-5 mr-3 flex-shrink-0">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 3a3 3 0 1 0 6 0a3 3 0 1 0-6 0" />
                        </svg>
                        Manajemen Kategori
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.events.index') }}"
                       class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs('admin.events.*') ? 'bg-white text-[#1e3a5f]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-5 h-5 mr-3 flex-shrink-0">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" />
                        </svg>
                        Manajemen Event
                    </a>
                </li>
            </ul>

            <!-- User Profile Section -->
            <div class="p-6 border-t border-white/10">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ auth()->user()->name[0] ?? 'A' }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                        <a href="{{ route('profile.edit') }}" class="text-xs text-slate-300 hover:text-white">
                            Profile
                        </a>
                        <span class="mx-1 text-slate-400">•</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-red-300 hover:text-red-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col ml-64">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b sticky top-0 z-10">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-xl font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('home') }}" class="text-sm font-medium text-[#1e3a5f] hover:text-[#16293f] flex items-center gap-1">
                                ← Kembali ke Home
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="p-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Success Toast Container -->
    @if(session('success'))
        <div id="successToast" class="fixed top-4 right-4 bg-[#1e3a5f] text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('successToast');
                if (toast) {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.3s';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3000);
        </script>
    @endif
</body>
</html>