@extends('layouts.backendlayout')


@section('content')
    <div class="text-end">
        <button class="btn btn-primary mt-3 mb-3" data-bs-toggle="modal" data-bs-target="#basic-modal-preview">Add Catagory
            +</button>
    </div>


    @error('title')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
    @enderror

    @error('icon')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
    @enderror


    <table class="table table-responsive table-bordered table-striped" id="dataTable">

        <thead>
            <tr>
                <th>S.L</th>
                <th> Title </th>
                <th>Status</th>
                <th>action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($catagories as $key => $catagory)
                <tr>
                    <td>{{ ++$key }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">

                            <img width="30px" src="{{ getImg($catagory->icon) }}" alt="">
                            {{ $catagory->title }}
                        </div>


                    </td>
                    <td>{!! genaralStatus($catagory->status, route('catagory.status', $catagory->id)) !!}</td>

                    <td><a href="{{route('catagory.edit',$catagory->id)}}"><span class="btn btn-primary">Edit</span></a></td>
                </tr>
            @endforeach
        </tbody>


    </table>



    <div id="basic-modal-preview" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto ">Bradcast massege</h2>

                </div>
                <div class="modal-body p-5">


                    <form action="{{ route('catagory.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">

                            <label for="title" class="form-label">Catagory Title</label>
                            <input type="text" name="title" id="title" class="form-control">
                        </div>


                        <div class="form-group mt-3">

                            <label for="icon" class="form-label">Catagory icon</label>
                            <input type="file" name="icon" id="icon" class="form-control">
                        </div>


                        <button class="btn btn-primary w-full mt-3">save</button>
                    </form>

                </div>

            </div>


        </div>
    </div>

    @push('js')

    <script>
         new DataTable('#dataTable', {
          responsive: true
       });
    </script>

    @endpush


@endsection
