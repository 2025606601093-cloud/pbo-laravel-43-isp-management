<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Customer Details</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded-lg shadow space-y-3">
            <p><strong>Code:</strong> {{ $customer->customer_code }}</p>
            <p><strong>Name:</strong> {{ $customer->name }}</p>
            <p><strong>Email:</strong> {{ $customer->email ?? '-' }}</p>
            <p><strong>Phone:</strong> {{ $customer->phone }}</p>
            <p><strong>Address:</strong> {{ $customer->address }}</p>
            <p><strong>Status:</strong> {{ ucfirst($customer->status) }}</p>
            <p><strong>Subscriptions:</strong> {{ $customer->subscriptions()->count() }}</p>

            <a href="{{ route('customers.edit', $customer) }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded">
                Edit Customer
            </a>

            <a href="{{ route('customers.index') }}" class="ml-2 text-gray-600">
                Back
            </a>
        </div>
    </div>
</x-app-layout>