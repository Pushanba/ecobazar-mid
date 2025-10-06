@extends('layouts.frontendlayout')


@section('content')

<form action="{{route('catagory.update',$catagory->id)}}" method="post"  enctype="multipart/form-data">
@csrf



<div class="container">
    <div class="card text-center d-flex justify-content-center align-items-center">

        <div class="card-header align-items-center d-flex justify-content-center">
            <h2 class="fw-medium fs-base me-auto ">Edit Catagory</h2>
        </div>

        <div class="card-body">
            <input type="text" class="my-2 mx-3" name="title" id="title" class="form-control mb-3" placeholder="Catagory Title" value="{{ $catagory->title ?? '' }}">
            <br>



                <img src="{{ asset('storage/'.$catagory->icon) }}" alt="Current Icon" width="50" class="mb-2">



            <input type="file" name="icon" id="icon" class="form-control mb-3" placeholder="Catagory Icon">


            <button class="btn btn-primary w-full mt-3">Update</button>
        </div>


    </div>
</div>



</form>



@endsection
