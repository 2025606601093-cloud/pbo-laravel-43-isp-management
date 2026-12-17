<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Internet Package</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('packages.update', $package) }}">
                @csrf
                @method('PUT')
                @include('packages._form')
            </form>
        </div>
    </div>
</x-app-layout>