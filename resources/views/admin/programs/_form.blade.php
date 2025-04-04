{{-- resources/views/admin/programs/_form.blade.php --}}
{{-- Expects $program (can be null for create) and $schools --}}

@csrf {{-- CSRF protection --}}
{{-- If editing, add the PUT method spoofing --}}
@if (isset($program))
    @method('PUT')
@endif

{{-- Display general form errors if any --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-8"> {{-- Main details column --}}
        {{-- School Selection Dropdown --}}
        <div class="form-group">
            <label for="school_id">Associated School <span style="color:red">*</span></label>
            <select name="school_id" id="school_id" class="form-control @error('school_id') is-invalid @enderror" required>
                <option value="">-- Select a School --</option>
                {{-- Loop through schools passed from the controller --}}
                @foreach ($schools as $school)
                    <option value="{{ $school->id }}" {{-- Pre-select if editing (checks old input first, then existing program) --}}
                        {{ old('school_id', $program?->school_id ?? '') == $school->id ? 'selected' : '' }}>
                        {{ $school->name }}
                    </option>
                @endforeach
            </select>
            @error('school_id')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        {{-- Program Name --}}
        <div class="form-group">
            <label for="name">Program Name <span style="color:red">*</span></label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $program?->name ?? '') }}" required>
            @error('name')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        {{-- Program Description --}}
        <div class="form-group">
            <label for="description">Description / Majors</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                rows="4">{{ old('description', $program?->description ?? '') }}</textarea>
            @error('description')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
            <small class="form-text text-muted">Optional. Use line breaks for lists (e.g., "Major in:", then new lines
                for each major).</small>
        </div>
    </div>

    <div class="col-md-4"> {{-- Optional details column --}}
        {{-- Icon Class --}}
        <div class="form-group">
            <label for="icon_class">Icon Class (Optional)</label>
            <input type="text" name="icon_class" id="icon_class"
                class="form-control @error('icon_class') is-invalid @enderror"
                value="{{ old('icon_class', $program?->icon_class ?? '') }}">
            @error('icon_class')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
            <small class="form-text text-muted">e.g., 'fa-solid fa-laptop-code'. See Font Awesome.</small>
        </div>
    </div>
</div>

<hr>

<div class="form-group text-right">
    <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{-- Dynamically set button text based on whether editing or creating --}}
        {{ isset($program) ? 'Update Program' : 'Create Program' }}
    </button>
</div>

{{-- Reuse styles if not global --}}
<style>
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -15px;
        margin-left: -15px;
    }

    .col-md-4,
    .col-md-8 {
        position: relative;
        width: 100%;
        padding-right: 15px;
        padding-left: 15px;
        box-sizing: border-box;
    }

    @media (min-width: 768px) {
        .col-md-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }

        .col-md-8 {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
        }
    }

    .text-right {
        text-align: right !important;
    }

    .text-muted {
        color: #6c757d !important;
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

    select.form-control:not([size]):not([multiple]) {
        height: calc(2.25rem + 2px);
    }

    /* Basic select height */
</style>
