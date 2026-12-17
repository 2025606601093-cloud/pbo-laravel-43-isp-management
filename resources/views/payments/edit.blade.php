<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-2xl font-bold text-slate-800 mb-6">
                Edit Payment
            </h2>

            <form action="{{ route('payments.update', $payment) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block font-bold mb-2">Invoice</label>

                    <select name="invoice_id"
                            class="w-full border-slate-300 rounded-lg">
                        @foreach($invoices as $invoice)
                            <option value="{{ $invoice->id }}"
                                @selected(old('invoice_id', $payment->invoice_id) == $invoice->id)>
                                {{ $invoice->invoice_number }}
                                - {{ $invoice->subscription?->customer?->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('invoice_id')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block font-bold mb-2">Amount (Rp)</label>

                    <input type="number" name="amount"
                           value="{{ old('amount', $payment->amount) }}"
                           min="0.01" step="0.01"
                           class="w-full border-slate-300 rounded-lg"
                           required>

                    @error('amount')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block font-bold mb-2">Payment Date</label>

                    <input type="date" name="payment_date"
                           value="{{ old('payment_date', $payment->payment_date) }}"
                           class="w-full border-slate-300 rounded-lg"
                           required>
                </div>

                <div class="mb-6">
                    <label class="block font-bold mb-2">Payment Method</label>

                    <select name="payment_method"
                            class="w-full border-slate-300 rounded-lg">
                        @foreach(['cash', 'bank_transfer', 'e_wallet'] as $method)
                            <option value="{{ $method }}"
                                @selected(old('payment_method', $payment->payment_method) == $method)>
                                {{ ucfirst(str_replace('_', ' ', $method)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg">
                    Update Payment
                </button>

                <a href="{{ route('payments.index') }}"
                   class="inline-block bg-slate-200 px-6 py-3 rounded-lg ml-2">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</x-app-layout>