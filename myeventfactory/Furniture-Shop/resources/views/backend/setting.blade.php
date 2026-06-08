@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Edit Post</h5>
    <div class="card-body">
    <form method="post" action="{{route('settings.update')}}">
        @csrf 
        {{-- @method('PATCH') --}}
        {{-- {{dd($data)}} --}}
        <div class="form-group">
          <label for="short_des" class="col-form-label">Short Description <span class="text-danger">*</span></label>
          <textarea class="form-control" id="quote" name="short_des">{{$data->short_des}}</textarea>
          @error('short_des')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="description" class="col-form-label">Description <span class="text-danger">*</span></label>
          <textarea class="form-control" id="description" name="description">{{$data->description}}</textarea>
          @error('description')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="inputPhoto" class="col-form-label">Logo <span class="text-danger">*</span></label>
          <div class="input-group">
              <span class="input-group-btn">
                  <a id="lfm1" data-input="thumbnail1" data-preview="holder1" class="btn btn-primary">
                  <i class="fa fa-picture-o"></i> Choose
                  </a>
              </span>
          <input id="thumbnail1" class="form-control" type="text" name="logo" value="{{$data->logo}}">
        </div>
        <div id="holder1" style="margin-top:15px;max-height:100px;"></div>

          @error('logo')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="inputPhoto" class="col-form-label">Photo <span class="text-danger">*</span></label>
          <div class="input-group">
              <span class="input-group-btn">
                  <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                  <i class="fa fa-picture-o"></i> Choose
                  </a>
              </span>
          <input id="thumbnail" class="form-control" type="text" name="photo" value="{{$data->photo}}">
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>

          @error('photo')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="address" class="col-form-label">Address <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="address" required value="{{$data->address}}">
          @error('address')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="email" class="col-form-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" required value="{{$data->email}}">
          @error('email')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="phone" class="col-form-label">Phone Number <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="phone" required value="{{$data->phone}}">
          @error('phone')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group mb-3">
           <button class="btn btn-success" type="submit">Update</button>
        </div>
      </form>
    </div>
</div>

<div class="card mt-4 shadow-sm">
    <h5 class="card-header bg-primary text-white d-flex align-items-center">
        <i class="fas fa-palette mr-2"></i> Theme & Appearance Configuration
    </h5>
    <div class="card-body">
        <form method="post" action="{{route('theme.update')}}">
            @csrf

            <!-- 1. Theme Presets Selection -->
            <div class="form-group">
                <label class="font-weight-bold text-dark">Theme Presets</label>
                <div class="row">
                    @foreach($presets as $key => $preset)
                        <div class="col-md-4 mb-3">
                            <div class="card preset-card h-100 border @if(($data->active_theme ?? 'event_orange') == $key) border-primary active-preset @endif" 
                                 style="cursor: pointer; transition: all 0.3s; border-width: 2px;"
                                 onclick="selectPreset('{{$key}}', '{{$preset['primary']}}', '{{$preset['accent']}}', '{{$preset['font']}}')">
                                <div class="card-body">
                                    <h5 class="card-title font-weight-bold mb-1">{{$preset['emoji']}} {{$preset['label']}}</h5>
                                    <p class="card-text text-muted small mb-2">{{$preset['description']}}</p>
                                    <div class="d-flex align-items-center mt-2">
                                        <span class="mr-2 small text-dark">Colors:</span>
                                        <span class="badge mr-1" style="background-color: {{$preset['primary']}}; width: 16px; height: 16px; border-radius: 50%; border: 1px solid #ccc; display: inline-block;"></span>
                                        <span class="badge" style="background-color: {{$preset['accent']}}; width: 16px; height: 16px; border-radius: 50%; border: 1px solid #ccc; display: inline-block;"></span>
                                    </div>
                                    <div class="mt-2 small text-muted">
                                        Font: <strong class="text-dark">{{$preset['font']}}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="active_theme" id="active_theme_input" value="{{$data->active_theme ?? 'event_orange'}}">
            </div>

            <hr>

            <!-- 2. Custom Color Customizer & Font Selection -->
            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="primary_color" class="font-weight-bold text-dark">Primary Theme Color</label>
                    <div class="input-group">
                         <input type="color" class="form-control form-control-color p-1" id="primary_color_picker" value="{{$data->primary_color ?? '#E11D48'}}" style="max-width: 50px; height: 38px;" oninput="updatePrimaryText(this.value)">
                         <input type="text" class="form-control" name="primary_color" id="primary_color_text" value="{{$data->primary_color ?? '#E11D48'}}" required>
                    </div>
                    <small class="form-text text-muted">Used for key highlights, primary buttons, and navigation elements.</small>
                </div>
                <div class="col-md-4 form-group">
                    <label for="accent_color" class="font-weight-bold text-dark">Accent Color</label>
                    <div class="input-group">
                        <input type="color" class="form-control form-control-color p-1" id="accent_color_picker" value="{{$data->accent_color ?? '#7C3AED'}}" style="max-width: 50px; height: 38px;" oninput="updateAccentText(this.value)">
                        <input type="text" class="form-control" name="accent_color" id="accent_color_text" value="{{$data->accent_color ?? '#7C3AED'}}" required>
                    </div>
                    <small class="form-text text-muted">Used for links, secondary highlights, CTAs and badges.</small>
                </div>
                <div class="col-md-4 form-group">
                    <label for="font_family" class="font-weight-bold text-dark">Font Style</label>
                    <select class="form-control" name="font_family" id="font_family_select">
                        <option value="Inter" @if(($data->font_family ?? 'Inter') == 'Inter') selected @endif>Inter (Clean & Professional)</option>
                        <option value="Poppins" @if(($data->font_family ?? '') == 'Poppins') selected @endif>Poppins (Modern Rounded)</option>
                        <option value="Outfit" @if(($data->font_family ?? '') == 'Outfit') selected @endif>Outfit (Sleek Geometric)</option>
                        <option value="Playfair Display" @if(($data->font_family ?? '') == 'Playfair Display') selected @endif>Playfair Display (Elegant Serif)</option>
                        <option value="Nunito" @if(($data->font_family ?? '') == 'Nunito') selected @endif>Nunito (Soft Playful)</option>
                        <option value="Roboto" @if(($data->font_family ?? '') == 'Roboto') selected @endif>Roboto (Technical Clean)</option>
                        <option value="Montserrat" @if(($data->font_family ?? '') == 'Montserrat') selected @endif>Montserrat (Bold Modern)</option>
                    </select>
                    <small class="form-text text-muted">Changes the global typeface across the storefront website.</small>
                </div>
            </div>

            <hr>

            <!-- 3. Section Toggles -->
            <div class="form-group">
                <label class="font-weight-bold text-dark mb-3"><i class="fas fa-toggle-on mr-1 text-primary"></i> Homepage Section Visibility</label>
                <div class="row">
                    @php
                        $sections = $data->sections;
                        $sectionLabels = [
                            'hero_slider'        => 'Hero Slider Carousel',
                            'category_banners'   => 'Category Grid Banners',
                            'trending_products'  => 'Trending Products Strip',
                            'featured_banner'    => 'Offer / Featured Banner',
                            'hot_items'          => 'Hot Items Grid',
                            'latest_items'       => 'Latest Products Feed',
                            'blog'               => 'Blog & Events Feed',
                            'services_strip'     => 'Store Services Strip',
                            'newsletter'         => 'Newsletter Subscription'
                        ];
                    @endphp
                    @foreach($sectionLabels as $key => $label)
                        <div class="col-md-4 mb-3">
                            <div class="custom-control custom-switch p-3 border rounded bg-light d-flex justify-content-between align-items-center">
                                <label class="custom-control-label text-dark font-weight-normal mb-0" style="cursor: pointer;" for="section_{{$key}}">{{$label}}</label>
                                <input type="checkbox" class="custom-control-input" id="section_{{$key}}" name="section_{{$key}}" 
                                       @if($sections[$key] ?? true) checked @endif>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group mb-3 mt-4 text-right">
                <button class="btn btn-primary shadow-sm px-4" type="submit"><i class="fas fa-save mr-1"></i> Save Theme Settings</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
