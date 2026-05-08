<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\CategoryHotel;
use App\Models\OrderHotel;
use App\Models\HotelAttribute;
use App\Models\Slider;
use App\Models\Setting;

use App\Mail\OrderHotelEmail;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Frontend\ValidateAddOrderHotel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;


class HotelController extends Controller
{
    //
//    use StarTrait;


    private $unit;
    private $hotel;
    private $slider;
    private $categoryHotel;
    private $setting;
    private $limitHotel = 20;
    private $limitHotelRelate = 8;
    private $idCategoryHotelRoot = 1;

    public function __construct(
        Hotel $hotel,
        CategoryHotel $categoryHotel,
        Slider $slider,
        Setting $setting
    ) {
        $this->hotel = $hotel;
        $this->categoryHotel = $categoryHotel;
        $this->slider = $slider;
        $this->setting = $setting;

        $this->unit = 'đ';
    }
    public function index(Request $request)
    {
        $category = $this->categoryHotel->where([
            ['id', $this->idCategoryHotelRoot],
        ])->firstOrFail();
        $categoryChild = $this->categoryHotel->withCount('hotels')->where('parent_id', $this->idCategoryHotelRoot)
            ->where('active', 1)->orderby('order')->latest()->get();
        $contentHotel = $this->setting->where('active', 1)->find(190);
        $chatluong = $this->setting->where('active', 1)->find(189);

        $hotel_all = $this->hotel->where('active', 1)->where('hot', 1)->orderBy('order')->paginate(9);
        $anh_qc = $this->setting->find(502);


        return view('frontend.pages.hotel-by-category', [
            'anh_qc' => $anh_qc,
            'hotel_all' => $hotel_all,
            'unit' => $this->unit,
            'categoryChild' => $categoryChild,
            'typeBreadcrumb' => 'category_hotels',
            'contentHotel' => $contentHotel,
            'chatluong' => $chatluong,
            'category' => $category,
            'seo' => [
                'title' =>  $category->title_seo ?? "",
                'keywords' =>  $category->keyword_seo ?? "",
                'description' =>  $category->description_seo ?? "",
                'image' => $category->avatar_path ?? "",
                'abstract' =>  $category->description_seo ?? "",
            ]
        ]);
    }

    public function hoteldetail($slug,Request $reques)
    {
        $breadcrumbs = [];
        $data = [];
        $data = $this->hotel
            ->where([
            ["slug", $slug],
            ["active", 1],
        ])->first();
        $imag = DB::table('hotel_images')->where('hotel_id', $data->id)->get();

        $categoryId = $data->category_id;
        $listIdChildren = $this->categoryHotel->getALlCategoryChildrenAndSelf($categoryId);
        $dataRelate =  $this->hotel->where('active', '1')->whereIn('category_id', $listIdChildren)->where([
            ["id", "<>", $data->id],
        ])->limit(6)->get();

        return  view('frontend.pages.hotel-detail',[
            'imag' => $imag,
            'dataRelate' => $dataRelate,
            'data' => $data,
            'breadcrumbs' => $breadcrumbs,
            'title' => $data ? $data->name : "",
            'category' => $data->category ?? null,
            'seo' => [
                    'title' =>  $data->title_seo ?? "",
                    'keywords' =>  $data->keyword_seo ?? "",
                    'description' =>  $data->description_seo ?? "",
                    'image' => $data->avatar_path ?? "",
                    'abstract' =>  $data->description_seo ?? "",
                ]

            ]);
    }

    //Xử lý lọc hotel
    public function filterall(Request $request)
    {

        $category  = $request['category'];
        $star = $request['star'];
        $price_02 = $request['price_02'];

        if($request['star'] === null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('hotels')
                ->where('category_id', $category)
                ->get();
        }elseif ($request['category'] === null && $request['price_02'] === null && $request['star'] !== null){
            $producall = DB::table('hotels')
                ->where('star', $star)
                ->get();
        }elseif ($request['category'] === null && $request['star'] === null && $request['price_02'] !== null){
            $prices_01 = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_022 = $request['price_02'];
            if (isset($prices_01[$price_022])) {
                $producall = DB::table('hotels')
                    ->whereBetween('price', $prices_01[$price_022])
                    ->get();
            }
        }elseif ($request['star'] !== null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('hotels')
                ->where('category_id', $category)
                ->where('star', $star)
                ->get();
        }elseif ($request['star'] === null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('hotels')
                    ->where('category_id', $category)
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }elseif ($request['star'] !== null && $request['price_02'] !== null && $request['category'] === null){
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('hotels')
                    ->where('star', $star)
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }
        else{
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('hotels')
                    ->where('category_id', $category)
                    ->where('star', $star)
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }


        $category = DB::table('category_hotels')->where('id', $category)->first();

    return view('frontend.pages.list_product_ajax', [
        'producall' => $producall,
        'category' => $category,
        ]);
    }


