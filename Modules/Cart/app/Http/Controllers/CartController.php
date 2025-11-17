<?php

namespace Modules\Cart\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use \Modules\Product\Models\Product;
use \Modules\Cart\Models\Cart;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cart::index');
    }
    public function items()
    {
        $cart = Cart::where('user_id', auth()->id())->get(['product_id']);
        return response()->json($cart);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cart::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $data = $request->all();
        if(auth::guard('web')->user()){
            $data['user_id'] = auth::guard('web')->user()->id;
        }else{
            $data['user_id'] = null;
        }
        $product = Product::find($data['product_id']);
        if($product){
            $cart = [
                'amount' => ($product['price']['is_sale'])?$product['price']['sale_price']:$product['price']['regular_price'],
                'is_sale' => $product['price']['is_sale'],
            ]; 
            $data = array_merge($cart,$data);
            Cart::create($data);
            return response()->json(['status'=>true,'msg'=>'Cart added succeffully']);
        }   
    }
    public function CheckProductInCart(Request $request)
    {
        if(auth::guard('web')->user()){
            $user_id = auth::guard('web')->user()->id;
        }else{
            $user_id = null;
        }
        $cart = Cart::where('product_id',$request->product_id)->where('user_id',$user_id)->first();
        if($cart){
            return response()->json(['status'=>true,'msg'=>'Product already in cart']);
        }else{
            return response()->json(['status'=>false,'msg'=>'Product not in cart']);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        dd('sdf');
        return view('cart::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('cart::edit');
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
