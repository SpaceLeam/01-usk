<div class="fi-wi-widget">
    <div class="fi-wi-stats-overview-stat moto-welcome-card relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold tracking-tight text-gray-950 dark:text-white">
                    Selamat Datang, <span class="text-red-500">{{ $user->name }}</span>! 🏍️
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Siap meluncur? Dashboard MotoVortex siap membantu Anda.
                </p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-black text-gray-950 dark:text-white">
                    {{ $time }}
                </div>
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">
                    {{ $date }}
                </div>
            </div>
        </div>
    </div>
</div>
