@extends('admin.layouts.main')
@section('title', 'Sửa Khách Sạn')

@section('css')
@endsection
@section('content')
    <div class="content-wrapper lb_template_product_edit">
        @include('admin.partials.content-header',['name'=>"Khách Sạn","key"=>"Sửa Khách Sạn"])

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        @if (session('alert'))
                            <div class="alert alert-success">
                                {{ session('alert') }}
                            </div>
                        @elseif(session('error'))
                            <div class="alert alert-warning">
                                {{ session('error') }}
                            </div>
                        @endif
                        {{-- <div class="box-link">
                            @foreach ($attributeConfig as $key => $con)
                            <a href="{{ route('admin.hotel.indexAttribute',['hotel_id'=>$data->id,'type'=>$key]) }}" class="btn btn-sm btn-success">Danh sách {{ $con['name'] }}</a>
                            @endforeach
                        </div> --}}
                        <form class="form-horizontal" action="{{ route('admin.hotel.update', ['id' => $data->id]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card-header">
                                        @foreach ($errors->all() as $message)
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card-tool p-3 text-right">
                                        <button type="submit" class="btn btn-primary btn-lg">Chấp nhận</button>
                                        <button type="reset" class="btn btn-danger btn-lg">Làm lại</button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="card card-outline card-primary">
                                        <div class="card-header">
                                            <h3 class="card-title">Thông tin Khách Sạn</h3>
                                        </div>
                                        <div class="card-body table-responsive p-3">
                                            <ul class="nav nav-tabs">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-toggle="tab" href="#tong_quan">Tổng
                                                        quan</a>
                                                </li>
                                                <!-- <li class="nav-item">
                                                  <a class="nav-link" data-toggle="tab" href="#du_lieu">Dữ liệu</a>
                                                </li> -->
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="tab" href="#hinh_anh">Hình
                                                        ảnh</a>
                                                </li>
                                            </ul>

                                            <div class="tab-content">
                                                <!-- START Tổng Quan -->
                                                <div id="tong_quan" class="container tab-pane active"><br>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Tên Khách Sạn</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control" id="name"
                                                                    value="{{ old('name') ?? $data->name }}" name="name"
                                                                    placeholder="Nhập tên khách sạn">
                                                            </div>
                                                        </div>
                                                        @error('name')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Đường dẫn</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control
                                                             @error('slug') is-invalid  @enderror"
                                                                    id="slug" value="{{ old('slug') ?? $data->slug }}"
                                                                    name="slug" placeholder="Nhập đường dẫn">
                                                            </div>
                                                        </div>
                                                        @error('slug')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập title seo</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control" id=""
                                                                    value="{{ old('title_seo') ?? $data->title_seo }}"
                                                                    name="title_seo" placeholder="Nhập title seo">
                                                            </div>
                                                        </div>
                                                        @error('title_seo')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập mô tả
                                                                seo</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control" id=""
                                                                    value="{{ old('description_seo') ?? $data->description_seo }}"
                                                                    name="description_seo" placeholder="Nhập mô tả seo">
                                                            </div>
                                                        </div>
                                                        @error('description_seo')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập từ khóa
                                                                seo</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control" id=""
                                                                    value="{{ old('keyword_seo') ?? $data->keyword_seo }}"
                                                                    name="keyword_seo" placeholder="Nhập từ khóa seo">
                                                            </div>
                                                        </div>
                                                        @error('keyword_seo')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập địa chỉ</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control" id=""
                                                                    value="{{ old('address') ?? $data->address }}"
                                                                    name="address" placeholder="Nhập địa chỉ">
                                                            </div>
                                                        </div>
                                                        @error('address')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập link googlemap</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control" id=""
                                                                   value="{{ old('content2') ?? $data->content2 }}"
                                                                   name="content2" placeholder="Nhập googlemap">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{--
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập giới
                                                                thiệu</label>
                                                            <div class="col-sm-10">
                                                                <textarea class="form-control" name="description" id=""
                                                                    rows="4"
                                                                    placeholder="Nhập giới thiệu">{{ old('description') ?? $data->description }}</textarea>
                                                            </div>
                                                        </div>

                                                        @error('description')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    --}}

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title1') is-invalid @enderror"
                                                                    id="" name="title1"
                                                                    placeholder="Nhập tiện ích nổi bật của khách sạn" value="{{ old('title1') ?? $data->title1 }}">
                                                                @error('title1')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea class="form-control tinymce_editor_init"
                                                                    name="content" id="content" rows="20"
                                                                    placeholder="Nhập nội dung">{{ old('content') ?? $data->content }}</textarea>
                                                            </div>
                                                        </div>
                                                        @error('content')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title2') is-invalid @enderror"
                                                                    id="" name="title2"
                                                                    placeholder="Nhập thông tin chi tiết của khách sạn" value="{{ old('title2') ?? $data->title2 }}">
                                                                @error('title2')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea class="form-control tinymce_editor_init"
                                                                    name="content3" id="content3" rows="20"
                                                                    placeholder="Nhập nội dung">{{ old('content3') ?? $data->content3 }}</textarea>
                                                            </div>
                                                        </div>
                                                        @error('content3')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title3') is-invalid @enderror"
                                                                    id="" name="title3"
                                                                    placeholder="Nhập giá phòng, dịch vụ và chính sách" value="{{ old('title3') ?? $data->title3 }}">
                                                                @error('title3')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea class="form-control tinymce_editor_init"
                                                                    name="content4" id="content4" rows="20"
                                                                    placeholder="Nhập nội dung">{{ old('content4') ?? $data->content4 }}</textarea>
                                                            </div>
                                                        </div>
                                                        @error('content4')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    {{--<div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title4') is-invalid @enderror"
                                                                    id="" name="title4"
                                                                    placeholder="Nhập tiện ích cho chuyến đi" value="{{ old('title4') ?? $data->title4 }}">
                                                                @error('title4')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea class="form-control tinymce_editor_init"
                                                                    name="content2" id="" rows="20"
                                                                    placeholder="Nhập tiện ích">{{ old('content2') ?? $data->content2 }}</textarea>
                                                            </div>
                                                        </div>
                                                        @error('content2')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>--}}

                                                    {{--<div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control" value="Nhập thẻ H" readonly>
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea class="form-control tinymce_editor_init"
                                                                    name="tag_h" rows="20"
                                                                    placeholder="Nhập nội dung">{{ old('tag_h') ?? $data->tag_h }}</textarea>
                                                            </div>
                                                        </div>
                                                        @error('tag_h')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>--}}
                                                    
                                                </div>
                                                <!-- END Tổng Quan -->
                                                <!-- START Hình Ảnh -->
                                                <div id="hinh_anh" class="container tab-pane fade"><br>
                                                    <div class="wrap-load-image mb-3">
                                                        <div class="form-group">
                                                            <label for="">Ảnh đại diện</label>
                                                            <input type="file"
                                                                class="form-control-file img-load-input border" id=""
                                                                name="avatar_path">
                                                        </div>
                                                        @error('avatar_path')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                        <img class="img-load border p-1 w-100"
                                                            src="{{ $data->avatar_path }}" alt="{{ $data->name }}"
                                                            style="height: 200px;object-fit:cover; max-width: 260px;">
                                                    </div>
                                                     @include('admin.components.imagemutiple.edit-image-mutiple',[
                                                        'data'=>$data,
                                                        'routeDeleteImage'=>'admin.hotel.destroyImage'
                                                    ])
                                                </div>
                                                {{--<div class="wrap-load-image mb-3">
                                                    <label class="mb-3 w-100">Hình ảnh khác</label>

                                                    <span class="badge badge-success">Đã thêm</span>
                                                    <div class="list-image d-flex flex-wrap">
                                                        @foreach($data->images()->get() as $productImageItem)
                                                            <div class="col-image" style="width:20%;" >
                                                                <img class="" src="{{$productImageItem->image_path}}" alt="{{$productImageItem->name}}">
                                                                <a class="btn btn-sm btn-danger lb_delete_image"  data-url="{{ route('admin.product.destroy-image',['id'=>$productImageItem->id]) }}"><i class="far fa-trash-alt"></i></a>
                                                            </div>
                                                        @endforeach
                                                        @if (!$data->images()->get()->count())
                                                            Chưa thêm hình ảnh nào
                                                        @endif
                                                    </div>
                                                    <hr>
                                                    <span class="badge badge-primary mb-3">Thêm ảnh</span>
                                                    <div class="form-group">
                                                      <label for="">Thêm ảnh</label>
                                                        <input type="file" class="form-control-file img-load-input-multiple border" id="" name="image[]" multiple>
                                                    </div>
                                                    @error('image')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                    <div class="load-multiple-img">
                                                        @if (!$data->images()->get()->count())
                                                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}" alt="'no image">
                                                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}" alt="'no image">
                                                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}" alt="'no image">
                                                        @endif
                                                    </div>
                                                </div>--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-outline card-primary">

                                        <div class="card-body table-responsive p-3">
                                            <div class="form-group">
                                                <label class=" control-label" for="">Chọn số sao khách sạn</label>
                                                <select
                                                    class="form-control @error('star')
                                                    is-invalid
                                                    @enderror"
                                                    id=""  name="star" required>

                                                    <option value="">--- Chọn số sao ---</option>
                                                    <option value="1" {{ old('star')??$data->star==1?'selected':'' }}> 1 sao </option>
                                                    <option value="2" {{ old('star')??$data->star==2?'selected':'' }}> 2 sao </option>
                                                    <option value="3" {{ old('star')??$data->star==3?'selected':'' }}> 3 sao </option>
                                                    <option value="4" {{ old('star')??$data->star==4?'selected':'' }}> 4 sao </option>
                                                    <option value="5" {{ old('star')??$data->star==5?'selected':'' }}> 5 sao </option>
                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Giá mới</label>
                                                <input type="number" min="0" class="form-control  @error('price') is-invalid  @enderror"  value="{{ old('price')??$data->price }}" name="price" placeholder="Nhập giá mới">
                                                @error('price')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="" style="text-align: left; margin-bottom: 5px; width: 100%;">Sale</label>
                                                <input type="text"
                                                       class="form-control @error('title_tuvan') is-invalid @enderror"
                                                       id="" name="title_tuvan"
                                                       placeholder="Nhập %" value="{{ old('title_tuvan') ?? $data->title_tuvan }}">
                                                @error('title_tuvan')
                                                <div class="invalid-feedback d-block">{{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Giá cũ</label>
                                                <input type="text" class="form-control  @error('code') is-invalid  @enderror"
                                                       value="{{ old('code') ?? $data->code }}" name="code"
                                                       placeholder="Nhập giá cũ">
                                                @error('code')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class=" control-label" for="">Chọn danh mục</label>
                                                <select class="form-control custom-select select-2-init @error('category_id')
                                                is-invalid
                                                @enderror"
                                                    id="" value="{{ old('category_id') }}" name="category_id">

                                                    <option value="0">--- Chọn danh mục cha ---</option>

                                                    @if (old('category_id') || old('category_id') === '0')
                                                        {!! \App\Models\CategoryHotel::getHtmlOption(old('category_id')) !!}
                                                    @else
                                                        {!! $option !!}
                                                    @endif
                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Thứ tự</label>
                                                <input type="text"
                                                    class="form-control  @error('order') is-invalid  @enderror"
                                                    value="{{ old('order')?? $data->order }}" name="order" placeholder="Thứ tự">
                                                @error('order')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- <div class="form-group">
                                                <label class="control-label" for="">Khách sạn nổi bật</label>

                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="checkbox"
                                                            class="form-check-input @error('hot') is-invalid
                                                        @enderror"
                                                            value="1" name="hot" @if ((old('hot') ?? $data->hot) == '1') {{ 'checked' }} @endif>
                                                    </label>
                                                </div>
                                                @error('hot')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div> --}}
                                            <div class="form-group">
                                                <label class="control-label" for="">Khách sạn nổi bật</label>
    
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="checkbox" class="form-check-input @error('hot') is-invalid
                                                            @enderror" value="1" name="hot" @if((old('hot')??$data->hot)=="1" ) {{'checked'}} @endif>
                                                    </label>
                                                </div>
                                                @error('hot')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Trạng thái</label>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" value="1"
                                                            name="active" @if ((old('active') ?? $data->active) == '1') {{ 'checked' }} @endif>Hiện
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" value="0"
                                                            @if ((old('active') ?? $data->active) == '0'){{ 'checked' }} @endif name="active">Ẩn
                                                    </label>
                                                </div>
                                                @error('active')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>


                                            {{-- <hr>
                                        <div class="alert alert-light  mt-3 mb-1">
                                            <strong>Chọn thuộc tính</strong>
                                          </div>

                                         @foreach ($attributes as $key => $attribute)

                                            <div class="form-group">
                                                <label class="control-label" for="">{{ $attribute->name }}</label>
                                                <select class="form-control"  name="attribute[]" >
                                                    <option value="0">--Chọn--</option>
                                                    @foreach ($attribute->childs()->orderby('order')->get()
                                                                 as $k => $attr)
                                                        <option value="{{ $attr->id }}"
                                                            @if (old('attribute'))
                                                                @if ($attr->id == old('attribute')[$key])
                                                                    selected
                                                                @else
                                                                    {{ $data->attributes()->get()->pluck('id')->contains($attr->id)?'selected':"" }}
                                                                @endif
                                                            @else
                                                            {{ $data->attributes()->get()->pluck('id')->contains($attr->id)?'selected':"" }}
                                                            @endif
                                                        >
                                                            {{ $attr->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('attribute.' . $key)
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                         @endforeach
                                            <hr> --}}
                                            {{-- <div class="alert alert-light mt-3 mb-1">
                                            <strong>Upload file</strong>
                                          </div>

                                        <div class="form-group">
                                            <label for="">Brochure</label>
                                          <div>
                                            <a href="{{ $data->file }}" download>{{ $data->file }}</a>
                                          </div>
                                            <input type="file" class="form-control-file img-load-input border @error('file')
                                            is-invalid
                                            @enderror" id="" name="file">
                                            @error('file')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="">Hướng dẫn sử dụng</label>
                                            <div>
                                                <a href="{{ $data->file2 }}" download>{{ $data->file2 }}</a>
                                            </div>
                                            <input type="file" class="form-control-file img-load-input border @error('file2')
                                            is-invalid
                                            @enderror" id="" name="file2">
                                            @error('file2')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="">Drive</label>
                                            <div>
                                                <a href="{{ $data->file3 }}" download>{{ $data->file3 }}</a>
                                            </div>
                                            <input type="file" class="form-control-file img-load-input border @error('file3')
                                            is-invalid
                                            @enderror" id="" name="file3">
                                            @error('file3')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div> --}}
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                    {{--
                    <div class="col-md-12">
                        @include('admin.components.paragraph.init-edit-paragraph',[
                            'configParagraph'=>config('paragraph.hotels')
                        ])
                    </div>
                    --}}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function changePrice() {
            var value = $('#price').val();

            value = value.replace(',', ".");

            $('#price').val(value);
        }
    </script>

@endsection
