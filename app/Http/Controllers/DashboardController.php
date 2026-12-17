<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InternetPackage;
use App\Models\Subscription;
use App\Models\Invoice;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'customers' => Customer::count(),
            'packages' => InternetPackage::count(),
            'subscriptions' => Subscription::count(),
            'invoices' => Invoice::count(),
            'payments' => Payment::count(),
            'unpaid_invoices' => Invoice::where('status', 'unpaid')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $latestInvoices = Invoice::with('subscription.customer')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'latestInvoices'));
    }
}