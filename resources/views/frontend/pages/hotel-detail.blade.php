@extends('frontend.layouts.main')
@section('title', $seo['title'] ?? '')
@section('keywords', $seo['keywords'] ?? '')
@section('description', $seo['description'] ?? '')
@section('abstract', $seo['abstract'] ?? '')
@section('content')
    <div class="content-wrapper">
        <div class="text-left wrap-breadcrumbs">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumbs-item">
                                <a href="/">Trang chủ</a>
                            </li>
                            <li class="breadcrumbs-item"><a href="{{ route('hotel.index') }}" class="currentcat">Khách sạn</a>
                            </li>
                            <li class="breadcrumbs-item active"><a href="" class="currentcat">{{ $data->name }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="main">
            <div class="container">
                <div class="blog-product-detail">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="title-tour-detail">
                                <h1>{{ $data->name }}</h1>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                            <div class="box-image-product" id="load-image">
                                <div id="img_42" class="image-main">
                                    <a data-lightbox="image" class="hrefImg" href="">
                                        <i class="fas fa-expand-alt"></i>
                                        <img class="expandedImg imgshow bk-product-image" src="{{ $data->avatar_path }}"
                                            alt="{{ $data->name }}">
                                    </a>
                                </div>
                                @if($imag->count()>0)
                                <div class="slider_chiteit_nav">
                                    @foreach($imag as $hotelImageItem)
                                        <div class="item_img">
                                            <img class="itemImgChitier" src="{{$hotelImageItem->image_path}}" alt="{{$hotelImageItem->name}}">
                                        </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            <div class="product_sharing">
                                <ul class="fastcontact" style="text-align: center;">
                                    <li>
                                    </li>
                                </ul>
                            </div>

                            <div class="tab-product">
                                <div role="tabpanel">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item color-svg" style="display:flex;">
                                           <p>1</p>
                                            <a class="nav-link active" data-toggle="tab" href="#mota" role="tab"
                                                aria-controls="tabmoto" aria-selected="false">{{ $data->title1 }}</a>
                                        </li>
                                        <li class="nav-item color-svg" style="display:flex;">
                                            <p>2</p>
                                            <a class="nav-link" data-toggle="tab" id="home-tab" href="#danhgiasao"
                                                role="tab" aria-controls="tabmoto"
                                                aria-selected="false">{{ $data->title2 }}</a>
                                        </li>
                                        <li class="nav-item color-svg" style="display:flex;">
                                            <p>3</p>
                                            <a class="nav-link" data-toggle="tab" href="#huongdanmuahang" role="tab"
                                                aria-controls="tabmoto" aria-selected="false">{{ $data->title3 }}</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade  show active" id="mota" role="tabpanel"
                                            aria-labelledby="tabmota-tab">
                                            @if ($data->content)
                                                {!! $data->content !!}
                                            @else
                                                Đang cập nhật!
                                            @endif
                                        </div>
                                        <div class="tab-pane fade" id="danhgiasao" role="tabpanel"
                                            aria-labelledby="tabdanhgiasao-tab">
                                            @if ($data->content3)
                                                {!! $data->content !!}
                                            @else
                                                Đang cập nhật!
                                            @endif
                                        </div>
                                        <div class="tab-pane fade" id="huongdanmuahang" role="tabpanel"
                                            aria-labelledby="tabhuongdanmuahang-tab">
                                            @if ($data->content4)
                                                {!! $data->content4 !!}
                                            @else
                                                Đang cập nhật!
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                            <div class="position-sticky">

                                <div class="box-detail-tour">
                                    <div class="name-detail-tour">
                                        {{ $data->name }}
                                    </div>
                                    <div class="box-dt-tour-bottom">
                                        <ul>
                                            <li>
                                                <ul>
                                                    <li>
                                                        <div class="name-tour-left"><strong>Khách sạn:</strong></div>
                                                        <div class="ifo-tour-rigt">
                                                            @php
                                                                for ($i = 0; $i < $data->star; $i++) {
                                                                    echo '<i class="fas fa-star"></i>';
                                                                }
                                                            @endphp
                                                        </div>
                                                    </li>
                                                    @if ($data->address > 0)
                                                    <li>
                                                        <div class="name-tour-left"><strong>Địa điểm:</strong></div>
                                                        <div class="ifo-tour-rigt"><a href="{{ $data->content2 }}" target="_blank">{{ $data->address }}</a></div>
                                                    </li>
                                                    @endif
                                                    @if ($data->code > 0)
                                                        <li>
                                                            <div class="name-tour-left"><strong>Giá cũ:</strong></div>
                                                            <div class="ifo-tour-rigt">{{ number_format($data->code) }}₫
                                                            </div>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        @if ($data->title_tuvan > 0)
                                                            <h4>Giảm {{ $data->title_tuvan }}</h4>
                                                        @elseif($data->title_tuvan == null)
                                                            @if ($data->price && $data->code)
                                                                <h4>Giảm
                                                                    {{ ceil(100 - ($data->price * 100) / $data->code) . ' %' }}
                                                                </h4>
                                                            @endif
                                                        @endif
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                                <div class="boxPrice">
                                    <div class="boxPrice-top">
                                        @if ($data->price > 0)
                                            <div class="price-t">
                                                <p>Giá niêm yết: <span>{{ number_format($data->code) }}₫</span> - Giá sale: <span>{{ number_format($data->price) }}₫</span></p>
                                            </div>
                                        @else
                                            <div class="price-t">
                                                <p>Giá liên hệ</p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="boxPrice-bottom">
                                        <button>
                                            <a data-toggle="modal" data-target="#modal-form-dky"
                                                class="ajax cboxElement">Đặt phòng
                                            </a>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tour-relate-to">
                        <div class="row">
                            <div class="col-12">
                                <h2>KHÁCH SẠN CÙNG KHU VỰC</h2>
                            </div>
                        </div>
                        <div class="slider-tour-relate-to slider-img-prdty">
                            @if (isset($dataRelate) && $dataRelate)
                                @foreach ($dataRelate as $item)
                                    <div class="slider-tour slider-padding">
                                        <div class="tour-col tour-col-2">
                                            <div class="row">
                                                <div class="" style="width:100%;">
                                                    <div class="tour-img">
                                                        <a href="{{ $item->slug }}">
                                                            <img src="{{ $item->avatar_path }}" alt=""
                                                                width="100%">
                                                        </a>
                                                        <div class="tour-img-headline">
                                                            {{ __('product.tu_ha_noi') }}</div>
                                                        <div class="tour-img-content">
                                                            <div class="cnt-tour">
                                                                <!-- {!! $data->content !!} -->
                                                            </div>
                                                            <div class="link-tour">
                                                                <a href="">{{ __('home.xem_them') }}+
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="" style="width:100%;">
                                                    <div class="content-detail-tour">
                                                        <h3 class="list-tour-relate-to">
                                                            <a href="{{ $item->slug }}">{{ $item->name }}</a>
                                                        </h3>
                                                    </div>
                                                    <div class="img-box-wrap">
                                                        <ul>
                                                            <li>
                                                                Khách sạn:
                                                                @php
                                                                    for ($i = 0; $i < $item->star; $i++) {
                                                                        echo '<i class="fas fa-star"></i>';
                                                                    }
                                                                @endphp
                                                            </li>
                                                            <li>
                                                                <div class="address_hotel">
                                                                    <i class="fas fa-map-marker-alt"></i>
                                                                    {{ $item->address }}
                                                                </div>
                                                            </li>
                                                        </ul>
                                                        <div class="box-price-right price-relate-to">
                                                            <span>
                                                                @if ($item->price > 0)
                                                                    <div class="gia_new">
                                                                        <p>{{ number_format($item->price) }}₫</p>
                                                                    </div>
                                                                @else
                                                                    <div class="gia_new">
                                                                        <p>Giá: Liên hệ</p>
                                                                    </div>
                                                                @endif
                                                            </span>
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
@endsection
@section('js')
<script>
        function clickImg() {
        const itemImgs = document.querySelectorAll('.itemImgChitier');
        const imgshow = document.querySelector('.imgshow');
      
        itemImgs.forEach((itemImg) => {
          itemImg.addEventListener('click', () => {
            const src = itemImg.getAttribute('src');
            console.log(src);
            imgshow.setAttribute('src', src);
          });
        });
      }
      
      clickImg();
</script>


@endsection
