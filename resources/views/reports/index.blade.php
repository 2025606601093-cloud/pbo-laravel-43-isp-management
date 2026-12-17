<x-app-layout>
    <div class="p-6">

        <h2 class="text-2xl font-bold text-slate-800 mb-6">
            Reports & Statistics
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Total Customers</p>
                <h3 class="text-3xl font-bold text-blue-600">
                    {{ $report['total_customers'] }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Internet Packages</p>
                <h3 class="text-3xl font-bold text-indigo-600">
                    {{ $report['total_packages'] }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Subscriptions</p>
                <h3 class="text-3xl font-bold text-purple-600">
                    {{ $report['total_subscriptions'] }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Total Invoices</p>
                <h3 class="text-3xl font-bold text-slate-800">
                    {{ $report['total_invoices'] }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Paid Invoices</p>
                <h3 class="text-3xl font-bold text-green-600">
                    {{ $report['paid_invoices'] }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Unpaid Invoices</p>
                <h3 class="text-3xl font-bold text-red-600">
                    {{ $report['unpaid_invoices'] }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-500">Successful Payments</p>
                <h3 class="text-3xl font-bold text-teal-600">
                    {{ $report['total_payments'] }}
                </h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-xl shadow">
                <p class="text-slate-300">Total Revenue</p>
                <h3 class="text-2xl font-bold text-white mt-2">
                    Rp {{ number_format($report['total_revenue'], 0, ',', '.') }}
                </h3>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-4">
                Monthly Revenue - {{ date('Y') }}
            </h3>

            @forelse($monthlyRevenue as $item)
                <div class="flex justify-between border-b py-3">
                    <span>Month {{ $item->month }}</span>
                    <strong>
                        Rp {{ number_format($item->total, 0, ',', '.') }}
                    </strong>
                </div>
            @empty
                <p class="text-slate-500">
                    No revenue data available.
                </p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-4">
                Recent Payments
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="p-3">Invoice</th>
                            <th class="p-3">Customer</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentPayments as $payment)
                            <tr class="border-b">
                                <td class="p-3">
                                    {{ $payment->invoice?->invoice_number }}
                                </td>
                                <td class="p-3">
                                    {{ $payment->invoice?->subscription?->customer?->name }}
                                </td>
                                <td class="p-3">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="p-3">
                                    {{ $payment->payment_date }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-5 text-center text-slate-500">
                                    No payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>