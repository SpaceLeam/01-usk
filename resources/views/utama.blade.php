<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoVortex — Premium Motorcycle Parts</title>
    <meta name="description" content="MotoVortex menyediakan sparepart motor berkualitas tinggi dengan harga terjangkau. OEM & Aftermarket parts.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-orbitron { font-family: 'Orbitron', sans-serif; }
        
        :root {
            --neon-red: #B91C1C;
            --neon-red-glow: rgba(185,28,28,0.25);
            --neon-red-dim: rgba(185,28,28,0.1);
        }

        .neon-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-red), transparent);
            box-shadow: 0 0 8px var(--neon-red-glow);
        }

        .neon-line-v {
            width: 1px;
            background: linear-gradient(180deg, transparent, var(--neon-red), transparent);
            box-shadow: 0 0 8px var(--neon-red-glow);
        }

        .btn-neon {
            background: var(--neon-red);
            box-shadow: 0 0 15px var(--neon-red-glow), inset 0 0 15px rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        .btn-neon:hover {
            box-shadow: 0 0 30px var(--neon-red-glow), 0 0 60px rgba(255,23,68,0.2), inset 0 0 15px rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }

        .card-neon {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255,23,68,0.1);
        }
        .card-neon:hover {
            border-color: var(--neon-red);
            box-shadow: 0 0 20px var(--neon-red-glow), 0 8px 32px rgba(0,0,0,0.5);
            transform: translateY(-6px);
        }

        .glow-text {
            text-shadow: 0 0 20px var(--neon-red-glow), 0 0 40px rgba(255,23,68,0.2);
        }

        .loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #FF1744, #FF4444, transparent);
            z-index: 9999;
            animation: loading 2s ease-in-out infinite;
        }
        
        @keyframes loading {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; opacity: 0; }
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 5px var(--neon-red-glow); }
            50% { box-shadow: 0 0 20px var(--neon-red-glow), 0 0 40px rgba(255,23,68,0.15); }
        }

        .pulse-glow { animation: pulse-glow 3s infinite; }

        .hero-bg {
            background: radial-gradient(ellipse at center top, rgba(255,23,68,0.08) 0%, transparent 60%);
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255,23,68,0.05) 0%, rgba(17,17,17,0.8) 100%);
        }

        .category-icon {
            transition: all 0.3s ease;
        }
        .category-icon:hover {
            background: rgba(255,23,68,0.15);
            border-color: var(--neon-red);
            box-shadow: 0 0 25px var(--neon-red-glow);
            transform: scale(1.05);
        }
    </style>
    @livewireStyles
