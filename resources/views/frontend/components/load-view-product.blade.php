
<div class="list-product-card">
    <div class="row">
        @php
                $unit = 'đ';
        @endphp
        @if (isset($data)&& count($data) > 0)
            @foreach ($data as $product)
                @php
                    $tran=$product->translationsLanguage()->first();
                    $link = route('checkKey',['slug' => $product->slug] );
                @endphp
                <div class="col-min-1500 col-lg-3 col-md-4 col-sm-6 col-6">
                    <div class="grid__column three-twelfths mobile--one-half slick-slide slick-active">
                        <div class="product-grid product not-sale-tag">
                            <div class="product-grid__thumbnail">
                                <div  class="product-grid__image ">
                                    <a href="{{ $link }}">
                                        @if($product->options)
                                        @php
                                            $optionIsStock = $product->options()->where('stock',1)->orderBy('order')->first();
                                        @endphp
                                                <img class="big-image" src="{{ asset($optionIsStock->avatar_type)}}" alt="{{ $product->name }}">
                                            <img class="has-hover" src="{{asset($optionIsStock->hover_path)}}" alt="{{ $optionIsStock->name }}" >
                                        @endif
                                    </a>    
                                </div> 
                                
                                <div class="product-grid__content">
                                    @if($product->options)
                                    @php
                                        $h = 0;
                                    @endphp
                                    <div class="product-grid__options">
                                        <div data-option-id="tshirt_color" class="options-color">
                                            @foreach($product->options()->orderBy('order')->get() as $item)
                                                @if($item->stock)
                                                    @php
                                                        $h++;
                                                    @endphp
                                                    <div rel-script="option-color-change" data-value="mix-mau-{{$h}}" class="option-color__item" >
                                                        <span class="checkmark @if($h == 1) active @endif" style="background-color: {{$item->color}};" data-url="{{asset($item->avatar_type)}}"></span>
                                                    </div>
                                                @endif 
                                            @endforeach
                                        </div>
                                    </div> 
                                    @endif
                                    
                                    <h3 class="product-grid__title">
                                        <a href="{{ $link }}" rel-script="product-title" tabindex="0">
                                        {{ $product->name }}
                                        </a>
                                    </h3> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <h4 class="text-center empty__cate-title">Bạn chưa xem sản phẩm nào...</h4>
        @endif
    </div>
</div>