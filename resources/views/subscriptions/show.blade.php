<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800">Subscription Details</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded-xl shadow space-y-4">
            <p><strong>Customer:</strong> {{ $subscription->customer?->name }}</p>
            <p><strong>Package:</strong> {{ $subscription->internetPackage?->name }}</p>
            <p><strong>Speed:</strong> {{ $subscription->internetPackage?->speed_mbps }} Mbps</p>
            <p><strong>Start Date:</strong> {{ $subscription->start_date }}</p>
            <p><strong>End Date:</strong> {{ $subscription->end_date }}</p>
            <p><strong>Status:</strong> {{ ucfirst($subscription->status) }}</p>

            <a href="{{ route('subscriptions.index') }}"
               class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg">
                Back to Subscriptions
            </a>
        </div>
    </div>
</x-app-layout>