    public function search_hotel(Request $request){
            $key_search = $request->input('search');
            $hotel_search = $this->hotel->where('name', 'like', "%$key_search%")
                ->orWhere('address', 'like', "%$key_search%")
                ->get();
        
         
        $categoryy = $this->categoryHotel->where('parent_id', 1)->where('active', 1)->get();
        return view('frontend.pages.hotel-by-category', [
            'categoryy' => $categoryy,
            'hotel_search' => $hotel_search,
            'seo' => [
                'title' =>  $category->title_seo ?? "Tìm phòng khách sạn giá tốt",
                'keywords' =>  $category->keyword_seo ?? "Tìm phòng khách sạn giá tốt",
                'description' =>  $category->description_seo ?? "Tìm phòng khách sạn giá tốt",
                'image' => $category->avatar_path ?? "",
                'abstract' =>  $category->description_seo ?? "Tìm phòng khách sạn giá tốt",
            ]
        ]);
    }
    public function getSuggestions(Request $request)
    {
        $key_search = $request->input('search');
        $hotel_search = $this->hotel->where('name', 'like', "%$key_search%")
            ->orWhere('address', 'like', "%$key_search%")
            ->pluck('name'); // Lấy danh sách tên khách sạn
    
        return response()->json($hotel_search);
    }
    
