<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800">Invoice Details</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded-xl shadow space-y-4">
            <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Customer:</strong> {{ $invoice->subscription?->customer?->name }}</p>
            <p><strong>Package:</strong> {{ $invoice->subscription?->internetPackage?->name }}</p>
            <p><strong>Amount:</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
            <p><strong>Issue Date:</strong> {{ $invoice->issue_date }}</p>
            <p><strong>Due Date:</strong> {{ $invoice->due_date }}</p>
            <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>

            <a href="{{ route('invoices.index') }}"
               class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg">
                Back to Invoices
            </a>
        </div>
    </div>
</x-app-layout>