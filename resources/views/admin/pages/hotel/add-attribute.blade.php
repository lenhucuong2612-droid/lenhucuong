@extends('admin.layouts.main')
@section('title', 'Thêm '. $attributeConfig[request()->type]['name'] )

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
        @include('admin.partials.content-header',['name'=> $attributeConfig[request()->type]['name'] ,"key"=>"Thêm ".  $attributeConfig[request()->type]['name'] ])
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



                        <form class="form-horizontal" action="{{ route('admin.hotel.storeAttribute') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="hotel_id" value="{{ $data->id }}">
                            <input type="hidden" name="type" value="{{ request()->type }}">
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
                                <div class="col-md-8">
                                    <div class="card card-outline card-primary">
                                        <div class="card-header">
                                            <h3 class="card-title">Thông tin {{ $attributeConfig[request()->type]['name'] }}</h3>
                                        </div>
                                        <div class="card-body table-responsive p-3">
                                            <div class="form-group">
                                                <label class="control-label" for="">
                                                    Tên {{ $attributeConfig[request()->type]['name'] }}
                                                </label>
                                                <input type="text"
                                                    class="form-control
                                                             @error('name') is-invalid @enderror"
                                                    id="name" value="{{ old('name') }}" name="name"
                                                    placeholder="Nhập tên {{ $attributeConfig[request()->type]['name'] }}" required>
                                                @error('name')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Số thứ tự</label>
                                                <input type="number" min="0"
                                                    class="form-control  @error('order') is-invalid  @enderror"
                                                    value="{{ old('order') }}" name="order" placeholder="Nhập số thứ tự">

                                                @error('order')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            @if (request()->type==1)
                                                <div class="form-group">
                                                    <label class="control-label" for="">Nhập giá phòng </label>
                                                    <input type="number" min="0"
                                                        class="form-control  @error('price') is-invalid  @enderror"
                                                        value="{{ old('price') }}" name="price"
                                                        placeholder="Nhập giá phòng" required>
                                                    @error('price')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label class="control-label" for="">Nhập giá phòng cuối tuần</label>
                                                    <input type="number" min="0"
                                                        class="form-control  @error('price2') is-invalid  @enderror"
                                                        value="{{ old('price2') }}" name="price2"
                                                        placeholder="Nhập giá phòng cuối tuần" required>
                                                    @error('price2')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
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
