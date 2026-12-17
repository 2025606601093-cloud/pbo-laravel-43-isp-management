<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h2 class="text-xl font-bold mb-6">Edit Trouble Ticket</h2>

                <form action="{{ route('trouble-tickets.update', $troubleTicket) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    @include('trouble-tickets._form')
                </form>

                <a href="{{ route('trouble-tickets.index') }}"
                   class="inline-block mt-4 text-gray-600">
                    Back to Tickets
                </a>

            </div>
        </div>
    </div>
</x-app-layout>