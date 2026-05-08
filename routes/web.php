<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require_once __DIR__ . '/admin.php';


//\Artisan::call('storage:link');
Route::get('test', function () {
    // $a = bcrypt('1234567890');
    // echo $a;
    $data = App\Models\District::find(1)->communes()->get();
    $countView = new \App\Helper\CountView();
    $model = new \App\Models\Product();
    $countView->countView($model, 'view', 'product', 5);
});

Route::group(
    [
        'prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth:admin']
    ],
    function () {
        UniSharp\LaravelFilemanager\Lfm::routes();
    }
);
Route::group(['prefix' => 'ajax', 'namespace' => 'Ajax'], function () {
    Route::group(['prefix' => 'address'], function () {
        Route::get('district', 'AddressController@getDistricts')->name('ajax.address.districts');
        Route::get('communes', 'AddressController@getCommunes')->name('ajax.address.communes');
    });
});
// 'middleware' => ['auth', 'cartToggle']
Route::group(['prefix' => 'cart'], function () {
    Route::get('list', 'ShoppingCartController@list')->name('cart.list');
    Route::get('add/{id}', 'ShoppingCartController@add')->name('cart.add');
    Route::get('buy/{id}', 'ShoppingCartController@buy')->name('cart.buy');
    Route::get('remove/{id}', 'ShoppingCartController@remove')->name('cart.remove');
    Route::get('update/{id}', 'ShoppingCartController@update')->name('cart.update');

    Route::get('check-coupon', 'ShoppingCartController@checkCoupon')->name('cart.checkCoupon');

    Route::get('clear', 'ShoppingCartController@clear')->name('cart.clear');
    Route::post('order', 'ShoppingCartController@postOrder')->name('cart.order.submit');
    Route::get('order/sucess/{id}', 'ShoppingCartController@getOrderSuccess')->name('cart.order.sucess');
    Route::get('order/error', 'ShoppingCartController@getOrderError')->name('cart.order.error');
});
// compare product
Route::group(['prefix' => 'compare'], function () {
    Route::get('/', 'CompareController@list')->name('compare.list');
    Route::get('add/{id}', 'CompareController@add')->name('compare.add');
    Route::get('add-redirect/{id}', 'CompareController@addAndRedirect')->name('compare.addAndRedirect');
    Route::get('remove/{id}', 'CompareController@remove')->name('compare.remove');
    Route::get('update/{id}', 'CompareController@update')->name('compare.update');
    Route::get('clear', 'CompareController@clear')->name('compare.clear');
});
// galaxy
Route::group(['prefix' => 'video'], function () {
    Route::get('/', 'GalaxyController@index')->name('galaxy.index');
    Route::get('{slug}', 'GalaxyController@detail')->name('galaxy.detail');
});
Route::group(['prefix' => 'galaxy-category'], function () {
    Route::get('/{slug}', 'GalaxyController@galaxyByCategory')->name('galaxy.galaxyByCategory');
});



Route::post('/quickview', 'ProductController@quickview')->name('quickview');

Route::get('sale', 'ProductController@sale')->name('product.sale');
Route::get('qua-tang', 'ProductController@gift')->name('product.gift');
Route::get('my-account', 'HomeController@myAccount')->name('home.my-account');
Route::get('my-order', 'HomeController@myOrder')->name('home.my-order');
Route::get('change-password', 'HomeController@changePassword')->name('home.changePassword');
Route::post('change-password', 'HomeController@storeChangePassword')->name('home.storeChangePassword');

Route::get('/filter' , 'HotelController@filterall')->name('filter');
Route::get('/tour' , 'HotelController@tour')->name('tour');
Route::get('/filter-du-thuyen' , 'HotelController@duThuyen')->name('du-thuyen');
Route::get('/filter-villa' , 'HotelController@villa')->name('villa');

