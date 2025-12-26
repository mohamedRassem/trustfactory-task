<?php

namespace App\Jobs;

use App\Models\Product;
use App\Mail\LowStockWarning;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendLowStockEmail implements ShouldQueue
{
    use Dispatchable, Queueable;

 
    public function __construct()
    {
        
    }

   
    public function handle(): void
    {
        $lowStockProducts = Product::where('stock_quantity', '<', 5)->get();

        foreach ($lowStockProducts as $product) {
            Mail::to('admin@trustfactory.com')->send(new LowStockWarning($product));
        }
    }
}