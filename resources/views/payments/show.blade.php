<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-2xl font-bold text-slate-800 mb-6">
                Payment Details
            </h2>

            <div class="space-y-4">

                <div>
                    <p class="text-slate-500">Invoice Number</p>
                    <p class="font-bold">
                        {{ $payment->invoice?->invoice_number }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Customer</p>
                    <p class="font-bold">
                        {{ $payment->invoice?->subscription?->customer?->name }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Amount</p>
                    <p class="font-bold">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Payment Date</p>
                    <p class="font-bold">{{ $payment->payment_date }}</p>
                </div>

                <div>
                    <p class="text-slate-500">Payment Method</p>
                    <p class="font-bold">
                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Status</p>
                    <p class="font-bold text-green-600">
                        {{ ucfirst($payment->status) }}
                    </p>
                </div>

            </div>

            <a href="{{ route('payments.index') }}"
               class="inline-block mt-6 bg-slate-900 text-white px-6 py-3 rounded-lg">
                Back to Payments
            </a>

        </div>
    </div>
</x-app-layout>