Route::get('/tour-gia-tot', 'ProductController@listProducGiaTot')->name('tour-gia-tot');
Route::get('/tour-trong-nuoc', 'ProductController@listProducGiaTot')->name('tour-trong-nuoc');
Route::get('/tour-quoc-te', 'ProductController@listProducGiaTot')->name('tour-quoc-te');

Route::post('/search-hotel', 'HotelController@search_hotel')->name('search-hotel');
Route::get('khach-san', 'HotelController@index')->name('hotel.index');
Route::get('khach-san/{slug}', 'HotelController@hoteldetail')->name('detail');


Route::group(['prefix' => 'profile', 'middleware' => 'auth'], function () {
    Route::get('/', 'ProfileController@index')->name('profile.index');
    Route::get('/history', 'ProfileController@history')->name('profile.history');
    Route::get('/transaction-detail/{id}', "ProfileController@loadTransactionDetail")->name("profile.transaction.detail");
    Route::get('/list-rose', 'ProfileController@listRose')->name('profile.listRose');
    Route::get('/list-member', 'ProfileController@listMember')->name('profile.listMember');
    Route::get('/create-member', 'ProfileController@createMember')->name('profile.createMember');
    Route::post('/store-member', 'ProfileController@storeMember')->name('profile.storeMember');
    Route::post('/draw_point', 'ProfileController@drawPoint')->name('profile.drawPoint');

    Route::get('/edit-info', 'ProfileController@editInfo')->name('profile.editInfo');
    Route::post('/update-info/{id}', 'ProfileController@updateInfo')->name('profile.updateInfo')->middleware('profileOwnUser');

    //  Route::get('{id}-{slug}', 'ProductController@detail')->name('product.detail');
    //  Route::get('/category-product/{id}-{slug}', 'ProductController@productByCategory')->name('product.productByCategory');
});


//tang view video
Route::get('/plush-view/{id}', 'PostController@plushView')->name('video.plushview');


// Route::get('/danh-muc/{slug}', 'PostController@postByCategory')->name('post.postByCategory');
Route::group(['prefix' => 'du-thuyen'], function () {
    Route::get('', 'ProductController@du_thuyen')->name('product.du_thuyen');
});
Route::group(['prefix' => 'villa'], function () {
    Route::get('', 'ProductController@index')->name('product.index');
});
// auth
Auth::routes();

Route::get('/', 'HomeController@index')->name('home.index');

Route::get('/hang-moi', 'ProductController@new')->name('home.new');
Route::get('/new-products', 'ProductController@index')->name('home.new.en');
Route::get('/nouveaux-produits', 'HomeController@aboutUs')->name('nouveaux-produits.fra');

Route::get('/ban-chay', 'ProductController@selling')->name('home.selling');
Route::get('/selling', 'ProductController@selling')->name('home.selling.en');

Route::get('/bo-suu-tap', 'ProductController@collection')->name('home.collection');
Route::get('/collection', 'ProductController@collection')->name('home.collection.en');

Route::get('/change-language/{language}', 'LanguageController@index')->name('language.index');

// giới thiệu
Route::get('/gioi-thieu', 'HomeController@aboutUs')->name('about-us');
Route::get('/about-us', 'HomeController@aboutUs')->name('about-us.en');
Route::get('/introduire', 'HomeController@aboutUs')->name('about-us.fra');
Route::get('/einführen', 'HomeController@aboutUs')->name('about-us.ge');
Route::get('/介绍', 'HomeController@aboutUs')->name('about-us.cn');
Route::get('/설명하다', 'HomeController@aboutUs')->name('about-us.ko');

// báo giá
Route::get('/cam-nhan-cua-khach-hang', 'HomeController@camnhan')->name('camnhan');
Route::get('/quote', 'HomeController@bao_gia')->name('bao-gia.en');
Route::get('/인용문', 'HomeController@bao_gia')->name('bao-gia.ko');

// tuyển dụng
Route::get('/tuyen-dung', 'HomeController@tuyen_dung')->name('tuyen-dung');
Route::get('/recruitment', 'HomeController@tuyen_dung')->name('tuyen-dung.en');
Route::get('/신병-모집', 'HomeController@tuyen_dung')->name('tuyen-dung.ko');

