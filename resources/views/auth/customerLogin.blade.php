@extends('layouts.frontendlayout')

@section('content')
    <div class="col-lg-5 mx-auto">

        <div class="card">
            <div class="card-body my-5">
                <form action="{{ route('customer.login.confirm') }}" method="POST">
                    @csrf
                    <input type="text" name="email" class="form-control mb-3" placeholder="Email">
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password">
                    <div class="row d-flex align-items-center">
                        <div class="form-check col-lg-6 my-3  ">
                            <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                            <label class="form-check-label" for="defaultCheck1">
                                Remember me
                            </label>
                        </div>
                        <div class="form-check col-lg-6 my-3 ">
                            <input class="form-check-input" type="checkbox" value="" id="defaultCheck2" >
                            <label class="form-check-label" for="defaultCheck2">
                              <a href="#"> Forget password</a>
                            </label>
                        </div>
                    </div>


                    <button style="width: 100% ; border-radius: 10px ; justify-content: center; "
                        class="btn btn-primary w-100">log in</button>
                    <div class="row align-items-center ">
                        <a class="col-lg-6" href="{{ route('google.login') }}"><img class="img-fluid"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4vsLe2fHCW4ksa6P1BMOu04u7bCNH3Cgr6w&s"
                                alt=""></a>
                        <a class="col-lg-6" href="#"><img class="img-fluid"
                                src="https://toppng.com/uploads/preview/login-with-facebook-button-png-facebook-login-button-transparent-115629715576ytwomjwfk.png"
                                alt=""></a>
                    </div>

                    <hr>

                    <div class="text-center">
                        <a class="text-dark " href="{{ route('customer.register') }}">Sign Up </a>
                    </div>

                    <hr>



                </form>
            </div>

        </div>


    </div>
@endsection
