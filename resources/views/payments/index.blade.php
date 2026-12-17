<x-app-layout>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">
                Payment Management
            </h2>

            <a href="{{ route('payments.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-bold">
                + Add Payment
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-900 text-white">
                    <tr>
                        <th class="p-4">#</th>
                        <th class="p-4">Invoice</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Payment Date</th>
                        <th class="p-4">Method</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="p-4">{{ $loop->iteration }}</td>

                            <td class="p-4">
                                {{ $payment->invoice?->invoice_number }}
                            </td>

                            <td class="p-4">
                                {{ $payment->invoice?->subscription?->customer?->name }}
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="p-4">{{ $payment->payment_date }}</td>

                            <td class="p-4">
                                {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                            </td>

                            <td class="p-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                <a href="{{ route('payments.show', $payment) }}"
                                   class="text-blue-600 font-bold mr-2">View</a>

                                <a href="{{ route('payments.edit', $payment) }}"
                                   class="text-indigo-600 font-bold mr-2">Edit</a>

                                <form action="{{ route('payments.destroy', $payment) }}"
                                      method="POST" class="inline"
                                      onsubmit="return confirm('Delete this payment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 font-bold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-500">
                                No payments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    </div>
</x-app-layout>