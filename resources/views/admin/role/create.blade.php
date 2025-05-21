@extends('layouts.app')

@section('title')
     Role
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    Add Role
@endsection

@section('content')

    <div class="container-fluid col-lg-8 mt-5">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add New Role</h3>
              </div>
              <div class="card-body">
                <form action="/roles" method="POST">
				@csrf
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('role') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Role name"
                          @error('role') @enderror value="{{ old('role') }}" name="role" type="text">
                        </div>
                        @error('role')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <div class="container d-flex justify-content-end">
                  <div class="row">
                    <button type="submit" class="btn btn-success">Save</button>
                  </div>
                </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection
