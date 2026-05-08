<style>
    .heading {
        text-align: center;
        position: relative;
        font-size: 16px;
        font-weight: 600;
        line-height: 20px;
        color: #333;
    }

    .heading .title-head {
        top: 0;
        left: 0;
        display: inline-block;
        margin: 0;
        padding: 0 0 15px;
        font-size: 16px;
        line-height: 20px;
        color: #333;
        text-transform: uppercase;
    }

    .heading .title-head a {
        font-size: 18px;
        font-weight: 600;
        line-height: 20px;
        color: #333;
        text-transform: uppercase;
        text-decoration: none;
    }
</style>
@if($footer['tt_dk'])
<div class="form-tv-foter ">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-12">
                <div class="col-left-form">
                    <a href="">
                        <img src="{{ $footer['tt_dk']->image_path }}" alt="{{ $footer['tt_dk']->name }}">
                    </a>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="titlel-form">
                    <h3>{{ $footer['tt_dk']->name }}</h3>
                    <p>{{ $footer['tt_dk']->value }}</p>
                </div>
                <div class="">
                    <form action="{{ route('contact.storeAjax') }}" data-url="{{ route('contact.storeAjax') }}" data-ajax="submit" data-target="alert" data-href="#modalAjax" data-content="#content" data-method="POST" method="POST">
                        @csrf
                        <div class="row row-form">
                            <div class="col-lg-12 col-md-12 col-form-left">
                                <div class="item-input">
                                    <input type="text" name="name" placeholder="Nhập tên của khách hàng" require>
                                </div>
                                <div class="item-input">
                                    <input type="Email" name="email" placeholder="Email" require>
                                </div>
                                <div class="item-input">
                                    <input type="phone" name="phone" placeholder="Nhập số điện thoại của khách hàng" require>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-form-right">
                                <div class="item-input">
                                    <textarea name="address_detail" id="" cols="30" rows="3" placeholder="Các yêu cầu thêm cảu khách hàng"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="gyc" type="submit"> Gửi yêu cầu</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<div class="wrap-partner">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12">
                <div class="group-title">
                    <div class="title title-img">Đối Tác Chiến Lược</div>
                </div>
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="list-item autoplay5-doitac category-slide-1">
                    @if ($footer['doitac'])
                    @foreach ($footer['doitac']->childs()->orderby('order')->orderByDesc('created_at')->get() as $item)
                    <div class="item">
                        <div class="box">
                            <a href="{{ $item->slug }}"><img src="{{ $item->image_path }}" alt="{{ $item->name }}"></a>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    <div class="footer-main">
        <div class="container">
            <div class="row">
                @if($footer['dataAddress'])
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 col-item-footer">
                    <div class="log-foter">
                        <a href="{{makeLink('home')}}">
                            <img src="{{ $footer['dataAddress']->image_path }}" alt="{{ $footer['dataAddress']->name }}">
                        </a>
                    </div>
                    <div class="dsisw row">

                        <div class="fin-ct col-md-12 col-sm-12">
                            <div class="title-footer">{{ $footer['dataAddress']->value }}</div>
                            @if($footer['dataAddress']->childs)
                            <ul>
                                @foreach($footer['dataAddress']->childs()->where('active', 1)->orderBy('order')->get() as $item)
                                <li><span>{{ $item->name }}</span>{{ $item->value }}</li>
                                @endforeach
                            </ul>
                            @endif
                        </div>

                    </div>
                </div>
                @endif
                <div class="col-lg-4 col-md-4 col-sm-6 col-item-footer">
                    <div class="dsisw row">
                        @if($footer['bank'])
                        <div class="fin-mid col-md-12 col-sm-12">
                            <div class="title-footer">{{ $footer['bank']->value }}</div>
                            {!! $footer['bank']->description !!}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-item-footer">
                    <div class="div-nav-footer">
                        @if($footer['menu'])
                        <div class="">
                            @if($footer['menu']->childs)
                            <ul class="ul-nav-footer">
                                @foreach($footer['menu']->childs()->where('active', 1)->orderBy('order')->latest()->get() as $item)
                                <li> <a href="{{ $item->slug }}">{{ $item->name }}</a></li>
                                @endforeach
                            </ul>
                            @endif
                        </div>
                        @endif
                        @if($footer['socialParent'])
                        <div class="div-conta">
                            @foreach($footer['socialParent']->childs()->where('active', 1)->orderBy('order')->get() as $item)
                            <a href="{{ $item->slug }}" class="fb">
                                {!! $item->value !!}
                            </a>
                            @endforeach
                        </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row line_bottom">
                <div class="col-md-12 col-sm-12">
                    <div class="coppy-right">
                        @if (isset($footer['coppy_right']) && $footer['coppy_right'])
                        {{ $footer['coppy_right']->value }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


<div class="modal fade form-tv" id="modal-form-dky" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            {{-- <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div> --}}
            <div class="modal-body">
                <form action="{{ route('contact.storeAjax') }}" data-url="{{ route('contact.storeAjax') }}" data-ajax="submit" data-target="alert" data-href="#modalAjax" data-content="#content" data-method="POST" method="POST">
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
                            <input type="text" class="form-control" name="name" placeholder="{{ __('footer.ho_ten') }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="phone" placeholder="{{ __('footer.so_dt') }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="email" placeholder="{{ __('footer.email') }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" required="required" name="ten_khoa_hoc">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" name="content" id="noidung" placeholder="{{ __('footer.noi_dung') }}" cols="30" rows="10"></textarea>
                        </div>

                        <button type="submit">{{ __('footer.gui_di') }}</button>
                        <div class="text-center">
                            <a class="close-form-modal" data-dismiss="modal" aria-label="Close"> X</a>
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

<div class="pt_contact_vertical">
    <div class="contact-mobile">
        <div class="contact-item">
            <a class="contact-icon zalo" title="zalo" href="{{ optional($footer['zalo'])->slug }}" target="_blank">
                <img src="{{ asset('frontend/images/zalo-icon.png') }}" alt="icon">
            </a>
        </div>

        <div class="contact-item">
            <a class="contact-icon fb-mess" title="facebook" href="{{ $footer['messenger']->slug }}" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('frontend/images/facebook-icon.png') }}" alt="icon">
            </a>
        </div>

    </div>
