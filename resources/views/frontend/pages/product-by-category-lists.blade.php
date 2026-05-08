@extends('frontend.layouts.main')
@section('title', $seo['title'] ?? '' )
@section('keywords', $seo['keywords']??'')
@section('description', $seo['description']??'')
@section('abstract', $seo['abstract']??'')
@section('image', $seo['image']?asset($seo['image']):'')
@section('content')
    @if(route($currentPath) == route('tour-gia-tot'))
        <div class="content-wrapper">
            <div class="main">
                <div class="list_prdunt">
                    <div class="container">
                        @if(isset($dl1) && $dl1->count()>0)
                            <div class="header_prdunt">
                                <a href="/tour-trong-nuoc">
                                    <h2>{{ $dl1->name }}</h2>
                                </a>
                                <p>{{ $dl1->value }}</p>
                            </div>
                        @endif
                        <div class="list-item item_list_prdunt category-slide-1 row">
                            @foreach($productsHot as $item)
                                <div class="col-lg-3 col-md-4 col-sm-6 item_sp_h">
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
                            @endforeach
                        </div>
                        <div class="col-md-12">
                            @if (count($productsHot))
                                {{$productsHot->appends(request()->input())->links()}}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(route($currentPath) == route('tour-trong-nuoc'))
        <div class="content-wrapper">
            <div class="main">
                <div class="content-wrapper">
                    <div class="main">
                        <div class="list_prdunt">
                            <div class="container">
                                @if(isset($dl2) && $dl2->count()>0)
                                    <div class="header_prdunt">
                                        <a href="/tour-trong-nuoc">
                                            <h2>{{ $dl2->name }}</h2>
                                        </a>
                                        <p>{{ $dl2->value }}</p>
                                    </div>
                                @endif
                                <div class="list-item item_list_prdunt category-slide-1 row">
                                    @foreach($productsBest as $item)
                                        <div class="col-lg-3 col-md-4 col-sm-6 item_sp_h">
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
                                    @endforeach
                                </div>
                                <div class="col-md-12">
                                    @if (count($productsBest))
                                        {{$productsBest->links()}}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(route($currentPath) == route('tour-quoc-te'))
        <div class="content-wrapper">
            <div class="main">
                <div class="content-wrapper">
                    <div class="main">
                        <div class="list_prdunt">
                            <div class="container">
                                @if(isset($dl3) && $dl3->count()>0)
                                    <div class="header_prdunt">
                                        <a href="/tour-trong-nuoc">
                                            <h2>{{ $dl3->name }}</h2>
                                        </a>
                                        <p>{{ $dl3->value }}</p>
                                    </div>
                                @endif
                                <div class="list-item item_list_prdunt category-slide-1 row">
                                    @foreach($productsHeart as $item)
                                        <div class="col-lg-3 col-md-4 col-sm-6 item_sp_h">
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
                                    @endforeach
                                </div>
                                <div class="col-md-12">
                                    @if (count($productsHeart))
                                        {{$productsHeart->links()}}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
@section('js')
@endsection
