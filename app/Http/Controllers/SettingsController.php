<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    /**
     * Display settings page.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Fetch staff users of the same Mother Business (excluding self)
        $staffUsers = [];
        if ($user->isBusinessAdmin() && $user->mother_business_id) {
            $staffUsers = User::where('mother_business_id', $user->mother_business_id)
                ->where('id', '!=', $user->id)
                ->get();
        } elseif ($user->isSuperAdmin()) {
            $staffUsers = User::where('id', '!=', $user->id)->orderBy('role')->get();
        }

        $documentTypes = DocumentType::orderBy('name')->get();

        return view('settings.index', compact('staffUsers', 'documentTypes'));
    }

    /**
     * Update the logged-in user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('settings.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Store a new staff user under the same Mother Business.
     */
    public function storeStaff(Request $request)
    {
        $admin = Auth::user();

        if ($admin->isStaff()) {
            abort(403, 'Staff members cannot create other user accounts.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => $admin->isSuperAdmin() ? 'required|in:business_admin,staff' : 'nullable',
            'mother_business_id' => $admin->isSuperAdmin() ? 'required|exists:mother_businesses,id' : 'nullable',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        
        if ($admin->isSuperAdmin()) {
            $user->role = $request->role;
            $user->mother_business_id = $request->mother_business_id;
        } else {
            $user->role = 'staff';
            $user->mother_business_id = $admin->mother_business_id;
        }

        $user->save();

        return redirect()->route('settings.index')->with('success', 'Staff account created successfully.');
    }

    /**
     * Delete a staff user.
     */
    public function destroyStaff($id)
    {
        $admin = Auth::user();
        if ($admin->isStaff()) {
            abort(403, 'Staff members cannot delete user accounts.');
        }

        $user = User::findOrFail($id);

        // Security check
        if (!$admin->isSuperAdmin() && $user->mother_business_id !== $admin->mother_business_id) {
            abort(403, 'Unauthorized operation.');
        }

        $user->delete();

        return redirect()->route('settings.index')->with('success', 'User account deleted successfully.');
    }

    /**
     * Show the form for editing a staff user.
     */
    public function editStaff($id)
    {
        $admin = Auth::user();
        if ($admin->isStaff()) {
            abort(403, 'Staff members cannot edit other users.');
        }

        $user = User::findOrFail($id);

        // Security check
        if (!$admin->isSuperAdmin() && $user->mother_business_id !== $admin->mother_business_id) {
            abort(403, 'Unauthorized.');
        }

        if ($user->id === $admin->id) {
            return redirect()->route('settings.index')->with('error', 'Please use the profile settings form to edit your own details.');
        }

        return view('settings.edit_staff', compact('user'));
    }

    /**
     * Update a staff user's details and role.
     */
    public function updateStaff(Request $request, $id)
    {
        $admin = Auth::user();
        if ($admin->isStaff()) {
            abort(403, 'Staff members cannot update other users.');
        }

        $user = User::findOrFail($id);

        // Security check
        if (!$admin->isSuperAdmin() && $user->mother_business_id !== $admin->mother_business_id) {
            abort(403, 'Unauthorized.');
        }

        if ($user->id === $admin->id) {
            abort(403, 'Cannot edit yourself via staff manager.');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => $admin->isSuperAdmin() ? 'required|in:super_admin,business_admin,staff' : 'required|in:business_admin,staff',
            'mother_business_id' => $admin->isSuperAdmin() ? 'required|exists:mother_businesses,id' : 'nullable',
        ];

        $request->validate($rules);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($admin->isSuperAdmin()) {
            $user->mother_business_id = $request->mother_business_id;
        }

        $user->save();

        return redirect()->route('settings.index')->with('success', 'User account updated successfully.');
    }
}
