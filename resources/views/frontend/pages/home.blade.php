@extends('frontend.layouts.main')
@section('title', $header['seo_home']->name)
@section('image', asset($header['seo_home']->image_path))
@section('keywords', $header['seo_home']->slug)
@section('description', $header['seo_home']->value)
@section('abstract', $header['seo_home']->slug)
@section('code_schema')
{!! $seohome->code_schema !!}
@endsection
@section('content')
<div class="content-wrapper">
    <div class="main">
        <div class="slide">
            @if(isset($sliders) && $sliders->count()>0)
            <div class="box-slide autoplay1 cate-arrows-1">
                @foreach ($sliders as $item)
                <div class="item-slide">
                    <a><img src="{{ $item->image_path }}" alt="{{ $item->name }}"></a>
                </div>
                @endforeach
            </div>
            @endif
			<div class="box_search_tour">
				<div class="container fomt_slifer_all">
					<div class="row">
						<div class="col-12">
							<div class="form_slider">
								<form action="{{ makeLink('search') }}" method="GET">
									<div class="tab">
										{{--<div class="searchbox">
											<div class="div-searchbox">
												<i class="fa-solid fa-plane-departure"></i>
												Tour du lịch <br> trọn gói
											</div>
										</div>--}}
										<div class="forn-l">
											@if($tt_search)
											<ul class="list-nav-ba nav nav-tabs" id="myTab" role="tablist">
												@foreach($tt_search as $item)
												@if($loop->first)
												<li class="nav-item">
													<a class="nav-link active" data-toggle="tab" href="#tab-{{ $item->id }}" role="tab" aria-controls="tabmoto" aria-selected="true">Tour {{ $item->name }}</a>
												</li>
												@else
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#tab-{{ $item->id }}" role="tab" aria-controls="tabmoto" aria-selected="false">Tour {{ $item->name }}</a>
												</li>
												@endif
												@endforeach
											</ul>
											<div class="tab-content" id="myTabContent">
                                                <div class="" id="Tab4" role="tabpanel" aria-labelledby="Tab4-tap">
                                                    <div class="box_search1">
                                                        <div class="input flex-col flex-grow">
                                                            <input type="text" name="keyword" placeholder="Bạn muốn tìm khách sạn địa điểm nào?">
                                                        </div>
                                                        {{--<div class="flex-col" style="display: flex;">
                                                            <div class="btn_header">
                                                                <button class="button-search">Tìm kiếm</button>
                                                            </div>
                                                        </div>--}}
                                                    </div>
                                                </div>
												@foreach($tt_search as $item)
												@if($loop->first)
												<div class="tab-pane active" id="tab-{{$item->id}}" role="tabpanel" aria-labelledby="tabmota-tab">
													<div class="box_search">
														<div class="row">
															<div class="col-lg-6 col-box-search">
																<div class="row">
																	<div class="col-sm-5 col-sm-search col-6">
																		<div class="diem-di">
																			<div class="icon-map">
																				<i class="fa-solid fa-location-dot"></i>
																			</div>
																			@if($diem_di_nd)
																			<div class="inut-diem">
																				<span>
																					{{ $diem_di_nd->name }}
																				</span>
																				@if($diem_di_nd->childs)
																				<select name="diem_di_nd" id="" class="zdiemdi">
                                                                                    <option value="">
																						--Chọn địa điểm đi--
																					</option>
																					@foreach($diem_di_nd->childs()->where('active', 1)->orderBy('order')->latest()->get() as $value)
																					<option value="{{ $value->id }}">
																						{{ $value->name }}
																					</option>
																					@endforeach
																				</select>
																				@endif
																			</div>
																			@endif
																		</div>
																	</div>
																	<div class="col-2 col-arrow">
																		<div class="equivalent">
																			<i class="fa-solid fa-arrow-right-arrow-left"></i>
																		</div>
																	</div>
																	<div class="col-sm-5 col-sm-search2 col-6">
																		<div class="diem-di">
																			<div class="icon-map">
																				<i class="fa-solid fa-location-dot"></i>
																			</div>
																			@if($diem_den_nd)
																			<div class="inut-diem">
																				<span>
																					{{ $diem_den_nd->name }}
																				</span>
																				@if($diem_den_nd->childs)
																				<select name="diem_den_nd" id="" class="zdiemdi">
                                                                                    <option value="">
																						--Chọn địa điểm đến--
																					</option>
																					@foreach($diem_den_nd->childs()->where('active', 1)->orderBy('order')->latest()->get() as $value)
																					<option value="{{ $value->id }}">
																						{{ $value->name }}
																					</option>
																					@endforeach
																				</select>
																				@endif
																			</div>
																			@endif

																		</div>
																	</div>
																</div>
															</div>
															<div class="col-lg-3 col-box-search d-none d-lg-block">
                                                                <div class="diem-di">
                                                                    <div class="icon-map">
                                                                        <i class="far fa-calendar-minus"></i>
                                                                    </div>
                                                                    <div class="inut-diem">
                                                                        <span>Ngày đi</span>
                                                                        <div class="date-khoi-hanh">
                                                                            <input type="date" name="date_khoi_hanh_nd">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
															<div class="col-lg-2 col-box-search col-6 col-6">
																<div class="diem-di">
																	<div class="icon-map">
																		<i class="fa-solid fa-location-dot"></i>
																	</div>
																	<div class="inut-diem inut-ngay">
																		<span>
																			Số ngày
																		</span>
																		<select name="" id="">
																			<option value="">
																				Tất cả
																			</option>
																			<option value="">
																				1-3 ngày
																			</option>
																			<option value="">
																				4-7 ngày
																			</option>
																			<option value="">
																				8-14 ngày
																			</option>
																			<option value="">
																				Trên 14 ngày
																			</option>
																		</select>
																	</div>

																</div>
															</div>
															<div class="col-lg-1 col-box-search col-6">
																<div class="diem-di bnt-seach" type="submit">

																	<button class="button-search">
																		<div class="icon-map">
																			<i class="fas fa-search"></i>
																		</div>
																	</button>

																</div>
															</div>
														</div>
													</div>
												</div>
												@else
												<div class="tab-pane" id="tab-{{$item->id}}" role="tabpanel" aria-labelledby="tabdanhgiasao-tab">
													<div class="box_search">
														<div class="row">
															<div class="col-lg-6 col-box-search">
																<div class="row">
																	<div class="col-sm-5 col-sm-search col-6">
																		<div class="diem-di">
																			<div class="icon-map">
																				<i class="fa-solid fa-location-dot"></i>
																			</div>
																			@if($diem_di_qt)
																			<div class="inut-diem">
																				<span>
																					{{ $diem_di_qt->name }}
																				</span>
																				@if($diem_di_qt->childs)
																				<select name="diem_di_qt" id="" class="zdiemdi">
                                                                                    <option value="">
																						--Chọn địa điểm đi--
																					</option>
																					@foreach($diem_di_qt->childs()->where('active', 1)->orderBy('order')->latest()->get() as $value)
																					<option value="{{ $value->id }}">
																						{{ $value->name }}
																					</option>
																					@endforeach
																				</select>
																				@endif
																			</div>
																			@endif
																		</div>
																	</div>
																	<div class="col-2 col-arrow">
																		<div class="equivalent">
																			<i class="fa-solid fa-arrow-right-arrow-left"></i>
																		</div>
																	</div>
																	<div class="col-sm-5 col-sm-search2 col-6">
																		<div class="diem-di">
																			<div class="icon-map">
																				<i class="fa-solid fa-location-dot"></i>
																			</div>
																			@if($diem_den_qt)
																			<div class="inut-diem">
																				<span>
																					{{ $diem_den_qt->name }}
																				</span>
																				@if($diem_den_qt->childs)
																				<select name="diem_den_qt" id="" class="zdiemdi">
                                                                                    <option value="">
																						--Chọn địa điểm đến--
																					</option>
																					@foreach($diem_den_qt->childs()->where('active', 1)->orderBy('order')->latest()->get() as $value)
																					<option value="{{ $value->id }}">
																						{{ $value->name }}
																					</option>
																					@endforeach
																				</select>
																				@endif
																			</div>
																			@endif

																		</div>
																	</div>
																</div>
															</div>
															<div class="col-lg-3 col-box-search d-none d-lg-block">
                                                                <div class="diem-di">
                                                                    <div class="icon-map">
                                                                        <i class="far fa-calendar-minus"></i>
                                                                    </div>
                                                                    <div class="inut-diem">
                                                                        <span>Ngày đi</span>
                                                                        <div class="date-khoi-hanh">
                                                                            <input type="date" name="date_khoi_hanh_nd">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
															<div class="col-lg-2 col-box-search col-6">
																<div class="diem-di">
																	<div class="icon-map">
																		<i class="fa-solid fa-location-dot"></i>
																	</div>
																	<div class="inut-diem inut-ngay">
																		<span>
																			Số ngày
																		</span>
																		<select name="" id="">
																			<option value="">
																				Tất cả
																			</option>
																			<option value="">
																				1-3 ngày
																			</option>
																			<option value="">
																				4-7 ngày
																			</option>
																			<option value="">
																				8-14 ngày
																			</option>
																			<option value="">
																				Trên 14 ngày
																			</option>
																		</select>
																	</div>

																</div>
															</div>
															<div class="col-lg-1 col-box-search col-6">
																<div class="diem-di bnt-seach">
																	<button class="button-search">
																		<div class="icon-map">
																			<i class="fas fa-search"></i>
																		</div>
																	</button>


																</div>
															</div>
														</div>
													</div>
                                                </div>
													@endif
													@endforeach

													{{-- <div class="tab-pane" id="Tab5" role="tabpanel" aria-labelledby="Tab5-tab">
													<div class="box_search">
														<div class="input flex-col flex-grow">
															<!-- <i class="fas fa-map-marker-alt"></i> -->
															<input type="text" name="keyword" placeholder="Bạn muốn đi đâu ?">
														</div>
														<div class="flex-col" style="display: flex;">
															<div class="btn_header ">
																<button class="button-search">Tìm kiếm</button>
															</div>
														</div>
													</div>
												</div>
												<div class="tab-pane" id="Tab3" role="tabpanel" aria-labelledby="Tab3-tab">
													<div class="box_search">
														<div class="input flex-col flex-grow">
															<!-- <i class="fas fa-map-marker-alt"></i> -->
															<input type="text" name="keyword" placeholder="Bạn muốn đi đâu ?">
														</div>
														<div class="flex-col" style="display: flex;">
															<div class="btn_header ">
																<button class="button-search">Tìm kiếm</button>
															</div>
														</div>
													</div>
												</div>
												<div class="tab-pane" id="Tab4" role="tabpanel" aria-labelledby="Tab4-tap">
													<div class="box_search">
														<div class="input flex-col flex-grow">
															<!-- <i class="fas fa-map-marker-alt"></i> -->
															<input type="text" name="keyword" placeholder="Bạn muốn đi đâu ?">
														</div>
														<div class="flex-col" style="display: flex;">
															<div class="btn_header">
																<button class="button-search">Tìm kiếm</button>
															</div>
														</div>
													</div>
												</div>
												--}}
												</div>
												@endif
											</div>
										</div>
										{{--<div class="item_2">
										<div class="input">
											<i class="far fa-calendar-check"></i>
											<p>Ngày khởi hành</p>
											<input type="date">
										</div>
										<div class="input">
											<i class="fas fa-paper-plane"></i>
											<p>Khởi hành từ</p>
											<div class="sele">
												<select name="garden" class="tag-select" required="">
													<option value="">Tất cả</option>
													<option>Hồ Chí Minh</option>
													<option>Sài Gòn</option>
													<option>TP. Huế</option>
												</select>
											</div>
										</div>
										<div class="btn_header">
											<button type="submit">Tìm</button>
										</div>
									</div>--}}
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
        </div>
    </div>
    <div class="main2">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-8">
                    @if(isset($deal_ks) && $deal_ks->count()>0)
                    <div class="list_prdunt">
                        <div class="header_prdunt">
                            <a href="/tour-gia-tot">
                                <h2>Deal khách sạn tốt nhất</h2>
                            </a>
                        </div>
                        <div class="list-item item_list_prdunt category-slide-1  sli">
                            @foreach($deal_ks as $item)
                            <div class="item_sp_h item_sp_h1">
                                <div class="all-tour">
                                    <div class="img">
                                        <a href="{{route('detail', $item->slug)}}">
                                            <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                            @if($item->price)
                                            <span class="dead">
                                                {{ number_format($item->price) }}<sub>đ</sub>
                                            </span>
                                            @else
                                            <span class="dead">
                                                Liên hệ
                                            </span>
                                            @endif
                                            <span class="new"></span>
                                        </a>
                                    </div>
                                    <div class="text">
                                        <div class="name-sp">
                                            <h2><a href="{{route('detail', $item->slug)}}">{{ $item->name }}</a></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    {{--@if($khach_san)
                    <div class="khach-san">
                        <div class="title-ks">
                            <h3>
                                {{ $khach_san->name }}
                            </h3>
                        </div>
                        @if($khach_san->products)
                        <div class="row row-ks">
                            @foreach($khach_san->products()->where('active', 1)->orderBy('order')->get() as $item)
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="img-item-ks">
                                    <a href="{{ $item->slug_full }}">
                                        <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                        <div class="if-img-ks">
                                            <h3>
                                                {{ $item->name }}
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endif--}}
                    @if($tour_quoc_te)
                    <div class="list_prdunt">
                        <div class="header_prdunt">
                            <a href="/tour-gia-tot">
                                <h2>Tour quốc tế</h2>
                            </a>
                        </div>
                        <div class="list-item item_list_prdunt category-slide-1  sli">
                            @foreach($tour_quoc_te as $item)
                            
                            <div class="item_sp_h item_sp_h1">
                                <div class="all-tour">
                                    <div class="img">
                                        <a href="{{ $item->slug_full }}">
                                            <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                            @if($item->price)
                                            <span class="dead">
                                                {{ number_format($item->price) }}<sub>đ</sub>
                                            </span>
                                            @else
                                            <span class="dead">
                                                Liên hệ
                                            </span>
                                            @endif
                                            <span class="new"></span>
                                        </a>
                                    </div>
                                    <div class="text">
                                        <div class="name-sp">
                                            <h2><a href="{{ $item->slug_full }}">{{ $item->name }}</a></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    {{--@if($dia_diem_dl)
                    <div class="ss-dddl">
                        <div class="dia-diem-dl">
                            <div class="title-ks">
                                <h3>
                                    Tour quốc tế
                                </h3>
                            </div>
                        </div>
                        @if($tour_quoc_te)
                        
                        <div class="img-dddl  row">
                            <div class="item-dddl col-lg-6 col-md-6 col-sm-6">
                                <a href="{{ $tour_quoc_te[0]['translations_language'][0]['slug'] }}" class="a-dddl">
                                    <img src="{{ $tour_quoc_te[0]['avatar_path'] }}" alt="{{ $tour_quoc_te[0]['translations_language'][0]['name'] }}">
                                    <div class="ifo-dd">
                                        <h3>{{ $tour_quoc_te[0]['translations_language'][0]['name'] }} </h3>
                                        <p>{{ $tour_quoc_te[0]['translations_language'][0]['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                            <div class="item-dddl col-lg-6 col-md-6 col-sm-6">
                                <a href="{{ $tour_quoc_te[1]['translations_language'][0]['slug'] }}" class="a-dddl">
                                    <img src="{{ $tour_quoc_te[1]['avatar_path'] }}" alt="{{ $tour_quoc_te[1]['translations_language'][0]['name'] }}">
                                    <div class="ifo-dd">
                                        <h3>{{ $tour_quoc_te[1]['translations_language'][0]['name'] }} </h3>
                                        <p>{{ $tour_quoc_te[1]['translations_language'][0]['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                            <div class="item-dddl col-lg-4 col-md-4 col-sm-6">
                                <a href="{{ $tour_quoc_te[2]['translations_language'][0]['slug'] }}" class="a-dddl">
                                    <img src="{{ $tour_quoc_te[2]['avatar_path'] }}" alt="{{ $tour_quoc_te[2]['translations_language'][0]['name'] }}">
                                    <div class="ifo-dd">
                                        <h3>{{ $tour_quoc_te[2]['translations_language'][0]['name'] }} </h3>
                                        <p>{{ $tour_quoc_te[2]['translations_language'][0]['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                            <div class="item-dddl col-lg-4 col-md-4 col-sm-6">
                                <a href="{{ $tour_quoc_te[3]['translations_language'][0]['slug'] }}" class="a-dddl">
                                    <img src="{{ $tour_quoc_te[3]['avatar_path'] }}" alt="{{ $tour_quoc_te[3]['translations_language'][0]['name'] }}">
                                    <div class="ifo-dd">
                                        <h3>{{ $tour_quoc_te[3]['translations_language'][0]['name'] }} </h3>
                                        <p>{{ $tour_quoc_te[3]['translations_language'][0]['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                            <div class="item-dddl col-lg-4 col-md-4 col-sm-6">
                                <a href="{{ $tour_quoc_te[4]['translations_language'][0]['slug'] }}" class="a-dddl">
                                    <img src="{{ $tour_quoc_te[4]['avatar_path'] }}" alt="{{ $tour_quoc_te[4]['translations_language'][0]['name'] }}">
                                    <div class="ifo-dd">
                                        <h3>{{ $tour_quoc_te[4]['translations_language'][0]['name'] }} </h3>
                                        <p>{{ $tour_quoc_te[4]['translations_language'][0]['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                    
                    @if($tour_moi)
                    <div class="combo">
                        <div class="title-ks">
                            <h3>
                                Tour Du Lịch Mới
                            </h3>
                        </div>
                        <div class="list-item item_list_prdunt category-slide-1  sli">
                            @foreach($tour_moi as $item)
                            <div class="item_sp_h item_sp_h1">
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
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif--}}
                    @if(isset($khach_san_diem_den) && $khach_san_diem_den->count()>0)
                    <div class="Chuong-Trinh">
                        <div class="title-ks">
                            <h3>Điểm đến khách sạn</h3>
                        </div>
                        <div class="row-ks row-ct list-item item_list_prdunt category-slide-1  sli">
                            @foreach($khach_san_diem_den->childs()->where('active', 1)->where('hot', 1)->orderBy('order')->get() as $item)
                            <div class=" item_sp_h item_sp_h1 ma-0">
                                <div class="img-item-ks img-item-ct">
                                    <a href="{{ route('hotel.index') }}">
                                        <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                        <div class="if-img-ks">
                                            <h3>
                                                {{ $item->name }}
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if(isset($du_thuyen) && $du_thuyen->count()>0)
                    <div class="list_prdunt">
                        <div class="header_prdunt">
                            <a href="{{ $du_thuyen->slug_full }}">
                                <h2>{{ $du_thuyen->name }}</h2>
                            </a>
                        </div>
                        <div class="list-item item_list_prdunt category-slide-1  sli">
                            @foreach($du_thuyen->products()->where('active', 1)->where('hot', 1)->orderBy('order')->latest()->limit(6)->get() as $item)
                            <div class="item_sp_h item_sp_h1">
                                <div class="all-tour">
                                    <div class="img">
                                        <a href="{{ $item->slug_full }}">
                                            <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                            @if($item->price)
                                            <span class="dead">
                                                {{ number_format($item->price) }}<sub>đ</sub>
                                            </span>
                                            @else
                                            <span class="dead">
                                                Liên hệ
                                            </span>
                                            @endif
                                            <span class="new"></span>
                                        </a>
                                    </div>
                                    <div class="text">
                                        <div class="name-sp">
                                            <h2><a href="{{ $item->slug_full }}">{{ $item->name }}</a></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="wapper-right">
                        {{--@if($dm_sidebar)
                        <div class="list-tour">
                            @foreach($dm_sidebar as $item)
                            <div class="div-1">
                                <div class="titlw-right">
                                    <h3>{{ $item->name }}</h3>
                                </div>
                                @if($item->childs)
                                <div class="content-right">
                                    <ul class="list-dm">
                                        @foreach($item->childs()->where('active', 1)->orderBy('order')->latest()->get() as $value)
                                        <li>
                                            <a href="{{ $value->slug_full }}">
                                                <i class="fas fa-angle-double-right"></i>
                                                {{ $value->name }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif--}}
                        @if($banner_top->childs)
                            @foreach($banner_top->childs()->where('active' ,1)->orderBy('order')->get() as $item)
                            <div class="img-demo">
                                <div class="item-img-right">
                                    <a href="javascript:;">
                                        <img src="{{ $item->image_path }}" alt="{{ $item->name }}">
                                        
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        @endif
                        @if($gallery_anh)
                        <div class="img-demo">
                            <div class="titlw-right">
                                <h3>{{ $gallery_anh->name }}</h3>
                            </div>
                            <div class="waapper-img">
                                @if($gallery_anh->galaxies)
                                @foreach($gallery_anh->galaxies()->where('active', 1)->where('hot', 1)->limit(5)->get() as $item)
                                <div class="item-img-right">
                                    <a href="{{ $item->avatar_path }}" data-lightbox="image">
                                        <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                    </a>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                        @endif
                        @if($gallery_video)
                        <div class="img-demo">
                            <div class="titlw-right">
                                <h3>
                                    {{ $gallery_video->name }}
                                </h3>
                            </div>
                            @if($gallery_video->galaxies)
                            @foreach($gallery_video->galaxies()->where('active', 1)->where('hot', 1)->limit(1)->get() as $item)
                            <div class="item-img-right">
                                <!-- {!! $item->content !!} -->
                                <a href="{{ $item->description }}" data-fancybox="video">
                                    <img class="video" src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                                    <i class="fas fa-play play"></i>
                                </a>
                            </div>
                            @endforeach
                            @endif
                        </div>
                        @endif
                        @if($banner_down->childs)
                            @foreach($banner_down->childs()->where('active' ,1)->orderBy('order')->get() as $item)
                            <div class="img-demo">
                                <div class="item-img-right">
                                    <a href="javascript:;">
                                        <img src="{{ $item->image_path }}" alt="{{ $item->name }}">
                                        
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
    @if($tt_lienquan)
    <div class="sm-lq">
        <div class="container">
            <div class="group-title">
                <div class="title title-img">Tin Tức Du Lịch</div>
            </div>
            <div class="tag-lq">
                <ul class="">
                    @foreach($tt_lienquan as $item)
                    
                    <li ><a href="{{ $item->slug_full }}">{{ $item->name }}</a></li>
                    
                    @endforeach
                </ul>
            </div>
            <div class="content-sm-lq tab-content" id="myTabContent">
                <div class="tab-pane active" id="tab-{{ $item->id }}" role="tabpanel" aria-labelledby="tabmota-tab">
                    {{--<div class="row Post-des">
                        <div class="col-md-6">
                            <a href="">
                                <img src="{{ $item->avatar_path }}" alt="{{ $item->name }}">
                            </a>
                        </div>
                        <div class="col-md-6">
                            <div class="title_tin ">
                                {{ $item->description }}
                            </div>
                        </div>
                    </div>--}}
                    @if($postsHot)
                    <div class="bdus ">
                        @foreach($postsHot as $value)
                        <div class="item-lq">
                            <a href="{{ $value->slug_full }}">
                                <img src="{{ $value->avatar_path }}" alt="{{ $value->name }}">
                            </a>
                            <div class="if-lq">
                                <h3>
                                    <a href="{{ $value->slug_full }}"> {{ $value->name }}</a>
                                </h3>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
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
    $(document).on('click', '.tab-link', function() {
        let id = $(this).data('id');
        $('.tab-link').removeClass('active');
        $(this).addClass('active');

        $('.tab').removeClass('active');
        $('#' + id).addClass('active');
    })

    $(document).on('click', '.swatch-element', function() {
        let id = $(this).data('id');
        $('.swatch-element').removeClass('active');
        $(this).addClass('active');

        $('.tabs').removeClass('active');
        $('#' + id).addClass('active');
    })
</script>

<script type="text/javascript">
    $('.small-image').on('click', function() {

        let id_prod = $(this).data('id');
        if (id_prod != '') {
            let urlRequest = $(this).data('url');
            let video = $(this).find('.view_video');
            $.ajax({
                url: urlRequest,
                method: "GET",
                dataType: "JSON",
                success: function(data) {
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
            success: function(response) {
                $("#number-view").html(response);
                alert('aa');
            }
        });
    });
</script>
<script>
    $(function() {
        $('a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
            $('.autoplay4-pro').slick('setPosition');
        });
    });
    /*setTimeout(() => $('#modal-first').modal('show'), 10000);*/
</script>
<script>
    $(function() {
        var now = new Date();
        var date = now.getDate();
        var month = (now.getMonth() + 1);
        var year = now.getFullYear();
        var timer;
        var then = year + '/' + month + '/' + date + ' 23:59:59';
        var now = new Date();
        var compareDate = new Date(then) - now.getDate();
        timer = setInterval(function() {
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
<script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js' crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.img img').matchHeight();
        $('.item-lq img').matchHeight();
        $('.img-item-ks.img-item-ct img').matchHeight();
       
    })
</script>

<script>
    $(document).ready(function() {
        $('.zdiemdi').select2();
        $('.zdiemden').select2();


    });
</script>

@endsection