    //Lọc theo tour
    public function tour(Request $request)
    {
        $category  = $request['category'];
        $attribute_01  = $request['attribute_01'];
        $attribute_02  = $request['attribute_02'];
        $start_date = $request['start_date'];


        if($request['start_date'] === null && $request['attribute_01'] === null && $request['attribute_02'] === null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('products')
                ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                ->where('category_id', $category)
                ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] === null && $request['price_02'] === null && $request['category'] === null){
            $producall = DB::table('products')
                ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                ->where('products.created_at', $start_date)
                ->get();
        }elseif ($request['start_date'] === null && $request['attribute_02'] === null && $request['category'] === null && $request['price_02'] === null && $request['attribute_01'] !== null) {
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('attribute_id', $attribute_01)
                ->get();
        }elseif ($request['start_date'] === null && $request['attribute_01'] === null && $request['category'] === null && $request['price_02'] === null && $request['attribute_02'] !== null) {
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('attribute_id', $attribute_02)
                ->get();
        }elseif ($request['start_date'] === null && $request['attribute_01'] === null && $request['category'] === null && $request['attribute_02'] === null && $request['price_02'] !== null){
            $prices_01 = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_022 = $request['price_02'];
            if (isset($prices_01[$price_022])) {
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->whereBetween('price', $prices_01[$price_022])
                    ->get();
            }
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] === null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('products')
                ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                ->where('category_id', $category)
                ->where('products.created_at', $start_date)
                ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] !== null && $request['attribute_02'] === null && $request['price_02'] === null && $request['category'] === null){
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('attribute_id', $attribute_01)
                ->where('products.created_at', $start_date)
                ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] !== null && $request['price_02'] === null && $request['category'] === null){
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('attribute_id', $attribute_02)
                ->where('products.created_at', $start_date)
                ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] === null && $request['price_02'] !== null && $request['category'] === null){
            $prices_01 = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_022 = $request['price_02'];
            if (isset($prices_01[$price_022])) {
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->whereBetween('price', $prices_01[$price_022])
                    ->where('products.created_at', $start_date)
                    ->get();
            }
        }elseif ($request['start_date'] === null && $request['attribute_01'] !== null && $request['attribute_02'] !== null && $request['price_02'] === null && $request['category'] === null){
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                ->where(function ($query) use ($attribute_01, $attribute_02) {
                    $query->where('attribute_id', $attribute_01)
                        ->orWhere('attribute_id', $attribute_02);
                })->get();
        }elseif ($request['start_date'] === null && $request['attribute_01'] === null && $request['attribute_02'] === null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->whereBetween('price', $prices[$price_02])
                    ->get();
            }

        }elseif ($request['start_date'] === null && $request['attribute_01'] !== null && $request['attribute_02'] === null && $request['price_02'] === null && $request['category'] !== null) {
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('category_id', $category)
                ->where('attribute_id', $attribute_01)
                ->get();
        }elseif ($request['attribute_01'] === null && $request['attribute_02'] !== null && $request['price_02'] === null && $request['category'] !== null) {
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('category_id', $category)
                ->where('attribute_id', $attribute_02)
                ->get();
        }elseif ($request['start_date'] === null && $request['attribute_01'] !== null && $request['attribute_02'] !== null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                ->where('category_id', $category)
                ->where(function ($query) use ($attribute_01, $attribute_02) {
                    $query->where('attribute_id', $attribute_01)
                        ->orWhere('attribute_id', $attribute_02);
                })->get();
        }elseif ($request['start_date'] === null && $request['attribute_01'] !== null && $request['attribute_02'] !== null && $request['price_02'] !== null && $request['category'] === null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where(function ($query) use ($attribute_01, $attribute_02) {
                        $query->where('attribute_id', $attribute_01)
                            ->orWhere('attribute_id', $attribute_02);
                    })
                    ->whereBetween('price', $prices[$price_02])
                    ->get();
            }
        }elseif ($request['start_date'] === null && $request['attribute_01'] !== null && $request['attribute_02'] === null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where('attribute_id', $attribute_01)
                    ->whereBetween('price', $prices[$price_02])
                    ->get();
            }
        }elseif ($request['start_date'] === null && $request['attribute_01'] === null && $request['attribute_02'] !== null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where('attribute_id', $attribute_02)
                    ->whereBetween('price', $prices[$price_02])
                    ->get();
            }
        }elseif ($request['start_date'] !== null && $request['attribute_01'] !== null && $request['attribute_02'] === null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('category_id', $category)
                ->where('attribute_id', $attribute_01)
                ->where('products.created_at', $start_date)
                ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] !== null && $request['price_02'] === null && $request['category'] !== null){
            $producall = DB::table('products')
                ->join('product_attributes', 'products.id', '=',
                    'product_attributes.product_id')
                ->join('attributes', 'product_attributes.attribute_id', '=',
                    'attributes.id')
                ->join('product_translations', 'products.id', '=',
                    'product_translations.product_id')
                ->where('category_id', $category)
                ->where('attribute_id', $attribute_02)
                ->where('products.created_at', $start_date)
                ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] === null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->whereBetween('price', $prices[$price_02])
                    ->where('products.created_at', $start_date)
                    ->get();
            }
        }elseif ($request['start_date'] !== null && $request['attribute_01'] !== null && $request['attribute_02'] !== null && $request['price_02'] === null && $request['category'] !== null){
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where(function ($query) use ($attribute_01, $attribute_02) {
                        $query->where('attribute_id', $attribute_01)
                            ->orWhere('attribute_id', $attribute_02);
                    })
                    ->where('products.created_at', $start_date)
                    ->get();
        }elseif ($request['start_date'] !== null && $request['attribute_01'] !== null && $request['attribute_02'] !== null && $request['price_02'] !== null && $request['category'] === null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where(function ($query) use ($attribute_01, $attribute_02) {
                        $query->where('attribute_id', $attribute_01)
                            ->orWhere('attribute_id', $attribute_02);
                    })
                    ->whereBetween('price', $prices[$price_02])
                    ->where('products.created_at', $start_date)
                    ->get();
            }
        }elseif ($request['start_date'] !== null && $request['attribute_01'] === null && $request['attribute_02'] !== null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where('attribute_id', $attribute_02)
                    ->whereBetween('price', $prices[$price_02])
                    ->where('products.created_at', $start_date)
                    ->get();
            }
        }elseif ($request['start_date'] !== null && $request['attribute_01'] !== null && $request['attribute_02'] === null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where('attribute_id', $attribute_01)
                    ->whereBetween('price', $prices[$price_02])
                    ->where('products.created_at', $start_date)
                    ->get();
            }
        }elseif ($request['start_date'] === null && $request['attribute_01'] !== null && $request['attribute_02'] !== null && $request['price_02'] !== null && $request['category'] !== null){
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where(function ($query) use ($attribute_01, $attribute_02) {
                        $query->where('attribute_id', $attribute_01)
                            ->orWhere('attribute_id', $attribute_02);
                    })
                    ->whereBetween('price', $prices[$price_02])
                    ->get();
            }
        } else{
            $prices = [
                '1' => [0, 2000000],
                '2' => [2000000, 5000000],
                '3' => [5000000, 10000000],
                '4' => [10000000, 30000000],
                '5' => [30000000, 50000000],
                '6' => [50000000, 10000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_attributes', 'products.id', '=', 'product_attributes.product_id')
                    ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('category_id', $category)
                    ->where(function ($query) use ($attribute_01, $attribute_02) {
                        $query->where('attribute_id', $attribute_01)
                            ->orWhere('attribute_id', $attribute_02);
                    })
                    ->whereBetween('price', $prices[$price_02])
                    ->where('products.created_at', $start_date)
                    ->get();
            }
        }


        return view('frontend.pages.list_product_ajax_02', [
            'producall' => $producall,
            'category' => $category,
        ]);
    }

    public function duThuyen(Request $request){
        $star = $request['star'];

        if($request['star'] === null && $request['price_02'] !== null){
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }elseif ($request['star'] !== null && $request['price_02'] === null){
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('color', $star)->get();
        }else{
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('color', $star)
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }

        return view('frontend.pages.list_product_ajax_03', [
            'producall' => $producall,
        ]);
    }

    public function villa(Request $request){
        $star = $request['star'];

        if($request['star'] === null && $request['price_02'] !== null){
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }elseif ($request['star'] !== null && $request['price_02'] === null){
            $producall = DB::table('products')
                ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                ->where('color', $star)->get();
        }else{
            $prices = [
                '1' => [0, 500000],
                '2' => [500000, 1000000],
                '3' => [1000000, 2000000],
                '4' => [2000000, 3000000],
                '5' => [3000000, 5000000],
                '6' => [5000000, 1000000000],
            ];
            $price_02 = $request['price_02'];
            if (isset($prices[$price_02])) {
                $producall = DB::table('products')
                    ->join('product_translations', 'products.id', '=', 'product_translations.product_id')
                    ->where('color', $star)
                    ->whereBetween('price', $prices[$price_02])->get();
            }
        }

        return view('frontend.pages.list_product_ajax_03', [
            'producall' => $producall,
        ]);
    }
}
