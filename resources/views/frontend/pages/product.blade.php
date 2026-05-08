@extends('frontend.layouts.main')
@section('title', $seo['title'] ?? '')
@section('keywords', $seo['keywords'] ?? '')
@section('description', $seo['description'] ?? '')
@section('abstract', $seo['abstract'] ?? '')
@section('image', $seo['image'] ? asset($seo['image']) : '')
@section('content')
    <div class="content-wrapper">
        <div class="main">
            <div class="block-product">
                <div class="block-product-category-top" id="category-product">
                    <div class="text-left wrap-breadcrumbs">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <ul class="breadcrumb">
                                        <li class="breadcrumbs-item">
                                            <a href="/">Trang chủ</a>
                                        </li>
                                        @if(isset($category) && $category->name)
                                            <li class="breadcrumbs-item active">
                                                <a href="" class="currentcat">{{ $category->name }}</a>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ route('hotel.index') }}" class="currentcat">$category->name</a>
                                            </li>
                                            <li>
                                                {{ $category->name }}
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="headline headline2">
                                    @if(isset($category) && $category->name)
                                        <h1>{{ $category->name }}</h1>
                                    @else
                                        <h1>Tour</h1>
                                    @endif
                                    <hr>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-3 col-dj">
                                <div class="box-mb">
                                    <h3 class="heding-mb">
                                        Thêm tìm kiếm
                                        <i class="fas fa-chevron-down"></i>
                                    </h3>
                                    <form class="form-mb">
                                        {{--Lọc theo ngày khởi hành
                                        <div class="box-cate-left box-item">
                                            <h3>Ngày khởi hành</h3>
                                            <input type="date" id="start_date">
                                        </div>--}}
                                        {{--Lọc theo star--}}
                                        <div class="box-cate-left box-item">
                                            <h3>Hạng sao du thuyền</h3>
                                            <select class="select-category
                                                    @error('star')
                                                    is-invalid
                                                    @enderror" id="star" value="{{ old('star') }}" name="star" required>
                                                <option value="">--- Chọn hạng sao ---</option>
                                                <option value="1" {{ old('star')==1?'selected':'' }}>
                                                    1
                                                </option>
                                                <option value="2" {{ old('star')==2?'selected':'' }}>
                                                    2
                                                </option>
                                                <option value="3" {{ old('star')==3?'selected':'' }}>
                                                    3
                                                </option>
                                                <option value="4" {{ old('star')==4?'selected':'' }}>
                                                    4
                                                </option>
                                                <option value="5" {{ old('star')==5?'selected':'' }}>
                                                    5
                                                </option>
                                            </select>
                                        </div>
                                        {{--Lọc theo khoảng giá--}}
                                        <div class="box-cate-left box-item">
                                            <h3>
                                                Khoảng giá
                                            </h3>
                                            <div class="p-filter-list-value">
                                                <ul id="price_02" value="{{ old('price') }}" class="list-unstyled list-unstyled-cf">
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="1" {{ old('price')==1?'selected':'' }} type="checkbox" class="checkbox2" id="checkbox">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        Dưới 500.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="2" {{ old('price')==2?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        500.000đ - 1.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="3" {{ old('price')==3?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        1.000.000đ - 2.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="4" {{ old('price')==4?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        2.000.000đ - 3.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="5" {{ old('price')==5?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        3.000.000đ - 5.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="6" {{ old('price')==6?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        Trên 5.000.000đ
                                                    </span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="">
                                            <button type='button' class="button" id="btn_submit_form" style="vertical-align:middle"><i class="fas fa-search hids"></i><span>Tìm kiếm</span></button>
                                        </div>
                                        <br>
                                        @if(isset($anh_qc) && $anh_qc->count()>0)
                                            <div>
                                                <img src="{{ $anh_qc->image_path }}" alt="{{ $anh_qc->name }}">
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-9">
                                <div class="wapper-de" id="filter_product_03">
                                    <div class="title-ks">
                                        <h3>{{$category->name}}</h3>
                                    </div>
                                    <div class="row">
                                        @php
                                            $message = Session::get('message');
                                            if($message){
                                            echo '<span class="text-alert-category">'.$message.'</span>';
                                            Session::put('message', null);
                                            }
                                        @endphp
                                        @if(isset($data) && $data->count()>0)
                                            @foreach($data as $tour)
                                                <div class="col-product-item col-lg-4 col-md-4 col-sm-6 col-6 product-item2 product-item3">
                                                    <div class="product-item-in product-item-in2 item_sp_h">
                                                        <div class="box">
                                                            <div class="img">
                                                                <a href="{{ $tour->slug_full }}">
                                                                    <img src="{{ $tour->avatar_path }}" alt="{{ $tour->name }}">
                                                                </a>
                                                                @if($tour->sale > 0)
                                                                    <div class="salepro">
                                                                        <img src="./frontend/images/sale.png" alt="">
                                                                        <h4>Giảm {{ $tour->sale }}</h4>
                                                                    </div>
                                                                @elseif($tour->sale == 0)
                                                                    <div class="salepro">
                                                                        @if ($tour->price && $tour->old_price)
                                                                            <img src="./frontend/images/sale.png" alt="">
                                                                            <h4>Giảm {{ceil(100 -($tour->price)*100/($tour->old_price))." %"}} </h4>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="text">
                                                                <div class="name-sp">
                                                                    <h2><a href="{{ $tour->slug_full }}">{{ $tour->name }}</a></h2>
                                                                </div>
                                                                <div class="icon_pt">
                                                                        @if($tour->old_price>0)
                                                                        <div class="giacu">
                                                                            <p>{{ number_format($tour->old_price )}}₫</p>
                                                                        </div>
                                                                        @endif
                                                                    </div>
                                                                <div class="lich">
                                                                    @if($tour->color)
                                                                        Hạng sao:
                                                                    @php
                                                                        for ($i = 0; $i < $tour->color; $i++) {
                                                                            echo '<i class="fas fa-star"></i>';
                                                                            }
                                                                    @endphp
                                                                    @endif
                                                                </div>
                                                                <div class="lich">
                                                                    <img src="./frontend/images/dress.png" alt="">
                                                                    @if($tour->baohanh)
                                                                        <p> Địa điểm: </p>
                                                                        <span><a href="{{ $tour->xuatsu }}" target="_blank">{{ $tour->baohanh }}</a></span>
                                                                    @endif
                                                                </div>
                                                                <div class="lich">
                                                                    <img src="/frontend/images/icon_time.svg" alt="">
                                                                    @if($tour->tinhtrang)
                                                                        <p> Lịch trình: </p>
                                                                        <span>{{ $tour->tinhtrang }}</span>
                                                                    @else
                                                                        <p> Lịch trình: </p>
                                                                        <span>Đang cập nhật!</span>
                                                                    @endif
                                                                </div>
                                                                <div class="boc_gia">
                                                                    @if($tour->price>0)
                                                                        <div class="gia_new">
                                                                            <p>{{ number_format($tour->price )}}₫</p>
                                                                        </div>
                                                                    @else
                                                                        <div class="gia_new">
                                                                            <p>Liên hệ</p>
                                                                        </div>
                                                                    @endif
                                                                    <div class="btn_box">
                                                                        <a href="{{ $tour->slug_full }}" class="">ĐẶT TOUR</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {

            let chehjs = document.querySelectorAll('.checkbox2')
            let price_02;
            chehjs.forEach((checkboxes1s, index) => {
                checkboxes1s.addEventListener('click', () => {
                    price_02 = checkboxes1s.value;
                })
            })

            $("#btn_submit_form").click(function() {
                // let category = $("#category").val();
                // let attribute_01 = $("#attribute_01").val();
                // let attribute_02 = $("#attribute_02").val();
                // let start_date = $("#start_date").val();
                let star = $("#star").val();

                $.ajax({
                    url: '/filter-du-thuyen',
                    method: 'GET',
                    data: {
                        // 'category': category,
                        'price_02': price_02,
                        'star': star,
                         // 'start_date' : start_date,
                    },
                    success: function(data) {
                        if (data.length === 0) {
                            alert('Không tìm thấy kết quả.');
                        } else {
                            $('#filter_product_03').html(data);
                        }
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
