<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-2xl font-bold text-slate-800 mb-6">
                Add New Payment
            </h2>

            <form action="{{ route('payments.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-bold mb-2">Invoice</label>

                    <select name="invoice_id"
                            class="w-full border-slate-300 rounded-lg">
                        <option value="">Select Invoice</option>

                        @foreach($invoices as $invoice)
                            <option value="{{ $invoice->id }}"
                                @selected(old('invoice_id') == $invoice->id)>
                                {{ $invoice->invoice_number }}
                                - {{ $invoice->subscription?->customer?->name }}
                                - Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>

                    @error('invoice_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block font-bold mb-2">Amount (Rp)</label>

                    <input type="number" name="amount"
                           value="{{ old('amount') }}"
                           min="0.01" step="0.01"
                           class="w-full border-slate-300 rounded-lg"
                           required>

                    @error('amount')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block font-bold mb-2">Payment Date</label>

                    <input type="date" name="payment_date"
                           value="{{ old('payment_date', date('Y-m-d')) }}"
                           class="w-full border-slate-300 rounded-lg"
                           required>

                    @error('payment_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block font-bold mb-2">Payment Method</label>

                    <select name="payment_method"
                            class="w-full border-slate-300 rounded-lg"
                            required>
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="e_wallet">E-Wallet</option>
                    </select>

                    @error('payment_method')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg">
                        Save Payment
                    </button>

                    <a href="{{ route('payments.index') }}"
                       class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-6 py-3 rounded-lg">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>