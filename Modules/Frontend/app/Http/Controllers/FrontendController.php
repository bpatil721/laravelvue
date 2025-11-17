<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Banner\Models\Banner;
use Modules\Product\Models\Product;
use Modules\Category\Models\Category;
class FrontendController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carousal = Banner::get();
        $featuredProducts = Product::with(['category','price'])->where('is_featured', 1)->take(10)->get();
        $products = Product::with(['category','price'])->get();
        $newProducts = Product::with(['category','price'])->latest()->take(10)->get();
        $topSellingProduct = Product::with(['category','price'])->orderBy('total_sell','desc')->take(10)->get();    
        // Use traditional Blade with Vue components
        return view('frontend::index', [
            'carousal' => $carousal,
            'featuredProducts' => $featuredProducts,
            'allProducts' => $products,
            'newProducts' => $newProducts,
            'topSellingProduct' => $topSellingProduct,
        ]);
    }

    public function getProductDetail($id){
        $product = Product::with(['category','price'])->where('id',$id)->first();
        return view('frontend::productDetail',compact('product'));
    }

    public function getShop(Request $request){
        $query = Product::with(['category','price']);
         if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        $data = [
            'product' => $query->get(),
            'category' => Category::with('products')->get()       
        ];
        if($request->has('price')){
            $query->where('price','>=',$request->price);
        }
        if($request->ajax()){
            return response()->json($data);
        }
        return view('frontend::shop',compact('data'));
    }
    public function getProductByCategory($categoryId){
        $product = Product::with(['category','price'])->where('category_id',$categoryId)->get();
        $data = [
            'product' => $product,
            'category' => $category
        ];
        return view('frontend::shop',compact('data'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('frontend::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('frontend::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('frontend::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
