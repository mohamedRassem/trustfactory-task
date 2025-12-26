<x-mail::message>

  **{{ $product->name }}** 

* ** :** {{ $product->name }}
* ** :** {{ $product->stock_quantity }}
* ** :** ${{ number_format($product->price, 2) }}

<x-mail::button :url="config('app.url') . '/dashboard'">
</x-mail::button>

 <br>
{{ config('app.name') }}
</x-mail::message>