<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class StoreFront extends Component
{
    public function addToCart($productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->stock_quantity > 0) {
            CartItem::updateOrCreate(
                ['user_id' => Auth::id(), 'product_id' => $productId],
                ['quantity' => \DB::raw('quantity + 1')]
            );

            $product->decrement('stock_quantity');
            
            session()->flash('message', 'Product added to cart!');
        }
    }

    public function render()
    {
        return view('livewire.store-front', [
            'products' => Product::all()
        ]);
    }
}
