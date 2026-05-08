@extends('frontend.layouts.main')
@section('title', $header['seo_home']->name)i
@section('image', asset($header['seo_home']->image_path))
@section('keywords', $header['seo_home']->slug)
@section('description', $header['seo_home']->value)
@section('abstract', $header['seo_home']->slug)
@section('code_schema')
{!!$seohome->code_schema!!}
@endsection
@section('content')
<div class="content-wrapper">
    <div class="main">
        <div class="slide">
			@isset($slider)
                <div class="box-slide autoplay1 cate-arrows-1">
                    @foreach ($slider as $item)
                    <div class="item-slide">
                        <a href="{{ $item->slug }}"><img src="{{ $item->image_path }}" alt="{{ $item->name }}"></a>
                    </div>
                    @endforeach
                </div>
            @endisset
        </div>
	@if (isset($hotro)&&$hotro)
		<div class="abouts">
			<div class="container">
				<div class="row">
				   <div class="col-lg-3 col-md-3 col-sm-12">
                       <div class="row">
                           <div class="col-lg-12 col-md-12 col-sm-12">
                             <div class="online-contact-big">
                                @if(isset($ho_tro_tt)&&$ho_tro_tt)
                                    <div class="title_dichvu3">
                                        <a href="{{$ho_tro_tt->slug_full}}">
                                            <h2 class="title_left title_right">{{$ho_tro_tt->name}}</h2>
                                        </a>
                                    </div>
                                    @foreach($ho_tro_tt->childs()->where('active', 1)->get() as $item)
                                    <div class="online-contact">
                                        <div class="suport_tt">
                                            <div class="name-suport">
                                                {{$item->name}}
                                            </div>

                                            @if(isset($zl)&&$zl)
                                            <div class="icon-suport">
                                            <div class="zalo-suport" style = "display:flex;">
                                                <a href="{{$zl->slug_full}}">
                                                    <img src="{{$zl->image_path}}" alt="" >
                                                </a>
                                                
                                            </div>
                                            @endif

                                            @if(isset($hotline)&&$hotline)
                                            <div class="skype-suport">
                                                <a href="{{$hotline->slug_full}}">
                                                    <img src="{{$hotline->image_path}}" alt="">
                                                </a>
                                            </div>
                                            @endif
                
                                            </div>
                                        </div>
                                        @if(isset($hotline)&&$hotline)
                                        <div class="suport-hotline">
                                            <p>
                                                {{$hotline->name}}
                                                <span><a href="{{$hotline->slug_full}}">{{$hotline->value}}</a></span>
                                            </p>
                                        </div>
                                        @endif
                                    </div>
                                    @endforeach
                                @endif
                            </div>

                                @include('frontend.components.sidebar-2')
                           </div>
                       </div>
				   </div>
				   <div class="col-lg-9 col-md-9 col-sm-12">
                        <div class="">
							<div class="padding_none">
{{--                                DIA DIEM DU LICH NOI BAT--}}
                                <div class="diadiem-noibat">
                                    <h2> {{ __('home.noi_bat') }} </h2>
                                    <hr style="height: 3px; width: 100.5%; background: #ee3213;">
                                </div>
                                <div class="list-item autoplay6-spkhac category-slide-1">
                                    @if(isset($noi_bat) && $noi_bat->count()>0)
                                        @foreach($noi_bat as $noibat)
                                        <div class="col-lg-3 col-md-12 col-sm-12">
                                            <div>
                                                <a href="{{ $noibat->slug_full }}">
                                                    <img src="{{ $noibat->avatar_path }}">
                                                </a>
                                            </div>
                                            <div class="name-sp">
                                                <h2><a href="{{ $noibat->slug_full }}">{{ $noibat->name }}</a></h2>
                                            </div>
                                            <div>
                                                @if(isset($noibat->price) && $noibat->price > 0)
                                                    {{ __('home.gia') }}: <a href="{{ $noibat->slug_full }}">{{ $noibat->price }}</a>
                                                @else
                                                    {{ __('home.gia') }}: <span class="red"> {{ __('home.lien_he') }} </span>
                                                @endif
                                            </div>
                                            <div class="bynow">
                                                <p><a href="{{ $noibat->slug_full }}"> {{ __('home.dat_tour') }} </a></p>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                    </div>
                                
                                
{{--                                END DIA DIEM DU LICH NOI BAT--}}
                            
                                <div class="quang-cao">
                                    <a href="{{ $home_quangcao->slug_full }}">
                                        <img src="{{ $home_quangcao->image_path }}" alt="Quảng cáo 1">
                                    </a>
                                </div>

