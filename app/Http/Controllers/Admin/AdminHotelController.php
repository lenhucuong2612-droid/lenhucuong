<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\CategoryHotel;
use App\Models\HotelImage;
use App\Models\HotelAttribute;
use App\Helper\AddressHelper;



use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Traits\StorageImageTrait;
use App\Traits\DeleteRecordTrait;
use App\Traits\ParagraphTrait;
use App\Models\ParagraphHotel;

use App\Http\Requests\Admin\Hotel\ValidateAddHotel;
use App\Http\Requests\Admin\Hotel\ValidateEditHotel;

use App\Exports\ExcelExportsDatabase;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ExcelImportsDatabase;
use App\Traits\Star\AdminStarTrait;

class AdminHotelController extends Controller
{
    //
    use StorageImageTrait, DeleteRecordTrait, ParagraphTrait;
    private $hotel;
    private $categoryHotel;
    private $htmlselect;
    private $hotelImage;
    private $hotelAttribute;

    private $option;
    private $categoryHotelOrigin;

    private $configParagraph;
    private $model;
    private $modelParagraph;

    private $configStar;
    public function __construct(
        Hotel $hotel,
        CategoryHotel $categoryHotel
        // Option $option,
    ) {
        $this->hotel = $hotel;
        $this->categoryHotel = $categoryHotel;
        $this->model = $hotel;
        $this->categoryHotelOrigin = 1;
        
    }
    //
    public function index(Request $request)
    {
        $totalHotel = $this->hotel->count();
        $data = $this->hotel;
        if ($request->input('category')) {
            $categoryHotelId = $request->input('category');
            $idCategorySearch = $this->categoryHotel->getALlCategoryChildren($categoryHotelId);
            $idCategorySearch[] = (int)($categoryHotelId);
            $data = $data->whereIn('category_id', $idCategorySearch);
            $htmlselect = $this->categoryHotel->getHtmlOption($categoryHotelId);
        } else {
            $htmlselect = $this->categoryHotel->getHtmlOption();
        }
        $where = [];
        $orWhere = null;
        if ($request->input('keyword')) {
            $where[] = ['name', 'like', '%' . $request->input('keyword') . '%'];
            $orWhere = ['code', 'like', '%' . $request->input('keyword') . '%'];
        }
        if ($request->has('fill_action') && $request->input('fill_action')) {
            $key = $request->input('fill_action');

            switch ($key) {
                case 'hot':
                    $where[] = ['hot', '=', 1];
                    break;
                case 'no_hot':
                    $where[] = ['hot', '=', 0];
                    break;
                case 'active':
                    $where[] = ['active', '=', 1];
                    break;
                case 'no_active':
                    $where[] = ['active', '=', 0];
                    break;
                default:
                    break;
            }
        }
        if ($where) {
            $data = $data->where($where);
        }
        //  dd($orWhere);
        if ($orWhere) {
            $data = $data->orWhere(...$orWhere);
        }
        if ($request->input('order_with')) {
            $key = $request->input('order_with');
            switch ($key) {
                case 'dateASC':
                    $orderby = ['created_at'];
                    break;
                case 'dateDESC':
                    $orderby = [
                        'created_at',
                        'DESC'
                    ];
                    break;
                case 'viewASC':
                    $orderby = [
                        'view',
                        'ASC'
                    ];
                    break;
                case 'viewDESC':
                    $orderby = [
                        'view',
                        'DESC'
                    ];
                    break;
                case 'priceASC':
                    $orderby = [
                        'price',
                        'ASC'
                    ];
                    break;
                case 'priceDESC':
                    $orderby = [
                        'price',
                        'DESC'
                    ];
                    break;
                case 'payASC':
                    $orderby = [
                        'pay',
                        'ASC'
                    ];
                    break;
                case 'payDESC':
                    $orderby = [
                        'pay',
                        'DESC'
                    ];
                    break;
                default:
                    $orderby =  $orderby = [
                        'created_at',
                        'DESC'
                    ];
                    break;
            }
            $data = $data->orderBy(...$orderby);
        } else {
            $data = $data->orderBy("created_at", "DESC");
        }
        //  dd($this->hotel->select('*', \App\Models\Store::raw('Sum(quantity) as total')->whereRaw('hotels.id','stores.hotel_id'))->orderBy('total')->paginate(15));

        $data = $data->paginate(15);
       
        // dd($data);
        return view(
            "admin.pages.hotel.list",
            [
                'data' => $data,
                
                'totalHotel' => $totalHotel,
                'option' => $htmlselect,
                'keyword' => $request->input('keyword') ? $request->input('keyword') : "",
                'order_with' => $request->input('order_with') ? $request->input('order_with') : "",
                'fill_action' => $request->input('fill_action') ? $request->input('fill_action') : "",
            ]
        );
    }

