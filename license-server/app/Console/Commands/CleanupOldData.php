<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanupOldData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tms:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Enforce 14-month data retention policy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = now()->subMonths(14);

        $this->info("Cleaning up data older than {$cutoffDate->format('Y-m-d')}...");

        $invoicesCount = Invoice::where('created_at', '<', $cutoffDate)->delete();
        $expensesCount = Expense::where('created_at', '<', $cutoffDate)->delete();

        Log::info("Cleanup Task: Deleted {$invoicesCount} invoices and {$expensesCount} expenses older than 14 months.");
        $this->info("Deleted {$invoicesCount} invoices and {$expensesCount} expenses.");
    }
}