{{--                                LICH KHOI HANH QUOC TE - TRONG NUOC--}}
                                <div class="">
                                    <div class="">
                                        <div class="row">
                                                @if(isset($l_kh_out)&&$l_kh_out)
                                                    @if(isset($lich_kh_out)&&$lich_kh_out)
                                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                                            <div class="title_khoihanh">
                                                                <div class="text-khoihanh">
                                                                <a href="">{{$l_kh_out->name}}</a>
                                                                </div>
                                                                <span class="xemthem_x">
                                                                    <a href="#"></a>
                                                                </span>
                                                            </div>
                                                            @foreach($lich_kh_out as $item)
                                                                <div class="list-lich">
                                                                    <ul>
                                                                        <li class="ico_more_home">
                                                                            <h3>
                                                                                <i class='fas fa-angle-double-right' style='font-size:12px; color:red'></i>&nbsp;<a href="{{$item->slug_full}}" class="oth_news_home">{{$item->name}}</a>
                                                                            </h3>
                                                                        </li>
                                                                        <li class="li_kh">
                                                                            <p class="left">{{ __('home.thoi_gian') }}:{{$item->baohanh}} <span></span></p>
                                                                            <p class="price_kh">
                                                                                <span> {{ __('home.lien_he') }}</span>
                                                                            </p>
                                                                        </li>
                                                                        <li class="space_10"></li>
                                                                    </ul>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                @endif

                                                @if(isset($l_kh_in)&&$l_kh_in)
                                                    @if(isset($lich_kh_in)&&$lich_kh_in)
                                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                                            <div class="title_khoihanh">
                                                                <div class="text-khoihanh">
                                                                    <a href="">{{$l_kh_in->name}}</a>
                                                                </div>
                                                                <span class="xemthem_x">
                                                                    <a href="#"></a>
                                                                </span>
                                                            </div>
                                                            @foreach($lich_kh_in as $item)
                                                                <div class="list-lich">
                                                                    <ul>
                                                                        <li class="ico_more_home">
                                                                            <h3>
                                                                                <i class='fas fa-angle-double-right' style='font-size:12px; color:red'></i>&nbsp;<a href="{{$item->slug_full}}" class="oth_news_home">{{$item->name}}</a>
                                                                            </h3>
                                                                        </li>
                                                                        <li class="li_kh">
                                                                            <p class="left">{{ __('home.thoi_gian') }}:{{$item->baohanh}} <span></span></p>
                                                                            <p class="price_kh">
                                                                                <span> {{ __('home.lien_he') }}</span>
                                                                            </p>
                                                                        </li>
                                                                        <li class="space_10"></li>
                                                                    </ul>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                @endif
                                        </div>
                                    </div>
                                </div>
{{--                                END LICH KHOI HANH QUOC TE - TRONG NUOC--}}

                                <div class="quang-cao">
                                    <a href="{{ $home_quangcao_02->slug_full }}">
                                        <img src="{{ $home_quangcao_02->image_path }}" alt="Quảng cáo 2">
                                    </a>
                                </div>

