<?php

namespace App\Http\Controllers;

use App\Models\InternetPackage as InternetPackageModel;
use App\Services\HomeFiberPlan;
use App\Services\BusinessDedicatedPlan;
use App\Services\InternetPackage as InternetPackageService;
use Illuminate\Http\Request;

class InternetPackageController extends Controller
{
    private function makePlan(InternetPackageModel $package): InternetPackageService
    {
        return match ($package->plan_type) {
            'home_fiber' => new HomeFiberPlan($package),
            'business_dedicated' => new BusinessDedicatedPlan($package),
            default => throw new \InvalidArgumentException(
                'Unsupported internet package type.'
            ),
        };
    }

    public function index(Request $request)
    {
        $packages = InternetPackageModel::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when(
                in_array($request->status, ['active', 'inactive']),
                function ($query) use ($request) {
                    $query->where(
                        'is_active',
                        $request->status === 'active'
                    );
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $packages->getCollection()->transform(function ($package) {
            $plan = $this->makePlan($package);

            $package->plan_display_name = $plan->getPlanName();
            $package->plan_features = $plan->getFeatures();

            return $package;
        });

        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'plan_type' => 'required|in:home_fiber,business_dedicated',
            'speed_mbps' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $package = InternetPackageModel::create($data);

        $this->makePlan($package);

        return redirect()->route('packages.index')
            ->with('success', 'Package added successfully.');
    }

    public function show(InternetPackageModel $package)
    {
        $plan = $this->makePlan($package);

        $planData = $plan->getPackageData();
        $features = $plan->getFeatures();

        return view('packages.show', compact(
            'package',
            'plan',
            'planData',
            'features'
        ));
    }

    public function edit(InternetPackageModel $package)
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, InternetPackageModel $package)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'plan_type' => 'required|in:home_fiber,business_dedicated',
            'speed_mbps' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $package->update($data);

        $this->makePlan($package->fresh());

        return redirect()->route('packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(InternetPackageModel $package)
    {
        if ($package->subscriptions()->exists()) {
            return redirect()->route('packages.index')
                ->with('error', 'Cannot delete a package that has subscriptions.');
        }

        $package->delete();

        return redirect()->route('packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}