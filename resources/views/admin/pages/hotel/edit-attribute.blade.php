@extends('admin.layouts.main')
@section('title', 'Thêm '. $attributeConfig[$data->type]['name'] )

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
        @include('admin.partials.content-header',['name'=> $attributeConfig[$data->type]['name'] ,"key"=>"Thêm ".  $attributeConfig[$data->type]['name'] ])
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



                        <form class="form-horizontal" action="{{ route('admin.hotel.updateAttribute',['id'=>$data->id]) }}" method="POST"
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
                                <div class="col-md-8">
                                    <div class="card card-outline card-primary">
                                        <div class="card-header">
                                            <h3 class="card-title">Thông tin {{ $attributeConfig[$data->type]['name'] }}</h3>
                                        </div>
                                        <div class="card-body table-responsive p-3">
                                            <div class="form-group">
                                                <label class="control-label" for="">
                                                    Tên {{ $attributeConfig[$data->type]['name'] }}
                                                </label>
                                                <input type="text"
                                                    class="form-control
                                                             @error('name') is-invalid @enderror"
                                                    id="name" value="{{ old('name')??$data->name }}" name="name"
                                                    placeholder="Nhập tên {{ $attributeConfig[$data->type]['name'] }}" required>
                                                @error('name')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="">Số thứ tự</label>
                                                <input type="number" min="0"
                                                    class="form-control  @error('order') is-invalid  @enderror"
                                                    value="{{ old('order')??$data->order }}" name="order" placeholder="Nhập số thứ tự">

                                                @error('order')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            @if ($data->type==1)
                                                <div class="form-group">
                                                    <label class="control-label" for="">Nhập giá phòng </label>
                                                    <input type="number" min="0"
                                                        class="form-control  @error('price') is-invalid  @enderror"
                                                        value="{{ old('price')??$data->price }}" name="price"
                                                        placeholder="Nhập giá phòng" required>
                                                    @error('price')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label" for="">Nhập giá phòng cuối tuần</label>
                                                    <input type="number" min="0"
                                                        class="form-control  @error('price2') is-invalid  @enderror"
                                                        value="{{ old('price2')??$data->price2 }}" name="price2"
                                                        placeholder="Nhập giá phòng cuối tuần" required>
                                                    @error('price2')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-md-4">
                                    <div class="card card-outline card-primary">
                                        <div class="card-body table-responsive p-3">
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


                                        </div>
                                    </div>

                                </div> --}}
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
