<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800">Edit Subscription</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white p-6 rounded-xl shadow">
            <form method="POST" action="{{ route('subscriptions.update', $subscription) }}">
                @csrf
                @method('PUT')
                @include('subscriptions._form')
            </form>
        </div>
    </div>
</x-app-layout>