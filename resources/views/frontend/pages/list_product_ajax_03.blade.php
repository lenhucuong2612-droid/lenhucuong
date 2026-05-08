@section('title', $seo['title'] ?? '')
@section('keywords', $seo['keywords'] ?? '')
@section('description', $seo['description'] ?? '')

<div class="title-ks">
    <h3>Thông tin bạn đang tìm</h3>
</div>
<div class="row">
    @php
        $message = Session::get('message');
        if($message){
        echo '<span class="text-alert-category">'.$message.'</span>';
        Session::put('message', null);
        }
    @endphp
    @if(isset($producall) && $producall->count()>0)
        @foreach($producall as $tour)
            <div class="col-product-item col-lg-4 col-md-4 col-sm-6 col-6 product-item2 product-item3">
                <div class="product-item-in product-item-in2 item_sp_h">
                    <div class="box">
                        <div class="img">
                            <a href="{{ $tour->slug }}">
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
                                <h2><a href="{{ $tour->slug }}">{{ $tour->name }}</a></h2>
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
                                    <span>{{ $tour->baohanh }}</span>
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
                                <a href="{{ $tour->slug }}" class="">ĐẶT TOUR</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
