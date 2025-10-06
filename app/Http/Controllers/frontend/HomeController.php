<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Catagory;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   function Homepage(){
   return view('frontend.index');
   }
   function about(){
    return view('frontend.about');
   }
   function shop(Request $request ,$slug = null ){


    $productsCatagories = Catagory::has('products')->where('status',true)->select('id','title')->withCount('products')->get();



    if($slug){

        $catagory = Catagory::select('id','title')->where('slug',$slug)->first();

        $products = Product::whereHas('catagory',function($que) use($slug){

           $que->where('slug',$slug);

        })->select('id','slug','title','price','selling_price','catagory_id','featured_img','stock')->latest()->paginate(15);
       }else{




        $catagory = null;
        $products = Product::query();


        if($request->search){
            $search = $request->search;
            $products = $products->whereLike('title',"%$search%");

        }


        if($request->catagory){

            $products->where('catagory_id',$request->catagory);

        }


        if($request->min_price ){

            $products->whereRaw('COALESCE(selling_price,price) >= ?',[$request->min_price]);

        }

          if($request->max_price ){

            $products->whereRaw('COALESCE(selling_price,price) <= ?',[$request->max_price]);

        }








        $products = $products->select('id','slug','title','price','selling_price','catagory_id','featured_img','stock')->latest()->paginate(15);

    }
      return view('frontend.shop',compact('catagory','products','productsCatagories'));
   }

   function singelProduct($slug){

      $product = Product::where('slug',$slug)->first();
      return view('frontend.product',compact('product'));

   }

   function searchProduct(Request $request){
       $search = $request->search;
       $products = Product::whereLike('title',"%$search%")->select('id','title','slug')->take(10)->latest()->get();
       return $products;
   }
}
