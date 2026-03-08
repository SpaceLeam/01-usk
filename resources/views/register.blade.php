<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — MotoVortex</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #000000;
        }
        .font-orbitron { font-family: 'Orbitron', sans-serif; }
        .glass-card {
            background: rgba(17, 17, 17, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 23, 68, 0.15);
        }
        .btn-neon {
            background: #B91C1C;
            box-shadow: 0 0 15px rgba(185,28,28,0.2), inset 0 0 15px rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        .btn-neon:hover {
            box-shadow: 0 0 30px rgba(185,28,28,0.3), 0 0 60px rgba(185,28,28,0.1);
            transform: translateY(-2px);
        }
        .input-neon:focus {
            border-color: #B91C1C;
            box-shadow: 0 0 0 2px rgba(185,28,28,0.1);
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 5px rgba(185,28,28,0.2); }
            50% { box-shadow: 0 0 20px rgba(185,28,28,0.2); }
        }
        .pulse-glow { animation: pulse-glow 3s infinite; }
    </style>
</head>
<body class="text-white min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full space-y-8">
        <!-- Logo -->
        <div class="text-center">
            <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-xl mx-auto flex items-center justify-center mb-4 pulse-glow">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L4 7v10l8 5 8-5V7l-8-5zm0 2.18l6 3.75v7.14l-6 3.75-6-3.75V7.93l6-3.75z"/>
                    <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm0 6a2 2 0 110-4 2 2 0 010 4z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-orbitron font-black tracking-wider">MOTO<span class="text-red-500">VORTEX</span></h1>
        </div>

        <!-- Form Card -->
        <div class="glass-card rounded-3xl p-8 shadow-2xl relative overflow-hidden">
            <div class="mb-8">
                <h2 class="text-2xl font-bold">Buat Akun</h2>
                <p class="text-gray-400 text-sm mt-1">Bergabunglah untuk upgrade motor Anda.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-500/10 border border-red-500/50 rounded-xl p-4">
                    <ul class="list-disc list-inside text-xs text-red-400 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.action') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required 
                        class="input-neon w-full px-4 py-3 bg-black/50 border border-red-900/20 rounded-xl focus:outline-none transition text-white placeholder-gray-600"
                        placeholder="Masukkan username">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                        class="input-neon w-full px-4 py-3 bg-black/50 border border-red-900/20 rounded-xl focus:outline-none transition text-white placeholder-gray-600"
                        placeholder="name@example.com">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" required 
                        class="input-neon w-full px-4 py-3 bg-black/50 border border-red-900/20 rounded-xl focus:outline-none transition text-white placeholder-gray-600"
                        placeholder="••••••••">
                    <p class="mt-2 text-[10px] text-gray-600 italic">Minimal 8 karakter.</p>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 btn-neon text-white rounded-xl font-bold">
                        🏍️ Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-red-900/20 text-center text-sm text-gray-400">
                Sudah punya akun? <a href="/admin/login" class="text-red-400 font-semibold hover:underline">Masuk</a>
            </div>
        </div>

        <div class="text-center">
            <a href="/" class="text-sm text-gray-600 hover:text-red-400 transition">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>
