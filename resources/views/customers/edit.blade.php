<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Customer</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('customers.update', $customer) }}">
                @csrf
                @method('PUT')
                @include('customers._form', ['customer' => $customer])
            </form>
        </div>
    </div>
</x-app-layout>