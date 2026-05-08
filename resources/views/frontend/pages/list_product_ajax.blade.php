@section('title', $seo['title'] ?? '')
@section('keywords', $seo['keywords'] ?? '')
@section('description', $seo['description'] ?? '')

<div class="title-ks">
{{--    <h3>Khách Sạn Tại {{ $category->name }}</h3>--}}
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
        @foreach($producall as $hotel)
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
                                <div class="icon_pt">
                                    <div class="giacu">
                                        @if($hotel->code>0)
                                            <p>{{ number_format($hotel->code )}}₫</p>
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
