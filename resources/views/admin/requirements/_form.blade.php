{{-- resources/views/admin/requirements/_form.blade.php --}}
{{-- Expects $requirement (can be null for create) and $schools --}}

@csrf
@if (isset($requirement))
    @method('PUT')
@endif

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
    <div class="col-md-8">
        {{-- School Selection --}}
        <div class="form-group">
            <label for="school_id">Associated School <span style="color:red">*</span></label>
            <select name="school_id" id="school_id" class="form-control @error('school_id') is-invalid @enderror" required>
                <option value="">-- Select a School --</option>
                @foreach ($schools as $school)
                    <option value="{{ $school->id }}"
                        {{ old('school_id', $requirement?->school_id ?? '') == $school->id ? 'selected' : '' }}>
                        {{ $school->name }}
                    </option>
                @endforeach
            </select>
            @error('school_id')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        {{-- Requirement Name --}}
        <div class="form-group">
            <label for="name">Requirement Name <span style="color:red">*</span></label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $requirement?->name ?? '') }}" required>
            @error('name')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
            <small class="form-text text-muted">e.g., "Form 138 (Report Card)", "NSO/PSA (Original Copy)"</small>
        </div>

        {{-- Icon Class --}}
        <div class="form-group">
            <label for="icon_class">Icon Class (Optional)</label>
            <input type="text" name="icon_class" id="icon_class"
                class="form-control @error('icon_class') is-invalid @enderror"
                value="{{ old('icon_class', $requirement?->icon_class ?? 'fa-solid fa-thumbtack') }}">
            {{-- Default to thumbtack --}}
            @error('icon_class')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
            <small class="form-text text-muted">e.g., 'fa-solid fa-thumbtack'. See Font Awesome.</small>
        </div>
    </div>
</div>

<hr>

<div class="form-group text-right">
    <a href="{{ route('admin.requirements.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{ isset($requirement) ? 'Update Requirement' : 'Create Requirement' }}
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
</style>
