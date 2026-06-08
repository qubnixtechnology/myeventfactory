<div class="border rounded p-3 mb-3 gallery-row">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong class="text-muted">Gallery Image #{{ $index + 1 }}</strong>
        @if($index > 0)
        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
        @endif
    </div>
    <div class="row">
        <div class="col-md-5">
            <div class="form-group">
                <label>Image</label>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a class="btn btn-primary btn-sm lfm-gallery-btn"
                           data-input="gallery_img_{{ $index }}"
                           data-preview="gallery_prev_{{ $index }}">
                            <i class="fa fa-picture-o"></i> Browse
                        </a>
                    </span>
                    <input type="text" id="gallery_img_{{ $index }}" name="gallery_image[]"
                           class="form-control form-control-sm"
                           value="{{ $item['image'] ?? '' }}"
                           placeholder="/storage/photos/1/products/image.png">
                </div>
                <div id="gallery_prev_{{ $index }}" style="margin-top:6px;max-height:60px;">
                    @if(!empty($item['image']))
                        <img src="{{ $item['image'] }}" style="max-height:55px;border-radius:4px;border:1px solid #ddd;">
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Caption Title</label>
                <input type="text" name="gallery_title[]" class="form-control form-control-sm" value="{{ $item['title'] ?? '' }}" placeholder="Jungle Safari Theme">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Caption Subtitle</label>
                <input type="text" name="gallery_subtitle[]" class="form-control form-control-sm" value="{{ $item['subtitle'] ?? '' }}" placeholder="Perfect for 1st Birthdays">
            </div>
        </div>
    </div>
</div>

