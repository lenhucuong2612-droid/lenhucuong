<div class="wrap-load-image mb-3">
    <label class="mb-3 w-100">Hình ảnh khác</label>

    <span class="badge badge-success">Đã thêm</span>
    <div class="list-image d-flex flex-wrap">
        @foreach ($data->images()->get() as $imageItem)
            <div class="col-image" style="width:20%;">
                <img class=""
                    src="{{ $imageItem->image_path }}"
                    alt="{{ $imageItem->name }}">
{{--                <a class="btn btn-sm btn-danger lb_delete_image"--}}
{{--                    data-url="{{ route($routeDeleteImage, ['id' => $imageItem->id]) }}"><i--}}
{{--                        class="far fa-trash-alt"></i></a>--}}
                <input type="checkbox" name="delete[]" value="{{ $imageItem->id }}">
{{--                <button class="btn-delete-01" data-id="{{ $imageItem->id }}"><i class="far fa-trash-alt"></i></button>--}}
            </div>
            @endforeach
                @if (!$data->images()->get()->count())
                    Chưa thêm hình ảnh nào
                @endif
            </div>
            @if ($data->images()->get()->count())
            <button id="delete-images"><i class="far fa-trash-alt"></i></button>
            @endif
            <hr>
            <span class="badge badge-primary mb-3">Thêm ảnh</span>
            <div class="form-group">
                {{-- <label for="">Thêm ảnh</label> --}}
        <input type="file"
            class="form-control-file img-load-input-multiple border"
            id="" name="image[]" multiple>
    </div>
    @error('image')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    <div class="load-multiple-img">
        @if (!$data->images()->get()->count())
            <img class=""
                src="{{ asset('admin_asset/images/upload-image.png') }}"
                alt="'no image">
            <img class=""
                src="{{ asset('admin_asset/images/upload-image.png') }}"
                alt="'no image">
            <img class=""
                src="{{ asset('admin_asset/images/upload-image.png') }}"
                alt="'no image">
        @endif
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('.btn-delete-01').click(function() {
            let id = $(this).data('id');
            $.ajax({
                url: '{{ route('image.destroy') }}',
                type: 'GET',
                dataType: 'json',
                data: {
                    'id' : id,
                },
                success: function(response) {
                    if (response.success) {
                        // Xóa ảnh khỏi giao diện người dùng
                        $(this).parent().remove();
                    }
                }.bind(this)
            });
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        $('#delete-images').click(function(e) {
            e.preventDefault();
            var imageIds = $('input[name="delete[]"]:checked').map(function(){
                return $(this).val();
            }).get();
            if(imageIds.length > 0) {
                $.ajax({
                    url: '{{ route('image.destroy') }}',
                    type: 'GET',
                    data: {imageIds: imageIds},
                    success: function(response) {
                        alert(response.message);
                        window.location.reload();
                    }
                });
            } else {
                alert('Vui lòng chọn ít nhất một ảnh để xóa.');
            }
        });
    });
</script>