<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Saldo — MotoVortex</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-orbitron { font-family: 'Orbitron', sans-serif; }
        :root { --neon-red: #B91C1C; --neon-red-glow: rgba(185,28,28,0.2); }
        .loading-bar {
            position: fixed; top: 0; left: 0; width: 100%; height: 3px;
            background: linear-gradient(90deg, transparent, var(--neon-red), transparent);
            animation: loading 2s ease-in-out infinite; z-index: 9999;
        }
        @keyframes loading { 0%, 100% { transform: translateX(-100%); } 50% { transform: translateX(100%); } }
        .btn-neon {
            background: var(--neon-red);
            box-shadow: 0 0 15px var(--neon-red-glow); transition: all 0.3s ease;
        }
        .btn-neon:hover { box-shadow: 0 0 30px var(--neon-red-glow); transform: translateY(-2px); }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 5px var(--neon-red-glow); }
            50% { box-shadow: 0 0 20px var(--neon-red-glow); }
        }
        .pulse-glow { animation: pulse-glow 3s infinite; }
        .input-neon:focus { border-color: var(--neon-red); box-shadow: 0 0 0 2px rgba(255,23,68,0.2); }
    </style>
</head>
<body class="bg-black text-white min-h-screen">
    <div class="loading-bar"></div>

    <nav class="border-b border-red-900/30 bg-black/80 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="/" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center pulse-glow">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L4 7v10l8 5 8-5V7l-8-5zm0 2.18l6 3.75v7.14l-6 3.75-6-3.75V7.93l6-3.75z"/>
                            <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm0 6a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-orbitron font-bold tracking-wider">MOTO<span class="text-red-500">VORTEX</span></span>
                </a>
                <div class="flex items-center gap-4">
                    @auth
                        <span class="text-gray-400">Saldo: <span class="text-red-400 font-bold font-orbitron text-sm">Rp {{ number_format(auth()->user()->saldo, 0, ',', '.') }}</span></span>
                        <a href="/admin" class="px-4 py-2 btn-neon text-white rounded-lg text-sm font-semibold">Dashboard</a>
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button class="px-4 py-2 border border-red-900/30 rounded-lg hover:bg-gray-900 transition text-sm">Logout</button>
                        </form>
                    @else
                        <a href="/admin/login" class="px-4 py-2 border border-red-900/30 rounded-lg hover:bg-gray-900 transition text-sm">Login</a>
                        <a href="/register" class="px-4 py-2 btn-neon text-white rounded-lg text-sm font-semibold">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 py-12">
        <div class="bg-gray-900/50 border border-red-900/20 rounded-2xl p-8">
            <h1 class="text-3xl font-orbitron font-bold mb-2">💰 <span class="text-red-500">Top-up</span> Saldo</h1>
            <p class="text-gray-400 mb-8">Top-up saldo MotoVortex Anda dengan mudah</p>

            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/deposit" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium mb-2">Jumlah Deposit</label>
                    <input 
                        type="number" 
                        name="jumlah" 
                        min="10000" 
                        max="10000000" 
                        step="1000"
                        required
                        class="input-neon w-full px-4 py-3 bg-black border border-red-900/20 rounded-lg focus:outline-none text-white"
                        placeholder="Masukkan jumlah (min. Rp 10.000)">
                </div>

                <div class="bg-black/30 border border-red-900/15 rounded-lg p-4">
                    <p class="text-sm text-gray-400">
                        <span class="text-red-400">ℹ️ Sandbox Mode:</span> Deposit akan langsung masuk antrian. Min: Rp 10.000, Max: Rp 10.000.000
                    </p>
                </div>

                <button 
                    type="submit" 
                    class="w-full btn-neon text-white font-bold py-3 px-4 rounded-lg">
                    ⚡ Top-up Sekarang
                </button>

                <a href="/" class="block text-center text-gray-400 hover:text-red-400 transition">
                    ← Kembali ke Homepage
                </a>
            </form>
        </div>

        <div class="mt-8 text-center text-gray-600 text-sm">
            <p class="font-orbitron text-xs">MOTO<span class="text-red-500">VORTEX</span> © 2026</p>
        </div>
    </main>
</body>
</html>
