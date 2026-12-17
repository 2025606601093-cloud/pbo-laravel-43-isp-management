<?php

namespace App\Http\Controllers;

use App\Models\TroubleTicket;
use App\Models\Customer;
use App\Models\RouterOdp;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TroubleTicketController extends Controller
{
    public function index()
    {
        $tickets = TroubleTicket::with(['customer', 'routerOdp'])
            ->latest()
            ->paginate(10);

        return view('trouble-tickets.index', compact('tickets'));
    }

    public function create()
    {
        $customers = Customer::all();
        $devices = RouterOdp::all();

        return view('trouble-tickets.create', compact('customers', 'devices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ticket_number' => 'required|string|max:255|unique:trouble_tickets',
            'customer_id' => 'required|exists:customers,id',
            'router_odp_id' => 'nullable|exists:router_odps,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'reported_at' => 'required|date',
            'resolved_at' => 'nullable|date|after_or_equal:reported_at',
        ]);

        TroubleTicket::create($data);

        return redirect()->route('trouble-tickets.index')
            ->with('success', 'Trouble ticket created successfully.');
    }

    public function show(TroubleTicket $troubleTicket)
    {
        $troubleTicket->load(['customer', 'routerOdp']);

        return view('trouble-tickets.show', compact('troubleTicket'));
    }

    public function edit(TroubleTicket $troubleTicket)
    {
        $customers = Customer::all();
        $devices = RouterOdp::all();

        return view('trouble-tickets.edit', compact(
            'troubleTicket',
            'customers',
            'devices'
        ));
    }

    public function update(Request $request, TroubleTicket $troubleTicket)
    {
        $data = $request->validate([
            'ticket_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('trouble_tickets')->ignore($troubleTicket->id),
            ],
            'customer_id' => 'required|exists:customers,id',
            'router_odp_id' => 'nullable|exists:router_odps,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'reported_at' => 'required|date',
            'resolved_at' => 'nullable|date|after_or_equal:reported_at',
        ]);

        $troubleTicket->update($data);

        return redirect()->route('trouble-tickets.index')
            ->with('success', 'Trouble ticket updated successfully.');
    }

    public function destroy(TroubleTicket $troubleTicket)
    {
        $troubleTicket->delete();

        return redirect()->route('trouble-tickets.index')
            ->with('success', 'Trouble ticket deleted successfully.');
    }
}