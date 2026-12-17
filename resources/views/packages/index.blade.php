<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Internet Packages
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow">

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

                <div class="flex justify-between mb-5">
                    <form method="GET" action="{{ route('packages.index') }}">
                        <input type="text" name="search"
                            value="{{ request('search') }}"
                            placeholder="Search package..."
                            class="border rounded p-2">
                        <button class="bg-gray-700 text-white px-4 py-2 rounded">
                            Search
                        </button>
                    </form>

                    <a href="{{ route('packages.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Add Package
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3">Name</th>
                                <th class="border p-3">Speed</th>
                                <th class="border p-3">Price</th>
                                <th class="border p-3">Duration</th>
                                <th class="border p-3">Status</th>
                                <th class="border p-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($packages as $package)
                                <tr>
                                    <td class="border p-3">{{ $package->name }}</td>
                                    <td class="border p-3">{{ $package->speed_mbps }} Mbps</td>
                                    <td class="border p-3">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                                    <td class="border p-3">{{ $package->duration_days }} Days</td>
                                    <td class="border p-3">
                                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                                    </td>
                                    <td class="border p-3">
                                        <a href="{{ route('packages.show', $package) }}"
                                           class="text-blue-600">View</a>

                                        <a href="{{ route('packages.edit', $package) }}"
                                           class="text-green-600 ml-2">Edit</a>

                                        <form action="{{ route('packages.destroy', $package) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Delete this package?')"
                                                class="text-red-600 ml-2">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-5">
                                        No packages found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $packages->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>