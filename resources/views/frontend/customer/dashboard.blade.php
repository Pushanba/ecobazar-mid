@extends('layouts.frontendlayout')

@section('content')
<div class="container my-5">
    <div class="card">
        <div class="card-body py-0 ">
            <div class="row">
                <div class="col-lg-3 p-3 " style="border-right: 1px solid #ddd;">
                    <ul>
                        <li style="border-bottom: 1px solid black"><a class="d-block text-black py-3" href="#">Dashboard</a></li>
                        <li style="border-bottom: 1px solid black"><a class="d-block text-black py-3" href="#">Orders</a></li>
                        <li style="border-bottom: 1px solid black"><a class="d-block text-black py-3" href="#">Profile</a></li>
                        <li style="border-bottom: 1px solid black"><a class="d-block text-black py-3" href="#">Setting</a></li>
                        <li style="border-bottom: 1px solid black"><a class="d-block text-black py-3" href="{{route('customer.logout')}}">Logout</a></li>
                    </ul>

                </div>

                <div class="col-lg-9 p-3">

                    <h2>wellcome to our website {{auth('customer')->user()->name}}</h2>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