{{--                                DU LIC TRONG NUOC - QUOC TE--}}

                                    <div class="">
                                        <div class="row">
                                            @if(isset($dl_trong_nuoc)&&$dl_trong_nuoc)
                                                @if(isset($dl_in)&&$dl_in)
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="title_du-lich">
                                                        <div class="text-du-lich">
                                                            <a href="{{$dl_trong_nuoc->slug_full}}">{{$dl_trong_nuoc->name}}</a>
                                                        </div>
                                                        <span class="xemthem_y">
                                                            <a href="{{$dl_trong_nuoc->slug_full}}">{{ __('home.xem_them') }}</a>
                                                        </span>
                                                    </div>
                                                    @foreach($dl_in as $item)
                                                                <div class="list-lich-y">
                                                                            <div class="tour_home">
                                                                                <div class="img_tour_home"><a class="more_link" href="{{$item->slug_full}}">
                                                                                        <img src="{{$item->avatar_path}}" alt="ĐỒNG THÁP – HOA KIỂNG " title="ĐỒNG THÁP – HOA KIỂNG "></a>
                                                                                </div>
                                                                                <div class="about_tour_home">
                                                                                    <div class="one">
                                                                                        <h3><a href="{{$item->slug_full}}">{{$item->name}}</a></h3>
                                                                                    </div>
                                                                                    <span class="khoi_hanh">{{$item->baohanh}}</span>
                                                                                    <p class="price_in">
                                                                                    <span class="new-price">{{ $item->price_after_sale?number_format($item->price_after_sale)." ".$unit: __('home.lien_he') }}</span>
                                                                                        @if ($item->sale>0)
                                                                                        <span class="old-price">{{ number_format($item->price) }} {{ $unit  }}</span>
                                                                                        @endif
                                                                                    </p>
                                                                                    <div class="bynow"><p><a href="{{$item->slug_full}}" class="ajax cboxElement">{{ __('home.dat_tour') }}</a></p></div>
                                                                                </div>
                                                                            </div>
                                                                </div>
                                                            @endforeach
                                                </div>
                                                @endif
                                            @endif
                                            @if(isset($dl_nuoc_ngoai)&&$dl_nuoc_ngoai)
                                                @if(isset($dl_out)&&$dl_out)
                                                    <div class="col-lg-6 col-md-12 col-sm-12">
                                                        <div class="title_du-lich">
                                                            <div class="text-du-lich">
                                                                <a href="{{$dl_nuoc_ngoai->slug_full}}">{{$dl_nuoc_ngoai->name}}</a>
                                                            </div>
                                                            <span class="xemthem_y">
                                                                <a href="{{$dl_nuoc_ngoai->slug_full}}">{{ __('home.xem_them') }}</a>
                                                            </span>
                                                        </div>
                                                                @foreach($dl_out as $item)
                                                                    <div class="list-lich-y">
                                                                                <div class="tour_home">
                                                                                    <div class="img_tour_home"><a class="more_link" href="{{$item->slug_full}}">
                                                                                            <img src="{{$item->avatar_path}}" alt="ĐỒNG THÁP – HOA KIỂNG " title="ĐỒNG THÁP – HOA KIỂNG "></a>
                                                                                    </div>
                                                                                    <div class="about_tour_home">
                                                                                        <div class="one">
                                                                                            <h3><a href="{{$item->slug_full}}">{{$item->name}}</a></h3>
                                                                                        </div>
                                                                                        <p style="display: none;">{{ __('home.khoi_hanh') }}: <span class="khoi_hanh"></span></p>
                                                                                        <p class="price_in">
                                                                                            {{ __('home.gia') }}: <span class="red">{{ __('home.lien_he') }}</span>
                                                                                        </p>
                                                                                        <div class="bynow"><p><a href="{{$item->slug_full}}" class="ajax cboxElement">{{ __('home.dat_tour') }}</a></p></div>
                                                                                    </div>
                                                                                </div>
                                                                    </div>
                                                                @endforeach
                                                    </div>
                                                @endif
                                            @endif
                                                </div>
                                            </div>
            
                                    
                                
{{--                                END DU LIC TRONG NUOC - QUOC TE--}}

                                <div class="quang-cao">
                                    <a href="{{ $home_quangcao_03->slug_full }}">
                                    <img src="{{ $home_quangcao_03->image_path }}" alt="Quảng cáo 3">
                                    </a>
                                </div>

{{--                                AM THUC BON PHUONG - CAM LANG DU LICH--}}
                             
                                    <div class="row">
                                        @if(isset($am_thuc)&&$am_thuc)
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="title_amthuc">
                                                    <div class="text-amthuc">
                                                        <a href="{{$am_thuc->slug_full}}">{{$am_thuc->name}}</a>
                                                    </div>
                                                    <span class="xemthem_z">
                                                        <a href="{{$am_thuc->slug_full}}">{{ __('home.xem_them') }}</a>
                                                    </span>
                                                </div>
                                                @endif

                                                @if(isset($post_first)&&$post_first)
                                                <div class="list-lich-y">
                                                    <div class="tour_home">
                                                        <div class="img_tour_home"><a class="more_link" href="{{$first->slug_full}}">
                                                            <img src="{{$first->avatar_path}}" alt="ĐỒNG THÁP – HOA KIỂNG " title="ĐỒNG THÁP – HOA KIỂNG "></a>
                                                        </div>
                                                        <div class="about_tour_home">
                                                            <h3><a href="{{$first->slug_full}}">{{$first->name}}</a></h3>
                                                                <p>{!!$first->description!!}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif

                                                @if(isset($down)&&$down)
                                                    @foreach($down as $item)
                                                    <ul class = "list-amthuc">
                                                        <li>
                                                            <i class = "fas fa-angle-double-right"></i>
                                                            <a href="{{$item->slug_full}}">{{$item->name}}</a>
                                                        </li>
                                                    </ul>
                                                    @endforeach
                                                @endif
                                            </div>

                                        @if(isset($cam_nang)&&$cam_nang)
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="title_amthuc">
                                                    <div class="text-amthuc">
                                                        <a href="{{$cam_nang->slug_full}}">{{$cam_nang->name}}</a>
                                                    </div>
                                                    <span class="xemthem_z">
                                                        <a href="{{$cam_nang->slug_full}}">{{ __('home.xem_them') }}</a>
                                                    </span>
                                                </div>
                                        @endif

                                            @if(isset($post_first)&&$post_first)
                                                <div class="list-lich-y">
                                                    <div class="tour_home">
                                                        <div class="img_tour_home"><a class="more_link" href="{{$post_first->slug_full}}">
                                                            <img src="{{$post_first->avatar_path}}" alt="ĐỒNG THÁP – HOA KIỂNG " title="ĐỒNG THÁP – HOA KIỂNG "></a>
                                                        </div>
                                                        <div class="about_tour_home">
                                                            <h3><a href="{{$post_first->slug_full}}">{{$post_first->name}}</a></h3>
                                                                <p>{!!$post_first->description!!}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(isset($posts_down)&&$posts_down)
                                                @foreach($posts_down as $item)
                                                <ul class = "list-amthuc">
                                                    <li>
                                                        <i class = "fas fa-angle-double-right"></i>
                                                        <a href="{{$item->slug_full}}">{{$item->name}}</a>
                                                    </li>   
                                                </ul>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                    
                                
