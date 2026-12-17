<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800">Invoices Management</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-slate-800">All Invoices</h3>

                    <a href="{{ route('invoices.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        + Create Invoice
                    </a>
                </div>

                <form method="GET" action="{{ route('invoices.index') }}" class="mb-5">
                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Search invoice number..."
                        class="border border-slate-300 rounded-lg p-2">
                    <button class="bg-slate-800 text-white px-4 py-2 rounded-lg">
                        Search
                    </button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-900 text-white">
                            <tr>
                                <th class="p-3">Invoice Number</th>
                                <th class="p-3">Customer</th>
                                <th class="p-3">Amount</th>
                                <th class="p-3">Issue Date</th>
                                <th class="p-3">Due Date</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr class="border-b hover:bg-blue-50">
                                    <td class="p-3">{{ $invoice->invoice_number }}</td>
                                    <td class="p-3">
                                        {{ $invoice->subscription?->customer?->name ?? 'N/A' }}
                                    </td>
                                    <td class="p-3">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3">{{ $invoice->issue_date }}</td>
                                    <td class="p-3">{{ $invoice->due_date }}</td>
                                    <td class="p-3">{{ ucfirst($invoice->status) }}</td>
                                    <td class="p-3 whitespace-nowrap">
                                        <a href="{{ route('invoices.show', $invoice) }}"
                                           class="text-blue-600 font-semibold">View</a>

                                        <a href="{{ route('invoices.edit', $invoice) }}"
                                           class="text-indigo-600 font-semibold ml-2">Edit</a>

                                        <form method="POST"
                                              action="{{ route('invoices.destroy', $invoice) }}"
                                              class="inline"
                                              onsubmit="return confirm('Delete this invoice?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 font-semibold ml-2">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center p-6 text-slate-500">
                                        No invoices found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $invoices->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>