<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pricing_type' => ['required', Rule::in(['base_plus_excess', 'per_kg_with_min', 'per_piece', 'fixed_per_load', 'fixed_addon'])],
            'base_price' => ['nullable', 'numeric', 'min:0'],
            'min_qty' => ['nullable', 'numeric', 'min:0'],
            'excess_rate' => ['nullable', 'numeric', 'min:0'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'unit_label' => ['required', 'string', 'max:50'],
            'includes_supplies' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $service = Service::create([
            'name' => $validated['name'],
            'pricing_type' => $validated['pricing_type'],
            'base_price' => $validated['base_price'] ?? 0,
            'min_qty' => $validated['min_qty'] ?? 0,
            'excess_rate' => $validated['excess_rate'] ?? 0,
            'rate' => $validated['rate'] ?? 0,
            'unit_label' => $validated['unit_label'],
            'includes_supplies' => $request->has('includes_supplies'),
            'active' => true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        ActivityLog::log('Created service', 'services', $service->id, ['name' => $service->name]);
        \Illuminate\Support\Facades\Cache::forget('active_services_catalog_v2');

        return redirect()->route('services.index')->with('success', "Service '{$service->name}' added successfully.");
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pricing_type' => ['required', Rule::in(['base_plus_excess', 'per_kg_with_min', 'per_piece', 'fixed_per_load', 'fixed_addon'])],
            'base_price' => ['nullable', 'numeric', 'min:0'],
            'min_qty' => ['nullable', 'numeric', 'min:0'],
            'excess_rate' => ['nullable', 'numeric', 'min:0'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'unit_label' => ['required', 'string', 'max:50'],
            'includes_supplies' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $service->update([
            'name' => $validated['name'],
            'pricing_type' => $validated['pricing_type'],
            'base_price' => $validated['base_price'] ?? 0,
            'min_qty' => $validated['min_qty'] ?? 0,
            'excess_rate' => $validated['excess_rate'] ?? 0,
            'rate' => $validated['rate'] ?? 0,
            'unit_label' => $validated['unit_label'],
            'includes_supplies' => $request->has('includes_supplies'),
            'active' => $request->has('active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        ActivityLog::log('Updated service', 'services', $service->id, ['name' => $service->name]);
        \Illuminate\Support\Facades\Cache::forget('active_services_catalog_v2');

        return redirect()->route('services.index')->with('success', "Service '{$service->name}' updated successfully.");
    }

    public function toggle(Service $service)
    {
        $service->active = !$service->active;
        $service->save();

        $status = $service->active ? 'activated' : 'deactivated';
        ActivityLog::log("Service {$status}", 'services', $service->id);
        \Illuminate\Support\Facades\Cache::forget('active_services_catalog_v2');

        return back()->with('success', "Service '{$service->name}' has been {$status}.");
    }

    public function destroy(Service $service)
    {
        $name = $service->name;
        $service->delete();

        ActivityLog::log("Deleted service '{$name}'", 'services', null, ['name' => $name]);
        \Illuminate\Support\Facades\Cache::forget('active_services_catalog_v2');

        return redirect()->route('services.index')->with('success', "Service '{$name}' deleted successfully.");
    }
}

