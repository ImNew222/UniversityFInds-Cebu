<?php

namespace App\Http\Controllers\Admin; // Correct namespace for Admin controllers

use App\Http\Controllers\Controller; // Base controller
use App\Models\School;               // Your School model
use Illuminate\Http\Request;         // To handle form requests
use Illuminate\Support\Str;          // For generating slugs
use Illuminate\Support\Facades\Storage; // For handling file uploads/deletions
use Illuminate\View\View;            // To return views
use Illuminate\Http\RedirectResponse; // To handle redirects

class SchoolController extends Controller
{
    /**
     * Display a listing of the schools in the admin panel.
     * Corresponds to the 'index' route (e.g., /admin/schools).
     */
    public function index(): View
    {
        // Fetch schools, maybe paginate later if the list gets long
        $schools = School::latest()->paginate(15); // Get latest schools first, 15 per page

        // Return the admin index view, passing the schools data
        return view('admin.schools.index', compact('schools'));
    }

    /**
     * Show the form for creating a new school.
     * Corresponds to the 'create' route (e.g., /admin/schools/create).
     */
    public function create(): View
    {
        // Just return the view containing the creation form
        return view('admin.schools.create');
    }

    /**
     * Store a newly created school in storage.
     * Corresponds to the 'store' route (handles POST from the create form).
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:schools,name', // Name is required, max 255 chars, unique in the schools table
            'type' => 'required|in:public,private', // Type must be 'public' or 'private'
            'address' => 'required|string|max:500',
            'about' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90', // Standard latitude range
            'longitude' => 'nullable|numeric|between:-180,180', // Standard longitude range
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // Logo: image file, specific types, max 2MB
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096', // Main image: image file, specific types, max 4MB
        ]);

        // 2. Generate the slug from the name
        $validatedData['slug'] = Str::slug($validatedData['name']);

        // 3. Handle File Uploads
        if ($request->hasFile('logo_image')) {
            // Store the file in 'storage/app/public/schools'
            // The path stored in the DB will be 'schools/filename.ext'
            $path = $request->file('logo_image')->store('schools', 'public');
            $validatedData['logo_path'] = $path;
        }

        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('schools', 'public');
            $validatedData['main_image_path'] = $path;
        }

        // 4. Create the School record
        School::create($validatedData);

        // 5. Redirect back to the index page with a success message
        return redirect()->route('admin.schools.index')
            ->with('success', 'School created successfully!');
    }

    /**
     * Display the specified school (optional in admin, often edit is enough).
     * Corresponds to the 'show' route (e.g., /admin/schools/{school}).
     * Uses Route Model Binding to automatically fetch the School.
     */
    public function show(School $school): View
    {
        // Eager load relationships if you plan to show them
        $school->load('programs', 'requirements');

        // Return a view to display the school's details (read-only)
        return view('admin.schools.show', compact('school'));
    }

    /**
     * Show the form for editing the specified school.
     * Corresponds to the 'edit' route (e.g., /admin/schools/{school}/edit).
     * Uses Route Model Binding.
     */
    public function edit(School $school): View

    {


        // Return the edit form view, passing the existing school data
        return view('admin.schools.edit', compact('school'));
    }

    /**
     * Update the specified school in storage.
     * Corresponds to the 'update' route (handles PUT/PATCH from the edit form).
     * Uses Route Model Binding.
     */
    public function update(Request $request, School $school): RedirectResponse
    {
        // 1. Validate the incoming data
        // Note the unique rule change: ignore the current school's ID
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:schools,name,' . $school->id,
            'type' => 'required|in:public,private',
            'address' => 'required|string|max:500',
            'about' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        // 2. Update the slug if the name has changed
        if ($validatedData['name'] !== $school->name) {
            $validatedData['slug'] = Str::slug($validatedData['name']);
        }

        // 3. Handle File Uploads (and delete old files if new ones are uploaded)
        if ($request->hasFile('logo_image')) {
            // Delete the old logo if it exists
            if ($school->logo_path) {
                Storage::disk('public')->delete($school->logo_path);
            }
            // Store the new logo
            $path = $request->file('logo_image')->store('schools', 'public');
            $validatedData['logo_path'] = $path;
        }

        if ($request->hasFile('main_image')) {
            // Delete the old main image if it exists
            if ($school->main_image_path) {
                Storage::disk('public')->delete($school->main_image_path);
            }
            // Store the new main image
            $path = $request->file('main_image')->store('schools', 'public');
            $validatedData['main_image_path'] = $path;
        }

        // 4. Update the School record
        $school->update($validatedData);

        // 5. Redirect back to the index or edit page with a success message
        return redirect()->route('admin.schools.index') // Or redirect()->route('admin.schools.edit', $school->id)
            ->with('success', 'School updated successfully!');
    }

    /**
     * Remove the specified school from storage.
     * Corresponds to the 'destroy' route (handles DELETE request).
     * Uses Route Model Binding.
     */
    public function destroy(School $school): RedirectResponse
    {
        // 1. Delete associated images from storage FIRST
        if ($school->logo_path) {
            Storage::disk('public')->delete($school->logo_path);
        }
        if ($school->main_image_path) {
            Storage::disk('public')->delete($school->main_image_path);
        }

        // 2. Delete the School record
        // Related programs/requirements will be deleted automatically
        // because we set ->onDelete('cascade') in the migrations.
        $school->delete();

        // 3. Redirect back to the index page with a success message
        return redirect()->route('admin.schools.index')
            ->with('success', 'School deleted successfully!');
    }
}