{{--                                END AM THUC BON PHUONG - CAM LANG DU LICH--}}

                                <div class="quang-cao">
                                    <a href="{{ $home_quangcao_04->slug_full }}">
                                    <img src="{{ $home_quangcao_04->image_path }}" alt="Quảng cáo 4">
                                    </a>
                                </div>

                                <div class="section_news">
                                    <div class="ss04_tintuc">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-12 col-sm-12">
                                                    <div class="group-title">
                                                        <div class="title title-img">{{ __('home.tin_tuc_moi') }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-12">
                                                    <div class="list_feedback autoplay6-tintuc">
                                                        @if($post_home)
                                                            @foreach($post_home->take(-8) as $value)
                                                                <div class="item news_home">
                                                                    <div class="list_news2">
                                                                        <div class="item">
                                                                            <div class="box">
                                                                                <div class="image">
                                                                                    <a href="{{ makeLink('post',$value->id,$value->slug) }}" title="{{$value->nameL}}">
                                                                                        <img src="{{ $value->avatar_path != null ? asset($value->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{$value->name}}">
                                                                                    </a>
                                                                                </div>
                                                                                <div class="info">
                                                                                    <h3 class="post_title">
                                                                                        <a href="{{ makeLink('post',$value->id,$value->slug) }}" title="{{$value->nameL}}">
                                                                                            {{$value->name}}
                                                                                        </a>
                                                                                    </h3>
                                                                                    <div class="desc_home_in">
                                                                                        {!! $value->description !!}
                                                                                    </div>
                                                                                    <a class="btn_timhieuthem" href="{{ makeLink('post',$value->id,$value->slug) }}">{{ __('home.xem_chi_tiet') }} ></a>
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

{{--                                <div class="row">--}}
{{--                                    <div class="col-lg-9 col-md-12 col-sm-12">--}}
{{--                                </div>--}}
{{--								<div class="list-item autoplay6-spkhac category-slide-1">--}}
{{--									@if ($sp_banChay)--}}
{{--									@foreach ($sp_banChay as $item)--}}
{{--									<div class="item">--}}
{{--										<div class="box_sp">--}}
{{--											<div class="images_sp">--}}
{{--												<a href="{{ $item->slug }}"><img src="{{ $item->avatar_path }}" alt="{{ $item->name }}"></a>--}}
{{--												@if($item->price && $item->old_price)--}}
{{--												<div class="km">-{{ ceil(100 - ($item->price/$item->old_price*100)).'%'}}</div>--}}
{{--												@endif--}}
{{--											</div>--}}
{{--											<div class="product-grid__content">--}}
{{--												<h3 class="product-grid__title">--}}
{{--													<a href="{{ $item->slug }}" rel-script="product-title" tabindex="0">--}}
{{--														{{ $item->name }}--}}
{{--													</a>--}}
{{--												</h3> --}}
{{--												<div class="product-grid__prices">--}}
{{--													<div rel-script="product-price" class="product-prices">--}}
{{--														@if($item->price && $item->old_price > 0)--}}
{{--															<del id="old-price">{{ number_format($item->old_price) }}{{ $unit }}</del> --}}
{{--														@endif--}}
{{--														<ins id="new-price">{{ $item->price?number_format($item->price)." ".$unit:"Liên hệ" }}</ins>--}}
{{--													</div>--}}
{{--												</div>--}}
{{--											</div>--}}
{{--										</div>--}}
{{--									</div>--}}
{{--									@endforeach--}}
{{--									@endif--}}
{{--								</div>--}}
{{--							</div>--}}
						</div>
				   </div>
				</div>
			</div>
		</div>
	@endif

 </div>{{--
        <div class="ss04_product">
			<div class="container">
				
            </div>
         </div>--}}
	
      @if(isset($cateProduct)&& $cateProduct->count()>0)
            @foreach($cateProduct as $cateItem)
            <div class="ss03_product">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-12">
							<div class="title-h">
                                <span><a href="{{ $cateItem->slug_full }}">{{ $cateItem->name??"" }}</a></span>
                                <div class="box-right">
                                    <a href="{{ $cateItem->slug_full }}" class="see-more">{{ __('home.xem_them') }} &gt;&gt;</a>
                                </div>
                            </div>
                        </div>
                        @php
                            $product1 = $cateItem->products()->where('active', 1)->orderByDesc('created_at')->get();
                        @endphp
                        @if(isset($product1)&&$product1->count()>0)
                        <div class="col-sm-12 col-12">
                            <div class="list-item autoplay6-spkhac category-slide-1">
                                @foreach ($product1 as $cate)
                                    @php
                                        $tran=$cate->translationsLanguage()->first();
                                        $link = route('checkKey',['slug' => $cate->slug] );
                                    @endphp
                                <div class="col-product-item col-md-3 col-sm-6 col-xs-6 product-item3">
                                    <div class="product-item">
                                        <div class="box">
                                            <div class="image">
                                                <a href="{{ $link }}">
                                                    <img src="{{ $cate->avatar_path != null ?  asset($cate->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{ $cate->name }}">
                                                </a>
                                                @if ($cate->old_price && $cate->price)
                                                    <span class="sale">-{{ceil(100 -($cate->price)*100/($cate->old_price))."%"}} </span>
                                                @endif
                                            </div>
                                            <div class="content">
                                                <h3><a href="{{ $link }}">{{ $cate->name }}</a></h3>
                                            </div>
                                            <div class="product-grid__prices">
                                                <div rel-script="product-price" class="product-prices">
                                                    @if($cate->price && $cate->old_price > 0)
                                                        {{--<span style="color: red; margin-left: 5px;">-{{ceil(100 -($cate->price)*100/($cate->old_price))}}%</span>--}}
                                                        <del id="old-price">{{ number_format($cate->old_price) }}{{ $unit }}</del> 
                                                    @endif
                                                        <ins id="new-price">{{ $cate->price?number_format($cate->price)." ".$unit:"Liên hệ" }}</ins>
                                                </div>
                                            </div>{{--
                                            @if($cate->stars()->count()>0)
                                                <div class="product-grid__reviews" onclick="window.location.href = '{{$link}}'">
                                                    <div data-review-count="215" data-review-avg="5" class="reviews-rating">
                                                        @php
                                                            $avgRating = 0;
                                                        $sumRating = array_sum(array_column($cate->stars()->where('active', 1)->get()->toArray(), 'star'));
                                                        $countRating = count($cate->stars()->where('active', 1)->get());
                                                        if ($countRating != 0) {
                                                            $avgRating = $sumRating / $countRating;
                                                        }
                                                        @endphp
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $avgRating)
                                                                <i class="star-bold fas fa-star"></i>
                                                            @else
                                                                    <i class="star-bold far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <div class="reviews-rating__number">({{$cate->stars()->count()}} đánh giá)</div>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="product-grid__reviews" onclick="window.location.href = '{{$link}}'">
                                                    <div class="reviews-rating">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="star-bold far fa-star"></i>
                                                        @endfor
                                                        <div class="reviews-rating__number">(chưa có đánh giá)</div>
                                                    </div>
                                                </div>
                                            @endif--}}
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        @endif


            {{-- <div class="section_news">
                <div class="ss04_tintuc">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="group-title">
                                    <div class="title title-img">{{ __('home.tin_tuc_moi') }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12">
                                <div class="list_feedback autoplay6-tintuc">
                                    @if($post_home)
                                        @foreach($post_home->take(-8) as $value)
                                            <div class="item news_home">
                                                <div class="list_news2">
                                                    <div class="item">
                                                        <div class="box">
                                                            <div class="image">
                                                                <a href="{{ makeLink('post',$value->id,$value->slug) }}" title="{{$value->nameL}}">
                                                                    <img src="{{ $value->avatar_path != null ? asset($value->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{$value->name}}">
                                                                </a>
                                                            </div>
                                                            <div class="info">
                                                                <h3 class="post_title">
                                                                    <a href="{{ makeLink('post',$value->id,$value->slug) }}" title="{{$value->nameL}}">
                                                                        {{$value->name}}
                                                                    </a>
                                                                </h3>
                                                                <div class="desc_home_in">
                                                                    {!! $value->description !!}
                                                                </div>
                                                                <a class="btn_timhieuthem" href="{{ makeLink('post',$value->id,$value->slug) }}">{{ __('home.xem_chi_tiet') }} ></a>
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
            </div>--}}


@if(isset($img_hot) && $img_hot)
        <div class="ss04_image">
			<div class="container">
				<div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="group-title">
                            <div class="title title-img">{{ $img_hot->name }}</div>
                        </div>
                    </div>
					<div class="col-12 col-sm-12">
                        <div class="row">
                            @foreach($img_hot->childs()->where('active', 1)->limit(8)->get() as $item)
                                <div class="gallery-col col-3 col-sm-3">
                                    <div class="col-inner">
                                        <a class="image-lightbox lightbox-gallery" href="#" title="{{ $item->name }}">            
                                            <div class="box has-hover gallery-box box-normal">
                                                <div class="box-image image-zoom image-cover">
                                                    <img width="2560" height="1920" src="{{ $item->image_path }}" data-src="{{ $item->image_path }}" class="list-anh lazy-load-active" alt="{{ $item->name }}" image_height="80%" image_size="original" image_hover="zoom" text_align="center" sizes="(max-width: 2560px) 100vw, 2560px">         
                                                </div>
                                            </div>
                                        </a>          
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
         </div>
         @endif
	{{--@if(isset($cauhoi_thuonggap) && $cauhoi_thuonggap)
    <section class="section thuong-hieu-section">
		<div class="section-content relative">
            <div class="row">
                <div class="col small-12 large-12">
                    <div class="col-inner">
                        <div class="container section-title-container">
                            <div class="group-title">
                                <div class="title title-img">{{ $cauhoi_thuonggap->name }}</div>
                            </div>
                        </div>
                        <div class="row">
                            @foreach($cauhoi_thuonggap->childs()->where('active', 1)->get() as $item)
                            <div class="col medium-6 small-12 large-6">
                                <div class="col-inner">
                                    <div class="accordion" rel="">
                                        @foreach($item->childs()->where('active', 1)->orderBy('order')->get() as $i)
                                        <div class="accordion-item">
                                            <a href="javascript:;" class="accordion-title plain btn-col" aria-expanded="true">
                                                <button class="toggle"><i class="icon-angle-down"></i></button>
                                                <span>{{ $i->name }}</span>
                                            </a>
                                            <div class="accordion-inner" style="display: none;">
                                                {!! $i->description !!}
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <script>
                            $(document).on('click', '.btn-col', function() {
                                $(this).parents('.accordion-item').find('.accordion-inner').slideToggle();
                                $(this).toggleClass('active');
                            });
                        </script>
                    </div>          
                </div>
            </div>
		</div>

		
        <style scope="scope">

        #section_1970341688 {
        padding-top: 30px;
        padding-bottom: 30px;
        }
        </style>
	</section>
    @endif--}}
        {{--<div class="wrap-ykkh">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="row">
                            <div class="col-lg-5 col-md-12 col-sm-12 col-12">
                                <div class="title">
                                    Tư Vấn
                                </div>
								@if(isset($post_home)&&$post_home->count()>>0)
								<div class="list-news2">
									@foreach($post_home as $item)
                                    <div class="list-news2-item">
                                        <div class="image">
                                            <a href="{{ $item->slug_full }}">
                                                <img src="{{ $item->avatar_path != null ? asset($item->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{ $item->name }}">
                                            </a>
                                        </div>
                                        <div class="info">
                                            <h3><a href="{{ $item->slug_full }}">{{ $item->name }}</a></h3>
                                            <div class="desc_in">{!! $item->description !!}</div>
                                        </div>
                                    </div>
									@endforeach
								</div>
                                @endif
                            </div>
                            @if($video_review)
                            <div class="col-lg-7 col-md-12 col-sm-12 col-12">
                                <div class="box">
                                    <div class="list_feedback-box">
                                        <div class="title">
                                            Video
                                        </div>
                                        @foreach($video_review as $value)
                                            @if($loop->first)
                                            <div class="tab active" id="{{ $value->id }}">
                                                <div class="list_feedback">
                                                    <div class="post-cate">
                                                        <a class="hv-over">
                                                            <div class="box-image" id="video" name="iframe">
                                                                <iframe width="560" height="315" src="{!!$value->description!!}?enablejsapi" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                                   
                                                            </div>
                                                        </a>
                                                        <h3 class="title title-video">
                                                            <a class="smooth" title="{{$value->name}}">{{$value->name}}</a>
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                            <div class="tab" id="{{ $value->id }}" style="display: none;">
                                                <div class="list_feedback">
                                                    <div class="post-cate">
                                                        <a class="hv-over">
                                                            <div class="box-image" id="video" name="iframe">
                                                                <iframe class="" width="560" height="315" src="{!!$value->description!!}?enablejsapi" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                              
                                                            </div>
                                                        </a>
                                                        <h3 class="title title-video">
                                                            <a class="smooth" title="{{$value->name}}">{{$value->name}}</a>
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    
                                    <div class="list-small-image-feedback ">
                                        @foreach($video_review as $value)
                                            @if($loop->first)
                                            <div class="list-small-feedback slider-nav">
                                                <div class="small-image column active" onclick="openTab('{{ $value->id }}')" data-id="{{ $value->id }}" data-url="{{route('video.plushview',['id'=>$value->id])}}">
                                                    <div class="box-image">
                                                        <img src="{{ $value->avatar_path != null ? asset($value->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{$value->name}}">
                                                    </div>
                                                    <div class="box-content">
                                                        <div class="feedback-title">
                                                            <h3>{{$value->name}}</h3>
                                                        </div>
                                                        <div class="Interactive">
                                                            <div class="view" id="number-view">
                                                                <i class="fas fa-eye"></i>
                                                                <span class="view_video">{{ $value->view }}</span>
                                                            </div>
                                                            <div class="fb-view">
                                                                <i class="fab fa-facebook-square"></i>
                                                                <span>5,567</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                            <div class="list-small-feedback slider-nav">
                                                <div class="small-image column" onclick="openTab('{{ $value->id }}')" data-id="{{ $value->id }}" data-url="{{route('video.plushview',['id'=>$value->id])}}">
                                                    <div class="box-image">
                                                        <img src="{{ $value->avatar_path != null ? asset($value->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{$value->name}}">
                                                    </div>
                                                    <div class="box-content">
                                                        <div class="feedback-title">
                                                            <h3>{{$value->name}}</h3>
                                                        </div>
                                                        <div class="Interactive">
                                                            <div class="view" id="number-view">
                                                                <i class="fas fa-eye"></i>
                                                                <span class="view_video">{{ $value->view }}</span>
                                                            </div>
                                                            <div class="fb-view">
                                                                <i class="fab fa-facebook-square"></i>
                                                                <span>5,567</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        


        @if(isset($bannerTopBoSuuTap) && $bannerTopBoSuuTap)
            <div class="section_banner_home2">
                <div class="container">
                    <div class="image">
                        <a href="">
                            <img src="{{ asset($bannerTopBoSuuTap->image_path) }}" alt="{{$bannerTopBoSuuTap->name}}">
                        </a>
                    </div>
                </div>
            </div>
        @endif
        <div class="banner-home">
            <div class="container">
                <div class="row">
                    @if (isset($categoryProductHome)&&$categoryProductHome)
                    @foreach ($categoryProductHome as $item)
                    <div class="col-lg-3 col-md-3 col-sm-6 col-12 menu_home">
                        <div class="product-transition1">
                            <div class="product-image-in">
                                <div class="images_menu">
                                    <a href="{{ $item->slug_full }}"><img src="{{ asset($item->avatar_path) }}" alt="{{ $item->name }}"></a>
                                </div>
                                <h2><a href="{{ $item->slug_full }}">{{ $item->name }}</a></h2>
                            </div>
                        </div>
                    </div>
                    @endforeach 
                    @endif
                </div>
            </div>
        </div>
        
		
			

--}}
        @if(isset($boSuuTap) && $boSuuTap)
            <div class="wrap-ykkh">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="group-title">
                                    <div class="title title-img">{{$boSuuTap->name}}</div>
                                </div>
                                <div class="group-title-desc">
                                    <p>{{$boSuuTap->description}}</p>
                                </div>
                            </div>
                            {{--
                            <div class="col-12 col-sm-12">
                                <div class="box-wrap-ykkh-btn">
                                    <a class="pl-Button pl-Button--primary" href="">
                                        <span class="pl-Button-content">Find Your Perfect Look</span>
                                    </a>
                                </div>
                            </div>
                            --}}
                        </div>
                    </div>
                    <div class="container-fluid ">
                        <div class="row fix-row-ykkh">
                            @foreach($boSuuTap->childs()->where('active',1)->orderBy('order')->get() as $value)
                            <div class="col-6 col-sm-6 col-md-4 col-lg-2 col-wrap-ykkh">
                                <div class="post-cate">
                                    <a class="hv-over" href="{{ route('product.bo-suu-tap',['slug' => $value->slug]) }}" title="{{$value->name}}">
                                        <img class="lazy" src="{{ $value->avatar_path != null ? asset($value->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{$value->name}}" title="{{$value->name}}">
                                        {{--
                                        <div class="flex-center mfw-absolute-full d-flex justify-content-center align-items-center">
                                           <img src="../frontend/images/icon-play-youtube.png" width="80px" height="80px">
                                        </div>
                                        --}}
                                    </a>
                                    <h3 class="title title-video">
                                        <a class="smooth" href="{{$value->slug}}" title="{{$value->name}}">{{$value->name}}</a>
                                    </h3>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif


        

        {{-- <div class="col-sm-3 col-12 block-content-left">
            @isset($sidebar)
                @include('frontend.components.sidebar',[
                    "categoryProduct"=>$sidebar['categoryProduct'],
                    "categoryPost"=>$sidebar['categoryPost'],
                    "categoryProductActive"=>$categoryProductActive  ?? null,
                    "postsHot"=>$sidebar['postsHot'],
                    "support_online"=>$sidebar['support_online'],
                    'fill'=>true,
                    'product'=>true,
                    'post'=>false,
                ])
            @endisset
        </div> --}}
    </div>
