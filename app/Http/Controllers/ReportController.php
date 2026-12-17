<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Subscription;
use App\Models\InternetPackage;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $report = [
            'total_customers' => Customer::count(),

            'total_packages' => InternetPackage::count(),

            'total_subscriptions' => Subscription::count(),

            'total_invoices' => Invoice::count(),

            'paid_invoices' => Invoice::where('status', 'paid')->count(),

            'unpaid_invoices' => Invoice::where('status', 'unpaid')->count(),

            'total_payments' => Payment::where('status', 'completed')->count(),

            'total_revenue' => (float) Payment::where('status', 'completed')
                ->sum('amount'),
        ];

        $monthlyRevenue = Payment::select(
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'completed')
            ->whereYear('payment_date', date('Y'))
            ->groupBy(DB::raw('MONTH(payment_date)'))
            ->orderBy('month')
            ->get();

        $recentPayments = Payment::with('invoice.subscription.customer')
            ->latest()
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'report',
            'monthlyRevenue',
            'recentPayments'
        ));
    }
}