</head>
<body class="bg-black text-white overflow-x-hidden">

    <!-- Loading Bar -->
    <div class="loading-bar"></div>

    <!-- Alerts -->
    <div class="fixed top-20 right-4 z-[60] space-y-3 max-w-md w-full">
        @if(session('success'))
            <div id="success-alert" class="bg-green-500/10 border border-green-500 text-green-400 px-6 py-4 rounded-xl backdrop-blur-md flex items-center shadow-lg transform transition-all duration-500 ease-out translate-x-full">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="font-semibold text-sm">{{ session('success') }}</div>
                <button onclick="this.parentElement.remove()" class="ml-auto text-green-500/70 hover:text-green-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <script>
                setTimeout(() => {
                    const el = document.getElementById('success-alert');
                    if(el) {
                        el.classList.remove('translate-x-full');
                        setTimeout(() => { el.classList.add('translate-x-full'); setTimeout(() => el.remove(), 500); }, 5000);
                    }
                }, 100);
            </script>
        @endif

        @if(session('error'))
            <div id="error-alert" class="bg-red-500/10 border border-red-500 text-red-400 px-6 py-4 rounded-xl backdrop-blur-md flex items-center shadow-lg transform transition-all duration-500 ease-out translate-x-full">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <div class="font-semibold text-sm">{{ session('error') }}</div>
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-500/70 hover:text-red-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <script>
                setTimeout(() => {
                    const el = document.getElementById('error-alert');
                    if(el) {
                        el.classList.remove('translate-x-full');
                        setTimeout(() => { el.classList.add('translate-x-full'); setTimeout(() => el.remove(), 500); }, 5000);
                    }
                }, 100);
            </script>
        @endif
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-black/80 backdrop-blur-xl border-b border-red-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3 nav-logo">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center pulse-glow">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L4 7v10l8 5 8-5V7l-8-5zm0 2.18l6 3.75v7.14l-6 3.75-6-3.75V7.93l6-3.75z"/>
                            <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm0 6a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-orbitron font-bold tracking-wider">MOTO<span class="text-red-500">VORTEX</span></span>
                </div>
                <div class="hidden md:flex items-center space-x-8 nav-menu">
                    <a href="/" class="text-sm font-medium text-gray-400 hover:text-red-400 transition">Beranda</a>
                    <a href="/katalog" class="text-sm font-medium text-gray-400 hover:text-red-400 transition">Katalog</a>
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

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 relative hero-bg">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="hero-content">
                <div class="inline-block mb-6 px-5 py-2.5 bg-red-950/30 border border-red-800/40 rounded-full">
                    <span class="text-red-400 text-sm font-semibold tracking-wide">🏍️ #1 Motorcycle Parts Store 2026</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-orbitron font-black tracking-tight mb-6 leading-tight">
                    SPAREPART <span class="text-red-500 glow-text">MOTOR</span><br>
                    <span class="text-3xl md:text-5xl text-gray-400 font-light tracking-wider">PREMIUM QUALITY</span>
                </h1>
                
                <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Temukan ribuan sparepart motor original & aftermarket berkualitas tinggi.
                    Dari mesin hingga body kit — semua tersedia di MotoVortex.
                </p>
                
                <div class="flex gap-4 justify-center flex-wrap">
                    <a href="/katalog" class="px-8 py-3.5 btn-neon text-white rounded-lg text-sm font-bold tracking-wide">
                        🔧 Lihat Katalog
                    </a>
                    <a href="#fitur" class="px-8 py-3.5 bg-gray-900/80 text-white border border-red-900/30 rounded-lg text-sm font-semibold hover:border-red-500/50 hover:bg-gray-900 transition">
                        Mengapa MotoVortex?
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Hero Images Grid -->
        <div class="max-w-7xl mx-auto mt-16 grid grid-cols-3 gap-4 hero-images">
            <div class="aspect-video rounded-xl overflow-hidden border border-red-900/20 relative group">
                <img src="https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?w=600" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Engine Parts">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <span class="absolute bottom-3 left-3 text-xs font-semibold bg-red-600/80 px-2.5 py-1 rounded-md">ENGINE</span>
            </div>
            <div class="aspect-video rounded-xl overflow-hidden border border-red-900/20 relative group">
                <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=600" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Motorcycle">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <span class="absolute bottom-3 left-3 text-xs font-semibold bg-red-600/80 px-2.5 py-1 rounded-md">PERFORMANCE</span>
            </div>
            <div class="aspect-video rounded-xl overflow-hidden border border-red-900/20 relative group">
                <img src="https://images.unsplash.com/photo-1609630875171-b1321377ee65?w=600" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Accessories">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <span class="absolute bottom-3 left-3 text-xs font-semibold bg-red-600/80 px-2.5 py-1 rounded-md">ACCESSORIES</span>
            </div>
        </div>
    </section>

    <!-- Neon Divider -->
    <div class="neon-line w-full"></div>

    <!-- Feature Cards -->
    <section id="fitur" class="py-20 px-4 bg-gray-950">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-orbitron font-bold mb-4">Mengapa <span class="text-red-500">MotoVortex</span>?</h2>
                <p class="text-gray-400 text-sm max-w-2xl mx-auto leading-relaxed">
                    Kami bukan sekadar toko sparepart. MotoVortex adalah partner setia para rider yang mengutamakan performa mesin, keamanan berkendara, dan estetika motor tanpa kompromi. Menggunakan kurasi part terbaik dari produsen global untuk kebutuhan motor harian hingga kompetisi.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 feature-cards">
                <div class="p-7 rounded-xl card-neon bg-gray-900/50">
                    <div class="w-14 h-14 bg-red-950/50 border border-red-800/30 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Kualitas OEM</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Sparepart original dan aftermarket berkualitas tinggi dengan sertifikasi resmi dari produsen terpercaya.</p>
                </div>
                
                <div class="p-7 rounded-xl card-neon bg-gray-900/50">
                    <div class="w-14 h-14 bg-red-950/50 border border-red-800/30 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Pengiriman Kilat</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Pengiriman cepat ke seluruh Indonesia. Same-day delivery tersedia untuk area Jabodetabek.</p>
                </div>
                
                <div class="p-7 rounded-xl card-neon bg-gray-900/50">
                    <div class="w-14 h-14 bg-red-950/50 border border-red-800/30 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Support Mekanik</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Tim mekanik berpengalaman siap membantu konsultasi pemasangan dan kompatibilitas part.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Neon Divider -->
    <div class="neon-line w-full"></div>

    <!-- Category Showcase (Dynamic from product types) -->
    @php
        $categories = \App\Models\Produk::select('tipe')->distinct()->pluck('tipe');
    @endphp
    @if($categories->count() > 0)
    <section class="py-20 px-4 bg-black">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-orbitron font-bold mb-3">Sektor <span class="text-red-500">& Spesialisasi</span></h2>
                <p class="text-gray-400 text-sm max-w-xl mx-auto leading-relaxed">Bangun motor impian Anda dengan upgrade komponen di setiap sektor mesin dan mekanik.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-{{ min($categories->count(), 6) }} gap-4 category-grid">
                @foreach($categories as $cat)
                <a href="/katalog" class="category-icon p-6 rounded-xl bg-gray-900/50 border border-red-900/20 text-center cursor-pointer block">
                    <div class="w-16 h-16 mx-auto bg-red-950/40 border border-red-800/30 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-sm font-bold text-white">{{ $cat }}</h4>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Neon Divider -->
    <div class="neon-line w-full"></div>

    <!-- Statistics Dashboard -->
    @if($topProducts->count() > 0 || $typeStats->count() > 0)
    <section class="py-16 px-4 bg-gray-950">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-orbitron font-bold mb-8 stats-title">Statistik <span class="text-red-500">Penjualan</span></h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 stats-charts">
                <div class="stat-card rounded-xl border border-red-900/20 p-6">
                    <h3 class="text-base font-semibold mb-4 text-gray-400">Top 5 Part Terlaris</h3>
                    <div style="height: 280px; position: relative;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>

                <div class="stat-card rounded-xl border border-red-900/20 p-6">
                    <h3 class="text-base font-semibold mb-4 text-gray-400">Penjualan per Kategori</h3>
                    <div style="height: 280px; position: relative;">
                        <canvas id="typeStatsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Neon Divider -->
    <div class="neon-line w-full"></div>

    <!-- CTA Section -->
    <section class="py-20 px-4 bg-black relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-red-950/20 via-transparent to-red-950/20"></div>
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h2 class="text-4xl font-orbitron font-bold mb-4">Siap Upgrade <span class="text-red-500 glow-text">Motor</span> Anda?</h2>
            <p class="text-gray-500 mb-8 max-w-xl mx-auto">Jelajahi katalog lengkap sparepart motor kami. Dari part harian hingga performance upgrade.</p>
            <a href="/katalog" class="inline-block px-10 py-4 btn-neon text-white rounded-lg font-bold tracking-wide text-lg">
                Buka Katalog Sekarang →
            </a>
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
        gsap.registerPlugin(ScrollTrigger);
        
        gsap.from('.hero-content', { opacity: 0, y: 40, duration: 0.8, ease: 'power2.out' });
        
        gsap.from('.hero-images > div', {
            opacity: 0, y: 30, stagger: 0.15, duration: 0.7, ease: 'power2.out',
            scrollTrigger: { trigger: '.hero-images', start: 'top 80%' }
        });

        gsap.from('.feature-cards > div', {
            opacity: 0, y: 30, stagger: 0.1, duration: 0.6, ease: 'power2.out',
            scrollTrigger: { trigger: '.feature-cards', start: 'top 80%' }
        });

        gsap.from('.category-grid > a', {
            opacity: 0, scale: 0.9, stagger: 0.08, duration: 0.5, ease: 'back.out(1.5)',
            scrollTrigger: { trigger: '.category-grid', start: 'top 85%' }
        });
        
        // Modal functions
        let currentPrice = 0;

        function openModal(id, name, price) {
            document.getElementById('modalProductId').value = id;
            document.getElementById('modalProductName').innerText = name;
            document.getElementById('modalProductPrice').value = price;
            currentPrice = price;
            document.getElementById('purchaseModal').classList.remove('hidden');
            updateTotal();
        }

        function closeModal() {
            document.getElementById('purchaseModal').classList.add('hidden');
        }

        function updateTotal() {
            const qty = document.querySelector('input[name="banyak"]').value;
            const total = qty * currentPrice;
            document.getElementById('modalTotalPrice').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Charts
        @if($topProducts->count() > 0)
        const topProductsCtx = document.getElementById('topProductsChart');
        if (topProductsCtx) {
            new Chart(topProductsCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($topProducts->pluck('produk.nama')) !!},
                    datasets: [{
                        label: 'Total Terjual',
                        data: {!! json_encode($topProducts->pluck('total_sold')) !!},
                        backgroundColor: 'rgba(255, 23, 68, 0.8)',
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: true, aspectRatio: 2,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255,23,68,0.1)', drawBorder: false }, ticks: { color: 'rgba(156,163,175,1)' } },
                        x: { grid: { display: false }, ticks: { color: 'rgba(156,163,175,1)' } }
                    }
                }
            });
        }
        @endif

        @if($typeStats->count() > 0)
        const typeStatsCtx = document.getElementById('typeStatsChart');
        if (typeStatsCtx) {
            new Chart(typeStatsCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($typeStats->pluck('tipe')) !!},
                    datasets: [{
                        data: {!! json_encode($typeStats->pluck('total')) !!},
                        backgroundColor: [
                            'rgba(255, 23, 68, 0.9)',
                            'rgba(255, 23, 68, 0.7)',
                            'rgba(255, 23, 68, 0.5)',
                            'rgba(255, 23, 68, 0.3)',
                            'rgba(255, 23, 68, 0.2)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: true, aspectRatio: 2,
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 16, font: { size: 11 }, color: 'rgba(156,163,175,1)' } }
                    }
                }
            });
        }
        @endif
    </script>

    @livewireScripts
</body>
</html>