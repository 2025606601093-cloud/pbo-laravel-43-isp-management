<?php

namespace App\Http\Controllers;

use App\Models\RouterOdp;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouterOdpController extends Controller
{
    public function index()
    {
        $devices = RouterOdp::latest()->paginate(10);

        return view('router-odps.index', compact('devices'));
    }

    public function create()
    {
        return view('router-odps.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'device_code' => 'required|string|max:255|unique:router_odps',
            'name' => 'required|string|max:255',
            'device_type' => 'required|in:router,odp',
            'location' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'status' => 'required|in:active,inactive,maintenance',
            'description' => 'nullable|string',
        ]);

        RouterOdp::create($data);

        return redirect()->route('router-odps.index')
            ->with('success', 'Network device added successfully.');
    }

    public function show(RouterOdp $routerOdp)
    {
        return view('router-odps.show', compact('routerOdp'));
    }

    public function edit(RouterOdp $routerOdp)
    {
        return view('router-odps.edit', compact('routerOdp'));
    }

    public function update(Request $request, RouterOdp $routerOdp)
    {
        $data = $request->validate([
            'device_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('router_odps')->ignore($routerOdp->id),
            ],
            'name' => 'required|string|max:255',
            'device_type' => 'required|in:router,odp',
            'location' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'status' => 'required|in:active,inactive,maintenance',
            'description' => 'nullable|string',
        ]);

        $routerOdp->update($data);

        return redirect()->route('router-odps.index')
            ->with('success', 'Network device updated successfully.');
    }

    public function destroy(RouterOdp $routerOdp)
    {
        $routerOdp->delete();

        return redirect()->route('router-odps.index')
            ->with('success', 'Network device deleted successfully.');
    }
}