</div>


        </div>
        
        @if (isset($modalHome)&&$modalHome)
        <div class="modal fade modal-First" id="modal-first" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"  image="">

                    <div class="modal-body">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            {{--
                            <span aria-hidden="true">&times;</span>
                            --}}
                        </button>

                        <div class="image-modal">
                            <div class="image">
                                <img src="{{ asset($modalHome->image_path) }}" alt="">
                            </div>
                            <div class="newsletter-content">
                                {{--<h4>Up to <span>20% Off</span></h4>--}}
                                <h2>{{ $modalHome->name }}</h2>
                                <div class="dec">{!! $modalHome->description !!}</div>
                                <form action="{{ route('contact.storeAjax') }}"  data-url="{{ route('contact.storeAjax') }}" data-ajax="submit" data-target="alert" data-href="#modalAjax" data-content="#content" data-method="POST" method="POST" class="input-wrapper input-wrapper-inline input-wrapper-round">
                                    @csrf
                                    <input type="text" class="form-control" name="name" placeholder="Họ tên *">
                                    <input type="text" class="form-control" name="phone" placeholder="Số điện thoại *" required>
                                    <input type="text" class="form-control" name="content" placeholder="Sản phẩm mua *" required>
                                    <button>Đăng ký ngay <i class="fas fa-paper-plane"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>


