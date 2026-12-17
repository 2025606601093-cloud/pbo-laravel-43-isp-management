<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Package Details</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded shadow space-y-3">
            <p><strong>Name:</strong> {{ $package->name }}</p>
            <p><strong>Speed:</strong> {{ $package->speed_mbps }} Mbps</p>
            <p><strong>Price:</strong> Rp {{ number_format($package->price, 0, ',', '.') }}</p>
            <p><strong>Duration:</strong> {{ $package->duration_days }} Days</p>
            <p><strong>Description:</strong> {{ $package->description }}</p>
            <p><strong>Status:</strong> {{ $package->is_active ? 'Active' : 'Inactive' }}</p>

            <a href="{{ route('packages.index') }}" class="text-blue-600">
                Back to Packages
            </a>
        </div>
    </div>
</x-app-layout>