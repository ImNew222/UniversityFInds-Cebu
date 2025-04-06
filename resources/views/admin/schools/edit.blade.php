{{-- resources/views/admin/schools/edit.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header">
            Edit School: {{ $school->name }}
        </div>
        <div class="card-body">
            {{-- Point the form to the update route, enable file uploads, use PUT method --}}
            <form action="{{ route('admin.schools.update', $school->id) }}" method="POST" enctype="multipart/form-data">
                @csrf {{-- <<< ADD THIS CSRF TOKEN! --}}
                @method('PUT') {{-- Specify the PUT method for updates --}}

                {{-- Include the form partial, passing the $school object --}}
                @include('admin.schools._form', ['school' => $school])

                {{-- V V V ADD A SUBMIT BUTTON! V V V --}}
                <div class="mt-3"> {{-- Optional wrapper for spacing --}}
                    <button type="submit" class="btn btn-primary">Update School</button>
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary">Cancel</a> {{-- Optional cancel button --}}
                </div>

            </form>
        </div>
    </div>

    {{-- Optional: Add sections here for managing related Programs/Requirements later --}}
    {{--
     <div class="card mt-4">
         <div class="card-header">Manage Programs for {{ $school->name }}</div>
         <div class="card-body">
             <-- Add Program form or list here -->
         </div>
     </div>
     --}}
@endsection