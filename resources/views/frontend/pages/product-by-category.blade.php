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
                                        {{--Lọc theo khu vực--}}
                                        <div class="box-cate-left box-item">
                                            <h3>Khu vực</h3>
                                            <select class="select-category
                                                @error('star')
                                                    is-invalid
                                                @enderror" id="category" value="{{ old('category') }}" name="category" required>
                                                <option value="">--- Chọn khu vực ---</option>
                                                @if (isset($category) && $category->childs()->count() > 0)
                                                    @foreach ($category->childs()->where('active', 1)->orderBy('order')->get() as $cate)
                                                        <option value="{{ $cate->id }}" {{ old('category')== $cate->id?'selected':'' }}>
                                                            {{ $cate->name }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    @foreach ($categoryy as $cate)
                                                        <option value="{{ $cate->id }}" {{ old('category')== $cate->id?'selected':'' }}>
                                                            {{ $cate->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        {{--Lọc theo điểm đến và điểm đi--}}
                                        @if($category->slug === 'du-lich-nuoc-ngoai')
                                            <div class="box-cate-left box-item">
                                                <h3>Điểm đi</h3>
                                                <select class="select-category
                                                @error('star')
                                                        is-invalid
                                                @enderror" id="attribute_01" value="{{ old('attribute_01') }}" name="attribute_01" required>
                                                    <option value="">--- Chọn điểm đi ---</option>
                                                    @if (isset($diem_di_ngoai_nuoc) && $diem_den_ngoai_nuoc->count() > 0)
                                                        @foreach ($diem_di_ngoai_nuoc as $cate)
                                                            <option value="{{ $cate->id }}" {{ old('attribute_01')== $cate->id?'selected':'' }}>
                                                                {{ $cate->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="box-cate-left box-item">
                                                <h3>Điểm đến</h3>
                                                <select class="select-category
                                                @error('star')
                                                        is-invalid
                                                @enderror" id="attribute_02" value="{{ old('attribute_02') }}" name="attribute_02" required>
                                                    <option value="">--- Chọn điểm đến ---</option>
                                                    @if (isset($diem_den_ngoai_nuoc) && $diem_den_ngoai_nuoc->count() > 0)
                                                        @foreach ($diem_den_ngoai_nuoc as $cate)
                                                            <option value="{{ $cate->id }}" {{ old('attribute_02')== $cate->id?'selected':'' }}>
                                                                {{ $cate->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        @elseif($category->slug === 'du-lich-trong-nuoc')
                                            <div class="box-cate-left box-item">
                                                <h3>Điểm đi</h3>
                                                <select class="select-category
                                                @error('star')
                                                        is-invalid
                                                @enderror" id="attribute_01" value="{{ old('attribute_01') }}" name="attribute_01" required>
                                                    <option value="">--- Chọn điểm đi ---</option>
                                                    @if (isset($diem_di_trong_nuoc) && $diem_di_trong_nuoc->count() > 0)
                                                        @foreach ($diem_di_trong_nuoc as $cate)
                                                            <option value="{{ $cate->id }}" {{ old('attribute_01')== $cate->id?'selected':'' }}>
                                                                {{ $cate->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="box-cate-left box-item">
                                                <h3>Điểm đến</h3>
                                                <select class="select-category
                                                @error('star')
                                                        is-invalid
                                                @enderror" id="attribute_02" value="{{ old('attribute_02') }}" name="attribute_02" required>
                                                    <option value="">--- Chọn điểm đến ---</option>
                                                    @if (isset($diem_den_trong_nuoc) && $diem_den_trong_nuoc->count() > 0)
                                                        @foreach ($diem_den_trong_nuoc as $cate)
                                                            <option value="{{ $cate->id }}" {{ old('attribute_02')== $cate->id?'selected':'' }}>
                                                                {{ $cate->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        @endif
                                        {{--Lọc theo ngày khởi hành--}}
                                        <div class="box-cate-left box-item">
                                            <h3>Ngày khởi hành</h3>
                                            <input type="date" id="start_date">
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
                                                        Dưới 2.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="2" {{ old('price')==2?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        2.000.000đ - 5.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="3" {{ old('price')==3?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        5.000.000đ - 10.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="4" {{ old('price')==4?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        10.000.000đ - 30.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="5" {{ old('price')==5?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        30.000.000đ - 50.000.000đ
                                                    </span>
                                                    </li>
                                                    <li>
                                                        <div class="dij">
                                                            <label class="btn-cek">
                                                                <input value="6" {{ old('price')==6?'selected':'' }} type="checkbox" class="checkbox2">
                                                            </label>
                                                        </div>
                                                        <span>
                                                        Trên 50.000.000đ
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
                                <div class="wapper-de" id="filter_product_02">
                                    <div class="title-ks">
                                        <h3>Tour du lịch yêu thích</h3>
                                    </div>
                                    <div class="row">
                                        @php
                                            $message = Session::get('message');
                                            if($message){
                                            echo '<span class="text-alert-category">'.$message.'</span>';
                                            Session::put('message', null);
                                            }
                                        @endphp
                                        @if($category->slug === 'du-lich-nuoc-ngoai')
                                            @if(isset($tour_hot_01) && $tour_hot_01->count()>0)
                                            @foreach($tour_hot_01 as $tour)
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
                                                                
                                                                <div class="lich">
                                                                    <img src="./frontend/images/dress.png" alt="">
                                                                    @if($tour->baohanh)
                                                                        <p> Địa điểm: </p>
                                                                        <span>{{ $tour->baohanh }}</span>
                                                                    @endif
                                                                </div>
                                                                <div class="lich">
                                                                    <img src="/frontend/images/icon_time.svg" alt="">
                                                                    @if($tour->tinhtrang)
                                                                        <p> Lịch trình: </p>
                                                                        <span><a href="{{ $tour->xuatsu }}" target="_blank">{{ $tour->tinhtrang }}</a></span>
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
                                                                    <div class="icon_pt">
                                                                        @if($tour->old_price>0)
                                                                        <div class="giacu">
                                                                            <p>{{ number_format($tour->old_price )}}₫</p>
                                                                        </div>
                                                                        @endif
                                                                    </div>
                                                                
                                                                </div>
                                                                <div class="btn_box">
                                                                    <a href="{{ $tour->slug_full }}" class="">ĐẶT TOUR</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                        @elseif($category->slug === 'du-lich-trong-nuoc')
                                            @if(isset($tour_hot_02) && $tour_hot_02->count()>0)
                                                @foreach($tour_hot_02 as $tour)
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
                                                                        <div class="icon_pt">
                                                                            @if($tour->old_price>0)
                                                                                <div class="giacu">
                                                                                    <p>{{ number_format($tour->old_price )}}₫</p>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div class="btn_box">
                                                                        <a href="{{ $tour->slug_full }}" class="">ĐẶT TOUR</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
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
                let category = $("#category").val();
                let attribute_01 = $("#attribute_01").val();
                let attribute_02 = $("#attribute_02").val();
                let start_date = $("#start_date").val();

                $.ajax({
                    url: '/tour',
                    method: 'GET',
                    data: {
                        'category': category,
                        'price_02': price_02,
                        'attribute_01' : attribute_01,
                        'attribute_02' : attribute_02,
                        'start_date' : start_date,
                    },
                    success: function(data) {
                        if (data.length === 0) {
                            alert('Không tìm thấy kết quả.');
                        } else {
                            $('#filter_product_02').html(data);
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
