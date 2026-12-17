<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with(
            'subscription.customer',
            'subscription.internetPackage'
        )
            ->when($request->search, function ($query, $search) {
                $query->where(
                    'invoice_number',
                    'like',
                    "%{$search}%"
                );
            })
            ->when(
                in_array($request->status, ['unpaid', 'paid', 'overdue']),
                function ($query) use ($request) {
                    $query->where('status', $request->status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $subscriptions = Subscription::with(
            'customer',
            'internetPackage'
        )->get();

        return view('invoices.create', compact('subscriptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number',
            'amount' => 'required|numeric|min:0.01',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'status' => 'required|in:unpaid,paid,overdue',
        ]);

        Invoice::create($data);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(
            'subscription.customer',
            'subscription.internetPackage',
            'payments'
        );

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $subscriptions = Subscription::with(
            'customer',
            'internetPackage'
        )->get();

        return view('invoices.edit', compact(
            'invoice',
            'subscriptions'
        ));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'invoice_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('invoices', 'invoice_number')->ignore($invoice->id),
            ],
            'amount' => 'required|numeric|min:0.01',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'status' => 'required|in:unpaid,paid,overdue',
        ]);

        $invoice->update($data);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->payments()->exists()) {
            return redirect()->route('invoices.index')
                ->with('error', 'Cannot delete an invoice that has payments.');
        }

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }
}