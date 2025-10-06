<?php

namespace App\Http\Controllers\backend;


use App\Models\Catagory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use PhpParser\Node\Stmt\TryCatch;

class CatagoryController extends Controller
{
    function index()
    {

        $catagories = Catagory::orderBy('status', 'desc')->latest()->get();


        return view('backend.catagory.index', compact('catagories'));
    }

    function store(Request $request)
    {

        $request->validate([
            'title' => 'required|unique:catagories|max:255',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        if ($request->hasFile('icon')) {

            $fileName = str($request->title)->slug() . '.' . $request->icon->extension();
            $path =  $request->icon->storeAs('catagory', $fileName, 'public');
        }

        Catagory::create([

            'title' => $request->title,
            'slug' => str($request->title)->slug(),
            'status' => $request->status ?? 1,
            'icon' => $path ?? null,
        ]);

        return back()->with('message', [
            'type' => 'success',
            'res' => 'Catagory Created Successfully',
        ]);
    }

    function statusUpdate($id)
    {
        $catagory = Catagory::find($id);

        $catagory->status = !$catagory->status;
        $catagory->save();
        return back();

    }


   function edit($id){

    try {
        $catagory = Catagory::findOrFail($id);
        return view('backend.catagory.edit', compact('catagory'));
    } catch (\Exception $e) {
        return back()->with('message', [
            'type' => 'error',
            'res' => 'Catagory Not Found',
        ]);
    }

    }

    function update(Request $request , $id){


        $request->validate([

            'title' => 'required|max:255|unique:catagories,title,' . $id,
            'icon' => 'required|mimes:jpg,jpeg,png,gif,svg',

        ]);

        if ($request->hasFile('icon')) {

            $fileName = str($request->title)->slug() . '.' . $request->icon->extension();
            $path =  $request->icon->storeAs('catagory', $fileName, 'public');
        }

        Catagory::findOrFail($id)->update([

            'title' => $request->title,
            'slug' => str($request->title)->slug(),
            'status' => $request->status ?? 1,
            'icon' => $path ?? null,

        ]);


        return to_route('catagory.index')->with('message', [
           'type' => 'success',
           'res' => 'Catagory Updated Successfully',
        ]);






    }










}


