<div class="border rounded p-3 mb-3 package-row" data-index="{{ $index }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong class="text-muted">Package #{{ $index + 1 }}</strong>
        @if($index > 0)
        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
        @endif
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>Package Title</label>
                <input type="text" name="pkg_title[]" class="form-control form-control-sm" value="{{ $pkg['title'] ?? '' }}" placeholder="e.g. Standard Package">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Badge / Subtitle</label>
                <input type="text" name="pkg_subtitle[]" class="form-control form-control-sm" value="{{ $pkg['subtitle'] ?? '' }}" placeholder="e.g. CLASSIC EXCELLENCE">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Price</label>
                <input type="text" name="pkg_price[]" class="form-control form-control-sm" value="{{ $pkg['price'] ?? '' }}" placeholder="e.g. ₹14,999">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>Short Description</label>
                <input type="text" name="pkg_description[]" class="form-control form-control-sm" value="{{ $pkg['description'] ?? '' }}" placeholder="Elegant decoration for intimate venues">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>Features <small class="text-muted">(one per line)</small></label>
                <textarea name="pkg_features[]" class="form-control form-control-sm" rows="4" placeholder="Theme Balloon Decoration&#10;Cake Table Setup&#10;LED Number Lights">{{ isset($pkg['features']) ? implode("\n", $pkg['features']) : '' }}</textarea>
            </div>
        </div>
    </div>
</div>
