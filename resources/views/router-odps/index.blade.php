<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">Router / ODP Management</h2>

                    <a href="{{ route('router-odps.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Add Device
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border-collapse border">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="p-3 border">Code</th>
                            <th class="p-3 border">Name</th>
                            <th class="p-3 border">Type</th>
                            <th class="p-3 border">Location</th>
                            <th class="p-3 border">Status</th>
                            <th class="p-3 border">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($devices as $device)
                            <tr>
                                <td class="p-3 border">{{ $device->device_code }}</td>
                                <td class="p-3 border">{{ $device->name }}</td>
                                <td class="p-3 border">{{ strtoupper($device->device_type) }}</td>
                                <td class="p-3 border">{{ $device->location }}</td>
                                <td class="p-3 border">{{ ucfirst($device->status) }}</td>
                                <td class="p-3 border">
                                    <a href="{{ route('router-odps.show', $device) }}"
                                       class="text-blue-600">View</a>

                                    <a href="{{ route('router-odps.edit', $device) }}"
                                       class="text-yellow-600 ml-2">Edit</a>

                                    <form action="{{ route('router-odps.destroy', $device) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Delete this device?')"
                                                class="text-red-600 ml-2">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center">
                                    No network devices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $devices->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>