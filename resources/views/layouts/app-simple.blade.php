<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EcoPoint - Test Layout</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <nav class="bg-green-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-white text-xl font-bold">
                        EcoPoint
                    </a>
                </div>
                
                @auth
                <div class="flex items-center space-x-4">
                    @if(auth()->user()->role === 'nasabah')
                        <a href="{{ route('transactions.index') }}" class="text-white hover:bg-green-700 px-3 py-2 rounded">
                            Transaksi Baru
                        </a>
                    @else
                        <a href="{{ route('transactions.index') }}" class="text-white hover:bg-green-700 px-3 py-2 rounded">
                            Transaksi
                        </a>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white hover:bg-green-700 px-3 py-2 rounded">
                            Logout
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>
</body>
</html>
