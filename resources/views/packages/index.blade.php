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

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                    <form method="GET" action="{{ route('packages.index') }}"
                          class="flex flex-wrap items-center gap-3">

                        <input type="text" name="search"
                            value="{{ request('search') }}"
                            placeholder="Search package..."
                            class="border border-gray-300 rounded-lg p-2">

                        <div class="flex flex-col gap-1">
                            <label for="status"
                                class="text-sm font-bold text-gray-700">
                                Filter by Status
                            </label>

                            <select id="status" name="status"
                                onchange="this.form.submit()"
                                class="border-2 border-blue-500 rounded-lg p-2 bg-white text-gray-800 cursor-pointer min-w-[170px] font-semibold focus:ring-2 focus:ring-blue-300">

                                <option value=""
                                    {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>
                                    All Statuses
                                </option>

                                <option value="active"
                                    {{ request('status') === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive"
                                    {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                        <button type="submit"
                            class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">
                            Search
                        </button>

                        <a href="{{ route('packages.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                            Reset
                        </a>
                    </form>

                    <a href="{{ route('packages.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        + Add Package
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
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3">
                                        {{ $package->name }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $package->speed_mbps }} Mbps
                                    </td>

                                    <td class="border p-3">
                                        Rp {{ number_format($package->price, 0, ',', '.') }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $package->duration_days }} Days
                                    </td>

                                    <td class="border p-3">
                                        @if($package->is_active)
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                                Active
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="border p-3 whitespace-nowrap">
                                        <a href="{{ route('packages.show', $package) }}"
                                           class="text-blue-600 hover:underline">
                                            View
                                        </a>

                                        <a href="{{ route('packages.edit', $package) }}"
                                           class="text-green-600 hover:underline ml-2">
                                            Edit
                                        </a>

                                        <form action="{{ route('packages.destroy', $package) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Delete this package?')"
                                                class="text-red-600 hover:underline ml-2">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-5 text-gray-500">
                                        No packages found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $packages->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>