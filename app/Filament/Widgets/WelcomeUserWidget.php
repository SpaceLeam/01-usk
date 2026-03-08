<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WelcomeUserWidget extends Widget
{
    protected string $view = 'filament.widgets.welcome-user-widget';
    
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'user' => Auth::user(),
            'date' => Carbon::now()->translatedFormat('l, d F Y'),
            'time' => Carbon::now()->format('H:i'),
        ];
    }

    public static function canView(): bool
    {
        return Auth::user()?->role === 'Guest';
    }
}
