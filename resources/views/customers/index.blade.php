<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Customer Management</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-5">
                <h1 class="text-2xl font-bold">Customers</h1>

                <a href="{{ route('customers.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    + Add Customer
                </a>
            </div>

            <form method="GET" action="{{ route('customers.index') }}"
                  class="mb-5 flex flex-wrap gap-2">

                <input name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, code or phone"
                       class="border rounded p-2 flex-1">

                <select name="status" class="border rounded p-2">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                <button class="bg-gray-800 text-white px-4 py-2 rounded">
                    Search
                </button>

                <a href="{{ route('customers.index') }}"
                   class="bg-gray-300 px-4 py-2 rounded">
                    Reset
                </a>
            </form>

            <div class="bg-white shadow rounded-lg overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Code</th>
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Phone</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)
                            <tr class="border-t">
                                <td class="p-3">{{ $customer->customer_code }}</td>
                                <td class="p-3">{{ $customer->name }}</td>
                                <td class="p-3">{{ $customer->email ?? '-' }}</td>
                                <td class="p-3">{{ $customer->phone }}</td>
                                <td class="p-3">{{ ucfirst($customer->status) }}</td>

                                <td class="p-3 whitespace-nowrap">
                                    <a class="text-blue-600"
                                       href="{{ route('customers.show', $customer) }}">
                                        View
                                    </a>

                                    <a class="text-green-600 ml-2"
                                       href="{{ route('customers.edit', $customer) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('customers.destroy', $customer) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Delete this customer?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-600 ml-2">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-5 text-center">
                                    No customers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $customers->links() }}
            </div>

        </div>
    </div>
</x-app-layout>