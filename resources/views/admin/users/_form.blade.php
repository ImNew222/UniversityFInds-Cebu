{{-- resources/views/admin/users/_form.blade.php --}}
{{-- Expects $user object --}}

@csrf
@method('PUT') {{-- Use PUT for updates --}}

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Name --}}
<div class="form-group">
    <label for="name">Name <span style="color:red">*</span></label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')
        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

{{-- Email --}}
<div class="form-group">
    <label for="email">Email <span style="color:red">*</span></label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')
        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

{{-- Note: We are intentionally NOT including password fields here. --}}
{{-- Users should manage their own passwords via reset flows. --}}
{{-- You could add Role selection here later if you implement roles/permissions. --}}

<hr>

<div class="form-group text-right">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">Update User</button>
</div>

{{-- Include styles if not global --}}
<style>
    .text-right {
        text-align: right !important;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    label {
        display: inline-block;
        margin-bottom: .5rem;
        font-weight: 600;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        box-sizing: border-box;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 80%;
        width: 100%;
        margin-top: .25rem;
    }

    .is-invalid {
        border-color: #dc3545;
    }
</style>
