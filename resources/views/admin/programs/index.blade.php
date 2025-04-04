{{-- resources/views/admin/programs/index.blade.php --}}
@extends('admin.layouts.app') {{-- Use your admin layout --}}

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Manage Programs</span>
            {{-- Link to the create program page --}}
            <a href="{{ route('admin.programs.create') }}" class="btn btn-primary btn-sm">Add New Program</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($programs->isEmpty())
                <p>No programs found. <a href="{{ route('admin.programs.create') }}">Add one now</a>!</p>
            @else
                <div style="overflow-x: auto;"> {{-- Make table responsive --}}
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Program Name</th>
                                <th>Icon Class</th> {{-- Optional column --}}
                                <th>Description</th> {{-- Optional column --}}
                                <th>Associated School</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($programs as $program)
                                <tr>
                                    <td>{{ $program->id }}</td>
                                    <td>{{ $program->name }}</td>
                                    <td>{{ $program->icon_class ?? '-' }}</td> {{-- Show icon class or dash --}}
                                    <td>{{ Str::limit($program->description, 40) ?? '-' }}</td> {{-- Limit description --}}
                                    {{-- Display school name - checks if school relationship loaded --}}
                                    <td>{{ $program->school ? $program->school->name : 'N/A' }}</td>
                                    <td>
                                        {{-- Edit Button --}}
                                        <a href="{{ route('admin.programs.edit', $program->id) }}"
                                            class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>

                                        {{-- Delete Button (within a form) --}}
                                        <form action="{{ route('admin.programs.destroy', $program->id) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete \'{{ $program->name }}\'?');">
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
                    {{ $programs->links() }} {{-- Display pagination links --}}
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
