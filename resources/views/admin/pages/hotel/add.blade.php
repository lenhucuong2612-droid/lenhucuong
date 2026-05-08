@extends('admin.layouts.main')
@section('title', 'Thêm Khách Sạn')

@section('css')
    <link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #000 !important;
        }

        .select2-container .select2-selection--single {
            height: auto;
        }
    </style>
@endsection
@section('content')
    <div class="content-wrapper">
        @include('admin.partials.content-header',['name'=>"Khách Sạn","key"=>"Thêm Khách Sạn"])
        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        @if (session()->has('alert'))
                            <div class="alert alert-success">
                                {{ session()->get('alert') }}
                            </div>
                        @elseif(session()->has('error'))
                            <div class="alert alert-warning">
                                {{ session('error') }}
                            </div>
                        @endif
                        <form class="form-horizontal" action="{{ route('admin.hotel.store') }}" method="POST"
                            enctype="multipart/form-data">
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
                                                    <a class="nav-link active" data-toggle="tab" href="#tong_quan">Tổng quan</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="tab" href="#hinh_anh">Hình ảnh
                                                    </a>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <!-- START Tổng Quan -->
                                                <div id="tong_quan" class="container tab-pane active"><br>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Tên Khách Sạn</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control
                                                                    @error('name') is-invalid @enderror"
                                                                    id="name" value="{{ old('name') }}" name="name"
                                                                    placeholder="Nhập tên khách sạn">
                                                                @error('name')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Đường dẫn</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control
                                                            @error('slug') is-invalid  @enderror"
                                                                    id="slug" value="{{ old('slug') }}" name="slug"
                                                                    placeholder="Nhập đường dẫn">
                                                                    @error('slug')
                                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                    @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập title
                                                                seo</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control @error('title_seo') is-invalid @enderror"
                                                                    id="" value="{{ old('title_seo') }}" name="title_seo"
                                                                    placeholder="Nhập title seo">
                                                                @error('title_seo')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập mô tả
                                                                seo</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control @error('description_seo') is-invalid @enderror"
                                                                    id="" value="{{ old('description_seo') }}"
                                                                    name="description_seo" placeholder="Nhập mô tả seo">
                                                                @error('description_seo')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập từ khóa seo</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control @error('keyword_seo') is-invalid @enderror"
                                                                    id="" value="{{ old('keyword_seo') }}"
                                                                    name="keyword_seo" placeholder="Nhập từ khóa seo">
                                                                @error('keyword_seo')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập địa chỉ</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                    class="form-control @error('address') is-invalid @enderror"
                                                                    id="" value="{{ old('address') }}" name="address"
                                                                    placeholder="Nhập địa chỉ">
                                                                @error('address')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập link googlemap</label>
                                                            <div class="col-sm-10">
                                                                <input type="text"
                                                                   class="form-control @error('content2') is-invalid @enderror"
                                                                   id="" value="{{ old('content2') }}" name="content2"
                                                                   placeholder="Nhập googlemap">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{--
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-2 control-label" for="">Nhập giới thiệu</label>
                                                            <div class="col-sm-10">
                                                                <textarea
                                                                    class="form-control  @error('description') is-invalid @enderror"
                                                                    name="description" id="" rows="3"
                                                                    placeholder="Nhập giới thiệu">{{ old('description') }}</textarea>
                                                                    @error('description')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    --}}

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title1') is-invalid @enderror"
                                                                    id="" name="title1"
                                                                    placeholder="Nhập tiện ích nổi bật của khách sạn" value="Các tiện ích nổi bật của khách sạn">
                                                                @error('title1')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea
                                                                    class="form-control tinymce_editor_init @error('content') is-invalid  @enderror"
                                                                    name="content" id="content" rows="20" value=""
                                                                    placeholder="Nhập nội dung">
                                                                {{ old('content') }}
                                                                </textarea>
                                                                @error('content')
                                                                      <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title2') is-invalid @enderror"
                                                                    id="" name="title2"
                                                                    placeholder="Nhập thông tin chi tiết của khách sạn" value="Thông tin chi tiết của khách sạn">
                                                                @error('title2')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea
                                                                    class="form-control tinymce_editor_init @error('content3') is-invalid  @enderror"
                                                                    name="content3" id="content3" rows="20" value=""
                                                                    placeholder="Nhập nội dung">
                                                                {{ old('content3') }}
                                                                </textarea>
                                                                @error('content3')
                                                                      <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control @error('title3') is-invalid @enderror"
                                                                    id="" name="title3"
                                                                    placeholder="Nhập giá phòng, dịch vụ và chính sách" value="Giá phòng, dịch vụ và chính sách">
                                                                @error('title3')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea
                                                                    class="form-control tinymce_editor_init @error('content4') is-invalid  @enderror"
                                                                    name="content4" id="content4" rows="20" value=""
                                                                    placeholder="Nhập nội dung">
                                                                {{ old('content4') }}
                                                                </textarea>
                                                                @error('content4')
                                                                      <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{--<div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                Nhập tiện ích
                                                                <input type="text"
                                                                    class="form-control @error('title4') is-invalid @enderror"
                                                                    id="" name="title4"
                                                                    placeholder="Nhập tiện ích cho chuyến đi" value="Thêm tiện ích cho chuyến đi">
                                                                @error('title4')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </label>

                                                            <div class="col-sm-12">
                                                                <textarea
                                                                    class="form-control tinymce_editor_init @error('content2') is-invalid  @enderror"
                                                                    name="content2" id="" rows="20" value=""
                                                                    placeholder="Nhập tiện ích">
                                                                {{ old('content2') }}
                                                                </textarea>
                                                                @error('content2')
                                                                      <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>--}}

                                                    {{--<div class="form-group">
                                                        <div class="row">
                                                            <label class="col-sm-12 control-label" for="" style="text-align: left; margin-bottom: 5px;">
                                                                <input type="text"
                                                                    class="form-control" value="Nhập thẻ H" readonly>
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <textarea
                                                                    class="form-control tinymce_editor_init @error('tag_h') is-invalid  @enderror"
                                                                    name="tag_h" rows="20" value=""
                                                                    placeholder="Nhập nội dung">{{ old('tag_h') }}</textarea>
                                                                @error('tag_h')
                                                                    <div class="invalid-feedback d-block">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>--}}
                                                    
                                                </div>

                                                <div id="hinh_anh" class="container tab-pane fade"><br>
                                                    <div class="wrap-load-image mb-3">
                                                        <div class="form-group">
                                                            <label for="">Ảnh đại diện</label>
                                                            <input type="file"
                                                                class="form-control-file img-load-input border @error('avatar_path')
                                                        is-invalid
                                                        @enderror"
                                                                id="" name="avatar_path">
                                                            @error('avatar_path')
                                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <img class="img-load border p-1 w-100"
                                                            src="{{ asset('admin_asset/images/upload-image.png') }}"
                                                            style="height: 200px;object-fit:cover; max-width: 260px;">
                                                    </div>
                                                    {{--<div class="wrap-load-image mb-3">
                                                        <div class="form-group">
                                                            <label for="">Ảnh liên quan</label>
                                                            <input type="file" class="form-control-file img-load-input-multiple border
                                                            @error('image') is-invalid
                                                            @enderror" id="" name="image[]" multiple>
                                                        </div>
                                                        @error('image')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                        <div class="load-multiple-img">
                                                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}">
                                                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}">
                                                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}">
                                                        </div>
                                                    </div>--}}
                                                     @include('admin.components.imagemutiple.create-image-mutiple')
                                                </div>
                                                <!-- END Hình Ảnh -->
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-outline card-primary">
                                        <div class="card-body table-responsive p-3">
                                            <div class="form-group">
                                                <label class="control-label" for="">Giá mới</label>
                                                <input type="number" min="0" class="form-control  @error('price') is-invalid  @enderror"  value="{{ old('price') }}" name="price" placeholder="Nhập giá mới">
                                                @error('price')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="" style="text-align: left; margin-bottom: 5px; width: 100%;">Sale</label>
                                                <input type="text"
                                                       class="form-control @error('title_tuvan') is-invalid @enderror"
                                                       id="" name="title_tuvan"
                                                       placeholder="Nhập %">
                                                @error('title_tuvan')
                                                <div class="invalid-feedback d-block">{{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Giá cũ</label>
                                                <input type="text" class="form-control  @error('code') is-invalid  @enderror"
                                                       value="{{ old('code') }}" name="code"
                                                       placeholder="Nhập giá cũ">
                                                @error('code')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class=" control-label" for="">Chọn số sao Khách Sạn</label>
                                                <select
                                                    class="form-control @error('star')
                                                    is-invalid
                                                    @enderror"
                                                    id="" value="{{ old('star') }}" name="star" required>

                                                    <option value="">--- Chọn số sao ---</option>
                                                    <option value="1" {{ old('star')==1?'selected':'' }}> 1 sao </option>
                                                    <option value="2" {{ old('star')==2?'selected':'' }}> 2 sao </option>
                                                    <option value="3" {{ old('star')==3?'selected':'' }}> 3 sao </option>
                                                    <option value="4" {{ old('star')==4?'selected':'' }}> 4 sao </option>
                                                    <option value="5" {{ old('star')==5?'selected':'' }}> 5 sao </option>

                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class=" control-label" for="">Chọn danh mục</label>
                                                <select
                                                    class="form-control custom-select select-2-init @error('category_id') is-invalid @enderror"
                                                    id="" value="{{ old('category_id') }}" name="category_id">

                                                    <option value="0">--- Chọn danh mục cha ---</option>
                                                    @if (old('category_id'))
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
                                                    value="{{ old('order')??'0' }}" name="order" placeholder="Thứ tự">
                                                @error('order')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            {{-- <div class="form-group">
                                        <label class="control-label" for="">Số thứ tự</label>

                                        <input type="number" min="0" class="form-control  @error('order') is-invalid  @enderror"  value="{{ old('order') }}" name="order" placeholder="Nhập số thứ tự">

                                        @error('order')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                          </div> --}}
                                            {{-- <div class="form-group">
                                                <label class="control-label" for="">Giá</label>
                                                <input type="number" min="0"
                                                    class="form-control  @error('price') is-invalid  @enderror"
                                                    value="{{ old('price') }}" name="price" placeholder="Nhập giá">
                                                @error('price')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class=" control-label" for="">Sale(%)</label>
                                                <input type="number" min="0"
                                                    class="form-control  @error('sale') is-invalid  @enderror"
                                                    value="{{ old('sale') }}" name="sale" placeholder="Nhập sale">

                                                @error('sale')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div> --}}

                                            {{-- <div class="form-group">
                                                <label class="control-label" for="">Du thuyền nổi bật</label>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="checkbox"
                                                            class="form-check-input @error('hot')
                                                    is-invalid
                                                    @enderror"
                                                            value="1" name="hot" @if (old('hot') === '1') {{ 'checked' }} @endif>
                                                    </label>
                                                </div>
                                                @error('hot')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div> --}}
                                            <div class="form-group">
                                                <label class="control-label" for="">Khách Sạn nổi bật</label>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="checkbox"
                                                            class="form-check-input @error('hot')
                                                    is-invalid
                                                    @enderror"
                                                            value="1" name="hot" @if (old('hot') === '1') {{ 'checked' }} @endif>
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
                                                            name="active" @if (old('active') === '1' || old('active') === null) {{ 'checked' }} @endif>Hiện
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" value="0"
                                                            @if (old('active') === '0'){{ 'checked' }} @endif name="active">Ẩn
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
                                                            <option value="{{ $attr->id }}" @if (old('attribute')) {{ $attr->id== old('attribute')[$key]?'selected':"" }} @endif>{{ $attr->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('attribute.' . $key)
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endforeach
                                        <hr> --}}
                                        </div>
                                    </div>
                                </div>
                                {{--
                                <div class="col-md-12">
                                    @include('admin.components.paragraph.init-paragraph',[
                                        'configParagraph'=>config('paragraph.hotels')
                                    ])
                                </div>
                                --}}
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection
@section('js')




@endsection
