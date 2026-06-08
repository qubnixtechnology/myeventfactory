@extends('backend.layouts.master')
@section('title', 'Admin | Add Event Page')
@section('main-content')
<div class="container-fluid">
    @include('backend.layouts.notification')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add Event Page</h1>
        <a href="{{ route('event-pages.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to List
        </a>
    </div>

    <form action="{{ route('event-pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ── BASIC INFO ─────────────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Basic Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Event Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">-- Select Type --</option>
                                @foreach($availableTypes as $slug => $label)
                                    <option value="{{ $slug }}" {{ old('type') == $slug ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ old('status','active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Hero Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Magical Birthday Decorations">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Hero Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Short description shown in the hero section">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Hero Image</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <a id="lfm-hero" data-input="hero_image_input" data-preview="hero_image_preview"
                                       class="btn btn-primary">
                                        <i class="fa fa-picture-o"></i> Browse / Upload
                                    </a>
                                </span>
                                <input id="hero_image_input" type="text" name="hero_image"
                                       class="form-control" value="{{ old('hero_image') }}"
                                       placeholder="/storage/photos/1/products/image.jpg">
                            </div>
                            <div id="hero_image_preview" style="margin-top:10px;max-height:120px;"></div>
                            <small class="text-muted">Click Browse to pick from Media Manager or upload from your computer.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── PACKAGES ───────────────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Packages</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addPackageBtn">
                    <i class="fas fa-plus mr-1"></i> Add Package
                </button>
            </div>
            <div class="card-body" id="packagesContainer">
                @include('backend.event.partials.package-row', ['index' => 0, 'pkg' => null])
                @include('backend.event.partials.package-row', ['index' => 1, 'pkg' => null])
            </div>
        </div>

        {{-- ── GALLERY ────────────────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Gallery / Inspiration Images</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addGalleryBtn">
                    <i class="fas fa-plus mr-1"></i> Add Image
                </button>
            </div>
            <div class="card-body" id="galleryContainer">
                @include('backend.event.partials.gallery-row', ['index' => 0, 'item' => null])
                @include('backend.event.partials.gallery-row', ['index' => 1, 'item' => null])
                @include('backend.event.partials.gallery-row', ['index' => 2, 'item' => null])
            </div>
        </div>

        {{-- ── TESTIMONIALS ───────────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Testimonials</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addTestBtn">
                    <i class="fas fa-plus mr-1"></i> Add Testimonial
                </button>
            </div>
            <div class="card-body" id="testimonialsContainer">
                @include('backend.event.partials.testimonial-row', ['index' => 0, 'test' => null])
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg mb-4">
            <i class="fas fa-save mr-1"></i> Save Event Page
        </button>
    </form>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('backend/summernote/summernote.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
<script>
    // Hero image LFM picker
    $('#lfm-hero').filemanager('image');
</script>
@include('backend.event.partials.repeater-script')
@endpush
