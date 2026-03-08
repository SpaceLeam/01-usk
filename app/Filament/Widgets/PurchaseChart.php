<?php

namespace App\Filament\Widgets;

use App\Models\Pembelian;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Carbon\Carbon;

class PurchaseChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Pengeluaran (7 Hari Terakhir)';
    
    protected string $color = 'danger';

    protected function getData(): array
    {
        $user = Auth::user();

        // Manual trend calculation if Flowframe/Trend is not installed
        // Let's use simple Eloquent queries for compatibility
        $data = [];
        $labels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('d M');
            
            $sum = Pembelian::where('user_id', $user->id)
                ->whereDate('created_at', $date->toDateString())
                ->sum('bayar');
                
            $data[] = $sum;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pengeluaran',
                    'data' => $data,
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public static function canView(): bool
    {
        return Auth::user()?->role === 'Guest';
    }
}
