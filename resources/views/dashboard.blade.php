<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ISP Management Dashboard
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Welcome, {{ auth()->user()->name }}
                </h1>
                <p class="text-gray-500">
                    Internet Service Provider Management System
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                @foreach([
                    ['Customers', $stats['customers'], 'customers.index'],
                    ['Internet Packages', $stats['packages'], 'packages.index'],
                    ['Subscriptions', $stats['subscriptions'], 'subscriptions.index'],
                    ['Invoices', $stats['invoices'], 'invoices.index'],
                    ['Payments', $stats['payments'], 'payments.index'],
                    ['Unpaid Invoices', $stats['unpaid_invoices'], 'invoices.index']
                ] as $item)

                    <a href="{{ route($item[2]) }}"
                       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                        <p class="text-gray-500 text-sm">{{ $item[0] }}</p>
                        <h3 class="text-3xl font-bold text-blue-700 mt-2">
                            {{ $item[1] }}
                        </h3>
                    </a>

                @endforeach

            </div>

            <div class="bg-white rounded-xl shadow p-6 mt-6">
                <h3 class="text-lg font-bold text-gray-800 mb-3">
                    Total Revenue
                </h3>
                <p class="text-3xl font-bold text-green-600">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mt-6">
                <h3 class="text-lg font-bold mb-4">Latest Invoices</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b text-gray-600">
                                <th class="p-3">Invoice Number</th>
                                <th class="p-3">Customer</th>
                                <th class="p-3">Amount</th>
                                <th class="p-3">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($latestInvoices as $invoice)
                                <tr class="border-b">
                                    <td class="p-3">{{ $invoice->invoice_number }}</td>
                                    <td class="p-3">
                                        {{ $invoice->subscription?->customer?->name ?? 'N/A' }}
                                    </td>
                                    <td class="p-3">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3">{{ ucfirst($invoice->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-gray-500">
                                        No invoices available yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>