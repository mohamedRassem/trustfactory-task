<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CartItem;
use Carbon\Carbon;

class DailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'report:daily-sales';

    /**
     * The console command description.
     */
    protected $description = 'Display a report of products added to carts in the last 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating Daily Sales Report...');

        // Count how many cart items were created today
        $salesCount = CartItem::whereDate('created_at', Carbon::today())->count();
        
        // Sum the total quantity of products
        $totalQuantity = CartItem::whereDate('created_at', Carbon::today())->sum('quantity');

        $this->newline();
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Cart Operations Today', $salesCount],
                ['Total Units Added', $totalQuantity],
                ['Report Generated At', Carbon::now()->toDateTimeString()],
            ]
        );

        $this->info('Report generated successfully!');
    }
}