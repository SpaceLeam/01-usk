<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog — MotoVortex</title>
    <meta name="description" content="Katalog lengkap sparepart motor berkualitas di MotoVortex.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-orbitron { font-family: 'Orbitron', sans-serif; }
        :root {
            --neon-red: #B91C1C;
            --neon-red-glow: rgba(185,28,28,0.25);
        }
        .btn-neon {
            background: var(--neon-red);
            box-shadow: 0 0 15px var(--neon-red-glow), inset 0 0 15px rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        .btn-neon:hover {
            box-shadow: 0 0 30px var(--neon-red-glow), 0 0 60px rgba(255,23,68,0.2);
            transform: translateY(-2px);
        }
        .neon-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-red), transparent);
            box-shadow: 0 0 8px var(--neon-red-glow);
        }
        .pulse-glow { animation: pulse-glow 3s infinite; }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 5px var(--neon-red-glow); }
            50% { box-shadow: 0 0 20px var(--neon-red-glow); }
        }
    </style>
    @livewireStyles
</head>
<body class="bg-black text-white overflow-x-hidden">

    <!-- Alerts -->
    <div class="fixed top-20 right-4 z-[60] space-y-3 max-w-md w-full">
        @if(session('success'))
            <div id="success-alert" class="bg-green-500/10 border border-green-500 text-green-400 px-6 py-4 rounded-xl backdrop-blur-md flex items-center shadow-lg transform transition-all duration-500 ease-out translate-x-full">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="font-semibold text-sm">{{ session('success') }}</div>
                <button onclick="this.parentElement.remove()" class="ml-auto text-green-500/70 hover:text-green-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <script>setTimeout(()=>{const e=document.getElementById('success-alert');if(e){e.classList.remove('translate-x-full');setTimeout(()=>{e.classList.add('translate-x-full');setTimeout(()=>e.remove(),500)},5000)}},100);</script>
        @endif
        @if(session('error'))
            <div id="error-alert" class="bg-red-500/10 border border-red-500 text-red-400 px-6 py-4 rounded-xl backdrop-blur-md flex items-center shadow-lg transform transition-all duration-500 ease-out translate-x-full">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div class="font-semibold text-sm">{{ session('error') }}</div>
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-500/70 hover:text-red-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <script>setTimeout(()=>{const e=document.getElementById('error-alert');if(e){e.classList.remove('translate-x-full');setTimeout(()=>{e.classList.add('translate-x-full');setTimeout(()=>e.remove(),500)},5000)}},100);</script>
        @endif
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-black/80 backdrop-blur-xl border-b border-red-900/30">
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
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-sm font-medium text-gray-400 hover:text-red-400 transition">Beranda</a>
                    <a href="/katalog" class="text-sm font-medium text-red-400 transition">Katalog</a>
                    @auth
                        <div class="flex items-center gap-3">
                            <div class="px-4 py-2 bg-gray-900/80 border border-red-900/30 rounded-lg">
                                <span class="text-xs text-gray-500">Saldo:</span>
                                <span class="text-sm font-bold text-white ml-1">Rp {{ number_format(auth()->user()->saldo, 0, ',', '.') }}</span>
                            </div>
                            <a href="/deposit" class="px-4 py-2 bg-red-900/30 hover:bg-red-900/50 text-red-400 text-sm font-semibold rounded-lg transition border border-red-800/50">💰 Top-up</a>
                            <a href="/admin" class="px-5 py-2 btn-neon text-white rounded-lg text-sm font-semibold">Dashboard</a>
                        </div>
                    @else
                        <a href="/register" class="text-sm font-medium text-gray-400 hover:text-red-400 transition">Daftar</a>
                        <a href="/admin/login" class="px-5 py-2 btn-neon text-white rounded-lg text-sm font-semibold">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="pt-28 pb-8 px-4">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl font-orbitron font-bold mb-2">Katalog <span class="text-red-500">Produk</span></h1>
            <p class="text-gray-500">Jelajahi koleksi lengkap sparepart motor kami</p>
        </div>
    </section>

    <div class="neon-line w-full"></div>

    <!-- Product Catalog (Livewire) -->
    <section class="py-12 px-4 bg-gray-950 min-h-[60vh]">
        <div class="max-w-7xl mx-auto">
            <livewire:product-catalog />
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black border-t border-red-900/20 py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col items-center text-center mb-6">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L4 7v10l8 5 8-5V7l-8-5zm0 2.18l6 3.75v7.14l-6 3.75-6-3.75V7.93l6-3.75z"/>
                            <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm0 6a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-orbitron font-bold">MOTO<span class="text-red-500">VORTEX</span></span>
                </div>
                <p class="text-gray-600 text-sm">&copy; 2026 MotoVortex. Premium Motorcycle Parts.</p>
            </div>
            <div class="flex justify-center gap-6 text-sm text-gray-600">
                <a href="#" class="hover:text-red-400 transition">Privacy</a>
                <a href="#" class="hover:text-red-400 transition">Terms</a>
                <a href="#" class="hover:text-red-400 transition">Contact</a>
            </div>
        </div>
    </footer>

    <!-- Modal Purchase -->
    <div id="purchaseModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" onclick="closeModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md px-4">
            <div class="bg-gray-900 rounded-2xl p-8 border border-red-900/30">
                <h3 class="text-2xl font-orbitron font-bold mb-2">Konfirmasi <span class="text-red-500">Order</span></h3>
                <p class="text-gray-500 text-sm mb-6" id="modalProductName"></p>
                <form action="{{ route('pembelian.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="kodeproduk" id="modalProductId">
                    <input type="hidden" name="harga" id="modalProductPrice">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-400">Jumlah</label>
                        <input type="number" name="banyak" value="1" min="1" class="w-full px-4 py-3 bg-black border border-red-900/30 text-white rounded-lg focus:outline-none focus:border-red-500 transition" onchange="updateTotal()">
                    </div>
                    <div class="p-5 bg-black/50 rounded-lg border border-red-900/20">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500 font-semibold">Total Bayar:</span>
                            <span class="text-2xl font-bold text-red-400 font-orbitron" id="modalTotalPrice">Rp 0</span>
                        </div>
                    </div>
                    <div class="flex gap-3 pt-4">
                        <button type="button" onclick="closeModal()" class="flex-1 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg font-semibold hover:bg-gray-700 transition">Batal</button>
                        <button type="submit" class="flex-1 py-3 btn-neon text-white rounded-lg font-bold">Konfirmasi Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentPrice = 0;
        function openModal(id, name, price) {
            document.getElementById('modalProductId').value = id;
            document.getElementById('modalProductName').innerText = name;
            document.getElementById('modalProductPrice').value = price;
            currentPrice = price;
            document.getElementById('purchaseModal').classList.remove('hidden');
            updateTotal();
        }
        function closeModal() { document.getElementById('purchaseModal').classList.add('hidden'); }
        function updateTotal() {
            const qty = document.querySelector('input[name="banyak"]').value;
            const total = qty * currentPrice;
            document.getElementById('modalTotalPrice').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>

    @livewireScripts
</body>
</html>
