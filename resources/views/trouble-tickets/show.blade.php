<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h2 class="text-xl font-bold mb-6">Trouble Ticket Details</h2>

                <div class="space-y-4">
                    <p><strong>Ticket Number:</strong> {{ $troubleTicket->ticket_number }}</p>
                    <p><strong>Customer:</strong> {{ $troubleTicket->customer->name }}</p>
                    <p><strong>Router / ODP:</strong> {{ $troubleTicket->routerOdp->name ?? 'Not assigned' }}</p>
                    <p><strong>Subject:</strong> {{ $troubleTicket->subject }}</p>
                    <p><strong>Description:</strong> {{ $troubleTicket->description }}</p>
                    <p><strong>Priority:</strong> {{ ucfirst($troubleTicket->priority) }}</p>
                    <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $troubleTicket->status)) }}</p>
                    <p><strong>Reported At:</strong> {{ $troubleTicket->reported_at->format('Y-m-d') }}</p>
                    <p><strong>Resolved At:</strong> {{ $troubleTicket->resolved_at?->format('Y-m-d') ?? 'Not resolved' }}</p>
                </div>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('trouble-tickets.edit', $troubleTicket) }}"
                       class="bg-yellow-500 text-white px-4 py-2 rounded">
                        Edit
                    </a>

                    <a href="{{ route('trouble-tickets.index') }}"
                       class="bg-gray-600 text-white px-4 py-2 rounded">
                        Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>