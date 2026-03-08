<?php

namespace App\Livewire;

use App\Models\Produk;
use Livewire\Component;

class ProductCatalog extends Component
{
    public function render()
    {
        return view('livewire.product-catalog', [
            'produk' => Produk::all(),
        ]);
    }
}

