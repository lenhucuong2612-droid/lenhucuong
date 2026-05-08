@extends('frontend.layouts.main')
@section('title', $seo['title'] ?? '' )
@section('keywords', $seo['keywords']??'')
@section('description', $seo['description']??'')
@section('abstract', $seo['abstract']??'')
@section('image', $seo['image']??'')
@section('content')
    <div class="content-wrapper">
        <div class="main">
            @isset($breadcrumbs,$typeBreadcrumb)
                @include('frontend.components.breadcrumbs',[
                    'breadcrumbs'=>$breadcrumbs,
                    'type'=>$typeBreadcrumb,
                ])
            @endisset
            <div class="container" id="show-search">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 block-content-left">
                        <div class="headline">
                            <h2>Kết quả tìm kiếm</h2>
                            <hr>
                        </div>
                    </div>
                    @if(isset($dataProduct) && $dataProduct->count()>0)
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 block-content-left">
                        <div class="list-item item_list_prdunt category-slide-1 row">
                            @foreach($dataProduct as $item)
                                <div class="col-lg-3 col-md-4 col-6 col-sm-6 item_sp_h">
                                    <div class="all-tour">
                                        <div class="img">
                                            <a href="{{ $item->slug_full }}">
                                                <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                            </a>
                                        </div>
                                        <div class="text">
                                            <div class="name-sp">
                                                <h2><a href="{{ $item->slug_full }}">{{ $item->name }}</a></h2>
                                            </div>
                                            @if($item->old_price>0)
                                                <div class="icon_pt">
                                                    <div class="giacu">
                                                        <p>{{ number_format($item->old_price )}}₫</p>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="lich">
                                                <img src="/frontend/images/icon_lich.svg" alt="">
                                                @if($item->baohanh)
                                                    <p> Lịch khởi hành: </p>
                                                    <span>{{ $item->baohanh }}</span>
                                                @else
                                                    <p> Lịch khởi hành: </p>
                                                    <span>Đang cập nhật!</span>
                                                @endif
                                            </div>
                                            <div class="lich">
                                                <img src="/frontend/images/icon_time.svg" alt="">
                                                @if($item->tinhtrang)
                                                    <p> Lịch trình: </p>
                                                    <span>{{ $item->tinhtrang }}</span>
                                                @else
                                                    <p> Lịch trình: </p>
                                                    <span>Đang cập nhật!</span>
                                                @endif
                                            </div>
                                            <div class="boc_gia">
                                                @if($item->price>0)
                                                    <div class="gia_new">
                                                        <p>{{ number_format($item->price )}}₫</p>
                                                    </div>
                                                @else
                                                    <div class="gia_new">
                                                        <p>Liên hệ</p>
                                                    </div>
                                                @endif
                                                <div class="btn_box">
                                                    <a href="{{ $item->slug_full }}" class="">ĐẶT TOUR</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-12">
                            @if (count($dataProduct))
                                {{$dataProduct->appends(request()->input())->links()}}
                            @endif
                        </div>
                    </div>
                    @endif
                    {{--@isset($dataProduct)
                        @if ($dataProduct)
                            @if ($dataProduct->count())
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 block-content-left">
                                <div class="list-product-card">
                                    <div class="row">
                                        @foreach ($dataProduct as $product)
                                        @php
                                            $tran=$product->translationsLanguage()->first();
                                            $link = route('checkKey',['slug' => $product->slug] );
                                        @endphp
                                <div class="tour-col">
                                    <div class="row">
                                        <div class="col-lg-5">
                                             <div class="tour-img">
                                                    <a  href="{{ $link }}">
                                                        <img src="{{ asset($product->avatar_path) }}" alt="{{ $tran->name }}">
                                                            <div class="tour-img-headline">Từ Hà Nội</div>
                                                        <div class="tour-img-content">
                                                                <div class="cnt-tour">
                                                                    @if ($product->sale)
                                                                    <span class="sale"> {{  $product->sale." %"}}</span>
                                                                    @endif

                                                                    @if($product->baohanh)
                                                                        <div class="km">
                                                                            {!! $product->description !!}
                                                                        </div>
                                                                    @endif
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7">
                                                    <div class="content-detail-tour">
                                                        <h3>
                                                            <a href="{{ $link }}">
                                                               {{ $tran->name }}
                                                            </a>
                                                        </h3>
                                                        <p>
                                                            Hành trình: <b> {{$product->model}} </b>
                                                        </p>
                                                        <p class = "time-tour">
                                                            <span>Thời gian</span>
                                                            <span>{{$product->tinhtrang}}</span>
                                                        </p>
                                                    </div>
                                                    <div class="box-price">
                                                        <div class="box-price-left">
                                                            <span class="box-price-left-2">{{$product->baohanh}}</span>
                                                        </div>
                                                        <div class="box-price-right">
                                                            <span class="new-price">{{ $product->price_after_sale?number_format($product->price_after_sale)." ".$unit: __('home.lien_he') }}</span>
                                                            @if ($product->sale>0)
                                                                <span class="old-price">{{ number_format($product->price) }} {{ $unit  }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    @if (count($dataProduct))
                                    {{$dataProduct->appends(request()->input())->links()}}
                                    @endif
                                </div>
                            </div>
                            @endif
                        @endif
                    @endisset--}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
<script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js' crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
    $('.item_sp_h .img img').matchHeight();
    $('.item_sp_h .text').matchHeight();
})

</script>
@endsection
