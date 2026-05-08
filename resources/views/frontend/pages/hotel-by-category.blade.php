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
                                        <a href="{{ route('hotel.index') }}" class="currentcat">Khách sạn</a>
                                    </li>
                                    <li>
                                        Tìm kiếm khách sạn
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
                                <h1>Khách sạn</h1>
                                @endif
                                <hr>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-3 col-dj">
                            <div class="box-cate-left box-item">
                                <h3>Nhập tên khách sạn</h3>
                                <form action="/search-hotel" method="post" class="form-loc">
                                    @csrf
                                    <div>
                                        <input type="text" name="search" placeholder="Tìm kiếm" onkeyup="showSuggestions(this.value)" list="hotel-suggestions">
                                        <span class="ceass">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                    <datalist id="hotel-suggestions"></datalist> <!-- Đây là nơi hiển thị gợi ý -->
                                    
                                </form>
                            </div>
                            
                            <div class="box-mb">
                                <h3 class="heding-mb">
                                    Thêm tìm kiếm
                                        <i class="fas fa-chevron-down"></i>
                                </h3>
                                <form class="form-mb">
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
                                    <div class="box-cate-left box-item">
                                        <h3>Hạng sao khách sạn</h3>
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

                        @if(isset($hotel_search) && $hotel_search->count()>0)
                        <div class="col-12 col-sm-12 col-lg-9">
                            <div class="wapper-de" id="filter_product">
                                <div class="title-ks">
                                    <h3>Khách sạn bạn đang cần tìm</h3>
                                </div>
                                <div class="row">
                                    @if(isset($hotel_search) && $hotel_search->count()>0)
                                    @foreach($hotel_search as $hotel)
                                    <div class="col-product-item col-lg-4 col-md-4 col-sm-6 col-6 product-item2 product-item3">
                                        <div class="product-item-in product-item-in2">
                                            <div class="box">
                                                <div class="image image2">
                                                    <a href="{{route('detail', $hotel->slug)}}">
                                                        <img src="{{ $hotel->avatar_path }}" alt="{{ $hotel->name }}">
                                                    </a>
                                                    {{-- <div class="salepro">
                                                        <img src="./frontend/images/sale.png" alt="">
                                                        <h4>Giảm 50 %</h4>
                                                    </div> --}}
                                                </div>

                                                <div class="text text2">
                                                    <div class="name-sp">
                                                        <h2><a href="{{route('detail', $hotel->slug)}}">
                                                                {{ $hotel->name }}
                                                            </a>
                                                        </h2>
                                                    </div>
                                                    <div>
                                                        Khách sạn:
                                                        @php
                                                        for ($i = 0; $i < $hotel->star; $i++) {
                                                            echo '<i class="fas fa-star"></i>';
                                                            }
                                                            @endphp
                                                    </div>
                                                    <div class="address_hotel lich">
                                                        <a href="{{ $hotel->content2 }}" target="_blank"><img src="./frontend/images/dress.png" alt=""> {{ $hotel->address }}</a>
                                                    </div>
                                                    <div class="boc_gia">
                                                        @if($hotel->price>0)
                                                        <div class="gia_new">
                                                            <p>{{ number_format($hotel->price )}}₫</p>
                                                        </div>
                                                        @else
                                                        <div class="gia_new">
                                                            <p>Liên hệ</p>
                                                        </div>
                                                        @endif
                                                        <div class="btn_box">
                                                            <a href="{{route('detail', $hotel->slug)}}" class="">ĐẶT PHÒNG</a>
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
                        @else
                        <div class="col-12 col-sm-12 col-md-9">
                            <div class="wapper-de" id="filter_product">
                                <div class="title-ks">
                                    <h3>Khách sạn yêu thích</h3>
                                </div>
                                <div class="row">
                                    @php
                                    $message = Session::get('message');
                                    if($message){
                                    echo '<span class="text-alert-category">'.$message.'</span>';
                                    Session::put('message', null);
                                    }
                                    @endphp
                                    @if(isset($hotel_all) && $hotel_all->count()>0)
                                    @foreach($hotel_all as $hotel)
                                    <div class="col-product-item col-lg-4 col-md-4 col-sm-6 col-6 product-item2 product-item3">
                                        <div class="product-item-in product-item-in2">
                                            <div class="box">
                                                <div class="image image2">
                                                    <a href="{{route('detail', $hotel->slug)}}">
                                                        <img src="{{ $hotel->avatar_path }}" alt="{{ $hotel->name }}">
                                                    </a>
                                                    @if($hotel->title_tuvan > 0)
                                                        <div class="salepro">
                                                            <img src="./frontend/images/sale.png" alt="">
                                                            <h4>Giảm {{ $hotel->title_tuvan }}</h4>
                                                        </div>
                                                    @elseif($hotel->title_tuvan == 0)
                                                        <div class="salepro">
                                                            @if ($hotel->price && $hotel->code)
                                                                <img src="./frontend/images/sale.png" alt="">
                                                                <h4>Giảm {{ceil(100 -($hotel->price)*100/($hotel->code))." %"}} </h4>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="text text2">
                                                    <div class="name-sp">
                                                        <h2><a href="{{route('detail', $hotel->slug)}}">
                                                                {{ $hotel->name }}
                                                            </a>
                                                        </h2>
                                                    </div>
                                                    
                                                    <div class="lich">
                                                        Khách sạn:
                                                        @php
                                                        for ($i = 0; $i < $hotel->star; $i++) {
                                                            echo '<i class="fas fa-star"></i>';
                                                            }
                                                        @endphp
                                                    </div>
                                                    <div class="address_hotel lich">
                                                        <a href="{{ $hotel->content2 }}" target="_blank"><img src="./frontend/images/dress.png" alt=""> {{ $hotel->address }}</a>
                                                    </div>
                                                    <div class="boc_gia">
                                                        @if($hotel->price>0)
                                                        <div class="gia_new">
                                                            <p>{{ number_format($hotel->price )}}₫</p>
                                                        </div>
                                                        @else
                                                        <div class="gia_new">
                                                            <p>Liên hệ</p>
                                                        </div>
                                                        @endif
                                                        <div class="icon_pt">
                                                            <div class="giacu">
                                                            @if(is_numeric($hotel->code) && $hotel->code > 0)
                                                                <p>{{ number_format($hotel->code) }}₫</p>
                                                            @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="btn_box">
                                                        <a href="{{route('detail', $hotel->slug)}}" class="">ĐẶT PHÒNG</a>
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
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
<script>
 function showSuggestions(str) {
    var xhttp;
    if (str.length == 0) {
        document.getElementById("suggestion-box").innerHTML = "";
        return;
    }
    xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var suggestions = JSON.parse(this.responseText);
            var datalist = document.getElementById("hotel-suggestions");
            datalist.innerHTML = ""; // Xóa các gợi ý cũ
            suggestions.forEach(function(suggestion) {
                var option = document.createElement("option");
                option.value = suggestion;
                datalist.appendChild(option);
            });
        }
    };
    xhttp.open("GET", "/get-suggestions?search=" + str, true); // Thay thế URL "/get-suggestions" bằng URL xử lý việc trả về gợi ý từ máy chủ
    xhttp.send();
}

</script>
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
            // let price = $("#price").val();
            let star = $("#star").val();

            $.ajax({
                url: '/filter',
                method: 'GET',
                data: {
                    'category': category,
                    // 'price' : price,
                    'star': star,
                    'price_02': price_02,
                },
                success: function(data) {
                    if (data.length === 0) {
                        alert('Không tìm thấy kết quả.');
                    } else {
                        $('#filter_product').html(data);
                    }
                    // $('#filter_product').html(data)
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.log(xhr.responseText);
                }
            });
        });
    });
</script>

@endsection