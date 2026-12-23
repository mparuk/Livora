<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

class MarkOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:mark-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark unpaid invoices past their due date as overdue';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $updatedCount = Invoice::query()
            ->where('status', 'unpaid')
            ->whereDate('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        $this->info("{$updatedCount} unpaid invoice(s) marked as overdue.");

        return self::SUCCESS;
    }
}
