<div class="wrap-load-image mb-3">
    <div class="form-group">
        <label for="">Ảnh liên quan</label>
        <input type="file"
            class="form-control-file img-load-input border @error('image')
        is-invalid
        @enderror"
            id="" name="image[]" multiple>
    </div>
    @error('image')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
    <div class="load-multiple-img">
        <img class="" src="
                {{ asset('admin_asset/images/upload-image.png') }}">
        <img class="" src="
                {{ asset('admin_asset/images/upload-image.png') }}">
        <img class="" src="
                {{ asset('admin_asset/images/upload-image.png') }}">
    </div>
</div>
