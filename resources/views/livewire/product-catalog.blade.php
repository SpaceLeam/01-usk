<div wire:poll.5s>
    <div class="flex items-center justify-between mb-10 catalog-header">
        <div>
            <h2 class="text-4xl font-black tracking-tight mb-2" style="font-family: 'Orbitron', sans-serif;">Sparepart <span class="text-red-500">Motor</span></h2>
            <p class="text-gray-500 text-base">{{ $produk->count() }} produk tersedia</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 product-grid">
        @foreach ($produk as $item)
        <div class="bg-gray-900/50 rounded-xl border border-red-900/15 overflow-hidden transition-all duration-300 hover:border-red-500 hover:shadow-[0_0_20px_rgba(255,23,68,0.15)] hover:-translate-y-1 opacity-100">
            <div class="aspect-square bg-black overflow-hidden relative group">
                @if ($item->image)
                    @php
                        $imagePath = str_contains($item->image, '/') ? $item->image : 'products/' . $item->image;
                    @endphp
                    <img src="{{ asset('storage/'.$imagePath) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $item->nama }}">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-900">
                        <svg class="w-16 h-16 text-red-900/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                @endif
                <div class="absolute top-3 right-3">
                    <span class="px-2.5 py-1 text-xs font-bold bg-red-600/80 text-white rounded-md backdrop-blur-sm">{{ $item->tipe }}</span>
                </div>
            </div>
            
            <div class="p-5 space-y-3">
                <div>
                    <h3 class="text-lg font-bold text-white leading-tight">{{ $item->nama }}</h3>
                </div>
                
                <div class="flex items-baseline gap-1">
                    <span class="text-2xl font-bold text-red-400" style="font-family: 'Orbitron', sans-serif;">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                </div>

                <div class="flex items-center text-sm text-gray-500 bg-black/30 border border-red-900/10 rounded-lg px-3 py-2">
                    <svg class="w-4 h-4 mr-2 text-red-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Stok: <span class="font-semibold text-white ml-1">{{ $item->stok }}</span> unit
                </div>

                <button onclick="openModal('{{ $item->id }}', '{{ $item->nama }}', '{{ $item->harga }}')" class="w-full mt-3 py-2.5 rounded-lg text-sm font-bold transition-all duration-300" style="background: #B91C1C; box-shadow: 0 0 15px rgba(185,28,28,0.15); color: white;" onmouseover="this.style.boxShadow='0 0 30px rgba(185,28,28,0.25)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='0 0 15px rgba(185,28,28,0.15)'; this.style.transform='translateY(0)'">
                    🔧 Beli Sekarang
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>
