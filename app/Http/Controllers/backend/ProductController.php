<?php

namespace App\Http\Controllers\backend;

use App\Models\Product;
use App\Models\Catagory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    function index()
    {

        $products = Product::with('catagory:id,title')->select('id','title','catagory_id','slug','status','stock','featured_img','sku','price','selling_price')->orderby('status','desc')->latest()->get();




        return view('backend.products.index',compact('products'));
    }

    function create()
    {
        $categories = Catagory::where('status', true)->latest()->select('id', 'title')->get();

        return view('backend.products.create', compact('categories'));
    }

    function edit($id){
        $product = Product::findOrFail($id);
        $categories = Catagory::where('status',true)->latest()->select('id','title')->get();
        return view('backend.products.edit',compact('product','categories'));


    }
     function update(Request $request,$id)
    {

        $request->validate([
            'title' => 'required|unique:products,title,' . $id,


            'featured_img' =>  'nullable|image|mimes:jpg,jpeg,png,gif,webp',
            'gall_img.*' => 'nullable|mimes:png,jpg,webp',

        ],[
            'gallimg.*.mimes' => 'The gallary image must be a file of type: png, jpg.',

        ]);

        $product = Product::findOrFail($id);

        if($request->hasFile('featured_img')){

            if($product->featured_img){

            Storage::disk('public')->delete($product->featured_img);

            }


        $fileName = str()->slug($request->title) .uniqid() .'.'. $request->featured_img->extension();

         $featured_img =  $request->featured_img->storeAs('products', $fileName, 'public');
        }



        //* gallary image store
        $gallaryimges = [];
        if(count($request->gall_img ?? []) > 0){

            if(count(json_decode($product->gall_img)) > 0){

                foreach(json_decode($product->gall_img) as $img){
                    Storage::disk('public')->delete($img);
                }

            }
            foreach($request->gall_img as $img){
               $fileName = str()->slug($request->title) .uniqid().'.'.$img->extension();
              $gallaryimges[] = $img->storeAs('products', $fileName, 'public');

            }
        }



       $product->update([
           'catagory_id' => $request->catagory_id,
           'title' => $request->title,
           'slug' => str()->slug($request->title),
           'sku' => $request->sku,
           'price' => $request->price,
           'selling_price' => $request->selling_price,
           'short_details' => $request->short_details,
           'long_details' => $request->long_details,
           'addtional_info' => $request->addtional_info,
           'category_id' => $request->category_id,
           'featured_img' => $request->hasFile('featured_img') ? $featured_img : $product->featured_img,
           'gall_img' => count($request->gall_img ?? []) > 0 ? json_encode($gallaryimges ?? [] ) : $product->gall_img,

       ]);

        return to_route('products.index')->with('message',[
            'res'=> 'Product Updated Successfully!',
            'type' => 'success',
        ]

    );





    }


    function store(Request $request)
    {

        $request->validate([
            'title' => 'required|unique:products',
             'catagory_id' => 'required|exists:catagories,id',

            'featured_img' => 'required|image|mimes:jpg,jpeg,png,gif,webp',
            'gall_img.*' => 'nullable|mimes:png,jpg,webp',

        ],[
            'gallimg.*.mimes' => 'The gallary image must be a file of type: png, jpg.',

        ]);

        $fileName = str()->slug($request->title) .uniqid() .'.'. $request->featured_img->extension();

      $featured_img =  $request->featured_img->storeAs('products', $fileName, 'public');


        //* gallary image store
        $gallaryimges = [];
        if(count($request->gall_img ?? []) > 0){
            foreach($request->gall_img as $img){
               $fileName = str()->slug($request->title) .uniqid().'.'.$img->extension();
              $gallaryimges[] = $img->storeAs('products', $fileName, 'public');

            }
        }



        Product::create([
            'catagory_id' => $request->catagory_id,
            'title' => $request->title,
            'slug' => str()->slug($request->title),
            'sku' => $request->sku,
            'price' => $request->price,
            'selling_price' => $request->selling_price,
            'short_details' => $request->short_details,
            'long_details' => $request->long_details,
            'addtional_info' => $request->addtional_info,
            'category_id' => $request->category_id,
            'featured_img' => $featured_img ?? '',
            'gall_img' => json_encode($gallaryimges ?? [] )
,
        ]);

        return to_route('products.index')->with('message',[
            'res'=> 'Product Added Successfully!',
            'type' => 'success',
        ]

    );





    }

}
