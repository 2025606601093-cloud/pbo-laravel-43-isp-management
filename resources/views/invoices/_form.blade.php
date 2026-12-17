<div class="space-y-4">

    <div>
        <label class="block font-semibold mb-1">Subscription</label>
        <select name="subscription_id" class="w-full border-slate-300 rounded-lg">
            <option value="">Select Subscription</option>
            @foreach($subscriptions as $subscription)
                <option value="{{ $subscription->id }}"
                    @selected(old('subscription_id', $invoice->subscription_id ?? '') == $subscription->id)>
                    {{ $subscription->customer?->name }}
                    - {{ $subscription->internetPackage?->name }}
                </option>
            @endforeach
        </select>
        @error('subscription_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Invoice Number</label>
        <input type="text" name="invoice_number"
            value="{{ old('invoice_number', $invoice->invoice_number ?? '') }}"
            class="w-full border-slate-300 rounded-lg">
        @error('invoice_number')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Amount (IDR)</label>
        <input type="number" step="0.01" name="amount"
            value="{{ old('amount', $invoice->amount ?? '') }}"
            class="w-full border-slate-300 rounded-lg">
        @error('amount')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Issue Date</label>
        <input type="date" name="issue_date"
            value="{{ old('issue_date', $invoice->issue_date ?? date('Y-m-d')) }}"
            class="w-full border-slate-300 rounded-lg">
        @error('issue_date')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Due Date</label>
        <input type="date" name="due_date"
            value="{{ old('due_date', $invoice->due_date ?? '') }}"
            class="w-full border-slate-300 rounded-lg">
        @error('due_date')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border-slate-300 rounded-lg">
            @foreach(['unpaid', 'paid', 'overdue'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $invoice->status ?? 'unpaid') == $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg shadow">
        Save Invoice
    </button>

    <a href="{{ route('invoices.index') }}" class="text-slate-600 ml-3">
        Cancel
    </a>

</div>