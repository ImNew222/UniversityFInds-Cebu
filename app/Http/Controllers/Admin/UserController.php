<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User; // Import the User model
use Illuminate\Http\Request;
use Illuminate\View\View;   // Import View
use Illuminate\Http\RedirectResponse; // Import RedirectResponse

use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View // Add type hint
    {
        // Fetch users, maybe order by latest registration, paginate
        $users = User::latest()->paginate(15); // Get 15 per page

        // Return the index view, passing the users data
        // Ensure view exists: resources/views/admin/users/index.blade.php
        return view('admin.users.index', compact('users'));
    }

    // We usually don't create users via admin (use registration)
    public function create()
    {
        abort(404); // Or redirect, not typically used
    }

    // We usually don't store users via admin
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View // Add type hint
    {
        // For viewing user details if needed later
        return view('admin.users.show', compact('user')); // Placeholder view
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        // Pass the specific user to the edit view
        // Ensure view file exists: resources/views/admin/users/edit.blade.php
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // 1. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // Ensure email is unique, but ignore the current user's email address
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            // DO NOT validate password here unless you are specifically building that feature
        ]);

        // If you add roles later, validate and handle role assignment here

        // 2. Update the User record
        $user->update($validatedData);

        // 3. Redirect back to the user index page with a success message
        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse // Add type hint
    {
        // Add logic here to prevent deleting the currently logged-in admin user!
        if (Auth::user()->id === $user->id) { // Use Auth facade
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account!');
        }


        // Delete the user
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }
}
