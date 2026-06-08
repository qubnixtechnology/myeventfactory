<div class="border rounded p-3 mb-3 test-row">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong class="text-muted">Testimonial #{{ $index + 1 }}</strong>
        @if($index > 0)
        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
        @endif
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>Customer Name</label>
                <input type="text" name="test_name[]" class="form-control form-control-sm" value="{{ $test['name'] ?? '' }}" placeholder="e.g. Ritu & Akash Sharma">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="test_location[]" class="form-control form-control-sm" value="{{ $test['location'] ?? '' }}" placeholder="e.g. Mumbai">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label>Rating (1–5)</label>
                <input type="number" name="test_rating[]" class="form-control form-control-sm" value="{{ $test['rating'] ?? 5 }}" min="1" max="5">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>Review Comment</label>
                <textarea name="test_comment[]" class="form-control form-control-sm" rows="2" placeholder="The event was absolutely magical...">{{ $test['comment'] ?? '' }}</textarea>
            </div>
        </div>
    </div>
</div>
