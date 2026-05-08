@extends('admin.layouts.main')
@section('title',"Danh sách Khách Sạn")
@section('css')

@endsection
@section('control')
<a href="{{route('admin.hotel.create')}}" class="btn  btn-info btn-md mb-2">+ Thêm mới</a>
@endsection
@section('content')
<div class="content-wrapper lb_template_list_product">

    @include('admin.partials.content-header',['name'=>"Khách Sạn","key"=>"Danh sách Khách Sạn"])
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

                <div class="d-flex justify-content-between">
                    <a href="{{route('admin.hotel.create')}}" class="btn  btn-info btn-md mb-2">+ Thêm mới</a>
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
                    <div class="card-header">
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
                                                    {{-- <option value="viewASC" {{ $order_with=='viewASC'? 'selected':'' }}>Lượt xem tăng dần</option>
                                                    <option value="viewDESC" {{ $order_with=='viewDESC'? 'selected':'' }}>Lượt xem giảm dần</option> --}}
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3 mb-0" style="min-width:100px;">
                                                <select id="" name="fill_action" class="form-control">
                                                    <option value="">-- Lọc --</option>
                                                    {{-- <option value="hot" {{ $fill_action=='hot'? 'selected':'' }}>Khách sạn hot</option>
                                                    <option value="no_hot" {{ $fill_action=='no_hot'? 'selected':'' }}>Khách sạn không hot</option> --}}
                                                    <option value="active" {{ $fill_action=='active'? 'selected':'' }}>Khách sạn hiển thị</option>
                                                    <option value="no_active" {{ $fill_action=='no_active'? 'selected':'' }}>Khách sạn bị ẩn</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3 mb-0" style="min-width:100px;">
                                                <select id="categoryProduct" name="category" class="form-control">
                                                    <option value="">-- Tất cả danh mục --</option>
                                                    {{-- <option value="-1" {{ $status==0? 'selected':'' }}>Đơn hàng đã hủy</option> --}}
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
                    </div>
                    {{-- <div class="card-tools text-right pl-3 pr-3 pt-2 pb-2">
                        <div class="count">
                            Tổng số bản ghi  {{ $totalProduct }}
                         </div>
                      </div> --}}
                    <div class="card-body p-0 lb-list-category">
                        <table class="table table-head-fixed" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên</th>
                                    <th class="white-space-nowrap">Hình ảnh</th>
                                     <th class="white-space-nowrap">Active</th>
                                    <th class="white-space-nowrap">Thứ tự</th>
                                    <th class="white-space-nowrap">Nổi bật</th>
                                    {{--
                                    <th class="white-space-nowrap">Admin xử lý</th>
                                    --}}
                                    <th class="white-space-nowrap">Danh mục</th>
                                    <th>Tác vụ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                    {{-- {{dd($item->category)}} --}}
                                <tr>
                                    <td>{{$loop->index+1}}</td>
                                    <td>{{$item->name}}</td>
                                    <td><img src="{{asset($item->avatar_path)}}" alt="{{$item->name}}" style="width:80px;"></td>
                                    <td class="wrap-load-active" data-url="{{ route('admin.hotel.load.active',['id'=>$item->id]) }}">
                                        @include('admin.components.load-change-active',['data'=>$item,'type'=>'Khách Sạn'])
                                     </td>
                                     <td>
                                        @php
                                            $table = 'hotel';
                                        @endphp
                                        <input data-url="{{ route('admin.loadOrderVeryModel',['table'=>$table,'id'=>$item->id]) }}" class="lb-order text-center"  type="number" min="0" value="{{ $item->order?$item->order:0 }}" style="width:50px" />
                                    </td>
                                     <td class="wrap-load-hot" data-url="{{ route('admin.hotel.load.hot',['id'=>$item->id]) }}">
                                        @include('admin.components.load-change-hot',['data'=>$item,'type'=>'Khách Sạn'])
                                     </td>

                                     {{--
                                     <td>
                                         @if ($item->admin_id)
                                         <a href="{{ route('admin.user_frontend.detail',['id'=>$item->user->id]) }}"></a>
                                         {{ optional($item->admin)->name }}
                                         @endif
                                     </td>
                                     --}}
                                    <td>{{optional($item->category)->name}}</td>
                                     {{-- <td>
                                        @if (optional($item->user)->type==4)
                                          {{ $item->getTotalClickBuy() }}
                                        @endif
                                     </td> --}}

                                    <td>
                                        
                                          <a href="{{route('admin.hotel.edit',['id'=>$item->id])}}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                        
                                      
                                        <a data-url="{{route('admin.hotel.destroy',['id'=>$item->id])}}" class="btn btn-sm btn-danger lb_delete"><i class="far fa-trash-alt"></i></a>
                                      
                                        
                                        {{-- <a href="{{route('admin.orderhotel.create',['hotel_id'=>$item->id])}}" class="btn btn-sm btn-info">+ Thêm đơn</a> --}}
                                        <div class="dropdown d-inline-block">
                                            {{-- <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                              Action
                                            </button> --}}
                                            <div class="dropdown-menu">
                                                {{-- @foreach ($attributeConfig as $key => $con)
                                                <a href="{{ route('admin.hotel.createAttribute',['hotel_id'=>$item->id,'type'=>$key]) }}" class="btn btn-sm btn-success dropdown-item">+ Thêm {{ $con['name'] }}</a>
                                                @endforeach --}}
                                            </div>
                                        </div>
                                      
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
