@isset($data)
    <div class="list-product-card">
        <div class="row">
            @if (isset($data)&&$data)
                @foreach ($data as $product)
                    @php 
                        $tran=$product->translationsLanguage()->first();
                        $link = route('checkKey',['slug' => $product->slug] );
                    @endphp
                    <div class="col-min-1500 col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="grid__column three-twelfths mobile--one-half slick-slide slick-active" data-slick-index="1" aria-hidden="false" tabindex="0">
                            <div data-product-id="62a82c5bedcfe5596a2c471c" class="product-grid product not-sale-tag">
                                <div class="product-grid__thumbnail">
                                    <div  class="product-grid__image ">
                                        <a href="{{ $link }}" tabindex="0" class="">
                                            @if($product->options)
                                            @php
                                                $optionIsStock = $product->options()->where('stock',1)->orderBy('order')->first();
                                            @endphp
                                              <img src="{{ $product->avatar_path != null ? asset($product->avatar_path) : '../frontend/images/no-images.jpg' }}" alt="{{ $tran->name }}">
                                            @endif
                                        </a>    
                                    </div> 
                                    <div class="product-grid__content">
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
            @endif
        </div>
    </div>
    <div class="col-md-12">
        @if (count($data))
            {{$data->appends(request()->all())->links()}}
        @endif
    </div>
@endisset
