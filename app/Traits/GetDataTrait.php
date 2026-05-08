<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;
use App\Models\CategoryPost;
use App\Models\CategoryProduct;
use App\Helper\CartHelper;
use App\Helper\CompareHelper;
use App\Models\Supplier;
use App\Models\Attribute;
use App\Models\Product;
use App\Models\Post;
use  Illuminate\Support\Facades\App;
use DB;
use App\Models\CategoryHotel;

/**
 *
 */
trait GetDataTrait
{
    /*
     store image upload and return null || array
     @param
     $request type Request, data input
     $fieldName type string, name of field input file
     $folderName type string; name of folder store
     return array
     [
         "file_name","file_path"
     ]
    */
    public function getDataHeaderTrait($setting)
    {
        $cart = new CartHelper();
        $totalQuantity =  $cart->getTotalQuantity();
        $compare = new CompareHelper();
        $totalCompareQuantity =  $compare->getTotalQuantity();

        $header['hotline'] = $setting->find(484);
        $header['email'] = $setting->find(3);
        $header['address'] = $setting->find(6);
        $header['title'] = $setting->find(89);
        $header['logo'] = $setting->find(13);
        $header['bannerFirst'] = $setting->where('active', 1)->find(177);
        $header['seo_home'] = $setting->find(211);
        $header['muahang'] = $setting->find(234);
        $header['tai_sao'] = $setting->find(238);
        $header['email'] = $setting->find(483);
        $header['thuong_hieu'] = $setting->find(235);
        $header['uu_dai'] = $setting->find(236);
        $header['banhang'] = $setting->find(237);
        $header['hotline_top22'] = $setting->find(336);
        $header['dia_chi_dau'] = $setting->find(238);
        $header['header_top'] = $setting->find(399);
        $header['totalQuantity'] = $totalQuantity;
        $header['totalCompareQuantity'] = $totalCompareQuantity;

        $lang =   App::getLocale();

        $menuP = [];
        $categoryProduct = new CategoryProduct();
        //$listCategoryProduct = $categoryProduct->where([
        //    'active' => 1
        //])->whereIn(
        //    'parent_id',
        //    [185]
        //)->orderby('order')->pluck('id');
        //foreach ($listCategoryProduct as $id) {
        //    array_push($menuP, menuRecusive($categoryProduct, $id));
        //}


        // lấy megamenu
        //$menuM = [];
        // $listCategoryProduct = $categoryProduct->where([
        //     'active' => 1
        // ])->whereIn(
        //     'parent_id',
        //     [0]
        // )->orderby('order')->pluck('id');
        // foreach ($listCategoryProduct as $id) {
        //     array_push($menuM, menuRecusive($categoryProduct, $id));
        // }

        //$listCategoryProduct = $categoryProduct->whereIn(
        //    'parent_id',
        //    [185]
        //)->orderby('order')->pluck('id');
        //foreach ($listCategoryProduct as $id) {
        //    array_push($menuM, menuRecusive($categoryProduct, $id));
        //}

        $categoryPost = new CategoryPost();
        // menu 1 
        //$menuNew1 = [];
        //$listCategoryPost = $categoryPost->whereIn(
        //    'id',
        //    [56]
        //)->orderby('order')->pluck('id');

        //foreach ($listCategoryPost as $id) {
        //    array_push($menuNew1, menuRecusive($categoryPost, $id));
        //}

        // menu 2 
        //$menuNew2 = [];
        //$listCategoryPost = $categoryPost->whereIn(
        //    'id',
        //    [62]
        //)->orderby('order')->pluck('id');
        //foreach ($listCategoryPost as $id) {
        //    array_push($menuNew2, menuRecusive($categoryPost, $id));
        //}

        //$menuNew3 = [];
        //$listCategoryPost = $categoryPost->whereIn(
        //    'id',
        //    [57]
        //)->orderby('order')->pluck('id');
        //foreach ($listCategoryPost as $id) {
        //    array_push($menuNew3, menuRecusive($categoryPost, $id));
        //}

        // menu 2 khuyen mai tin tuc
        //  $menuNew3=[];
        //  $listCategoryPost=$categoryPost->whereIn(
        //      'id',[53]
        //  )->orderby('order')->pluck('id');
        //   foreach ($listCategoryPost as $id) {
        //       array_push($menuNew3,menuRecusive($categoryPost,$id));
        //   }

        // $header['categorySearch']=$categoryProduct->where([
        //     'active'=>1
        // ])->whereIn(
        //     'id',[2]
        // )->orderby('order')->orderByDesc('created_at')->first();

        //$header['menu-mega'] = [
            //[
            //    'name' => __('home.home'),
            //    'slug_full' => makeLink('home'),
            //    'childs' => []
            //],
            //...$menuNew2,
            //...$menuM,
        //];

        //$header['menu'] = [
            //[
            //    'name'=> __('home.home'),
            //    'slug_full'=>makeLink('home'),
            //    'childs'=>[
            //    ]
            //],
            // [
            //     'name'=>__('home.gioi_thieu'),
            //     'slug_full'=>makeLinkToLanguage('about-us',null,null,$lang),
            //     'childs'=>[
            //     ]
            // ],
            //...$menuM,
            //...$menuNew1,
            //[
            //    'name' => __('home.lien_he'),
            //    'slug_full' => makeLinkToLanguage('contact', null, null, $lang),
            //],
        //];

        //$header['menuM'] = [

        //    ...$menuM,
        //];

        //$header['menuNew3'] = [

        //    ...$menuNew3,
        //];

        //$header['menu_mobile'] =  [
            //[
            //  'name' => __('home.home'),
            // 'slug_full' => makeLink('home'),
            // 'childs' => []
            //],
            //[
            //   'name' => 'Hàng mới',
            //  'slug_full' => makeLinkToLanguage('new-product', null, null, $lang),
            //   'childs' => []
            //],
            // [
            //   'name' => 'Bán chạy',
            //   'slug_full' => makeLinkToLanguage('selling', null, null, $lang),
            //  'childs' => []
            //],
            //...$menuM,
            //[
            //   'name' => 'Bộ sưu tập',
            //   'slug_full' => makeLinkToLanguage('collection', null, null, $lang),
            //  'childs' => []
            //],

            //...$menuNew2,
            // ...$menuNew1,
            //[
            //    'name' => __('home.lien_he'),
            //    'slug_full' => makeLinkToLanguage('contact', null, null, $lang),
            //],
        //];

        //$menuGt = [];
        //$listCategoryPostGT = $categoryPost->where([
        //    'active' => 1
        //])->whereIn(
        //    'id',
        //    [13]
        //)->orderby('order')->pluck('id');
        //foreach ($listCategoryPostGT as $id) {
        //    array_push($menuGt, menuRecusive($categoryPost, $id));
        //}

        $header['home'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->find(80);
        $header['productAll'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->orderBy('order')->get();

        $header['product_1'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->orderBy('order')->find(573);
        $header['product_2'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->orderBy('order')->find(574);
        $header['product_3'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->orderBy('order')->find(575);
        $header['product_4'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->orderBy('order')->find(576);

        $header['hinh_thuc'] = $categoryPost->with('translationsLanguage')->where('active', 1)->find(132);
        $header['cam_nang'] = $categoryPost->with('translationsLanguage')->where('active', 1)->find(62);
        $header['lich'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->find(565);
        $header['tour_trongNuoc'] = $categoryProduct->with('translationsLanguage')->where('active', 1)->find(596);

        $header['hotel'] = DB::table('category_hotels')->where('parent_id', 1)->orderBy('order')->get();

        return  $header;
    }

    public function getDataFooterTrait($setting)
    {
        $footer = [];
        $footer['dataAddress'] = $setting->with('translationsLanguage')->find(19);
        $footer['linkFooter'] = $setting->with('translationsLanguage')->find(247);
        $footer['linkFooterBottom'] = $setting->with('translationsLanguage')->find(97);
        $footer['registerSale'] = $setting->with('translationsLanguage')->find(45);
        $footer['coppy_right'] = $setting->with('translationsLanguage')->find(46);
        $footer['socialParent'] = $setting->with('translationsLanguage')->find(47);
        $footer['pay'] = $setting->with('translationsLanguage')->find(52);

        //  $footer['about'] = $setting->find(100);
        $footer['doitac'] = $setting->with('translationsLanguage')->find(365);
        $footer['timeWork'] = $setting->with('translationsLanguage')->find(154);
        $footer['hotline'] = $setting->with('translationsLanguage')->find(163);
        $footer['chungNhan'] = $setting->with('translationsLanguage')->find(466);
        $footer['giayPhep'] = $setting->with('translationsLanguage')->find(467);
        $footer['linklienket'] = $setting->with('translationsLanguage')->find(271);
        $footer['ud_diDong'] = $setting->with('translationsLanguage')->find(468);
        $footer['maps'] = $setting->with('translationsLanguage')->find(393);
        $footer['payment'] = $setting->with('translationsLanguage')->find(392);
        $footer['zalo'] = $setting->with('translationsLanguage')->find(246);
        $footer['fanpage'] = $setting->with('translationsLanguage')->find(394);
        $footer['messenger'] = $setting->with('translationsLanguage')->find(245);

        $footer['sign_now'] = $setting->with('translationsLanguage')->find(248);
        $footer['bank'] = $setting->with('translationsLanguage')->find(474);
        $footer['menu'] = $setting->with('translationsLanguage')->find(475);
        $footer['tt_dk'] = $setting->with('translationsLanguage')->find(494);

        $categoryProduct = new CategoryProduct();
        //du lich trong nuoc
        $footer['mang_xh'] = $setting->with('translationsLanguage')->find(47);


        $footer['listCategory'] = $categoryProduct->with('translationsLanguage')->where([
            'active' => 1
        ])->whereIn(
            'parent_id',
            [185]
        )->orderby('order')->get();

        $categoryPost = new CategoryPost();
        $footer['listChinhsach'] = $categoryPost->with('translationsLanguage')->where([
            'active' => 1
        ])->where(
            'id',
            '54'
        )->first();


        $footer['categoryProduct']  = $categoryProduct->setAppends(['count_product'])->whereIn(
            'parent_id',
            [0]
        )->get();
        $post = new Post();


        return  $footer;
    }

    public function getDataSidebarTrait($categoryPost, $categoryProduct)
    {
        $sidebar = [];
        // lấy nhà cung cấp
        $supplier = new Supplier();
        $suppliers = $supplier->where('active', 1)->orderby('order')->get();
        $sidebar['supplier'] = $suppliers;
        // lấy thuộc tính
        $attribute = new Attribute();
        $attributes = $attribute->where([
            ['active', 1],
            ['parent_id', 0],
        ])->orderby('order')->get();
        $sidebar['attribute'] = $attributes;

        $setting = new Setting();
        // lấy sidebar
        $sidebar['banner'] = $setting->with('translationsLanguage')->find(110);
        $sidebar['uudiem'] = $setting->with('translationsLanguage')->find(108);
        $sidebar['slider'] = $setting->with('translationsLanguage')->find(105);
        $sidebar['dichvu'] = $setting->with('translationsLanguage')->find(287);
        $sidebar['support_online'] = $setting->with('translationsLanguage')->find(269);
        // lấy product
        $product = new Product();
        $post = new Post();

        $pro1 = $product->with('translationsLanguage')->where([
            ['active', 1]
        ])->orderByDesc('view')->limit(6)->get();

        $pro = $product->with('translationsLanguage')->where([
            ['hot', 1],
            ['active', 1]
        ])->orderByDesc('created_at')->limit(6)->get();


        $sidebar['product'] = $pro;
        $sidebar['productViewHot'] = $pro1;
        $sidebar['categoryPost'] = $categoryPost->with('translationsLanguage')->whereIn(
            'parent_id',
            [0]
        )->whereNotIn(
            'id',
            [14]
        )->get();

        $sidebar['cuoi_slie'] = $setting->with('translationsLanguage')->find(426);
        $sidebar['dl_in'] = $categoryProduct->with('translationsLanguage')->find(486);
        $sidebar['dl_trongnuoc'] = $categoryProduct->with('translationsLanguage')->where('parent_id', 486)->where('active', 1)->orderby('order')->get();
        $sidebar['dl_out'] = $categoryProduct->with('translationsLanguage')->find(541);    
        $sidebar['dl_quocte'] = $categoryProduct->with('translationsLanguage')->where('parent_id', 541)->where('active', 1)->orderby('order')->get();


        $sidebar['categoryProduct']  = $categoryProduct->setAppends(['count_product'])->whereIn(
            'parent_id',
            [0]
        )->get();

        $sidebar['postsHot'] = $post->with('translationsLanguage')->where([
            ['active', 1],
            ['hot', 1],
            ['category_id', 56],
        ])->orderby('order')->orderByDesc('created_at')->limit(5)->get();



        return  $sidebar;
    }
}