    public function loadActive($id)
    {
        $hotel   =  $this->hotel->find($id);
        $active = $hotel->active;
        if ($active) {
            $activeUpdate = 0;
        } else {
            $activeUpdate = 1;
        }
        $updateResult =  $hotel->update([
            'active' => $activeUpdate,
            'admin_id' => auth()->guard('admin')->id()
        ]);
        // dd($updateResult);
        $hotel   =  $this->hotel->find($id);
        if ($updateResult) {
            return response()->json([
                "code" => 200,
                "html" => view('admin.components.load-change-active', ['data' => $hotel, 'type' => 'sản phẩm'])->render(),
                "message" => "success"
            ], 200);
        } else {
            return response()->json([
                "code" => 500,
                "message" => "fail"
            ], 500);
        }
    }

    public function loadHot($id)
    {
        $hotel   =  $this->hotel->find($id);
        $hot = $hotel->hot;

        if ($hot) {
            $hotUpdate = 0;
        } else {
            $hotUpdate = 1;
        }
        $updateResult =  $hotel->update([
            'hot' => $hotUpdate,
            'admin_id' => auth()->guard('admin')->id()
        ]);

        $hotel   =  $this->hotel->find($id);
        if ($updateResult) {
            return response()->json([
                "code" => 200,
                "html" => view('admin.components.load-change-hot', ['data' => $hotel, 'type' => 'sản phẩm'])->render(),
                "message" => "success"
            ], 200);
        } else {
            return response()->json([
                "code" => 500,
                "message" => "fail"
            ], 500);
        }
    }

