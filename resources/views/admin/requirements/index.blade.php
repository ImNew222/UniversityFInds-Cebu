{{-- resources/views/admin/requirements/index.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Manage Admission Requirements</span>
            {{-- Link to the create requirement page --}}
            <a href="{{ route('admin.requirements.create') }}" class="btn btn-primary btn-sm">Add New Requirement</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($requirements->isEmpty())
                <p>No requirements found. <a href="{{ route('admin.requirements.create') }}">Add one now</a>!</p>
            @else
                <div style="overflow-x: auto;"> {{-- Make table responsive --}}
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Requirement Name</th>
                                <th>Icon Class</th> {{-- Optional column --}}
                                <th>Associated School</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requirements as $requirement)
                                <tr>
                                    <td>{{ $requirement->id }}</td>
                                    <td>{{ $requirement->name }}</td>
                                    <td>{{ $requirement->icon_class ?? '-' }}</td> {{-- Show icon class or dash --}}
                                    {{-- Display school name - checks if school relationship loaded --}}
                                    <td>{{ $requirement->school ? $requirement->school->name : 'N/A' }}</td>
                                    <td>
                                        {{-- Edit Button --}}
                                        <a href="{{ route('admin.requirements.edit', $requirement->id) }}"
                                            class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>

                                        {{-- Delete Button (within a form) --}}
                                        <form action="{{ route('admin.requirements.destroy', $requirement->id) }}"
                                            method="POST" style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this requirement?');">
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
                    {{ $requirements->links() }} {{-- Display pagination links --}}
                </div>
            @endif
        </div>
    </div>

    {{-- Include necessary styles if not already in admin layout --}}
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

        /* Add other btn, table styles if needed */
    </style>
@endsection
