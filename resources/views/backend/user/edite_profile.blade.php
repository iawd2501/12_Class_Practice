@extends('layouts.admin');


@section('content')
    <div class="box-shadow">
        <div class="row">
            <div class="col-md-12">
                <div class="card box-shadow">
                    <div class="card-header">
                        <h3 class="text-danger">Edit Profile</h3>
                    </div>
                    <div class="card-body">
                      <form action="{{ route('update') }}" method="POST" enctype="multipart/form-data">
                        
                        <div class="name">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control border border-dark" name="name" value="{{ Auth::user()->name; }}">
                        </div>
                        <div class="img mt-2">
                            <label for="" class="from-label">Select Profile Picture</label>
                            <input type="file" class="form-control border-4 border border-dark">
                        </div>
                        <button type="submit" class="btn btn-primary"> Update Profile </button>
                      </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection