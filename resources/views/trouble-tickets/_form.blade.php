<div class="space-y-4">

    <div>
        <label class="block font-medium">Ticket Number</label>
        <input type="text" name="ticket_number"
               value="{{ old('ticket_number', $troubleTicket->ticket_number ?? '') }}"
               class="w-full border-gray-300 rounded-md">
        @error('ticket_number')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Customer</label>
        <select name="customer_id" class="w-full border-gray-300 rounded-md">
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    @selected(old('customer_id', $troubleTicket->customer_id ?? '') == $customer->id)>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>
        @error('customer_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Router / ODP (Optional)</label>
        <select name="router_odp_id" class="w-full border-gray-300 rounded-md">
            <option value="">No Device Selected</option>
            @foreach($devices as $device)
                <option value="{{ $device->id }}"
                    @selected(old('router_odp_id', $troubleTicket->router_odp_id ?? '') == $device->id)>
                    {{ $device->device_code }} - {{ $device->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-medium">Subject</label>
        <input type="text" name="subject"
               value="{{ old('subject', $troubleTicket->subject ?? '') }}"
               class="w-full border-gray-300 rounded-md">
        @error('subject')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Description</label>
        <textarea name="description" rows="4"
                  class="w-full border-gray-300 rounded-md">{{ old('description', $troubleTicket->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Priority</label>
        <select name="priority" class="w-full border-gray-300 rounded-md">
            @foreach(['low', 'medium', 'high'] as $priority)
                <option value="{{ $priority }}"
                    @selected(old('priority', $troubleTicket->priority ?? 'medium') == $priority)>
                    {{ ucfirst($priority) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-medium">Status</label>
        <select name="status" class="w-full border-gray-300 rounded-md">
            @foreach(['open', 'in_progress', 'resolved', 'closed'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $troubleTicket->status ?? 'open') == $status)>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-medium">Reported At</label>
        <input type="date" name="reported_at"
               value="{{ old('reported_at', isset($troubleTicket) ? $troubleTicket->reported_at->format('Y-m-d') : date('Y-m-d')) }}"
               class="w-full border-gray-300 rounded-md">
        @error('reported_at')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Resolved At (Optional)</label>
        <input type="date" name="resolved_at"
               value="{{ old('resolved_at', isset($troubleTicket->resolved_at) ? $troubleTicket->resolved_at->format('Y-m-d') : '') }}"
               class="w-full border-gray-300 rounded-md">
        @error('resolved_at')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded">
        Save Ticket
    </button>

</div>