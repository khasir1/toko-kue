<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sweet Cake</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#FFF5F0', 100: '#FFE5D5', 500: '#D48C66', 600: '#B8734F', 700: '#9C5A3A', 900: '#4A2C17' },
                        secondary: { 50: '#FDF8F5', 100: '#F5EBE5', 200: '#E8D5C5' },
                        accent: { 400: '#FFB380', 500: '#FF9550' },
                        success: { 50: '#F0FDF4', 500: '#22C55E', 600: '#16A34A' },
                        danger: { 50: '#FEF2F2', 500: '#EF4444', 600: '#DC2626' },
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover { transform: translateX(4px); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="bg-secondary-50 font-sans text-primary-900 flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-primary-900 text-white flex flex-col shadow-xl fixed h-full z-50">
        <!-- Logo -->
        <div class="h-20 flex items-center justify-center border-b border-primary-700 bg-primary-900">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-accent-500 rounded-lg flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-cake-candles text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-wide">SWEET CAKE</h1>
                    <p class="text-xs text-primary-200">Admin Panel</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-6 space-y-1">
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : 'text-primary-100 hover:bg-primary-800' }}">
                <i class="fa-solid fa-chart-pie w-6 text-center"></i>
                <span class="ml-3 font-medium">Dashboard</span>
            </a>
            
            <a href="{{ route('products.index') }}" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : 'text-primary-100 hover:bg-primary-800' }}">
                <i class="fa-solid fa-box-open w-6 text-center"></i>
                <span class="ml-3 font-medium">Produk Kue</span>
            </a>

            <a href="{{ route('categories.index') }}" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('categories.*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : 'text-primary-100 hover:bg-primary-800' }}">
                <i class="fa-solid fa-tags w-6 text-center"></i>
                <span class="ml-3 font-medium">Kategori</span>
            </a>

            <a href="{{ route('sales.index') }}" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition {{ request()->routeIs('sales.*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : 'text-primary-100 hover:bg-primary-800' }}">
                <i class="fa-solid fa-cash-register w-6 text-center"></i>
                <span class="ml-3 font-medium">Penjualan</span>
            </a>
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-primary-700 bg-primary-800">
            <div class="flex items-center mb-4 p-3 bg-primary-700/50 rounded-xl">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center font-bold text-white shadow-md">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="ml-3">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-primary-300">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 bg-danger-600 hover:bg-danger-500 rounded-xl transition text-sm font-medium shadow-md">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 ml-64 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="h-16 bg-white shadow-soft flex items-center justify-between px-8 sticky top-0 z-40">
            <h2 class="text-xl font-semibold text-primary-900">@yield('page-title', 'Dashboard')</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">{{ now()->format('d F Y') }}</span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-8">
            @if(session('success'))
                <div class="mb-6 bg-success-50 border-l-4 border-success-500 text-success-600 p-4 rounded-xl shadow-sm flex items-center">
                    <i class="fa-solid fa-circle-check mr-3 text-xl"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-danger-50 border-l-4 border-danger-500 text-danger-600 p-4 rounded-xl shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>