    public function create(Request $request = null)
    {
        $htmlselect = $this->categoryHotel->getHtmlOption();
        return view(
            "admin.pages.hotel.add",
            [
                'option' => $htmlselect,
            ]
        );
    }
    public function store(ValidateAddHotel $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            $dataCreate = [
                "name" => $request->input('name'),
                "slug" => $request->input('slug'),
                "hot" => $request->input('hot') ?? 0,
                "price" => $request->input('price') ?? null,
                "view" => $request->input('view') ?? 0,
                "order" => $request->input('order') ?? 0,
                "description" => $request->input('description'),
                "address" => $request->input('address'),
                "description_seo" => $request->input('description_seo'),
                "title_seo" => $request->input('title_seo'),
                "keyword_seo" => $request->input('keyword_seo'),
                "content" => $request->input('content'),
                "content2" => $request->input('content2'),
                "content3" => $request->input('content3'),
                "content4" => $request->input('content4'),
                "tag_h" => $request->input('tag_h'),
                "code" => $request->input('code'),
                "title1" => $request->input('title1'),
                "title2" => $request->input('title2'),
                "title3" => $request->input('title3'),
                "title4" => $request->input('title4'),
                "title_tuvan" => $request->input('title_tuvan'),
                "active" => $request->input('active'),
                "star" => $request->input('star'),
                "category_id" => $request->input('category_id'),
                "admin_id" => auth()->guard('admin')->id(),
            ];



            $dataUploadAvatar = $this->storageTraitUpload($request, "avatar_path", "hotel");
            if (!empty($dataUploadAvatar)) {
                $dataCreate["avatar_path"] = $dataUploadAvatar["file_path"];
            }


//            if ($request->hasFile("image")) {
//                //
//                $dataProductImageCreate = [];
//                foreach ($request->file('image') as $fileItem) {
//                    $dataProductImageDetail = $this->storageTraitUploadMutiple($fileItem, "hotel");
//                    $dataProductImageCreate[] = [
//                        "name" => $dataProductImageDetail["file_name"],
//                        "image_path" => $dataProductImageDetail["file_path"]
//                    ];
//                }
//                // insert database in product_images table by createMany
//                $productImage =   $hotel->images()->createMany($dataProductImageCreate);
//            }


            // dd($dataCreate);
            // insert database in hotel table
            $hotel = $this->hotel->create($dataCreate);
            /*$hotel->update([
                'code'=>'azgoht-'.$hotel->id
            ]);*/
            // thêm ảnh liên quan
            $this->storeImageMutiple($hotel, $request, 'hotel');
            // thêm đoạn văn
            // $this->handleAdd($request, $hotel);
            DB::commit();
            return redirect()->route('admin.hotel.index')->with("alert", "Thêm khách sạn thành công");
        } catch (\Exception $exception) {
            dd($exception);
            //throw $th;
            DB::rollBack();
            Log::error('message' . $exception->getMessage() . 'line :' . $exception->getLine());
            return redirect()->route('admin.hotel.index')->with("error", "Thêm khách sạn không thành công");
        }
    }
    public function edit($id)
    {
        $data = $this->hotel->findOrFail($id);
        $category_id = $data->category_id;
        $htmlselect = $this->categoryHotel->getHtmlOption($category_id);
        
        return view("admin.pages.hotel.edit", [
            'option' => $htmlselect,
            'data' => $data,
           
        ]);
    }
    public function update(ValidateEditHotel $request, $id)
    {

        try {
            DB::beginTransaction();
            $dataUpdate = [
                "name" => $request->input('name'),
                "slug" => $request->input('slug'),
                "hot" => $request->input('hot') ?? 0,
                "price" => $request->input('price') ?? null,
                "description" => $request->input('description'),
                "address" => $request->input('address'),
                "description_seo" => $request->input('description_seo'),
                "title_seo" => $request->input('title_seo'),
                "keyword_seo" => $request->input('keyword_seo'),
                "content" => $request->input('content'),
                "content2" => $request->input('content2'),
                "content3" => $request->input('content3'),
                "content4" => $request->input('content4'),
                "tag_h" => $request->input('tag_h'),
                "code" => $request->input('code'),
                "title1" => $request->input('title1'),
                "title2" => $request->input('title2'),
                "title3" => $request->input('title3'),
                "title4" => $request->input('title4'),
                "title_tuvan" => $request->input('title_tuvan'),
                "active" => $request->input('active'),
                "order" => $request->input('order') ?? 0,
                "star" => $request->input('star'),
                "category_id" => $request->input('category_id'),
                "admin_id" => auth()->guard('admin')->id(),
            ];

            $dataUploadAvatar = $this->storageTraitUpload($request, "avatar_path", "hotel");
            if (!empty($dataUploadAvatar)) {
                $dataUpdate["avatar_path"] = $dataUploadAvatar["file_path"];
            }
            // insert database in hotel table
            $this->hotel->find($id)->update($dataUpdate);
            $hotel = $this->hotel->find($id);
            // insert database to hotel_images table


//            if ($request->hasFile("image")) {
//                //
//                //   $product->images()->where("product_id", $id)->delete();
//                $dataHotelImageUpdate = [];
//                foreach ($request->file('image') as $fileItem) {
//                    $dataHotelImageDetail = $this->storageTraitUploadMutiple($fileItem, "product");
//                    $itemImage = [
//                        "name" => $dataHotelImageDetail["file_name"],
//                        "image_path" => $dataHotelImageDetail["file_path"]
//                    ];
//                    $dataProductImageUpdate[] = $itemImage;
//                }
//                // insert database in product_images table by createMany
//                // dd($dataProductImageUpdate);
//                $hotel->images()->createMany($dataProductImageUpdate);
//                //  dd($product->images);
//            }

            $this->storeImageMutiple($hotel, $request, 'hotel');

            DB::commit();
            return redirect()->route('admin.hotel.index')->with("alert", "Sửa khách sạn thành công");
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('message' . $exception->getMessage() . 'line :' . $exception->getLine());
            return redirect()->route('admin.hotel.index')->with("error", "Sửa khách sạn không thành công");
        }
    }
    public function destroy($id)
    {
        return $this->deleteTrait($this->hotel, $id);
    }

    // them sua xoa attribute

    
    public function destroyImage($id)
    {
        return $this->deleteImageTrait($this->hotelImage, $id);
    }


//    public function destroy_01(Request $request)
//    {
//        // Truy vấn đến ảnh cần xóa
//        $image = HotelImage::findOrFail($request->id);
//        // Xóa ảnh khỏi cơ sở dữ liệu
//        $image->delete();
//
//        // Xóa tệp tin ảnh khỏi thư mục lưu trữ
//        Storage::delete($image->image_path);
//
//        return response()->json(['success' => true]);
//    }
    public function destroy_01(Request $request)
    {
        $imageIds = $request->input('imageIds');
        HotelImage::whereIn('id', $imageIds)->delete();
        return response()->json(['message' => 'Xóa ảnh thành công.']);
    }
}
