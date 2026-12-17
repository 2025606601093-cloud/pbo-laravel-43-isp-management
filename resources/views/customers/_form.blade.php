<div class="space-y-4">
    <div>
        <label class="block mb-1">Customer Code</label>
        <input name="customer_code" value="{{ old('customer_code', $customer?->customer_code) }}"
               class="w-full border rounded p-2" required>
        @error('customer_code') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Full Name</label>
        <input name="name" value="{{ old('name', $customer?->name) }}"
               class="w-full border rounded p-2" required>
        @error('name') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer?->email) }}"
               class="w-full border rounded p-2">
        @error('email') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Phone</label>
        <input name="phone" value="{{ old('phone', $customer?->phone) }}"
               class="w-full border rounded p-2" required>
        @error('phone') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Address</label>
        <textarea name="address" class="w-full border rounded p-2" required>{{ old('address', $customer?->address) }}</textarea>
        @error('address') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Status</label>
        <select name="status" class="w-full border rounded p-2" required>
            <option value="active" @selected(old('status', $customer?->status ?? 'active') == 'active')>Active</option>
            <option value="inactive" @selected(old('status', $customer?->status) == 'inactive')>Inactive</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-5 py-2 rounded">Save Customer</button>
    <a href="{{ route('customers.index') }}" class="ml-2 text-gray-600">Cancel</a>
</div>