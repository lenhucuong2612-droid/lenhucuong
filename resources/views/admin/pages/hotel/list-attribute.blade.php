@extends('admin.layouts.main')
@section('title',"Danh sách ".$attributeConfig[$type]['name'] )
@section('css')

@endsection
@section('control')
<a href="{{route('admin.hotel.createAttribute',['hotel_id'=>$hotel->id,'type'=>$type])}}" class="btn  btn-info btn-md mb-2">+ Thêm {{ $attributeConfig[$type]['name'] }}</a>
@endsection
@section('content')
<div class="content-wrapper lb_template_list_product">

    @include('admin.partials.content-header',['name'=> $attributeConfig[$type]['name'],"key"=>"Danh sách ". $attributeConfig[$type]['name']])
    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                @if(session("alert"))
                <div class="alert alert-success">
                    {{session("alert")}}
                </div>
                @elseif(session('error'))
                <div class="alert alert-warning">
                    {{session("error")}}
                </div>
                @endif

                <div class="d-flex justify-content-end">
                    <a href="{{route('admin.hotel.createAttribute',['hotel_id'=>$hotel->id,'type'=>$type])}}" class="btn  btn-info btn-md mb-2">+ Thêm {{ $attributeConfig[$type]['name'] }}</a>
                    <a href="{{route('admin.hotel.edit',['id'=>$hotel->id])}}" class="btn ml-2 btn-info btn-md mb-2">Sửa thông tin Khách Sạn</a>
                    {{-- <div class="group-button-right d-flex">
                        <form action="{{route('admin.product.import.excel.database')}}" class="form-inline" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group" style="max-width: 250px">
                                <input type="file" class="form-control-file" name="fileExcel" accept=".xlsx" required>
                              </div>
                            <input type="submit" value="Import Execel" class=" btn btn-info ml-1">
                        </form>
                        <form class="form-inline ml-3" action="{{route('admin.product.export.excel.database')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="submit" value="Export Execel" class=" btn btn-danger">
                        </form>
                    </div> --}}
                </div>

                 <div class="card card-outline card-primary">
                    {{-- <div class="card-header">
                        <div class="card-tools w-100 mb-3">
                            <form action="{{ route('admin.hotel.index') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="row">
                                            <div class="form-group col-md-3 mb-0">
                                                <input id="keyword" value="{{ $keyword }}" name="keyword" type="text" class="form-control" placeholder="Từ khóa">
                                                <div id="keyword_feedback" class="invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-group col-md-3 mb-0" style="min-width:100px;">
                                                <select id="order" name="order_with" class="form-control">
                                                    <option value="">-- Sắp xếp theo --</option>
                                                    <option value="dateASC" {{ $order_with=='dateASC'? 'selected':'' }}>Ngày tạo tăng dần</option>
                                                    <option value="dateDESC" {{ $order_with=='dateDESC'? 'selected':'' }}>Ngày tạo giảm dần</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3 mb-0" style="min-width:100px;">
                                                <select id="" name="fill_action" class="form-control">
                                                    <option value="">-- Lọc --</option>
                                                    <option value="active" {{ $fill_action=='active'? 'selected':'' }}>Du thuyền hiển thị</option>
                                                    <option value="no_active" {{ $fill_action=='no_active'? 'selected':'' }}>Du thuyền bị ẩn</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3 mb-0" style="min-width:100px;">
                                                <select id="categoryProduct" name="category" class="form-control">
                                                    <option value="">-- Tất cả danh mục --</option>
                                                    {!!$option!!}
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-1 mb-0">
                                        <button type="submit" class="btn btn-success w-100">Tìm</button>
                                    </div>
                                    <div class="col-md-1 mb-0">
                                        <a  class="btn btn-danger w-100" href="{{ route('admin.hotel.index') }}">Làm mới</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                    <div class="card-body table-responsive p-0 lb-list-category">
                        <table class="table table-head-fixed" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên</th>
                                    @if ($type==1)
                                    <th class="white-space-nowrap">Giá phòng</th>
                                    <th class="white-space-nowrap">Giá phòng cuối tuần</th>
                                    @endif
                                    <th>Tác vụ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                    {{-- {{dd($item->category)}} --}}
                                <tr>
                                    <td>{{$loop->index+1}}</td>
                                    <td>{{$item->name}}</td>

                                    @if ($type==1)
                                    <td >{{number_format($item->price)}}</td>
                                    <td >{{number_format($item->price2)}}</td>
                                    @endif
                                    <td>
                                        <a href="{{route('admin.hotel.editAttribute',['id'=>$item->id])}}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                        <a data-url="{{route('admin.hotel.destroyAttribute',['id'=>$item->id])}}" class="btn btn-sm btn-danger lb_delete"><i class="far fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                {{$data->appends(request()->input())->links()}}
            </div>
        </div>
      </div>
    </div>
</div>

@endsection

@section('js')

@endsection
