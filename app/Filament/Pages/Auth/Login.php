<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function getTitle(): string | Htmlable
    {
        return 'Login Admin';
    }

    public function getHeading(): string | Htmlable
    {
        return 'Login';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return new \Illuminate\Support\HtmlString('
            <div style="text-align: center; margin-top: 1rem;">
                <div style="margin-bottom: 0.75rem;">
                    Belum punya akun? 
                    <a href="' . route('register') . '" 
                       class="text-white font-bold hover:underline" 
                       style="transition: all 0.2s;"
                       onmouseover="this.style.backgroundColor=\'#374151\'; this.style.padding=\'2px 6px\'; this.style.borderRadius=\'4px\';" 
                       onmouseout="this.style.backgroundColor=\'transparent\'; this.style.padding=\'0\';">
                       Daftar di sini
                    </a>
                </div>
                <div>
                    <a href="/" 
                       class="text-sm text-gray-400" 
                       style="transition: all 0.2s;"
                       onmouseover="this.style.backgroundColor=\'#374151\'; this.style.color=\'#ffffff\'; this.style.padding=\'2px 8px\'; this.style.borderRadius=\'4px\';" 
                       onmouseout="this.style.backgroundColor=\'transparent\'; this.style.color=\'#9ca3af\'; this.style.padding=\'0\';">
                       ← Kembali ke Homepage
                    </a>
                </div>
            </div>
        ');
    }
}
