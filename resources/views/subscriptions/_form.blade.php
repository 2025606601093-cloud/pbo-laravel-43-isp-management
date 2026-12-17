<div class="space-y-4">

    <div>
        <label class="block font-semibold mb-1">Customer</label>
        <select name="customer_id" class="w-full border-slate-300 rounded-lg">
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    @selected(old('customer_id', $subscription->customer_id ?? '') == $customer->id)>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>
        @error('customer_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Internet Package</label>
        <select name="internet_package_id" class="w-full border-slate-300 rounded-lg">
            <option value="">Select Package</option>
            @foreach($packages as $package)
                <option value="{{ $package->id }}"
                    @selected(old('internet_package_id', $subscription->internet_package_id ?? '') == $package->id)>
                    {{ $package->name }} - {{ $package->speed_mbps }} Mbps
                </option>
            @endforeach
        </select>
        @error('internet_package_id')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Start Date</label>
        <input type="date" name="start_date"
            value="{{ old('start_date', $subscription->start_date ?? '') }}"
            class="w-full border-slate-300 rounded-lg">
        @error('start_date')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">End Date</label>
        <input type="date" name="end_date"
            value="{{ old('end_date', $subscription->end_date ?? '') }}"
            class="w-full border-slate-300 rounded-lg">
        @error('end_date')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border-slate-300 rounded-lg">
            @foreach(['active', 'inactive', 'expired'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $subscription->status ?? 'active') == $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg shadow">
        Save Subscription
    </button>

    <a href="{{ route('subscriptions.index') }}"
       class="text-slate-600 ml-3">Cancel</a>
</div>