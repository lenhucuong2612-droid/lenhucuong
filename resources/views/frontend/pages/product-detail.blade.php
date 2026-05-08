@extends('frontend.layouts.main')
@section('title', $seo['title'] ?? '')
@section('keywords', $seo['keywords'] ?? '')
@section('description', $seo['description'] ?? '')
@section('abstract', $seo['abstract'] ?? '')
@section('image', $seo['image'] ? asset($seo['image']) : '')
@section('code_schema')
    {!! $data->code_schema !!}
@endsection
@section('css')
<style>
    .tour-img {
 
    padding: 0px 0px !important;
    }
    .tour-img img {
    height: 180px;
    }
</style>
@endsection
@section('content')
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/xzoom/xzoom.css') }}">
    <script type="text/javascript" src="{{ asset('frontend/js/xzoom/xzoom.min.js') }}"></script>
    @if (Session::has('msg'))
        <script type="text/javascript">
            alert("{{ Session::get('msg') }}");
        </script>
    @endif
    <div class="content-wrapper">
        @isset($breadcrumbs, $typeBreadcrumb)
            @include('frontend.components.breadcrumbs', [
                'breadcrumbs' => $breadcrumbs,
                'type' => $typeBreadcrumb,
            ])
        @endisset
        @isset($slider)
            <div class="main">
                <div class="container">
                   
                        
                        @endisset
                        <div class="blog-product-detail" data-id="{{ $data->id }}">
                           
                                @if (isset($data) && $data->count() > 0)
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
                                                    <div id="img_{{ $data->id }}" class="image-main">
                                                        <a data-lightbox="image" class="hrefImg"
                                                            href="{{ asset($data->avatar_path) }}">
                                                            <i class="fas fa-expand-alt"></i>
                                                            <img class="expandedImg imgshow bk-product-image"
                                                                src="{{ asset($data->avatar_path) }}"
                                                                alt="{{ $data->name }}">
                                                        </a>
                                                    </div>
                                                    @if($data->images()->count()>0)
                                                    <div class="slider_chiteit_nav">
                                                        @foreach($data->images()->get() as $productImageItem)
                                                            <div class="item_img">
                                                                <img class="itemImgChitier" src="{{$productImageItem->image_path}}" alt="{{$productImageItem->name}}">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    @endif
                                                </div>

                                                <div class="product_sharing">
                                                    <ul class="fastcontact" style="text-align: center;">
                                                        <li>
                                                            @isset($header['hotline_top22'])
                                                                <i class="mli-phone"></i>
                                                                <b>{{ $header['hotline_top22']->name }}</b> <br>
                                                                <span style="color: #f00; font-weight: bold;">
                                                                    <a style="color: #f00;"
                                                                        href="tel:{!! $header['hotline_top22']->value !!}">{!! $header['hotline_top22']->slug !!}</a>
                                                                @endisset
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="tab-product">
                                                    <div role="tabpanel">
                                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                                            <li class="nav-item color-svg" style="display:flex;">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                    height="16" fill="currentColor"
                                                                    class="bi bi-1-circle-fill" viewBox="0 0 16 16">
                                                                    <path
                                                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0ZM9.283 4.002H7.971L6.072 5.385v1.271l1.834-1.318h.065V12h1.312V4.002Z" />
                                                                </svg>
                                                                <a class="nav-link active" data-toggle="tab" href="#mota"
                                                                    role="tab" aria-controls="tabmoto"
                                                                    aria-selected="false">Thông tin chi tiết</a>
                                                            </li>

                                                            {{-- <li class="nav-item">
                                                        <a class="nav-link"  data-toggle="tab" href="#danhgiasao" role="tab" aria-controls="tabdanhgiasao" aria-selected="false">Đánh giá sao ({{$data->stars()->where('active', 1)->count()}})</a>
                                                        </li>
                                                    
                                                    <li class="nav-item">
                                                        <a class="nav-link"  data-toggle="tab" href="#huongdanmuahang" role="tab" aria-controls="tabhuongdanmuahang" aria-selected="true">Hướng dẫn mua hàng</a>
                                                    </li> --}}
                                                        </ul>
                                                        <div class="tab-content" id="myTabContent">
                                                            <div class="tab-pane fade  show active" id="mota"
                                                                role="tabpanel" aria-labelledby="tabmota-tab">
                                                                {!! $data->content !!}

                                                            </div>
                                                            <div class="tab-pane fade" id="danhgiasao" role="tabpanel"
                                                                aria-labelledby="tabdanhgiasao-tab">
                                                                {{-- @if ($data->stars()->count() > 0)
                                                            <div class="list-star js-list-star">
                                                                <div class="js-load" style="display: none;">
                                                                    <div class="spinner-border text-info"></div>
                                                                </div>
                                                                @foreach ($data->stars()->where('active', 1)->orderBy('created_at')->get() as $item)
                                                                    <div class="item-star">
                                                                        <div class="box">
                                                                            <div class="auth-star">
                                                                                <div class="icon">{{ $item->name_tat($item->name) }}</div>
                                                                                <div class="text-star">
                                                                                    <div class="name">{{ $item->name }}</div>
                                                                                    <div class="date-create">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="content-star">
                                                                                <h3>{{ $item->title }}</h3>
                                                                                <div class="desc">
                                                                                    {{ $item->content }}
                                                                                </div>
                                                                            </div>
                                                                            @if ($item->star)
                                                                            <div class="point-star">
                                                                                {{ $item->star }}
                                                                                <span class="point">
                                                                                    <i class="fas fa-star"></i>
                                                                                </span>
                                                                            </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endforeach

                                                                <div class="pagination-star js-pagination-ajax mt-3">
                                                                </div>
                                                            </div>
                                                            @endif --}}

                                                                <style>
                                                                    .allowed {
                                                                        cursor: not-allowed;
                                                                    }

                                                                    .rating_detail_item_js {
                                                                        cursor: pointer !important;
                                                                    }
                                                                </style>
                                                                {{-- @if ($data->stars()->count() > 0) --}}

                                                                {{-- @endif --}}
                                                            </div>

                                                            <div class="tab-pane fade" id="huongdanmuahang" role="tabpanel"
                                                                aria-labelledby="tabhuongdanmuahang-tab">
                                                                @isset($huongDanMuaHang)
                                                                    {!! $huongDanMuaHang->description !!}
                                                                @endisset
                                                            </div>
                                                            <div class="tab-pane fade" id="quydinhdoihang" role="tabpanel"
                                                                aria-labelledby="tabquydinhdoihang-tab">
                                                                @isset($quyTrinh)
                                                                    {!! $quyTrinh->description !!}
                                                                @endisset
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
                                                                @if($data->color)
                                                                <li>
                                                                    Hạng sao:
                                                                    @php
                                                                        for ($i = 0; $i < $data->color; $i++) {
                                                                            echo '<i class="fas fa-star"></i>';
                                                                            }
                                                                    @endphp
                                                                </li>
                                                                @endif
                                                                <li>
                                                                    {!! $data->content2 !!}
                                                                </li>
                                                                <li>
                                                                    {!! $data->content4 !!}
                                                                </li>
                                                                @if($data->old_price)
                                                                <li>
                                                                    <span>Giá cũ:</span> {{ number_format($data->old_price) }}₫
                                                                </li>
                                                                @endif
                                                                <li>
                                                                    @if($data->sale > 0)
                                                                        <h4>Giảm {{ $data->sale }}</h4>
                                                                    @elseif($data->sale == 0)
                                                                        @if ($data->price && $data->old_price)
                                                                            <h4>Giảm {{ceil(100 -($data->price)*100/($data->old_price))." %"}} </h4>
                                                                        @endif
                                                                    @endif
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="boxPrice">
                                                        <div class="boxPrice-top">
                                                            <div class="price-t">
                                                                @if ($data->price)
                                                                    Giá từ: {{ number_format($data->price )}}₫
                                                                @else
                                                                    Giá: {{ __('home.lien_he') }}
                                                                @endif
                                                            </div>

                                                        </div>

                                                        <div class="dacdiemnoibat-tour">
                                                            @if($data->description)
                                                            <div class="xemthem-ddnb-tour">
                                                                Xem thêm
                                                            </div>
                                                            <div class="item-dacdiemnoibat-tour">
                                                                <p>Đặc điểm nổi bật:</p>
                                                                <p>{!! $data->description !!}</p>
                                                            </div>
                                                            @else
                                                                <p>Đang cập nhật!</p>
                                                            @endif
                                                        </div>

                                                        <div class="boxPrice-bottom">
                                                        <a data-toggle="modal" data-target="#modal-form-dky" class="ajax cboxElement">
                                                            <button>
                                                                {{ __('product.dat_tour') }}
                                                            </button>
                                                        </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tour-relate-to">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h2>{{ __('product.lien_quan') }}</h2>
                                                </div>
                                            </div>
                                            <div class="slider-tour-relate-to slider-img-prdty">
                                                @if (isset($dataRelate) && $dataRelate)
                                                    @foreach ($dataRelate as $item)
                                                        <div class="slider-tour slider-padding">
                                                            <div class="tour-col tour-col-2">
                                                                <div class="row">
                                                                    <div class="" style = "width:100%;">
                                                                        <div class="tour-img">
                                                                            <a href="{{ $item->slug_full }}">
                                                                                <img src="{{ $item->avatar_path }}"
                                                                                    alt="" width="100%">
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
                                                                    <div class=""  style = "width:100%;">
                                                                        <div class="content-detail-tour">
                                                                            <h3 class="list-tour-relate-to">
                                                                                <a href="{{ $item->slug_full }}">{{ $item->name }}</a>
                                                                            </h3>
                                                                        </div>
                                                                        <div class="img-box-wrap">
                                                                            <ul>
                                                                                <li>
                                                                                    <i class="fas fa-clock"></i>
                                                                                    @if($item->tinhtrang)
                                                                                        <span>{{ $item->tinhtrang }}</span>
                                                                                    @else
                                                                                        <span>Đang cập nhật!</span>
                                                                                    @endif
                                                                                </li>
                                                                                <li>
                                                                                    <i class="fas fa-calendar-check"></i>
                                                                                    @if($item->baohanh)
                                                                                        <span>{{ $item->baohanh }}</span>
                                                                                    @else
                                                                                        <span>Đang cập nhật!</span>
                                                                                    @endif
                                                                                </li>
                                                                            </ul>
                                                                            <div class="box-price-right price-relate-to">
                                                                                <span>
                                                                                    <span>
                                                                                        @if($item->price>0)
                                                                                            <div class="gia_new">
                                                                                                <p>{{ number_format($item->price )}}₫</p>
                                                                                            </div>
                                                                                        @else
                                                                                            <div class="gia_new">
                                                                                                <p>Giá: Liên hệ</p>
                                                                                            </div>
                                                                                        @endif
                                                                                    </span>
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

    

                                 
                                @endif

                                    {{--<div class="tt_lq col-12"> tin tức liên quan
                                        <div class="header_lq tour-relate-to">
                                            <h2 >Tức liên quan</h2>
                                        </div>
                                        <div class="lp_item">
                                            <div class="item">
                                                <ul>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                </ul>
                                            </div>
                                            <div class="item">
                                                <ul>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                </ul>
                                            </div> <div class="item">
                                                <ul>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                    <li><a href="">Du lịch Tây Bắc tự tức mùa thu khám phá những cung được đèo tuyệt đẹp</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>--}}
                        </div>
                    
            </div>
        </div>



        <script type="text/javascript" src="{{ asset('frontend/js/xzoom/setup.js') }}"></script>
        <form action="" method="get" name="formfill" id="formfill" class="d-none">
            @csrf
        </form>
        <input type="hidden" name="product_id" class="product_id" value="{{ $data->id }}">


        <div class="dnone">
            <div class="popup-rating" id="popup-rating">
                <div class="poup-header">
                    <p>Đánh giá và nhận xét sản phẩm</p>
                </div>
                <form action="{{ route('product.rating', ['id' => $data->id]) }}" method="POST" id="sendComment"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="name_product" value="{{ $data->name }}" placeholder="Tên sản phẩm"
                        class="cps-input comment_name" required>
                    <textarea id="content" name="content" rows="4" cols="5"
                        placeholder="Xin mời chia sẻ một số cảm nhận về sản phẩm..." class="cps-textarea comment_content"></textarea>

                    {{-- <div class="form-group">
                    <div class="review__title">
                        Ảnh đánh giá
                    </div>
                    <div class="review__subtitle">
                        (Tối đa 5 ảnh)
                    </div>
                    <div class="wrap-load-image mb-3">
                        <div class="form-group">
                            <input type="file" class="form-control-file img-load-input-multiple border @error('image')
                                is-invalid
                                @enderror" id="" name="image[]" multiple>
                        </div>
                        @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="load-multiple-image">
                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}">
                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}">
                            <img class="" src="{{asset('admin_asset/images/upload-image.png')}}">
                        </div>
                    </div>
                </div> --}}

                    <div class="group-input">
                        <div class="wrap-load-image">
                            <div class="is-flex">
                                <input type="text" placeholder="Hình ảnh thực tế"
                                    class="input input__file border my-2" />
                                <input type="file" id="image-rating"
                                    class="form-control-file is-hidden img-load-input-multiple border @error('image')
                                        is-invalid
                                        @enderror"
                                    id="" name="image[]" multiple>
                                <label for="image-rating"
                                    class="btn-add-image-rating my-2 is-flex is-align-items-center ml-auto">
                                    <div class="input-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>
                                    Thêm ảnh
                                </label>
                            </div>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="load-multiple-image">
                                <img class="" src="{{ asset('admin_asset/images/upload-image.png') }}">
                                <img class="" src="{{ asset('admin_asset/images/upload-image.png') }}">
                                <img class="" src="{{ asset('admin_asset/images/upload-image.png') }}">
                            </div>
                        </div>
                    </div>

                    <div class="rate">
                        <p class="rate-title">Bạn cảm thấy sản phẩm như thế nào?</p>
                        <input type="radio" id="star5" name="rating" value="5" />
                        <label for="star5" title="text">5 stars</label>
                        <input type="radio" id="star4" name="rating" value="4" />
                        <label for="star4" title="text">4 stars</label>
                        <input type="radio" id="star3" name="rating" value="3" />
                        <label for="star3" title="text">3 stars</label>
                        <input type="radio" id="star2" name="rating" value="2" />
                        <label for="star2" title="text">2 stars</label>
                        <input type="radio" id="star1" name="rating" value="1" />
                        <label for="star1" title="text">1 star</label>
                    </div>

                    {{-- <div class="lc__reviews-rating txt-center m-t-16">
                    <p class="fs-p-18 txt-gray-700 f-w-500 m-b-8 fs-p-md-16">
                        Bạn chấm sản phẩm này bao nhiêu sao?
                    </p>
                    <div class="u-flex align-items-center justify-center relative">
                        <ul class="lc__rating-star row no-gutters justify-center align-center m-b-4 js-rating create-rating">
                            <li class="m-r-8" data-num="1">
                                <span class="ic-star fs-p-24 fs-p-md-20"></span>
                            </li>
                            <li class="m-r-8" data-num="2">
                                <span class="ic-star fs-p-24 fs-p-md-20"></span>
                            </li>
                            <li class="m-r-8" data-num="3">
                                <span class="ic-star fs-p-24 fs-p-md-20"></span>
                            </li>
                            <li class="m-r-8" data-num="4">
                                <span class="ic-star fs-p-24 fs-p-md-20"></span>
                            </li>
                            <li class="m-r-8" data-num="5">
                                <span class="ic-star fs-p-24 fs-p-md-20"></span>
                            </li>
                        </ul>
                        <span class="messrating fs-p-16 txt-gray-700" id="messrating"></span>
                    </div>
                    <div class="alert alert-md alert-danger alert-des alert-sm-md m-t-16 m-t-md-0 error-star" style="display: none;">
                        <i class="ic-minus alert-ic-sm bg-danger"></i>
                        <span class="">Vui lòng đánh giá của bạn về sản phẩm này</span>
                    </div>
                </div> --}}
                    <button type="submit" class="btn-submit-rate send_comment">Gửi đánh giá</button>
                </form>
            </div>
        </div>

        <!-- BK MODAL -->
        <div id='bk-modal'></div>
        <!-- END BK MODAL -->
        <div class="modal fade form-tv" id="modal-form-dky" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            {{-- <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div> --}}
            <div class="modal-body">
                <form action="{{ route('contact.storeAjax') }}" data-url="{{ route('contact.storeAjax') }}"
                    data-ajax="submit" data-target="alert" data-href="#modalAjax" data-content="#content"
                    data-method="POST" method="POST">
                    @csrf
                    <input type="hidden" name="title" value="Đăng ký tư vấn">
                    <div class="box-content-form">
                        <h4 class="modal-title">
                            <a href=""><img src="{{ asset(optional($header['logo'])->image_path) }}"></a>
                        </h4>
                        <div class="title-form-m">
                            {{ __('footer.dang_ky_tu_van') }}
                        </div>
                        <div class="title-form-sm">
                            {{ __('footer.lien_he_ho_tro') }}
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="name"
                                placeholder="{{ __('footer.ho_ten') }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="phone"
                                placeholder="{{ __('footer.so_dt') }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="email"
                                placeholder="{{ __('footer.email') }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" required="required" name="ten_tour" value="{{ $data->name }}">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control"  placeholder="{{ __('footer.noi_dung') }}" name="content" id="noidung" cols="30" rows="10"></textarea>
                       </div>
                        
                        <button type="submit">{{ __('footer.gui_di') }}</button>
                        <div class="text-center">
                            <a class="close-form-modal" data-dismiss="modal"
                                aria-label="Close"> X</a>
                        </div>
                        {{-- <div class="text">
                        Chúng tôi sẽ gọi lại cho quý khách hàng ngay khi nhận được thông tin quý khách hàng gửi.
                    </div> --}}
                    </div>
                </form>
            </div>
            {{-- <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div> --}}
        </div>
    </div>
