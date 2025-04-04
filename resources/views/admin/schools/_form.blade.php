{{-- resources/views/admin/schools/_form.blade.php --}}
{{-- This partial expects a $school variable for editing, otherwise assumes creation --}}

@csrf {{-- CSRF protection --}}

{{-- Display general form errors if any (less common) --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row"> {{-- Using a simple row/col structure for layout --}}
    {{-- Left Column --}}
    <div class="col-md-8">
        <div class="form-group">
            <label for="name">School Name <span style="color:red">*</span></label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $school->name ?? '') }}" required>
            @error('name')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Address <span style="color:red">*</span></label>
            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                required>{{ old('address', $school->address ?? '') }}</textarea>
            @error('address')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="form-group">
            <label for="about">About / Description</label>
            <textarea name="about" id="about" class="form-control @error('about') is-invalid @enderror" rows="6">{{ old('about', $school->about ?? '') }}</textarea>
            @error('about')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 form-group">
                <label for="latitude">Latitude</label>
                <input type="number" step="any" name="latitude" id="latitude"
                    class="form-control @error('latitude') is-invalid @enderror"
                    value="{{ old('latitude', $school->latitude ?? '') }}">
                @error('latitude')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="col-md-6 form-group">
                <label for="longitude">Longitude</label>
                <input type="number" step="any" name="longitude" id="longitude"
                    class="form-control @error('longitude') is-invalid @enderror"
                    value="{{ old('longitude', $school->longitude ?? '') }}">
                @error('longitude')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
        </div>

    </div>

    {{-- Right Column --}}
    <div class="col-md-4">
        <div class="form-group">
            <label for="type">School Type <span style="color:red">*</span></label>
            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                <option value="private" {{ old('type', $school->type ?? '') == 'private' ? 'selected' : '' }}>Private
                </option>
                <option value="public" {{ old('type', $school->type ?? '') == 'public' ? 'selected' : '' }}>Public
                </option>
            </select>
            @error('type')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="form-group">
            <label for="logo_image">Logo Image</label>
            {{-- Show current logo if editing and exists --}}
            @isset($school)
                @if ($school->logo_path)
                    <img src="{{ asset('storage/' . $school->logo_path) }}" alt="Current Logo" class="img-thumbnail mb-2"
                        style="max-height: 60px;">
                @endif
            @endisset
            <input type="file" name="logo_image" id="logo_image"
                class="form-control @error('logo_image') is-invalid @enderror">
            @error('logo_image')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
            <small class="form-text text-muted">Max 2MB. Recommended: Square aspect ratio.</small>
        </div>

        <div class="form-group">
            <label for="main_image">Main Banner Image</label>
            {{-- Show current banner if editing and exists --}}
            @isset($school)
                @if ($school->main_image_path)
                    <img src="{{ asset('storage/' . $school->main_image_path) }}" alt="Current Main Image"
                        class="img-thumbnail mb-2" style="max-height: 100px;">
                @endif
            @endisset
            <input type="file" name="main_image" id="main_image"
                class="form-control @error('main_image') is-invalid @enderror">
            @error('main_image')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
            <small class="form-text text-muted">Max 4MB. Recommended: Wide aspect ratio (e.g., 16:9).</small>
        </div>

    </div>
</div>

<hr>

<div class="form-group text-right"> {{-- Align button to the right --}}
    <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{ isset($school) ? 'Update School' : 'Create School' }}
    </button>
</div>

{{-- Add some basic bootstrap grid styling if not already globally included --}}
<style>
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -15px;
        margin-left: -15px;
    }

    .col-md-4,
    .col-md-6,
    .col-md-8 {
        position: relative;
        width: 100%;
        padding-right: 15px;
        padding-left: 15px;
        box-sizing: border-box;
    }

    @media (min-width: 768px) {

        /* Adjust breakpoints as needed */
        .col-md-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }

        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }

        .col-md-8 {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
        }
    }

    .mb-2 {
        margin-bottom: .5rem !important;
    }

    .text-right {
        text-align: right !important;
    }

    .text-muted {
        color: #6c757d !important;
    }
</style>
