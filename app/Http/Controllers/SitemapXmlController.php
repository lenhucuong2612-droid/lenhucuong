<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\CategoryProduct;

use App\Models\Post;
use App\Models\CategoryPost;

use App\Models\Supplier;

class SitemapXmlController extends Controller
{

    public function index() {

        $supplier = Supplier::all();

        $post = Post::all();
        $catePost = CategoryPost::all();

        $product = Product::all();
        $cateProduct = CategoryProduct::all();

        return response()->view('index', [
            'supplier' => $supplier,
            'post' => $post,
            'catePost' => $catePost,
            'product' => $product,
            'cateProduct' => $cateProduct,
        ])->header('Content-Type', 'text/xml');
    }
}