</div>
            <script type="text/javascript">
                $(document).on('submit', "[data-ajax='submit']", function() {
                let myThis = $(this);
                let formValues = $(this).serialize();
                let dataInput = $(this).data();
                // dataInput= {content: "#content", href: "#modalAjax", target: "modal", ajax: "submit", url: "http://127.0.0.1:8000/contact/store-ajax"}

                $.ajax({
                type: dataInput.method,
                url: dataInput.url,
                data: formValues,
                dataType: "json",
                success: function(response) {
                if (response.code == 200) {
                myThis.find('input:not([type="hidden"]), textarea:not([type="hidden"])').val(
                '');
                // if(dataInput.content){
                //     $(dataInput.content).html(response.html);
                // }
                if (dataInput.target) {
                switch (dataInput.target) {
                case 'modal':
                $(dataInput.href).modal();
                break;
                case 'alert':
                Swal.fire({
                position: 'center',
                icon: 'success',
                title: response.html,
                showConfirmButton: false,
                timer: 1500
                });
                default:
                break;
                }
                }
                } else {
                Swal.fire({
                position: 'center',
                icon: 'error',
                title: response.html,
                showConfirmButton: false,
                timer: 1500
                });
                }

                // console.log( response.html);
                },
                error: function(response) {
                Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Your work has been saved',
                showConfirmButton: false,
                timer: 1500
                });
                }
                });
                return false;
                });
            </script>
        <!-- BK JS -->
        <script src="https://pc.baokim.vn/js/bk_plus_v2.popup.js"></script>
        <!-- END BK JS -->

        <script type="text/javascript">
            $(document).ready(function() {

                // $('.column').click(function() {
                //     var src = $(this).find('img').attr('src');
                //     $(".hrefImg").attr("href", src);
                //     $("#expandedImg").attr("src", src);
                // });

                $('.column').click(function() {
                    var src = $(this).find('img').attr('src');
                    let parent = $(this).parents('.box-image-product');
                    // parent.find(".hrefImg").attr("href", src);
                    // parent.find(".expandedImg").attr("src", src);
                    parent.find(".expandedImg").attr("src", src);
                });

                $(document).on('click', '.tab-link ul li a', function() {
                    $('.tab-link ul li a').removeClass('active');
                    $(this).addClass('active');
                });

                //load img
                $(document).on('change', '.img-load-input-multiple', function() {
                    let input = $(this);
                    displayMultipleImage(input, '.wrap-load-image', '.load-multiple-image');
                });

                function displayMultipleImage(input, selectorWrap, selectorWrapImg) {
                    let wrapImg = input.parents(selectorWrap).find(selectorWrapImg);
                    wrapImg.find('img').remove();
                    let files = input.prop('files');
                    let length = files.length;
                    for (let i = 0; i < length; i++) {
                        fileItem = files[i];
                        let reader = new FileReader();
                        reader.addEventListener("load", function() {
                            // convert image file to base64 string
                            let img = $('<img />');
                            img.attr({
                                'src': reader.result,
                                'alt': fileItem.name,
                            });
                            wrapImg.append(img);
                        }, false);
                        if (fileItem) {
                            reader.readAsDataURL(fileItem);
                        }
                    }
                }

                //endload img

                $('.autoplay5-product-detail-new').slick({
                    dots: false,
                    arrows: true,
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    autoplay: false,
                    vertical: false,
                    autoplaySpeed: 3000,
                    responsive: [{
                            breakpoint: 1025,
                            settings: {
                                slidesToShow: 4,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 4,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 5,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 551,
                            settings: {
                                slidesToShow: 4,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 425,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 1,

                            }
                        }
                    ]
                });


                $(document).on('change', '.field-form', function() {
                    // $( "#formfill" ).submit();

                    let contentWrap = $('#dataProductSearch');

                    let urlRequest = '{{ makeLinkById('category_products', $data->category->id) }}';
                    let data = $("#formfill").serialize();
                    $.ajax({
                        type: "GET",
                        url: urlRequest,
                        data: data,
                        success: function(data) {
                            if (data.code == 200) {
                                let html = data.html;
                                contentWrap.html(html);
                            }
                        }
                    });
                });
                // load ajax phaan trang
                $(document).on('click', '.pagination a', function() {
                    event.preventDefault();
                    let contentWrap = $('#dataProductSearch');
                    let href = $(this).attr('href');
                    //alert(href);
                    $.ajax({
                        type: "Get",
                        url: href,
                        // data: "data",
                        dataType: "JSON",
                        success: function(response) {
                            let html = response.html;

                            contentWrap.html(html);
                        }
                    });
                });
            });
        </script>

        <script>
            $(document).on('click', '.features-heading', function() {

                $(this).addClass('change');
                $('.product-features').addClass('is-active');
            })
            $(document).on('click', '.change', function() {
                $(this).removeClass('change');
                $('.product-features').removeClass('is-active');

            })
        </script>

        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                load_comment();

                function load_comment() {
                    var idProduct = $('.product_id').val();
                    let urlRequest = '{{ route('product.loadComment') }}';

                    $.ajax({
                        url: urlRequest,
                        method: 'POST',
                        data: {
                            idProduct: idProduct
                        },
                        success: function(data) {
                            $('#commentData').html(data.data);
                        }
                    });
                }

                function loadMore() {
                    var idProduct = $('.product_id').val();
                    let urlRequest = '{{ route('product.loadMoreComment') }}';
                    const page = $('#page').val();

                    $.ajax({
                        type: 'POST',
                        dataType: 'JSON',
                        data: {
                            page,
                            idProduct
                        },
                        url: urlRequest,
                        success: function(result) {
                            if (result.html !== '') {
                                $('#commentData').append(result.html);
                                $('#page').val(page + 1);
                            } else {
                                $('#button-loadMore').css('display', 'none');
                            }
                        }
                    })
                }



                $('.load-more-product').click(function() {
                    loadMore();
                })

                $('.rating_detail_item_js').click(function() {
                    let rate = $(this).attr('data-star');
                    var idProduct = $('.product_id').val();

                    let urlRequest = '{{ route('product.loadDetailRate') }}';

                    $.ajax({
                        type: 'POST',
                        dataType: 'JSON',
                        data: {
                            rate,
                            idProduct
                        },
                        url: urlRequest,
                        // beforeSend: function () {
                        //     $('#button-loadMore').show();
                        //     $('#page').val(1);
                        // },
                        success: function(result) {
                            $('#commentData').html(result.html);
                            $('#button-loadMore').hide();
                        }
                    })
                })


                function validateContent(content) {
                    if (content == '' || content.length < 8) {
                        $('#errorContent').show();
                        var errorContent = false;
                    } else {
                        if (content.length < 8) {
                            $('.text-content-error').text('Thông tin bắt buộc');
                            $('#errorContent').show();
                            var errorContent = false;
                        } else {
                            $('#errorContent').hide();
                        }
                    }

                    if (errorContent == false) {
                        return false;
                    }
                }

                function keyUpValidate(elementKeyup, elementHide, elementName = false, extend = false, errorText, star =
                    false, invaliEmail = false) {
                    $(document).on('keyup', '#' + elementKeyup, function() {
                        if ($(this).val() != '') {
                            $('#' + elementHide).hide();
                            $('#' + elementHide).parent().children().removeClass('is-invalid');
                        } else {
                            $('#' + elementHide).show();
                            $('#' + elementHide).parent().children().addClass('is-invalid');
                        }

                        //check phone
                        if (extend == 'phone') {
                            if ($(this).val().length > 0) {
                                if ($(this).val().length < 10 || $(this).val().length > 10 || phonenumber($(
                                        this).val()) == false) {
                                    $('.' + errorText).text('Số điện thoại không hợp lệ');
                                    $('#' + elementHide).show();
                                    $('#' + elementHide).parent().children().addClass('is-invalid');
                                } else {
                                    $('#' + elementHide).hide();
                                    $('#' + elementHide).parent().children().removeClass('is-invalid');
                                }
                            } else {
                                $('.' + errorText).text('Thông tin bắt buộc');
                                $('#' + elementHide).show();
                                $('#' + elementHide).parent().children().addClass('is-invalid');
                            }
                        }

                        //check content
                        if (extend == 'content') {
                            if (removeChar($(this).val()).length < 3 || $(this).val().replace(/\s/g, '')
                                .length < 3) {
                                $('#' + elementHide).show();
                                $('#' + elementHide).parent().addClass('is-invalid');
                            } else {
                                $('#' + elementHide).hide();
                                $('#' + elementHide).parent().removeClass('is-invalid');
                            }
                        }

                        //check email
                        if (invaliEmail != false) {
                            $(document).on('keyup', '#' + elementKeyup, function() {
                                var email = $(this).val();
                                if (email != '' && email.length > 5 && email.replace(/\s/g, '').length >
                                    0) {
                                    if (isEmail(email) == false) {
                                        $('#' + elementHide).show();
                                        $('#' + elementHide).parent().children().addClass('is-invalid');
                                        return false;
                                    } else {
                                        $('#' + elementHide).hide();
                                        $('#' + elementHide).parent().children().removeClass(
                                            'is-invalid');
                                    }
                                } else {
                                    $('#' + elementHide).hide();
                                    $('#' + elementHide).parent().children().removeClass('is-invalid');
                                }
                            });
                        }

                        //rating review
                        $('create-rating').click(function() {
                            var rating = $('.lc__rating-star').find('li.m-r-8.selected').length;
                            if (rating > 0) {
                                $('.error-star').hide();
                            } else {
                                $('.error-star').show();
                            }
                        });


                    });
                }

                function callKeyUpValidate() {
                    //validate create
                    keyUpValidate('content', 'errorContent', 'none', 'content', 'text-content-error');
                }


                $('.send_comment').click(function() {
                    // $('.send_success').trigger('click');
                    $('.fancybox-button').trigger('click');
                })
            });
        </script>

        <script>
            //sp vua xem
            $(function() {
                //get id product
                let idProduct = $('.blog-product-detail').attr('data-id');

                let products = localStorage.getItem("products");

                if (!products) {
                    arrayProduct = new Array();
                    arrayProduct.push(idProduct);

                    localStorage.setItem('products', JSON.stringify(arrayProduct));
                } else {
                    //chuyen ve arr
                    products = $.parseJSON(products);

                    if (products.indexOf(idProduct) == -1) {

                        products.push(idProduct);
                        localStorage.setItem('products', JSON.stringify(products));
                    }
                }
                // console.log(products);
            })

            $(document).ready(function() {
                like();
            });

            function like() {
                $(document).on('click', '.js-like', function() {
                    var id = $(this).data('id');
                    var likeStatus = localStorage.getItem(id);

                    if (likeStatus != 'liked') {
                        // $('.total-like-'+id).show();
                        var totalLike = $('.total-like-' + id).data('like');
                        var increaseLike = parseInt(totalLike) + 1;
                        var likeHtml = increaseLike.toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
                        $('.total-like-' + id).text('(' + likeHtml + ')');
                        // $('.icon-like-'+id).show();

                        $.ajax({
                            url: '{{ route('product.like.comment') }}',
                            type: "POST",
                            data: {
                                id: id
                            },
                            success: function(response) {
                                localStorage.setItem(id, 'liked');
                            }
                        });
                    }
                });
            }
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                var boxnumber = $('.box-add-cart input').val();
                parseInt(boxnumber);
                $('.cart_qty_add').click(function() {
                    if ($(this).parent().parent().find('input').val() < 50) {
                        var a = $(this).parent().parent().find('input').val(+$(this).parent().parent().find(
                            'input').val() + 1);
                        let url = $('#addCart').data('start');
                        url += "?quantity=" + $('#cart_quantity').val();
                        $('#addCart').attr('data-url', url);
                        //$(".optionChange").trigger('change');
                    }
                });
                $('.cart_qty_reduce').click(function() {
                    if ($(this).parent().parent().find('input').val() > 1) {
                        if ($(this).parent().parent().find('input').val() > 1) $(this).parent().parent().find(
                            'input').val(+$(this).parent().parent().find('input').val() - 1);
                        let url = $('#addCart').data('start');
                        url += "?quantity=" + $('#cart_quantity').val();

                        $('#addCart').attr('data-url', url);
                        //$(".optionChange").trigger('change');
                    }
                });

                //$(document).on('change','#cart_quantity',function(){
                //    if ($(this).parent().parent().find('input').val() > 1) {
                //        var a = $(this).val();
                //            $(".optionChange").trigger('change');
                //    }
                //});

                $(document).on('change', '.optionChange', function() {
                    let val = $('input[name=size]:checked').val();
                    let arrPriceAndId = val.split("-").map(function(value, index) {
                        return parseInt(value);
                    });

                    var nf = Intl.NumberFormat();

                    let text = 'Liên hệ';
                    let url = $('#addCart').data('start');
                    url += "?quantity=" + $('#cart_quantity').val();
                    if (arrPriceAndId[1]) {
                        url += "&option=" + arrPriceAndId[1];
                    }
                    if (arrPriceAndId[0] > 0) {
                        let price = nf.format(arrPriceAndId[0]);
                        text = price + '<span class="donvi"> đ</span>';
                    }
                    $('#addCart').attr('data-url', url);
                    $('#priceChange').html(text);
                });
            });
        </script>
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
<script>
        function Clonecc() {
        let toggle = false;
        var images = document.querySelectorAll('.xemthem-ddnb-tour');
        images.forEach((element, index) => {
          var li = document.querySelectorAll('.item-dacdiemnoibat-tour')
          element.addEventListener('click', () => {
            toggle = !toggle;
            console.log(toggle)
            if (!toggle) {
              li[index].classList.remove('show_text');
              element.innerHTML = 'Xem thêm';
            }
            else {
              li[index].classList.add('show_text');
              element.innerHTML = 'Thu gọn';
            }
          })
        })
      }
Clonecc();
</script>

    @endsection
