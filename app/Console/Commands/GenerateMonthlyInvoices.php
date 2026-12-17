<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Models\Invoice;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'invoices:generate-monthly';

    protected $description = 'Generate monthly invoices for active subscriptions';

    public function handle(): int
    {
        $today = today();

        $subscriptions = Subscription::with('internetPackage')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->whereDoesntHave('invoices', function ($query) use ($today) {
                $query->whereYear('issue_date', $today->year)
                    ->whereMonth('issue_date', $today->month);
            })
            ->get();

        $createdCount = 0;

        foreach ($subscriptions as $subscription) {
            $package = $subscription->internetPackage;

            if (!$package) {
                continue;
            }

            $invoiceNumber = 'INV-SUB-' . $subscription->id . '-' . $today->format('Ym');

            if (Invoice::where('invoice_number', $invoiceNumber)->exists()) {
                continue;
            }

            Invoice::create([
                'subscription_id' => $subscription->id,
                'invoice_number' => $invoiceNumber,
                'amount' => $package->price,
                'issue_date' => $today,
                'due_date' => $today->copy()->addDays(7),
                'status' => 'unpaid',
            ]);

            $createdCount++;
        }

        $this->info("Monthly invoices created: {$createdCount}");

        return self::SUCCESS;
    }
}