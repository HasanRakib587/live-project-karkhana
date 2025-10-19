<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('KARKHANA | Home')]
class HomePage extends Component
{
    public function render()
    {
        $categories = Category::where('is_active', 1)->get();
        $featuredProducts = Product::where('is_active', 1)->get();
        return view('livewire.home-page',[
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
        ]);
    }
}