@endsection
@section('js')
    <script>
        function openTab(tabName) {
            var i;
            var x = document.getElementsByClassName("tab");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
            }
            document.getElementById(tabName).style.display = "block";  
        }
        $(document).on('click','.tab-link', function(){
            let id = $(this).data('id');
            $('.tab-link').removeClass('active');
            $(this).addClass('active');

            $('.tab').removeClass('active');
            $('#'+id).addClass('active');
        })

        $(document).on('click','.swatch-element', function(){
            let id = $(this).data('id');
            $('.swatch-element').removeClass('active');
            $(this).addClass('active');

            $('.tabs').removeClass('active');
            $('#'+id).addClass('active');
        })
      
    </script>

    <script type="text/javascript">
        
        $('.small-image').on('click', function(){

        let id_prod = $(this).data('id');
            if(id_prod != ''){
                let urlRequest = $(this).data('url');
                let video = $(this).find('.view_video');
                $.ajax({
                    url: urlRequest,
                    method:"GET",
                    dataType:"JSON",
                    success:function(data){
                        video.text(data.view);
                    }
                })   
            }
        });
    </script>
    <script>
    $('#video').on('click', function() {
        var info = $('#iframe').val();
        $.ajax({
            method: "POST",
            url: "post.updateView",
            data: {
            name: info
            },
            success: function(response){                    
            $("#number-view").html(response); 
            alert('aa');
            }
        });
    });

    </script>
    <script>
        $(function(){
            $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
              $('.autoplay4-pro').slick('setPosition');
            });
        });
       /*setTimeout(() => $('#modal-first').modal('show'), 10000);*/
    </script>
    <script>
        $(function() {
            var now = new Date();
            var date = now.getDate();
            var month = (now.getMonth()+1);
            var year =  now.getFullYear();
            var timer;
                var then = year+'/'+month+'/'+date+' 23:59:59';
                var now = new Date();
                var compareDate = new Date(then) - now.getDate();
                timer = setInterval(function () {
                    timeBetweenDates(compareDate);
                }, 1000);
                function timeBetweenDates(toDate) {
                    var dateEntered = new Date(toDate);
                    var now = new Date();
                    var difference = dateEntered.getTime() - now.getTime();
                    if (difference <= 0) {
                        clearInterval(timer);
                    } else {
                        var seconds = Math.floor(difference / 1000);
                        var minutes = Math.floor(seconds / 60);
                        var hours = Math.floor(minutes / 60);
                        var days = Math.floor(hours / 24);
                        hours %= 24;
                        minutes %= 60;
                        seconds %= 60;
                        $("#days").text(days);
                        $("#hours").text(hours);
                        $("#minutes").text(minutes);
                        $("#seconds").text(seconds);
                    }
                }
            });
    </script>
    
@endsection
