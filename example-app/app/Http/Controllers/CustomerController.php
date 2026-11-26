<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = Customer::query()
            ->when($search, function ($query, $search) {
                $lower = mb_strtolower(trim($search));
                $digits = preg_replace('/[^0-9]/', '', $search);
                $query->where(function ($sub) use ($lower, $digits) {
                    $sub->whereRaw('LOWER(name) LIKE ?', ["%{$lower}%"])
                        ->orWhereRaw('LOWER(address) LIKE ?', ["%{$lower}%"]);
                    if (!empty($digits)) {
                        $phoneSearch = str_starts_with($digits, '09') ? substr($digits, 1) : $digits;
                        $sub->orWhere('phone', 'like', "%{$phoneSearch}%");
                    } else {
                        $sub->orWhereRaw('LOWER(phone) LIKE ?', ["%{$lower}%"]);
                    }
                });
            })
            ->withCount('orders')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'sms_consent' => ['nullable'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $normalizedPhone = Customer::normalizePhone($request->input('phone'));

        // Check duplicate phone
        $existing = Customer::where('phone', $normalizedPhone)->first();
        if ($existing && !$request->boolean('allow_duplicate')) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'duplicate',
                    'message' => 'Customer with this phone number already exists: ' . $existing->name,
                    'customer' => $existing,
                ], 422);
            }
            return back()->withInput()->with('warning', "A customer with phone {$normalizedPhone} already exists ({$existing->name}).");
        }

        $smsConsent = $request->boolean('sms_consent', true);

        $customer = Customer::create([
            'name' => trim($request->input('name')),
            'phone' => $normalizedPhone,
            'address' => $request->input('address'),
            'sms_consent' => $smsConsent,
            'consent_at' => $smsConsent ? now() : null,
            'notes' => $request->input('notes'),
        ]);

        ActivityLog::log('Created customer', 'customers', $customer->id, ['name' => $customer->name, 'phone' => $customer->phone]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'customer' => $customer,
            ]);
        }

        $redirect = $request->input('redirect_to');
        if ($redirect === 'orders.create') {
            return redirect()->route('orders.create', ['customer_id' => $customer->id])
                ->with('success', "Customer {$customer->name} registered. Proceed with order.");
        }

        return redirect()->route('customers.show', $customer)
            ->with('success', "Customer {$customer->name} registered successfully.");
    }

    public function show(Customer $customer)
    {
        $customer->load(['orders.items', 'orders.payments', 'smsLogs']);

        $totalSpent = $customer->orders->where('status', '!=', 'cancelled')->sum('total');
        $totalPaid = $customer->orders->where('status', '!=', 'cancelled')->sum('amount_paid');
        $outstandingBalance = max(0, $totalSpent - $totalPaid);

        return view('customers.show', compact('customer', 'totalSpent', 'totalPaid', 'outstandingBalance'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'sms_consent' => ['nullable'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $normalizedPhone = Customer::normalizePhone($request->input('phone'));
        $smsConsent = $request->boolean('sms_consent');

        $consentAt = $customer->consent_at;
        if ($smsConsent && !$customer->sms_consent) {
            $consentAt = now();
        } elseif (!$smsConsent) {
            $consentAt = null;
        }

        $customer->update([
            'name' => trim($request->input('name')),
            'phone' => $normalizedPhone,
            'address' => $request->input('address'),
            'sms_consent' => $smsConsent,
            'consent_at' => $consentAt,
            'notes' => $request->input('notes'),
        ]);

        ActivityLog::log('Updated customer', 'customers', $customer->id);

        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated successfully.');
    }

    /**
     * Live search for customers (used by Order Intake modal/autocomplete)
     */
    public function search(Request $request)
    {
        $q = trim((string)$request->input('query', ''));
        if (strlen($q) < 1) {
            return response()->json([]);
        }

        $lower = mb_strtolower($q);
        $digits = preg_replace('/[^0-9]/', '', $q);

        $customers = Customer::where(function ($query) use ($lower, $digits, $q) {
                $query->whereRaw('LOWER(name) LIKE ?', ["%{$lower}%"])
                    ->orWhereRaw('LOWER(address) LIKE ?', ["%{$lower}%"]);
                if (!empty($digits)) {
                    $phoneSearch = str_starts_with($digits, '09') ? substr($digits, 1) : $digits;
                    $query->orWhere('phone', 'like', "%{$phoneSearch}%");
                } else {
                    $query->orWhereRaw('LOWER(phone) LIKE ?', ["%{$lower}%"]);
                }
            })
            ->limit(10)
            ->get(['id', 'name', 'phone', 'address', 'sms_consent']);

        return response()->json($customers);
    }

    public function destroy(Customer $customer)
    {
        $name = $customer->name;

        $customer->delete();

        ActivityLog::log("Deleted customer '{$name}'", 'customers', null, ['name' => $name]);

        return redirect()->route('customers.index')->with('success', "Customer '{$name}' and related records were deleted successfully.");
    }
}

