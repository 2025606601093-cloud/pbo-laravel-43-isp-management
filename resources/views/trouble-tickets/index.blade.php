<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">Trouble Tickets Management</h2>

                    <a href="{{ route('trouble-tickets.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Create Ticket
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="p-3 border">Ticket Number</th>
                                <th class="p-3 border">Customer</th>
                                <th class="p-3 border">Subject</th>
                                <th class="p-3 border">Priority</th>
                                <th class="p-3 border">Status</th>
                                <th class="p-3 border">Reported At</th>
                                <th class="p-3 border">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td class="p-3 border">{{ $ticket->ticket_number }}</td>
                                    <td class="p-3 border">{{ $ticket->customer->name }}</td>
                                    <td class="p-3 border">{{ $ticket->subject }}</td>
                                    <td class="p-3 border">{{ ucfirst($ticket->priority) }}</td>
                                    <td class="p-3 border">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</td>
                                    <td class="p-3 border">{{ $ticket->reported_at->format('Y-m-d') }}</td>
                                    <td class="p-3 border whitespace-nowrap">
                                        <a href="{{ route('trouble-tickets.show', $ticket) }}"
                                           class="text-blue-600">View</a>

                                        <a href="{{ route('trouble-tickets.edit', $ticket) }}"
                                           class="text-yellow-600 ml-2">Edit</a>

                                        <form action="{{ route('trouble-tickets.destroy', $ticket) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete this ticket?')"
                                                    class="text-red-600 ml-2">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center">
                                        No trouble tickets found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $tickets->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>