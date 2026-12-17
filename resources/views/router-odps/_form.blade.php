<div class="space-y-4">

    <div>
        <label class="block font-medium">Device Code</label>
        <input type="text" name="device_code"
               value="{{ old('device_code', $routerOdp->device_code ?? '') }}"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('device_code')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Device Name</label>
        <input type="text" name="name"
               value="{{ old('name', $routerOdp->name ?? '') }}"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('name')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Device Type</label>
        <select name="device_type" class="w-full border-gray-300 rounded-md shadow-sm">
            <option value="router" @selected(old('device_type', $routerOdp->device_type ?? '') == 'router')>Router</option>
            <option value="odp" @selected(old('device_type', $routerOdp->device_type ?? '') == 'odp')>ODP</option>
        </select>
        @error('device_type')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Location</label>
        <input type="text" name="location"
               value="{{ old('location', $routerOdp->location ?? '') }}"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('location')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">IP Address</label>
        <input type="text" name="ip_address"
               value="{{ old('ip_address', $routerOdp->ip_address ?? '') }}"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('ip_address')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium">Status</label>
        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
            @foreach(['active', 'inactive', 'maintenance'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $routerOdp->status ?? 'active') == $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-medium">Description</label>
        <textarea name="description"
                  class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $routerOdp->description ?? '') }}</textarea>
    </div>

    <button type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded">
        Save Device
    </button>

</div>