// chi tiết tuyển dụng
Route::get('/tuyen-dung/{slug}', 'HomeController@tuyendungDetail')->name('tuyendung_link');
Route::get('/recruitment/{slug}', 'HomeController@tuyendungDetail')->name('tuyendung_link.en');
Route::get('/신병-모집/{slug}', 'HomeController@tuyendungDetail')->name('tuyendung_link.ko');

Route::get('/get-suggestions', 'HotelController@getSuggestions');


// thông tin liên hệ
Route::post('contact/store-ajax', 'ContactController@storeAjax')->name('contact.storeAjax');
Route::post('contact/store-ajax1', 'ContactController@storeAjax1')->name('contact.storeAjax1');
Route::post('contact/store-ajax2', 'ContactController@storeAjax2')->name('contact.storeAjax2');
Route::get('/lien-he', 'ContactController@index')->name('contact.index');
Route::get('/contact', 'ContactController@index')->name('contact.index.en');
Route::get('/contactez', 'ContactController@index')->name('contact.index.fra');
Route::get('/kontakt', 'ContactController@index')->name('contact.index.ge');
Route::get('/接触', 'ContactController@index')->name('contact.index.cn');
Route::get('/접촉', 'ContactController@index')->name('contact.index.ko');

// tìm kiếm đại lý

Route::get('/tim-kiem-dai-ly', 'HomeController@search_daily')->name('search-daily');
Route::get('/search-agent', 'HomeController@search_daily')->name('search-daily.en');
Route::get('/에이전트-검색', 'HomeController@search_daily')->name('search-daily.ko');

Route::group(['prefix' => 'comment'], function () {
    Route::post('/{type}/{id}', 'CommentController@store')->name('comment.store');
});

Route::group(['prefix' => 'search'], function () {
    Route::get('/', 'HomeController@search')->name('home.search');
});


Route::group(['prefix' => 'post'], function () {
    Route::get('/', 'PostController@index')->name('post.index');
    Route::get('{slug}', 'PostController@detail')->name('post.detail');

    Route::get('tag/{slug}', 'PostController@tag')->name('post.tag');
    Route::get('updateView/{slug}', 'PostController@updateView')->name('post.updateView');
});

// Route::get('tin-tuc/{slug}', 'PostController@detail2')->name('post.detail2');

// Route::get('{slug}', 'PostController@detail')->name('post.detail');
Route::post('product/rating/{id}', 'ProductController@rating')->name('product.rating');

Route::get('/search-ajax', 'HomeController@search_ajax')->name('home.search_ajax');

//San pham vua xem
Route::get('san-pham-vua-xem', 'ProductController@renderProductView')->name('product.renderProductView');
Route::get('/bo-suu-tap', 'ProductController@boSuuTapRoot')->name('product.bo-suu-tap-root');
Route::get('/bo-suu-tap/{slug}', 'ProductController@boSuuTap')->name('product.bo-suu-tap');

//load comment
Route::post('load-comment', 'ProductController@loadComment')->name('product.loadComment');
Route::post('send-comment', 'ProductController@sendComment')->name('product.sendComment');
Route::post('/load-more-comment', 'ProductController@loadMoreComment')->name('product.loadMoreComment');
Route::post('/load-detail-rate', 'ProductController@loadDetailRate')->name('product.loadDetailRate');
Route::post('/like', 'ProductController@like')->name('product.like.comment');

Route::get('/sitemap.xml', 'SitemapXmlController@index')->name('sitemap.index');
Route::get('/change-size', 'ProductController@changeSize')->name('option.changeSize');

// Route::get('{slug}', 'ProductController@productByCategory')->name('product.productByCategory');
// Route::get('/{category}/{slug}', 'ProductController@detail')->name('product.detail');
Route::get('{slug}', 'KeyController@checkKey')->name('checkKey');