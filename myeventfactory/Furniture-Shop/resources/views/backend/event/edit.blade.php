@extends('backend.layouts.master')
@section('title', 'Admin | Edit Event Page')
@section('main-content')
<div class="container-fluid">
    @include('backend.layouts.notification')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit: {{ $types[$page->type] ?? $page->type }}</h1>
        <a href="{{ route('event-pages.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to List
        </a>
    </div>

    <form action="{{ route('event-pages.update', $page->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ── BASIC INFO ─────────────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Basic Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Event Type</label>
                            <input type="text" class="form-control" value="{{ $types[$page->type] ?? $page->type }}" disabled>
                            <small class="text-muted">Type cannot be changed.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ $page->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $page->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Hero Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Hero Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $page->description) }}</textarea>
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
                                       class="form-control"
                                       value="{{ old('hero_image', $page->hero_image) }}"
                                       placeholder="/storage/photos/1/products/image.jpg">
                            </div>
                            {{-- Live preview of current/newly-selected image --}}
                            <div id="hero_image_preview" style="margin-top:10px;max-height:140px;">
                                @if($page->hero_image)
                                    <img src="{{ $page->hero_image }}" alt="Hero"
                                         style="max-height:120px; border-radius:8px; border:1px solid #ddd;">
                                @endif
                            </div>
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
                @forelse($page->packages ?? [] as $i => $pkg)
                    @include('backend.event.partials.package-row', ['index' => $i, 'pkg' => $pkg])
                @empty
                    @include('backend.event.partials.package-row', ['index' => 0, 'pkg' => null])
                    @include('backend.event.partials.package-row', ['index' => 1, 'pkg' => null])
                @endforelse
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
                @forelse($page->gallery ?? [] as $i => $item)
                    @include('backend.event.partials.gallery-row', ['index' => $i, 'item' => $item])
                @empty
                    @include('backend.event.partials.gallery-row', ['index' => 0, 'item' => null])
                    @include('backend.event.partials.gallery-row', ['index' => 1, 'item' => null])
                    @include('backend.event.partials.gallery-row', ['index' => 2, 'item' => null])
                @endforelse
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
                @forelse($page->testimonials ?? [] as $i => $test)
                    @include('backend.event.partials.testimonial-row', ['index' => $i, 'test' => $test])
                @empty
                    @include('backend.event.partials.testimonial-row', ['index' => 0, 'test' => null])
                @endforelse
            </div>
        </div>

        <button type="submit" class="btn btn-success btn-lg mb-4">
            <i class="fas fa-save mr-1"></i> Update Event Page
        </button>
        <a href="{{ url('/' . $page->type) }}" target="_blank" class="btn btn-outline-primary btn-lg mb-4 ml-2">
            <i class="fas fa-eye mr-1"></i> View Frontend
        </a>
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
