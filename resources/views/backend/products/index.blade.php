@extends('layouts.backendlayout')


@section('content')
    <div class="text-end">
        <a href="{{route('products.create')}}" class="btn btn-primary mt-3 mb-3" >Add products
            +</a>
    </div>





    <table class="table table-responsive table-bordered table-striped" id="dataTable">

        <thead>
            <tr>
                <th>S.L</th>
                <th> Products </th>
                <th> catagory</th>
                <th> price</th>
                <th> SKU </th>
                <th> stock</th>
                <th>Status</th>
                <th>action</th>
            </tr>
        </thead>

        <tbody>

        @foreach ($products as $key => $product )

        <tr>
            <td>{{ ++$key }}</td>
            <td>
                <div class="d-flex gap-3 align-items-center">
                <img width="40px" src="{{ getImg($product->featured_img) }}" alt="">
                {{ $product->title }}</td>
                </div>

            <td>{{ $product->catagory->title ?? 'unknown' }}</td>






            <td>
               @if($product->selling_price)
               <b>{{ number_format($product->selling_price ,2)}}</b> <br> <del>{{ number_format($product->price) }}</del>
               @else
                    {{ number_format($product->price,2) }}
               @endif
            </td>
            <td>{{ $product->sku}}</td>


            <td><button class="btn btn-sm btn-{{ $product->stock ? 'success': 'danger'}} }}">{{ $product->stock ? 'instock': 'outstock'}}</button></td>




            <td>{!!genaralStatus($product->status)!!}</td>

            <td ><a href="{{route('products.edit',$product->id)}}"><button class="btn btn-primary">Edit</button></a></td>



        </tr>


        @endforeach




        </tbody>


    </table>



    @push('js')

    <script>
         new DataTable('#dataTable', {
          responsive: true
       });
    </script>

    @endpush


@endsection
