<div>
    @verbatim
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap');

        #moto-login-root {
            min-height: 100vh;
            background-color: #000000;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            color: #ffffff;
        }

        .font-orbitron { font-family: 'Orbitron', sans-serif; }

        .moto-card-wrap {
            max-width: 440px;
            width: 100%;
        }

        .moto-logo-box {
            text-align: center;
            margin-bottom: 2rem;
        }

        .moto-logo-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            border-radius: 12px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse-glow 3s infinite;
        }

        .moto-logo-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.875rem;
            font-weight: 900;
            letter-spacing: 0.05em;
        }

        .moto-logo-title span { color: #ef4444; }

        .glass-card {
            background: rgba(17, 17, 17, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 23, 68, 0.15);
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.7);
        }

        .glass-card-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .glass-card-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.25rem;
        }

        .glass-card-header p {
            color: #9ca3af;
            font-size: 0.875rem;
            margin: 0;
        }

        .moto-form { display: flex; flex-direction: column; gap: 1.25rem; }

        .moto-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .moto-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(0,0,0,0.5);
            border: 1px solid rgba(127, 29, 29, 0.2);
            border-radius: 0.75rem;
            color: #ffffff;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }

        .moto-input::placeholder { color: #4b5563; }

        .moto-input:focus {
            border-color: #B91C1C;
            box-shadow: 0 0 0 2px rgba(185,28,28,0.15);
        }

        .moto-error {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: #ef4444;
            font-weight: 500;
        }

        .moto-remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.75rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .moto-remember input[type="checkbox"] {
            accent-color: #dc2626;
            width: 14px;
            height: 14px;
        }

        .btn-neon {
            width: 100%;
            padding: 0.85rem;
            background: #B91C1C;
            color: #ffffff;
            border: none;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 0 15px rgba(185,28,28,0.25), inset 0 0 15px rgba(255,255,255,0.05);
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        .btn-neon:hover {
            box-shadow: 0 0 30px rgba(185,28,28,0.4), 0 0 60px rgba(185,28,28,0.1);
            transform: translateY(-2px);
        }

        .btn-neon:active { transform: translateY(0); }

        .moto-divider {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(127,29,29,0.2);
            text-align: center;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .moto-divider a {
            color: #f87171;
            font-weight: 600;
            text-decoration: none;
        }

        .moto-divider a:hover { text-decoration: underline; }

        .moto-back {
            text-align: center;
            margin-top: 1.5rem;
        }

        .moto-back a {
            font-size: 0.875rem;
            color: #4b5563;
            text-decoration: none;
            transition: color 0.2s;
        }

        .moto-back a:hover { color: #f87171; }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 5px rgba(185,28,28,0.25); }
            50% { box-shadow: 0 0 25px rgba(185,28,28,0.5), 0 0 40px rgba(185,28,28,0.15); }
        }
    </style>
    @endverbatim

    <div id="moto-login-root">
        <div class="moto-card-wrap">
            <!-- Logo -->
            <div class="moto-logo-box">
                <div class="moto-logo-icon">
                    <svg width="32" height="32" fill="#ffffff" viewBox="0 0 24 24">
                        <path d="M12 2L4 7v10l8 5 8-5V7l-8-5zm0 2.18l6 3.75v7.14l-6 3.75-6-3.75V7.93l6-3.75z"/>
                        <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm0 6a2 2 0 110-4 2 2 0 010 4z"/>
                    </svg>
                </div>
                <h1 class="moto-logo-title">MOTO<span>VORTEX</span></h1>
            </div>

            <!-- Card -->
            <div class="glass-card">
                <div class="glass-card-header">
                    <h2>Masuk Dashboard</h2>
                    <p>Akses panel admin MotoVortex.</p>
                </div>

                <form wire:submit="authenticate" class="moto-form">
                    @csrf

                    <div>
                        <label class="moto-label">Email</label>
                        <input
                            type="email"
                            wire:model="data.email"
                            required
                            autofocus
                            class="moto-input"
                            placeholder="nama@email.com"
                        >
                        @error('data.email')
                            <p class="moto-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="moto-label">Password</label>
                        <input
                            type="password"
                            wire:model="data.password"
                            required
                            class="moto-input"
                            placeholder="••••••••"
                        >
                        @error('data.password')
                            <p class="moto-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="moto-remember">
                        <input type="checkbox" wire:model="data.remember">
                        Ingat Saya
                    </label>

                    <button type="submit" class="btn-neon">
                        <span wire:loading.remove wire:target="authenticate">🚀 Masuk</span>
                        <span wire:loading wire:target="authenticate">Memproses...</span>
                    </button>
                </form>

                <div class="moto-divider">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            </div>

            <div class="moto-back">
                <a href="/">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