</div>

<div class="quick-alo-phone quick-alo-green quick-alo-show" id="quick-alo-phoneIcon">
    <div class="tel_phone">
        <a href="{{ optional($footer['hotline'])->slug }}">{{ optional($footer['hotline'])->value }}</a>
    </div>
    <a href="tel:{{ optional($footer['hotline'])->slug }}">
        <div class="quick-alo-ph-circle"></div>
        <div class="quick-alo-ph-circle-fill"></div>
        <div class="quick-alo-ph-img-circle"></div>
    </a>
</div>
<div class="contact_fixed">
    <li>
        <a href="{{ optional($footer['hotline'])->slug }}"><img src="{{ asset('frontend/images/it.png') }}" alt="Phone"></i></a>
    </li>
    <li>
        <a href="{{ optional($footer['zalo'])->slug }}"><img src="{{ asset('frontend/images/quick-call-button.png') }}" alt="Zalo"></a>
    </li>
    <li>
        <a href="{{ $footer['messenger']->slug }}"><img src="{{ asset('frontend/images/messenger2.png') }}" alt="Messenger"></a>
    </li>
</div>
<div class="bottom-contact">
    <ul>
        @if (isset($footer['linkFooter']) && $footer['linkFooter'])
        @foreach ($footer['linkFooter']->childs()->where('active', 1)->orderBy('order')->get() as $value)
        <li>
            <a href="{{ $value->slug }}">
                <img src="{{ asset($value->image_path) }}">
                <br>
                <span style="font-weight: 500;font-size: 13px;">{{ $value->value }}</span>
            </a>
        </li>
        @endforeach
        @endif
    </ul>
</div>


