@extends('admin.layouts.main')
@section('title',"Danh sách key")
@section('css')
@endsection
@section('content')
<div class="content-wrapper lb_template_list_post">

    @include('admin.partials.content-header',['name'=>"Key","key"=>"Danh sách key"])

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

                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <div class="card-tools w-100 mb-3">
                            <form action="{{ route('admin.key.index') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="row">
                                            <div class="form-group col-md-4 mb-0">
                                                <input id="keyword" value="{{ $keyword }}" name="keyword" type="text" class="form-control" placeholder="Nhập url">
                                                <div id="keyword_feedback" class="invalid-feedback">

                                                </div>
                                            </div>
                                            <div class="form-group col-md-4 mb-0" style="min-width:100px;">
                                                <select id="order" name="order_with" class="form-control">
                                                    <option value="">-- Sắp xếp theo --</option>
                                                    <option value="dateASC" {{ $order_with=='dateASC'? 'selected':'' }}>Ngày tạo tăng dần</option>
                                                    <option value="dateDESC" {{ $order_with=='dateDESC'? 'selected':'' }}>Ngày tạo giảm dần</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4 mb-0" style="min-width:100px;">
                                                <select id="" name="type" class="form-control">
                                                    <option value="">-- Loại --</option>
                                                    <option value="1" {{ $type==1? 'selected':'' }}>Danh mục tin tức</option>
                                                    <option value="2" {{ $type==2? 'selected':'' }}>Tin tức</option>
                                                    <option value="3" {{ $type==3? 'selected':'' }}>Danh mục sản phẩm</option>
                                                    <option value="4" {{ $type==4? 'selected':'' }}>Sản phẩm</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-1 mb-0">
                                        <button type="submit" class="btn btn-success w-100">Tìm kiếm</button>
                                    </div>
                                    <div class="col-md-1 mb-0">
                                        <a  class="btn btn-danger w-100" href="{{ route('admin.key.index') }}">Làm lại</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0 lb-list-category">
                        <table class="table table-head-fixed" style="font-size:13px;">
                            <thead>
                                <tr>
                                    <tr>
                                        <th>STT</th>
                                        <th>URL</th>
                                        <th class="white-space-nowrap">KeyId</th>
                                        <th class="white-space-nowrap">Loại</th>
                                        <th class="white-space-nowrap">Action</th>
                                    </tr>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $key)
                                <tr>
                                    <td>{{$loop->index}}</td>
                                    <td>{{$key->slug}}</td>
                                    <td>{{$key->key_id}}</td>
                                    <td>
                                        @if($key->type == 1)
                                            Danh mục tin tức
                                        @elseif($key->type == 2)
                                            Tin tức
                                        @elseif($key->type == 3)
                                            Danh mục sản phẩm
                                        @else
                                            Sản phẩm
                                        @endif
                                    </td>
                                    <td class="white-space-nowrap">
                                        <a data-url="{{route('admin.key.destroy',['id'=>$key->id])}}" class="btn btn-sm btn-danger lb_delete"><i class="far fa-trash-alt"></i></a>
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
