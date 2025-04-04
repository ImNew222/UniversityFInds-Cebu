{{-- resources/views/admin/schools/index.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Manage Schools</span>
            <a href="{{ route('admin.schools.create') }}" class="btn btn-primary btn-sm">Add New School</a>
        </div>
        <div class="card-body">
            @if ($schools->isEmpty())
                <p>No schools found. <a href="{{ route('admin.schools.create') }}">Add one now</a>!</p>
            @else
                <div style="overflow-x: auto;"> {{-- Make table responsive --}}
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Logo</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($schools as $school)
                                <tr>
                                    <td>{{ $school->id }}</td>
                                    <td>
                                        @if ($school->logo_path)
                                            <img src="{{ asset('storage/' . $school->logo_path) }}"
                                                alt="{{ $school->name }} Logo" class="img-thumbnail">
                                        @else
                                            <span class="text-muted">No Logo</span>
                                        @endif
                                    </td>
                                    <td>{{ $school->name }}</td>
                                    <td>{{ ucfirst($school->type) }}</td>
                                    <td>{{ Str::limit($school->address, 50) }}</td> {{-- Limit address length --}}
                                    <td>
                                        {{-- View Button (Optional) --}}
                                        {{-- <a href="{{ route('admin.schools.show', $school->id) }}" class="btn btn-secondary btn-sm" title="View"><i class="fas fa-eye"></i></a> --}}

                                        {{-- Edit Button --}}
                                        <a href="{{ route('admin.schools.edit', $school->id) }}"
                                            class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>

                                        {{-- Delete Button (within a form) --}}
                                        <form action="{{ route('admin.schools.destroy', $school->id) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete \'{{ $school->name }}\'? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="mt-3">
                    {{ $schools->links() }} {{-- Display pagination links --}}
                </div>
            @endif
        </div>
    </div>

    {{-- Add basic flex styling for card header --}}
    <style>
        .d-flex {
            display: flex !important;
        }

        .justify-content-between {
            justify-content: space-between !important;
        }

        .align-items-center {
            align-items: center !important;
        }

        .mt-3 {
            margin-top: 1rem !important;
        }
    </style>
@endsection
