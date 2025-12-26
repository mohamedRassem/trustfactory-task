<div class="p-6">
    @if (session()->has('message'))
        <div class="bg-green-500 text-white p-2 mb-4">{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($products as $product)
            <div class="border p-4 rounded shadow">
                <h2 class="text-xl font-bold">{{ $product->name }}</h2>
                <p class="text-gray-600">${{ $product->price }}</p>
                <p class="text-sm">Stock: {{ $product->stock_quantity }}</p>
                
                <button 
                    wire:click="addToCart({{ $product->id }})"
                    class="mt-2 bg-blue-500 text-white px-4 py-2 rounded {{ $product->stock_quantity <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                    {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}
                >
                    Add to Cart
                </button>
            </div>
        @endforeach
    </div>
</div>