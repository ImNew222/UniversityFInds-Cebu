{{-- resources/views/admin/users/index.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Manage Users</span>
            {{-- Typically no "Add User" button here, registration handles it --}}
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($users->isEmpty())
                <p>No registered users found.</p> {{-- Check if users table is empty --}}
            @else
                <div style="overflow-x: auto;"> {{-- Make table responsive --}}
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Registered At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    {{-- Make sure your User model casts created_at to Carbon instance (default) --}}
                                    <td>{{ $user->created_at ? $user->created_at->format('Y-m-d H:i') : 'N/A' }}</td>
                                    <td>
                                        {{-- Edit Button (We'll implement edit user later if needed) --}}
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm"
                                            title="Edit"><i class="fas fa-edit"></i></a>

                                        {{-- Delete Button (prevent deleting self) --}}
                                        @if (auth()->user()->id !== $user->id)
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete user \'{{ $user->name }}\'? This is permanent.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        @else
                                            {{-- Optionally disable or hide delete for self --}}
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                title="Cannot delete self" disabled><i class="fas fa-trash"></i></button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="mt-3">
                    {{ $users->links() }} {{-- Display pagination links --}}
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
