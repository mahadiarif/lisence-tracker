<?php

namespace App\Http\Controllers;

use App\Models\MotherBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MotherBusinessController extends Controller
{
    /**
     * Display a listing of mother businesses or redirect if not super admin.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            $motherBusinesses = MotherBusiness::paginate(10);
            return view('mother-businesses.index', compact('motherBusinesses'));
        }

        // If not super admin, redirect to show page for their own mother business
        if ($user->mother_business_id) {
            return redirect()->route('mother-businesses.show', $user->mother_business_id);
        }

        return redirect()->route('dashboard')->with('error', 'No Mother Business linked to your account.');
    }

    /**
     * Show the form for creating a new mother business.
     */
    public function create()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only Super Admins can create new Mother Businesses directly.');
        }
        return view('mother-businesses.create');
    }

    /**
     * Store a newly created mother business.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only Super Admins can create new Mother Businesses directly.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        MotherBusiness::create($validated);

        return redirect()->route('mother-businesses.index')->with('success', 'Mother Business created successfully.');
    }

    /**
     * Display the specified mother business.
     */
    public function show($id)
    {
        $user = Auth::user();
        $id = (int)$id;

        // Middleware checks verify access scope, double check here
        if (!$user->isSuperAdmin() && $user->mother_business_id !== $id) {
            abort(403, 'Unauthorized.');
        }

        $motherBusiness = MotherBusiness::findOrFail($id);
        return view('mother-businesses.show', compact('motherBusiness'));
    }

    /**
     * Show the form for editing the specified mother business.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $id = (int)$id;

        if (!$user->isSuperAdmin() && $user->mother_business_id !== $id) {
            abort(403, 'Unauthorized.');
        }

        // Staff are only allowed to view, not edit
        if ($user->isStaff()) {
            abort(403, 'Staff members cannot edit Mother Business details.');
        }

        $motherBusiness = MotherBusiness::findOrFail($id);
        return view('mother-businesses.edit', compact('motherBusiness'));
    }

    /**
     * Update the specified mother business.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $id = (int)$id;

        if (!$user->isSuperAdmin() && $user->mother_business_id !== $id) {
            abort(403, 'Unauthorized.');
        }

        if ($user->isStaff()) {
            abort(403, 'Staff members cannot edit Mother Business details.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'status' => $user->isSuperAdmin() ? 'required|in:active,inactive' : 'nullable', // Non-superadmins keep existing status
        ]);

        $motherBusiness = MotherBusiness::findOrFail($id);
        $motherBusiness->update($validated);

        return redirect()->route('mother-businesses.show', $id)->with('success', 'Mother Business updated successfully.');
    }

    /**
     * Remove the specified mother business.
     */
    public function destroy($id)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only Super Admins can delete Mother Businesses.');
        }

        $motherBusiness = MotherBusiness::findOrFail($id);
        $motherBusiness->delete();

        return redirect()->route('mother-businesses.index')->with('success', 'Mother Business deleted successfully.');
    }
}
