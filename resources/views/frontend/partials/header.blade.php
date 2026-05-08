    <div class="menu_fix_mobile">
    	<div class="close-menu">
    		<p><a href="{{ makeLink('home') }}"><img src="{{ $header['logo']->image_path }}" alt="Logo"></a></p>
    		<a href="javascript:;" id="close-menu-button">
    			<i class="fa fa-times" aria-hidden="true"></i>
    		</a>
    	</div>
    	<div class="scroll_menu">
    		<ul class="nav-main">
    			<li class="nav-item {{ Request::url() == url('/') ? 'active_menu' : '' }}">
    				<a href="{{makeLink('home')}}"><span>{{ __('home.home') }}</span></a>
    			</li>
				{{--<li class="nav-item">
                    <a href="{{ makeLinkToLanguage('about-us', null, null, App::getLocale()) }}">
                        <span>{{ __('home.gioi_thieu') }}</span>
                    </a>
                </li>--}}
				@if(isset($header['hotel']) && $header['hotel']->count()>0)
					<li class="nav-item ">
						<a href="{{ route('hotel.index') }}">
							<span>Khách Sạn</span>
						</a>
					</li>
				@endif
    			@if(isset($header['product_1'])&&$header['product_1']->count()>0)
    			<li class="nav-item ">
    				<a href="{{ $header['product_1']->slug_full }}">
    					<span>{{ $header['product_1']->name }}</span>
    				</a>
    				@if(count($header['product_1']->childs)>0)
    				<i class="fa fa-angle-down mm1"></i>
    				@endif
    				@if(count($header['product_1']->childs)>0)
    				<ul class="nav-sub">
    					@foreach($header['product_1']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item2)
    					<li class="">
    						<a href="{{ $item2->slug_full }}">
    							<span>{{ $item2->name }}</span>
    						</a>
    						@if(count($item2->childs)>0)
    						<i class="fa fa-angle-down mm2"></i>
    						@endif
    						@if(count($item2->childs)>0)
    						<ul class="nav-sub-child">
    							@foreach($item2->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    							<li class="">
    								<a href="{{ $itemChild->slug_full }}">
    									<span>{{ $itemChild->name }}</span>
    								</a>
    							</li>
    							@endforeach
    						</ul>
    						@endif
    					</li>
    					@endforeach
    				</ul>
    				@endif
    			</li>
    			@endif

    			@if(isset($header['tour_trongNuoc'])&&$header['tour_trongNuoc']->count()>0)
    			<li class="nav-item ">
    				<a href="{{ $header['tour_trongNuoc']->slug_full }}">
    					<span>{{ $header['tour_trongNuoc']->name }}</span>
    				</a>
    				@if(count($header['tour_trongNuoc']->childs)>0)
    				<i class="fa fa-angle-down mm1"></i>
    				@endif
    				@if(count($header['tour_trongNuoc']->childs)>0)
    				<ul class="nav-sub">
    					@foreach($header['tour_trongNuoc']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item2)
    					<li class="">
    						<a href="{{ $item2->slug_full }}">
    							<span>{{ $item2->name }}</span>
    						</a>
    						@if(count($item2->childs)>0)
    						<i class="fa fa-angle-down mm2"></i>
    						@endif
    						@if(count($item2->childs)>0)
    						<ul class="nav-sub-child">
    							@foreach($item2->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    							<li class="">
    								<a href="{{ $itemChild->slug_full }}">
    									<span>{{ $itemChild->name }}</span>
    								</a>
    							</li>
    							@endforeach
    						</ul>
    						@endif
    					</li>
    					@endforeach
    				</ul>
    				@endif
    			</li>
    			@endif

    			@if(isset($header['product_2'])&&$header['product_2']->count()>0)
    			<li class="nav-item ">
    				<a href="{{ $header['product_2']->slug_full }}">
    					<span>{{ $header['product_2']->name }}</span>
    				</a>
    				@if(count($header['product_2']->childs)>0)
    				<i class="fa fa-angle-down mm1"></i>
    				@endif
    				@if(count($header['product_2']->childs)>0)
    				<ul class="nav-sub">
    					@foreach($header['product_2']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item2)
    					<li class="">
    						<a href="{{ $item2->slug_full }}">
    							<span>{{ $item2->name }}</span>
    						</a>
    						@if(count($item2->childs)>0)
    						<i class="fa fa-angle-down mm2"></i>
    						@endif
    						@if(count($item2->childs)>0)
    						<ul class="nav-sub-child">
    							@foreach($item2->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    							<li class="">
    								<a href="{{ $itemChild->slug_full }}">
    									<span>{{ $itemChild->name }}</span>
    								</a>
    							</li>
    							@endforeach
    						</ul>
    						@endif
    					</li>
    					@endforeach
    				</ul>
    				@endif
    			</li>
    			@endif
    			@if(isset($header['product_3'])&&$header['product_3']->count()>0)
    			<li class="nav-item ">
    				<a href="{{ $header['product_3']->slug_full }}">
    					<span>{{ $header['product_3']->name }}</span>
    				</a>
    				@if(count($header['product_3']->childs)>0)
    				<i class="fa fa-angle-down mm1"></i>
    				@endif
    				@if(count($header['product_3']->childs)>0)
    				<ul class="nav-sub">
    					@foreach($header['product_3']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item2)
    					<li class="">
    						<a href="{{ $item2->slug_full }}">
    							<span>{{ $item2->name }}</span>
    						</a>
    						@if(count($item2->childs)>0)
    						<i class="fa fa-angle-down mm2"></i>
    						@endif
    						@if(count($item2->childs)>0)
    						<ul class="nav-sub-child">
    							@foreach($item2->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    							<li class="">
    								<a href="{{ $itemChild->slug_full }}">
    									<span>{{ $itemChild->name }}</span>
    								</a>
    							</li>
    							@endforeach
    						</ul>
    						@endif
    					</li>
    					@endforeach
    				</ul>
    				@endif
    			</li>
    			@endif
    			@if(isset($header['product_4'])&&$header['product_4']->count()>0)
    			<li class="nav-item ">
    				<a href="{{ $header['product_4']->slug_full }}">
    					<span>{{ $header['product_4']->name }}</span>
    				</a>
    				@if(count($header['product_4']->childs)>0)
    				<i class="fa fa-angle-down mm1"></i>
    				@endif
    				@if(count($header['product_4']->childs)>0)
    				<ul class="nav-sub">
    					@foreach($header['product_4']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item2)
    					<li class="">
    						<a href="{{ $item2->slug_full }}">
    							<span>{{ $item2->name }}</span>
    						</a>
    						@if(count($item2->childs)>0)
    						<i class="fa fa-angle-down mm2"></i>
    						@endif
    						@if(count($item2->childs)>0)
    						<ul class="nav-sub-child">
    							@foreach($item2->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    							<li class="">
    								<a href="{{ $itemChild->slug_full }}">
    									<span>{{ $itemChild->name }}</span>
    								</a>
    							</li>
    							@endforeach
    						</ul>
    						@endif
    					</li>
    					@endforeach
    				</ul>
    				@endif
    			</li>
    			@endif


    			@if(isset($header['tintuc'])&&$header['tintuc']->count()>0)
    			<li class="nav-item ">
    				<a href="{{ $header['tintuc']->slug_full }}">
    					<span>{{ $header['tintuc']->name }}</span>
    				</a>
    				@if(count($header['tintuc']->childs)>0)
    				<i class="fa fa-angle-down mm1"></i>
    				@endif
    				@if(count($header['tintuc']->childs)>0)
    				<ul class="nav-sub">
    					@foreach($header['tintuc']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item)
    					<li class="">
    						<a href="{{ $item->slug_full }}">
    							<span>{{ $item->name }}</span>
    						</a>
    						@if(count($item->childs)>0)
    						<i class="fa fa-angle-down mm2"></i>
    						@endif
    						@if(count($item->childs)>0)
    						<ul class="nav-sub-child">
    							@foreach($item->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    							<li class="">
    								<a href="{{ $itemChild->slug_full }}">
    									<span>{{ $itemChild->name }}</span>
    								</a>
    							</li>
    							@endforeach
    						</ul>
    						@endif
    					</li>
    					@endforeach
    				</ul>
    				@endif
    			</li>
    			@endif

				@if(isset($header['cam_nang'])&&$header['cam_nang']->count()>0)
					<li class="nav-item ">
						<a href="{{ $header['cam_nang']->slug_full }}">
							<span>{{ $header['cam_nang']->name }}</span>
						</a>
						@if(count($header['cam_nang']->childs)>0)
							<i class="fa fa-angle-down mm1"></i>
						@endif
						@if(count($header['cam_nang']->childs)>0)
							<ul class="nav-sub">
								@foreach($header['cam_nang']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item)
									<li class="">
										<a href="{{ $item->slug_full }}">
											<span>{{ $item->name }}</span>
										</a>
										@if(count($item->childs)>0)
											<i class="fa fa-angle-down mm2"></i>
										@endif
										@if(count($item->childs)>0)
											<ul class="nav-sub-child">
												@foreach($item->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
													<li class="">
														<a href="{{ $itemChild->slug_full }}">
															<span>{{ $itemChild->name }}</span>
														</a>
													</li>
												@endforeach
											</ul>
										@endif
									</li>
								@endforeach
							</ul>
						@endif
					</li>
				@endif

				{{--<li class="nav-item">
                    <a href="{{ makeLinkToLanguage('contact', null, null, App::getLocale()) }}">
                        <span>{{ __('home.lien_he') }}</span>
                    </a>
                </li>--}}
    		</ul>
    </div>
    </div>

    <div class="header2">
    	<div class="header_home-top">
    		<div class="container">
    			<div class="row">
    				<div class="col-12">
    					<div class="item-header-home-top">
    						<div class="address">
								<span><i class="fas fa-phone-alt"></i> {!!$header['logo']->slug!!}</span>
    							<span><i class="fas fa-map-marker-alt"></i> {{ optional($header['dia_chi_dau'])->value}}</span>
    							<span><i class="fas fa-envelope"></i> {{ optional($header['email'])->value }} </span>
    						</div>
    						<div class="languagee">
    							<div class="item-language">
    								<div class="gioi-thieu">
    									<a href="{{ makeLink('about-us') }}">
										<i class="fas fa-file-alt"></i>
    										Giới thiệu
    									</a>
    								</div>
    								@if($header['hinh_thuc'])
    								<div class="diatri">
    									<a href="{{ $header['hinh_thuc']->slug_full }}">
    										<i class="fas fa-money-check-alt"></i>
    										{{ $header['hinh_thuc']->name }}
    									</a>
    								</div>
    								@endif
    								<div class="lienhe">
    									<a href="{{ makeLinkToLanguage('contact', null, null, App::getLocale()) }}">
    										<i class="fas fa-paper-plane"></i>
    										Liên hệ
    									</a>
    								</div>

    							</div>
    						</div>
							<!-- <div class="hotline-mb-tr">
								<marquee behavior="" direction="">
									 Liên Hệ : 0916 01 86 85
								</marquee>
							</div> -->
    					</div>

    				</div>
    			</div>
    		</div>
    	</div>

    	<div class="header_home">
    		<div class="container">
    			<!-- <img  class="img-header" src="https://file.vfo.vn/hinh/2016/01/anh-bia-canh-bien-telasm-2.jpg" alt="" width="100%" height = ""> -->
    			<div class="row">
    				<div class="col-xl-2 col-lg-2 col-8 col-logo">
    					<div class="logo-head">
    						<div class="image">
    							<a href="{{ makeLink('home') }}"><img src="{{ $header['logo']->image_path }}" alt="Logo"></a>
    						</div>
    					</div>
    				</div>
    				<div class="col-xl-8 col-lg-10 col-4 col-nav" style="display: flex;">
    					<div class="box-header-main">
    						<div class="box_padding">
    							<div class="menu menu-desktop">
    								<ul class="nav-main">
    									<li class="nav-item active_menu">
    										<a href="{{ makeLink('home') }}">
    											<span><i class="fa-solid fa-house"></i></span>
    										</a>
    									</li>

    									@if(isset($header['hotel']) && $header['hotel']->count()>0)
    									<li class="nav-item ">
    										<a href="{{ route('hotel.index') }}">
    											<span>Khách Sạn</span>
    										</a>
    									</li>
    									@endif

    									@if(isset($header['tour_trongNuoc']) && $header['tour_trongNuoc']->count()>0)
    									<li class="nav-item ">
    										<a href="{{ $header['tour_trongNuoc']->slug_full }}">
    											<span>{{ $header['tour_trongNuoc']->name }}</span>
												{{--@if(count($header['tour_trongNuoc']->childs)>0)
                                                <i class="fa fa-angle-down"></i>
                                                @endif--}}
    										</a>
											{{--@if(count($header['tour_trongNuoc']->childs)>0)
                                            <ul class="nav-sub">
                                                @foreach($header['tour_trongNuoc']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item2)
                                                <li class="">
                                                    <a href="{{ $item2->slug_full }}">
                                                        <span>{{ $item2->name }}</span>
                                                        @if(count($item2->childs)>0)
                                                        <i class='fa fa-angle-right'></i>
                                                        @endif
                                                    </a>
                                                    @if(count($item2->childs)>0)
                                                    <ul class="nav-sub-c2">
                                                        @foreach($item2->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
                                                        <li class="">
                                                            <a href="{{ $itemChild->slug_full }}">
                                                                <span>{{ $itemChild->name }}</span>
                                                            </a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </li>
                                                @endforeach
                                            </ul>
                                            @endif--}}
    									</li>
    									@endif

    									@if(isset($header['product_2']) && $header['product_2']->count()>0)
    									<li class="nav-item ">
    										<a href="{{$header['product_2']->slug_full }}">
    											<span>{{ $header['product_2']->name }}</span>
												{{--@if(count($header['product_2']->childs)>0)
                                                <i class="fa fa-angle-down"></i>
                                                @endif--}}
    										</a>
											{{--@if(count($header['product_2']->childs)>0)
                                            <ul class="nav-sub">
                                                @foreach($header['product_2']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item)
                                                <li class="">
                                                    <a href="{{ $item->slug_full }}">
                                                        <span>{{ $item->name }}</span>
                                                        @if(count($item->childs)>0)
                                                        <i class='fa fa-angle-right'></i>
                                                        @endif
                                                    </a>
                                                    @if(count($item->childs)>0)
                                                    <ul class="nav-sub-c2">
                                                        @foreach($item->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
                                                        <li class="">
                                                            <a href="{{ $itemChild->slug_full }}">
                                                                <span>{{ $itemChild->name }}</span>
                                                            </a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </li>
                                                @endforeach
                                            </ul>
                                            @endif--}}
    									</li>
    									@endif

    									@if(isset($header['product_3']) && $header['product_3']->count()>0)
    									<li class="nav-item ">
    										<a href="{{$header['product_3']->slug }}">
    											<span>{{ $header['product_3']->name }}</span>
												{{--@if(count($header['product_3']->childs)>0)
                                                <i class="fa fa-angle-down"></i>
                                                @endif--}}
    										</a>
											{{--@if(count($header['product_3']->childs)>0)
                                            <ul class="nav-sub">
                                                @foreach($header['product_3']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item)
                                                <li class="">
                                                    <a href="{{ $item->slug_full }}">
                                                        <span>{{ $item->name }}</span>
                                                        @if(count($item->childs)>0)
                                                        <i class='fa fa-angle-right'></i>
                                                        @endif
                                                    </a>
                                                    @if(count($item->childs)>0)
                                                    <ul class="nav-sub-c2">
                                                        @foreach($item->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
                                                        <li class="">
                                                            <a href="{{ $itemChild->slug_full }}">
                                                                <span>{{ $itemChild->name }}</span>
                                                            </a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </li>
                                                @endforeach
                                            </ul>
                                            @endif--}}
    									</li>
    									@endif

    									<li class="nav-item ">
    										<a href="{{$header['product_4']->slug}}">
    											<span>{{$header['product_4']->name}}</span>
												{{--@if(count($header['product_4']->childs)>0)
                                                <i class="fa fa-angle-down"></i>
                                                @endif--}}
    										</a>
										</li>
    									@if(isset($header['cam_nang']) && $header['cam_nang']->count()>0)
    									<li class="nav-item ">
    										<a href="{{$header['cam_nang']->slug_full }}">
    											<span>{{ $header['cam_nang']->name }}</span>
    											@if(count($header['cam_nang']->childs)>0)
    											<i class="fa fa-angle-down"></i>
    											@endif
    										</a>
    										@if(count($header['cam_nang']->childs)>0)
    										<ul class="nav-sub">
    											@foreach($header['cam_nang']->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $item)
    											<li class="">
    												<a href="{{ $item->slug_full }}">
    													<span>{{ $item->name }}</span>
    													@if(count($item->childs)>0)
    													<i class='fa fa-angle-right'></i>
    													@endif
    												</a>
    												@if(count($item->childs)>0)
    												<ul class="nav-sub-c2">
    													@foreach($item->childs()->with('translationsLanguage')->where('active',1)->orderBy('order')->latest()->get() as $itemChild)
    													<li class="">
    														<a href="{{ $itemChild->slug_full }}">
    															<span>{{ $itemChild->name }}</span>
    														</a>
    													</li>
    													@endforeach
    												</ul>
    												@endif
    											</li>
    											@endforeach
    										</ul>
    										@endif
    									</li>
    									@endif
    								</ul>
    							</div>

    							<div class="list-bar">
    								<div class="box-list-bar">
    									<div class="it_box-list-bar">
    										<div class="bar1"></div>
    										<div class="bar2"></div>
    										<div class="bar3"></div>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
    				<div class="col-lg-2 col-hotline">
    					<div class="hollo">
    						<i class="fas fa-phone-alt"></i>
    						@if($header['hotline'])
    						<div class="div-hollin">
    							<span class="hollin-number">{{ $header['hotline']->value }}</span>
    							<span class="hollin-text">{!! $header['hotline']->description !!}</span>
    						</div>
    						@endif
    					</div>
    				</div>
    			</div>
    			{{--<div class="info-logo-head SearchBar-wrap">
							<div class="title-logo-head">
								{{ $header['logo']->name}}
    		</div>
    		<div class="decs-logo-head">
    			{{ $header['logo']->value}}
    		</div>
    	</div>--}}
    	<!-- <div class="SearchBar-wrap">
							<form class="SearchBar SearchBar--centered" name="keyword" role="search" method="get" action="{{ makeLink('search') }}" data-enzyme-id="SearchBar" data-cypress-id="SearchBar">
								<div class="combobox-wrapper" aria-label="Search wayfair.com" data-cy-id="SearchBar">
									<div class="Combobox" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="SearchBarDropdown">
										<div class="HomebaseTextInput HomebaseTextInput--hiddenLabel HomebaseTextInput--hasPrefix" data-hb-id="Combobox">
											<div class="HomebaseTextInput-fieldWrap">
												<div class="HomebaseTextInput-labelWrap">
													<label class="HomebaseTextInput-label" for="searchInput">
														
														<span class="HomebaseTextInput-inputWrap">
															<input autocomplete="off" aria-controls="SearchBarDropdown" aria-autocomplete="list" aria-activedescendant="" class="StyledBox-owpd5f-0 FloatLabel__FloatLabelInput-sc-1i0wezz-1  guNylu HomebaseTextInput-input HomebaseTextInput-input pl-FloatLabel-input js-input-search" id="searchInput" type="search" name="keyword" required="" placeholder="Nhập từ khóa tìm kiếm..." data-enzyme-id="textInput" data-cypress-id="textInput" value="">
															<span class="StyledBox-owpd5f-0 FloatLabel__FloatLabelWrap-sc-1i0wezz-2  gXIwey HomebaseTextInput-labelText HomebaseTextInput-labelText pl-FloatLabel" data-enzyme-id="textInput-label" data-cypress-id="textInput-label">
																<span class="vdvxm0" data-hb-id="VisuallyHidden">Nhập từ khóa tìm kiếm...</span>
															</span>
														</span><span class="HomebaseTextInput-prefix" data-enzyme-id="textInput-prefix" id="prefix" data-cypress-id="textInput-prefix">
															<svg focusable="false" viewBox="0 0 24 24" class="pl-BaseIcon BaseIcon pl-BaseIcon--scalable" aria-hidden="true" data-hb-id="pl-icon"><path d="M18.75 17.94l-4.53-4.53A5.44 5.44 0 0015.5 9.9a5.51 5.51 0 10-2 4.22l4.5 4.53a.52.52 0 00.71 0 .51.51 0 00.04-.71zM5.5 9.9a4.5 4.5 0 114.5 4.5 4.51 4.51 0 01-4.5-4.5z"></path></svg>
														</span>
													</label>
													
												</div>
											</div>
										</div>
									</div>
									<div class="listbox box-search-result bsize" role="listbox" id="search_ajax" aria-label="SearchBarDropdown">
										
									</div>
								</div>
							</form>
						</div> -->

    	{{--<div class="group-button">
							<ul class="btn-list">
								@foreach($header['hotline_top']->childs()->where('active',1)->get() as $item)
								<li>
									<div class="media-middle">
										<span>
											<i class="fa fa-phone" aria-hidden="true"></i>
										</span>
									</div>
									<div class="media-body">
										<span class="feature-title">{{ $item->name }}</span><br>
    	<p><a href="{{$item->slug_full}}">{{ $item->value }}</a></b></p>
    </div>
    </li>
    @endforeach
    </ul>
    </div>--}}
    <!-- <div class="CartButton">
							<a href="{{ route('cart.list') }}">
								<button class="CartButton-wrap" type="button" aria-label="Cart" data-cy-id="CartButton" data-enzyme-id="CartButton">
									<div class="CartContent CartContent--applyMercuryMinicartStyles">
										<div class="StyledBox-owpd5f-0 BoxV2___StyledStyledBox-sc-1wnmyqq-0 iKomgw" data-hb-id="BoxV2">
											<sup class="CartContent-badge" data-enzyme-id="CartContentBadgeQuantity">{{ $header['totalQuantity'] }}<span class="vdvxm0" data-hb-id="VisuallyHidden">{{ $header['totalQuantity'] }} sản phẩm trong giỏ hàng</span></sup>
											<svg focusable="false" viewBox="2 2 24 24" class="pl-BaseIcon BaseIcon pl-BaseIcon--scalable CartContent-icon" aria-hidden="true" data-hb-id="pl-icon">
												<path d="M21 15.54a.51.51 0 00.49-.38l2-8a.51.51 0 00-.1-.43.49.49 0 00-.39-.19H8.28L8 4.9a.51.51 0 00-.49-.4H5a.5.5 0 000 1h2.05L9 15l-2.36 4.74a.53.53 0 000 .49.5.5 0 00.42.23H21a.5.5 0 00.5-.5.5.5 0 00-.5-.5H7.89l1.92-3.92zm1.34-8l-1.73 7H9.92l-1.43-7zM10 21a1 1 0 101 1 1 1 0 00-1-1zM18 21a1 1 0 101 1 1 1 0 00-1-1z"></path>
											</svg>
										</div>
										<span class="CartContent-title" data-enzyme-id="CartContent" aria-hidden="true">Giỏ hàng</span>
									</div>
								</button>
							</a>
						</div> -->
    {{--<div class ="search-mobile">
							<button class="search-pc " id = "search-mobile-btn">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  									<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
								</svg>
							</button>
							<form action="" class="search-model " id="search-model-mobile">
								<div class="item-search-model">
									<div class="flex-col flex-grow">
										<input type="text" class= "input-search">
									</div>
									<div class="flex-col">
										<button class="button-search">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  												<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
											</svg>
										</button>
									</div>
								</div>
							</form>
						</div>--}}

    </div>

    <div id="header" class="header-event-html">

    	<div class="container">

    		<!-- <div class="list-bar">
                        <div class="bar1"></div>
                        <div class="bar2"></div>
                        <div class="bar3"></div>
                    </div> -->

    		<div class="col-lg-12 search_mb1">
    			<!-- <div class="header-top-right">
							<ul class="section-search">
								<form action="{{ makeLink('search') }}" method="GET" class="cart_header">
								<li>
									<input type="text" name="keyword" class="header-top-search js-input-search" placeholder="Nhập từ khóa tìm kiếm trên Kena">
									<div class="search_mobile" type="submit"><a>Tìm kiếm</a></div>
								</li>
								</form>
							</ul>
						</div> -->
    		</div>

    	</div>
    </div>
    </div>

    {{--<div id="search">
            <div class="wrap-search-header-main  search-mobile" >
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="box-search-header-main">
                                <div class="search-header">
                                    <form id="formSearchMb" name="formSearchMb" method="GET" action="{{ makeLink('search') }}">
    <div class="input-group">
    	<input type="text" class="form-control" name="keyword" placeholder="Nhập từ khóa tìm kiếm...">
    	<div class="input-group-btn">
    		<button class="btn btn-default" type="submit"><i class="fas fa-search"></i></button>
    	</div>
    </div>
    </form>
    </div>

    </div>
    </div>
    </div>
    </div>
    <button class="form-control close-search" type="button"><i class="fa fa-times" aria-hidden="true"></i></button>
    </div>
    </div>--}}
    </div>

    <div class="lc__mask lc__mask_search_suggest"></div>

    <script>
    	document.addEventListener("DOMContentLoaded", function() {
    		var menu = document.querySelectorAll('.header-event-html');
    		console.log(menu);
    		var menu = menu[0];

    		var status = "<250";
    		window.addEventListener("scroll", function() {
    			var x = pageYOffset;
    			if (x > 250) {
    				if (status == "<250") {
    					status = ">250";
    					menu.classList.add('header-event');
    				}
    			} else {
    				if (status == ">250") {
    					menu.classList.remove('header-event');
    					status = "<250";
    				}
    			}

    		})
    	})
    </script>
    <script>
    	document.getElementById('search-pc').onclick = function myFunction() {
    		document.getElementById('search-model').classList.toggle("show-search");

    	}

    	document.getElementById('search-mobile-btn').onclick = function myFunction() {
    		document.getElementById('search-model-mobile').classList.toggle("show-search");

    	}
    </script>