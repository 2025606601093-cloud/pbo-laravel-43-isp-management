<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Customer;
use App\Models\InternetPackage;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['customer', 'internetPackage'])
            ->latest()
            ->paginate(10);

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->get();
        $packages = InternetPackage::where('is_active', true)->get();

        return view('subscriptions.create', compact('customers', 'packages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'internet_package_id' => 'required|exists:internet_packages,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive,expired',
        ]);

        Subscription::create($data);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription added successfully.');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['customer', 'internetPackage']);

        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        $customers = Customer::all();
        $packages = InternetPackage::all();

        return view('subscriptions.edit', compact(
            'subscription',
            'customers',
            'packages'
        ));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'internet_package_id' => 'required|exists:internet_packages,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive,expired',
        ]);

        $subscription->update($data);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}