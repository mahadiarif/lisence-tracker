<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\MotherBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BusinessController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('business.access', only: ['show', 'edit', 'update', 'destroy']),
        ];
    }

    /**
     * Display a listing of child businesses.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $businesses = Business::with('motherBusiness')->paginate(10);
        } else {
            $businesses = Business::where('mother_business_id', $user->mother_business_id)
                ->with('motherBusiness')
                ->paginate(10);
        }

        return view('businesses.index', compact('businesses'));
    }

    /**
     * Show the form for creating a new child business.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isStaff()) {
            abort(403, 'Staff cannot create child businesses.');
        }

        // Get preselected mother business ID if any
        $preselectedMotherId = $request->get('mother_id');

        // Dropdown data for mother businesses if Super Admin
        $motherBusinesses = [];
        if ($user->isSuperAdmin()) {
            $motherBusinesses = MotherBusiness::orderBy('name')->get();
        }

        return view('businesses.create', compact('motherBusinesses', 'preselectedMotherId'));
    }

    /**
     * Store a newly created child business.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->isStaff()) {
            abort(403, 'Staff cannot create child businesses.');
        }

        $validated = $request->validate([
            'mother_business_id' => $user->isSuperAdmin() ? 'required|exists:mother_businesses,id' : 'nullable',
            'name' => 'required|string|max:255',
            'branch_name' => 'nullable|string|max:255',
            'registration_number' => 'required|string|max:255',
            'trade_license_number' => 'nullable|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        // Auto-assign mother business id if not Super Admin
        if (!$user->isSuperAdmin()) {
            $validated['mother_business_id'] = $user->mother_business_id;
        }

        $business = Business::create($validated);

        return redirect()->route('businesses.show', $business->id)->with('success', 'Child business created successfully.');
    }

    /**
     * Display the specified child business.
     */
    public function show($id)
    {
        $business = Business::with(['motherBusiness', 'documents.documentType'])->findOrFail($id);
        return view('businesses.show', compact('business'));
    }

    /**
     * Show the form for editing the specified child business.
     */
    public function edit($id)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff cannot edit child businesses.');
        }

        $business = Business::findOrFail($id);
        
        $motherBusinesses = [];
        if ($user->isSuperAdmin()) {
            $motherBusinesses = MotherBusiness::orderBy('name')->get();
        }

        return view('businesses.edit', compact('business', 'motherBusinesses'));
    }

    /**
     * Update the specified child business.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff cannot update child businesses.');
        }

        $validated = $request->validate([
            'mother_business_id' => $user->isSuperAdmin() ? 'required|exists:mother_businesses,id' : 'nullable',
            'name' => 'required|string|max:255',
            'branch_name' => 'nullable|string|max:255',
            'registration_number' => 'required|string|max:255',
            'trade_license_number' => 'nullable|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        if (!$user->isSuperAdmin()) {
            unset($validated['mother_business_id']); // Block alteration of mother business association
        }

        $business = Business::findOrFail($id);
        $business->update($validated);

        return redirect()->route('businesses.show', $business->id)->with('success', 'Child business updated successfully.');
    }

    /**
     * Remove the specified child business.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff cannot delete child businesses.');
        }

        $business = Business::findOrFail($id);
        $business->delete();

        return redirect()->route('businesses.index')->with('success', 'Child business deleted successfully.');
    }
}
