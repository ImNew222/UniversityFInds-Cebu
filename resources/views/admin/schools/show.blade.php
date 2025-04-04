{{-- resources/views/admin/schools/show.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>School Details: {{ $school->name }}</span>
            <div>
                <a href="{{ route('admin.schools.edit', $school->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td>{{ $school->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $school->name }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $school->slug }}</td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td>{{ ucfirst($school->type) }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $school->address }}</td>
                </tr>
                <tr>
                    <th>About</th>
                    <td>{!! nl2br(e($school->about)) !!}</td>
                </tr> {{-- Display line breaks --}}
                <tr>
                    <th>Latitude</th>
                    <td>{{ $school->latitude ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Longitude</th>
                    <td>{{ $school->longitude ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Logo</th>
                    <td>
                        @if ($school->logo_path)
                            <img src="{{ asset('storage/' . $school->logo_path) }}" alt="{{ $school->name }} Logo"
                                style="max-height: 100px;">
                        @else
                            <span class="text-muted">No Logo Uploaded</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Main Image</th>
                    <td>
                        @if ($school->main_image_path)
                            <img src="{{ asset('storage/' . $school->main_image_path) }}"
                                alt="{{ $school->name }} Main Image" style="max-width: 300px; height: auto;">
                        @else
                            <span class="text-muted">No Main Image Uploaded</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $school->created_at->format('Y-m-d H:i:s') }}</td>
                </tr>
                <tr>
                    <th>Updated At</th>
                    <td>{{ $school->updated_at->format('Y-m-d H:i:s') }}</td>
                </tr>
            </table>

            {{-- Add section to show Programs/Requirements if needed --}}

        </div>
    </div>
    <style>
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
        }
    </style> {{-- Simple border style --}}
@endsection
