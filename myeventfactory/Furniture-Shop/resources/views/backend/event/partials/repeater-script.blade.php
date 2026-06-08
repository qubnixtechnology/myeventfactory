<script>
    // ── Initialize LFM on all existing gallery pickers ───────────────────────
    function initGalleryLfm(btn) {
        $(btn).filemanager('image');
    }
    $('.lfm-gallery-btn').each(function() {
        initGalleryLfm(this);
    });

    // ── Package Repeater ─────────────────────────────────────────────────────
    var pkgIndex = {{ isset($page) ? count($page->packages ?? []) : 2 }};
    $('#addPackageBtn').on('click', function () {
        pkgIndex++;
        var html = `
        <div class="border rounded p-3 mb-3 package-row">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="text-muted">Package #${pkgIndex}</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
            </div>
            <div class="row">
                <div class="col-md-4"><div class="form-group"><label>Package Title</label><input type="text" name="pkg_title[]" class="form-control form-control-sm" placeholder="e.g. Standard Package"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Badge / Subtitle</label><input type="text" name="pkg_subtitle[]" class="form-control form-control-sm" placeholder="e.g. CLASSIC EXCELLENCE"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Price</label><input type="text" name="pkg_price[]" class="form-control form-control-sm" placeholder="e.g. ₹14,999"></div></div>
                <div class="col-md-12"><div class="form-group"><label>Short Description</label><input type="text" name="pkg_description[]" class="form-control form-control-sm"></div></div>
                <div class="col-md-12"><div class="form-group"><label>Features <small class="text-muted">(one per line)</small></label><textarea name="pkg_features[]" class="form-control form-control-sm" rows="4"></textarea></div></div>
            </div>
        </div>`;
        $('#packagesContainer').append(html);
    });

    // ── Gallery Repeater ─────────────────────────────────────────────────────
    var galleryIndex = {{ isset($page) ? count($page->gallery ?? []) : 3 }};
    $('#addGalleryBtn').on('click', function () {
        var idx = galleryIndex++;
        var inputId  = 'gallery_img_dyn_'  + idx;
        var previewId = 'gallery_prev_dyn_' + idx;
        var html = `
        <div class="border rounded p-3 mb-3 gallery-row">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="text-muted">Gallery Image #${idx + 1}</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
            </div>
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Image</label>
                        <div class="input-group">
                            <span class="input-group-btn">
                                <a id="lfm-gallery-${idx}" class="btn btn-primary btn-sm lfm-gallery-btn"
                                   data-input="${inputId}" data-preview="${previewId}">
                                    <i class="fa fa-picture-o"></i> Browse
                                </a>
                            </span>
                            <input type="text" id="${inputId}" name="gallery_image[]"
                                   class="form-control form-control-sm"
                                   placeholder="/storage/photos/1/products/image.png">
                        </div>
                        <div id="${previewId}" style="margin-top:6px;max-height:60px;"></div>
                    </div>
                </div>
                <div class="col-md-4"><div class="form-group"><label>Caption Title</label><input type="text" name="gallery_title[]" class="form-control form-control-sm"></div></div>
                <div class="col-md-3"><div class="form-group"><label>Caption Subtitle</label><input type="text" name="gallery_subtitle[]" class="form-control form-control-sm"></div></div>
            </div>
        </div>`;
        $('#galleryContainer').append(html);
        // Init LFM on the newly added button
        $('#lfm-gallery-' + idx).filemanager('image');
    });

    // ── Testimonial Repeater ─────────────────────────────────────────────────
    var testIndex = {{ isset($page) ? count($page->testimonials ?? []) : 1 }};
    $('#addTestBtn').on('click', function () {
        testIndex++;
        var html = `
        <div class="border rounded p-3 mb-3 test-row">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="text-muted">Testimonial #${testIndex}</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
            </div>
            <div class="row">
                <div class="col-md-4"><div class="form-group"><label>Customer Name</label><input type="text" name="test_name[]" class="form-control form-control-sm"></div></div>
                <div class="col-md-3"><div class="form-group"><label>Location</label><input type="text" name="test_location[]" class="form-control form-control-sm"></div></div>
                <div class="col-md-2"><div class="form-group"><label>Rating (1–5)</label><input type="number" name="test_rating[]" class="form-control form-control-sm" value="5" min="1" max="5"></div></div>
                <div class="col-md-12"><div class="form-group"><label>Review Comment</label><textarea name="test_comment[]" class="form-control form-control-sm" rows="2"></textarea></div></div>
            </div>
        </div>`;
        $('#testimonialsContainer').append(html);
    });

    // ── Remove Row (delegated) ───────────────────────────────────────────────
    $(document).on('click', '.remove-row', function () {
        $(this).closest('.border.rounded').remove();
    });
</script>