<div id="quick-view-modal" class="wrapper-quickview" style="display:none;">
    <div class="quickviewOverlay"></div>
    <div class="jsQuickview">
        <div class="modal-header clearfix" style="width:100%">
            <h4 id="product_quickview_title" class="p-title modal-title"></h4>
            <div class="quickview-close">
                <a href="javascript:void(0);"><i class="fas fa-times"></i></a>
            </div>
        </div>
        <div class="col-md-12 col-12">
            <div class="row">
                <div class="col-md-5">
                    <div id="product_quickview_image" class="quickview-image image-zoom">
                    </div>
                    <div id="quickview-sliderproduct">
                        <div class="quickview-slider">
                            <ul class="slides"></ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <form id="form-quickview" method="post" action="/cart/add">
                        <div class="quickview-information">
                            <div class="form-input">
                                <div class="quickview-price product-price">
                                    <span id="product_quickview_price"></span>
                                    <del id="product_quickview_price_old"></del>
                                </div>
                            </div>
                            <div id="product_quickview_quantity" class="form-input">

                            </div>

                            <div id="dat_mua" class="form-input" style="width: 100%">

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




<script>
    //quickview

    $(document).ready(function() {
        $('.quickview').click(function() {

            var product_id = $(this).data('id_product');
            var _token = $('input[name="_token"]').val();
            $('.wrapper-quickview').fadeIn(500);
            $('.jsQuickview').fadeIn(500);
            $.ajax({
                url: "{{ url('/quickview') }}",
                method: "POST",
                dataType: "JSON",
                data: {
                    product_id: product_id,
                    _token: _token
                },
                success: function(data) {
                    $('#product_quickview_title').html(data.product_name);
                    $('#product_quickview_id').html(data.product_id);
                    $('#product_quickview_image').html(data.product_image);
                    $('#product_quickview_price').html(data.product_price);
                    $('#product_quickview_quantity').html(data.product_quantity);
                    $('#product_quickview_price_old').html(data.product_price_old);
                    $('#dat_mua').html(data.dat_mua);
                    /*
                    
                    $('#product_quickview_gallery').html(data.product_gallery);
                    $('#product_quickview_desc').html(data.product_desc);
                    $('#product_quickview_content').html(data.product_content);*/
                }
            });
        });
    });

    $(document).on('click', '.quickview-close, .quickviewOverlay', function(e) {
        $(".wrapper-quickview").fadeOut(500);
        $('.jsQuickview').fadeOut(500);
    });

    $(document).on('change', '#quantity-quickview', function() {
        if ($(this).val() > 1) {
            var a = $(this).val();
            //   $(".optionChange").trigger('change');

            let url2 = $('#buyCartQuickView').attr('href');
            url2 += "?quantity=" + $('#quantity-quickview').val();
            $('#buyCartQuickView').attr('href', url2);
        }
    });

    // ajax load form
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

    //Search-Ajax
    $('.js-input-search').keyup(function() {
        var keywords = $(this).val();

        if (keywords != '') {
            $.ajax({
                url: "{{ url('search-ajax') }}",
                method: "Get",
                data: {
                    keywords: keywords
                },
                // beforeSend: function () {
                //     $('#search-loader').show();
                // },
                success: function(data) {
                    $('#search_ajax').fadeIn();
                    $('#search_ajax').html(data.data);
                    // $("#search-loader").hide();
                }
            });
        } else {
            $('#search_ajax').fadeOut();
        }
    });

    var width = $(window).width();

    function search_scroll() {
        let input = $('.js-input-search');
        input.click(function() {
            previousScrollY = window.scrollY;
            $('.lc__mask').addClass('lc__block').css({
                'opacity': '1',
                'z-index': '1049',
                'visibility': 'visible'
            });
            $(this).closest('.section-search').addClass('is-open')
            // if (width > 992) {
            //     $('html, body').animate({
            //         scrollTop: $('.section-search').offset().top - 200
            //     }, 800);
            // };
        })
    };

    // $('.lc__mask_search_suggest').click(function () {
    //     $(this).removeClass('lc__block').css({
    //         'opacity': '0',
    //         'visibility': 'hidden'
    //     });
    //     $('.box-search-result').hide();
    // });

    $('body').click(function(event) {
        if (!$(event.target).closest('#searchInput').length && !$(event.target).is('#searchInput')) {
            $('.lc__mask_search_suggest').removeClass('lc__block').css({
                'opacity': '0',
                'visibility': 'hidden'
            });
            $('.box-search-result').hide();
        }
    });

    function init() {
        search_scroll();
    }

    init();
</script>