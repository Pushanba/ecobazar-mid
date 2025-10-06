@extends('layouts.backendlayout')

@push('css')
    <link rel="stylesheet" href="{{ asset('backend/dist/css/rte_theme_default.css') }}">

    <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
    <link>
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />
@endpush


@section('content')
    <div class="card">
        <div class="card-header">Update products</div>
        <div class="card-body">
            <form action="{{route('products.update',$product->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row " style="justify-content: space-between">

                    <div class="col-lg-8">
                        <div class="form-group mb-2">
                            <label for="name">Product title</label>
                            <input type="text" class="form-control" name="title" id="name"
                                placeholder="Enter product name" value="{{$product->title}}">
                                @error('title')
                                    <span class="text-theme-6">{{ $message }}</span>

                                @enderror

                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <div class="form-group my-2">
                                    <label for="">Price <b class="text-theme-6">*</b></label>
                                    <input type="number" class="form-control" name="price" id="price"
                                        placeholder="Enter product price" value="{{ $product->price }}">
                                </div>

                            </div>
                            <div class="col-lg-4">
                                <div class="form-group my-2">
                                    <label for="">Selling Price</label>
                                    <input type="number" class="form-control" name="selling_price" id="selling_price"
                                        placeholder="Enter selling price" value="{{ $product->selling_price }}">
                                </div>
                            </div>
                            <div class="col-lg-4 my-2">
                                <div class="form-group my-2">
                                    <label for="">SKU</label>
                                    <input type="text" class="form-control" name="sku" id="sku"
                                        placeholder="Enter SKU" value="{{ $product->sku }}">
                                </div>
                            </div>

                        </div>

                        <div class="form-group mb-3">
                            <label for="">Short Details</label>
                            <textarea name="short_details" id="short_details" >{!! $product->short_details!!}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Long Details</label>
                            <textarea name="long_details" id="long_details">{!!$product->long_details!!}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Addition Info</label>
                            <textarea name="addtional_info" id="addtional_info">{!!$product->addtional_info !!}</textarea>
                        </div>

                    </div>


                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="">Category</label>
                            <select name="catagory_id" id="catagory_id" class="form-control">
                                <option disabled selected value="">Select Category</option>
                                @foreach ($categories as $Catagory)

                                    <option {{$Catagory->id == $product->catagory_id ? 'selected': ''}} value="{{ $Catagory->id }}">{{ $Catagory->title }}</option>


                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            @if ($product->featured_img)

                                <img width="50%" src="{{ getImg($product->featured_img) }}" alt="">
                            @endif
                            <label for="">Fetatured Img</label>
                            <input type="file" class="filepond" name="featured_img" id="featured_img">

                            @error('featured_img')
                                    <span class="text-theme-6">{{ $message }}</span>

                                @enderror


                        </div>

                        <div class="form-group">
                            @if (count(json_decode($product->gall_img)) > 0)
                               <div class="row justify-content-between ">
                                @foreach (json_decode($product->gall_img) as $img)
                                    <div class="col-md-3 my-2">
                                        <img width="50%" class="img-fluid" src="{{ getImg($img) }}" alt="">
                                    </div>
                                @endforeach

                               </div>


                            @endif
                            <label for="">Gallary Image</label>
                            <input type="file" name="gall_img[]" class="filegallary" multiple>

                            @error('gall_img.*')
                                    <span class="text-theme-6">{{ $message }}</span>

                                @enderror


                        </div>

                        <button class="btn btn-primary w-full">Update</button>

                    </div>
                </div>
            </form>
        </div>
    </div>





    @push('js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>

                <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>

        <script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>

        <script src="https://unpkg.com/jquery-filepond/filepond.jquery.js"></script>
        <script>
            FilePond.registerPlugin(FilePondPluginImagePreview);
            $('.filepond').filepond({
                storeAsFile: true
            }

            );
            $('.filegallary').filepond({
                allowMultiple: true,
                 storeAsFile: true
            });
        </script>
    @endpush

    @push('js')
        <script src="{{ asset('backend/dist/js/rte.js') }}"></script>
        <script src="{{ asset('backend/dist/js/all_plugins.js') }}"></script>
        <script>
            new RichTextEditor("#short_details");
            new RichTextEditor("#long_details");
            new RichTextEditor("#addtional_info");
        </script>

    @endpush

@endsection
