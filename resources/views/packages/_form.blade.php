<div class="space-y-4">

    <div>
        <label class="block mb-1">Package Name</label>
        <input type="text" name="name"
            value="{{ old('name', $package->name ?? '') }}"
            class="w-full border rounded p-2">
        @error('name') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Plan Type</label>
        <select name="plan_type" class="w-full border rounded p-2">
            <option value="home_fiber"
                @selected(old('plan_type', $package->plan_type ?? 'home_fiber') === 'home_fiber')>
                Home Fiber
            </option>
            <option value="business_dedicated"
                @selected(old('plan_type', $package->plan_type ?? '') === 'business_dedicated')>
                Business Dedicated
            </option>
        </select>
        @error('plan_type') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Speed (Mbps)</label>
        <input type="number" name="speed_mbps"
            value="{{ old('speed_mbps', $package->speed_mbps ?? '') }}"
            class="w-full border rounded p-2">
        @error('speed_mbps') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Price (IDR)</label>
        <input type="number" step="0.01" name="price"
            value="{{ old('price', $package->price ?? '') }}"
            class="w-full border rounded p-2">
        @error('price') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Duration (Days)</label>
        <input type="number" name="duration_days"
            value="{{ old('duration_days', $package->duration_days ?? 30) }}"
            class="w-full border rounded p-2">
        @error('duration_days') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border rounded p-2">{{ old('description', $package->description ?? '') }}</textarea>
        @error('description') <p class="text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label>
            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', $package->is_active ?? true))>
            Active Package
        </label>
    </div>

    <button type="submit"
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-lg shadow">
        Save Package
    </button>

    <a href="{{ route('packages.index') }}" class="ml-2 text-gray-600">
        Cancel
    </a>

</div>