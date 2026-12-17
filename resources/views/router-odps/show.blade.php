<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h2 class="text-xl font-bold mb-6">Network Device Details</h2>

                <div class="space-y-4">
                    <p><strong>Device Code:</strong> {{ $routerOdp->device_code }}</p>
                    <p><strong>Name:</strong> {{ $routerOdp->name }}</p>
                    <p><strong>Type:</strong> {{ strtoupper($routerOdp->device_type) }}</p>
                    <p><strong>Location:</strong> {{ $routerOdp->location }}</p>
                    <p><strong>IP Address:</strong> {{ $routerOdp->ip_address ?? 'Not set' }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($routerOdp->status) }}</p>
                    <p><strong>Description:</strong> {{ $routerOdp->description ?? 'No description' }}</p>
                </div>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('router-odps.edit', $routerOdp) }}"
                       class="bg-yellow-500 text-white px-4 py-2 rounded">
                        Edit
                    </a>

                    <a href="{{ route('router-odps.index') }}"
                       class="bg-gray-600 text-white px-4 py-2 rounded">
                        Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>