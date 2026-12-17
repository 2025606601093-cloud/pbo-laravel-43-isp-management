<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800">Internet Subscriptions</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-slate-800">All Subscriptions</h3>

                    <a href="{{ route('subscriptions.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        + Add Subscription
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-900 text-white">
                            <tr>
                                <th class="p-3">Customer</th>
                                <th class="p-3">Package</th>
                                <th class="p-3">Start Date</th>
                                <th class="p-3">End Date</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($subscriptions as $subscription)
                                <tr class="border-b hover:bg-blue-50">
                                    <td class="p-3">
                                        {{ $subscription->customer?->name ?? 'N/A' }}
                                    </td>
                                    <td class="p-3">
                                        {{ $subscription->internetPackage?->name ?? 'N/A' }}
                                    </td>
                                    <td class="p-3">{{ $subscription->start_date }}</td>
                                    <td class="p-3">{{ $subscription->end_date }}</td>
                                    <td class="p-3">
                                        <span class="px-3 py-1 rounded-full text-sm
                                            {{ $subscription->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700' }}">
                                            {{ ucfirst($subscription->status) }}
                                        </span>
                                    </td>
                                    <td class="p-3 whitespace-nowrap">
                                        <a href="{{ route('subscriptions.show', $subscription) }}"
                                           class="text-blue-600 font-semibold">View</a>

                                        <a href="{{ route('subscriptions.edit', $subscription) }}"
                                           class="text-indigo-600 font-semibold ml-2">Edit</a>

                                        <form method="POST"
                                              action="{{ route('subscriptions.destroy', $subscription) }}"
                                              class="inline"
                                              onsubmit="return confirm('Delete this subscription?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 font-semibold ml-2">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-6 text-slate-500">
                                        No subscriptions found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $subscriptions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>