@extends('frontend.layouts.main')
@section('title', $seo['title'] ?? '' )
@section('keywords', $seo['keywords']??'')
@section('description', $seo['description']??'')
@section('abstract', $seo['abstract']??'')
@section('image', $seo['image']?asset($seo['image']):'')
@section('code_schema')
{!!$data->code_schema!!}
@endsection
@section('css')
<style>
    .side-bar{
        position: sticky;
        top: 20px;
    }
</style>
@endsection
@section('content')
    <div class="content-wrapper">
        <div class="main">
            @isset($breadcrumbs,$typeBreadcrumb)
                @include('frontend.components.breadcrumbs',[
                    'breadcrumbs'=>$breadcrumbs,
                    'type'=>$typeBreadcrumb,
                ])
            @endisset

            <div class="blog-news-detail">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9 col-sm-12  block-content-left">
                            <div class="news-detail">
                                <div class="title-detail">
                                    {{ $data->name }}
                                </div>
                                <div class="author">
                                    <div class="date">
                                        <div class="year"><i class="fas fa-calendar-week"></i> {{ date_format($data->created_at,"d/m/Y") }}</div>
                                    </div>
                                    <div class="changeFontSize">
                                        <a class="mormalSize">{{ __('post-detail.co_chu') }}</a>
                                        <a class="prevSize" ><i class="fas fa-minus"></i></a>
                                        <a class="nextSize" ><i class="fas fa-plus"></i></a>
                                    </div>
                                </div>
                                {{-- <div class="image">
                                    <img src=" {{ $data->avatar_path }}" alt="{{ $data->name }}">
                                </div> --}}
                                <div class="box_content" id="wrapSizeChange">
                                    <div class="content-news">
                                        {!! $data->content !!}

                                        @foreach (config('paragraph.posts.type') as $typeKey => $typeParagraph)
                                            @if ($data->paragraphs()->where([['type', $typeKey], ['active', 1]])->count() > 0)
                                                <div class="box-link-paragraph">
                                                    <ul>
                                                        @include('frontend.components.paragraph',['typeKey'=>$typeKey,'data'=>$data])
                                                    </ul>
                                                </div>
                                            @endif
                                        @endforeach
                                        
                                        @foreach (config('paragraph.posts.type') as $typeKey => $typeParagraph)
                                            @if ($data->paragraphs()->where([['type', $typeKey], ['active', 1]])->count() > 0)
                                                <div class="list-content-paragraph">
                                                    @include('frontend.components.paragraph-content',['typeKey'=>$typeKey,'data'=>$data])
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="cmt">
                                <!-- Go to www.addthis.com/dashboard to customize your tools --> <script type="text/javascript" src="https://s7.addthis.com/js/300/addthis_widget.js#pubid=ra-591d2f6c5cc3d5e5"></script> 
                                 <div class="addthis_inline_share_toolbox"></div>
                           </div>

                            {{--<div class="hastag">
                                <div class="tags">
                                    <i class="fa fa-tags" aria-hidden="true"></i>Tags
                                </div>
                                <div class="tags_product">
                                    @foreach ($data->tags as $item)
                                        <a class="tag_title" title="{{ $item->name }}"
                                            href="{{ route('post.tag', ['slug' => $item->name]) }}">{{ $item->name }}</a>
                                    @endforeach
                                </div>
                            </div>--}}
                           
                        </div>
						<div class="col-lg-3 col-sm-12 content-right">
							@isset($dataRelate)
                                @if ($dataRelate)
                                    @if ($dataRelate->count())
                                        <div class="side-bar wrap-relate shadow">
                                            <div class="title-sider-bar">
                                                <span>{{ __('post-detail.tin_tuc_lien_quan') }}</span>
                                            </div>
                                            <div class="list-trending">
                                                <ul class="d-flex">
                                                    @foreach ($dataRelate as $item)
                                                    @php
                                                        $link = route('checkKey',['slug' => $item->slug] );
                                                    @endphp
                                                    <li class="col-sm-12 col-xs-12">
                                                        <div class="box">
                                                            <div class="icon">
                                                                <a href="{{ $link }}"><img src="{{ asset($item->avatar_path) }}" alt="{{ $item->name }}"></a>
                                                            </div>
                                                            <div class="content">
                                                                <h3 class="name">
                                                                    <a href="{{ $link }}">{{ $item->name }}</a>
                                                                </h3>
                                                                <div class="text-right">
                                                                    <div class="date">
                                                                        {{ date_format($item->created_at,"d/m/Y") }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                           
                                    @endif
                                @endif
                            @endisset

							{{-- @isset($sidebar)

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
                            @endisset --}}
						</div>

                    </div>
                    
                </div>
            </div>

        </div>
    </div>
@endsection
@section('js')
<script>
    $(function(){

        let normalSize=parseFloat($('#wrapSizeChange').css('fontSize'));
        $(document).on('click','.prevSize',function(){
            let font=$('#wrapSizeChange').css('fontSize');
            console.log(parseFloat(font));
            let prevFont;
            if(parseFloat(font)<=10){
                prevFont =parseFloat(font);
            }else{
                 prevFont= parseFloat(font) -1;
            }
            $('#wrapSizeChange').css({'fontSize':prevFont});
        });
        $(document).on('click','.nextSize',function(){
            let font=$('#wrapSizeChange').css('fontSize');
            console.log(parseFloat(font));
            let nextFont;
            nextFont= parseFloat(font) + 1;
            $('#wrapSizeChange').css({'fontSize':nextFont});
        });
        $(document).on('click','.mormalSize',function(){
            $('#wrapSizeChange').css({'fontSize':normalSize});
        });
    })
</script>
<script src="{{ asset('frontend/js/Comment.js') }}">
</script>
{{-- <script>
    console.log($('div').createFormComment());
</script> --}}
@endsection