<style>
.preset-card:hover {
    border-color: #4e73df !important;
    transform: translateY(-2px);
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}
.active-preset {
    border-color: #4e73df !important;
    background-color: #eaecf4 !important;
}
.custom-control-input:checked ~ .custom-control-label::before {
    border-color: #4e73df;
    background-color: #4e73df;
}
</style>
@endpush

@push('scripts')
<script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    $('#lfm').filemanager('image');
    $('#lfm1').filemanager('image');
    $(document).ready(function() {
    $('#summary').summernote({
      placeholder: "Write short description.....",
        tabsize: 2,
        height: 150
    });
    });

    $(document).ready(function() {
      $('#quote').summernote({
        placeholder: "Write short Quote.....",
          tabsize: 2,
          height: 100
      });
    });
    $(document).ready(function() {
      $('#description').summernote({
        placeholder: "Write detail description.....",
          tabsize: 2,
          height: 150
      });
    });

    function selectPreset(themeKey, primary, accent, font) {
        document.getElementById('active_theme_input').value = themeKey;
        document.getElementById('primary_color_picker').value = primary;
        document.getElementById('primary_color_text').value = primary;
        document.getElementById('accent_color_picker').value = accent;
        document.getElementById('accent_color_text').value = accent;
        
        const fontSelect = document.getElementById('font_family_select');
        for (let i = 0; i < fontSelect.options.length; i++) {
            if (fontSelect.options[i].value === font) {
                fontSelect.selectedIndex = i;
                break;
            }
        }
        
        document.querySelectorAll('.preset-card').forEach(card => {
            card.classList.remove('border-primary', 'active-preset');
        });
        
        event.currentTarget.classList.add('border-primary', 'active-preset');
    }

    function updatePrimaryText(val) {
        document.getElementById('primary_color_text').value = val;
        deselectPresets();
    }

    function updateAccentText(val) {
        document.getElementById('accent_color_text').value = val;
        deselectPresets();
    }

    function deselectPresets() {
        document.getElementById('active_theme_input').value = 'custom';
        document.querySelectorAll('.preset-card').forEach(card => {
            card.classList.remove('border-primary', 'active-preset');
        });
    }

    // Sync input fields
    document.getElementById('primary_color_text').addEventListener('input', function() {
        let val = this.value;
        if (val.match(/^#[0-9A-Fa-f]{6}$/)) {
            document.getElementById('primary_color_picker').value = val;
            deselectPresets();
        }
    });

    document.getElementById('accent_color_text').addEventListener('input', function() {
        let val = this.value;
        if (val.match(/^#[0-9A-Fa-f]{6}$/)) {
            document.getElementById('accent_color_picker').value = val;
            deselectPresets();
        }
    });
</script>
@endpush