<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add New Customer</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf
                @include('customers._form', ['customer' => null])
            </form>
        </div>
    </div>
</x-app-layout>