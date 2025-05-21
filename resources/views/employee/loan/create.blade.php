@extends('layouts.employee.app')

@section('title')
    Register Customer
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    Add Customer
@endsection

@section('content')

  <div class="container-fluid col-lg-10">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add New Customer</h3>
              </div>
              <div class="card-body">
			  <form action="/customers" method="POST">
				  @csrf
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('firstname') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="First name"
                          @error('firstname') @enderror value="{{ old('firstname') }}" name="firstname" type="text">
                        </div>
                        @error('firstname')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('middlename') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Middle name" 
                          @error('middlename') @enderror value="{{ old('middlename') }}"  name="middlename" type="text">
                        </div>
                        @error('middlename')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <!-- Input groups with icon -->
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('lastname') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Last name"
                          @error('lastname') @enderror value="{{ old('lastname') }}" name="lastname" type="text">
                        </div>
                        @error('lastname')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('phone') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-globe-americas"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Phone number"
                          @error('phone') @enderror value="{{ old('phone_number') }}" name="phone_number" type="text" maxlength="10">
                          <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                          </div>
                        </div>
                        @error('phone_number')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    </div>
                  </div>
                  <div class="container d-flex justify-content-end">
                  <div class="row mr-4 mt--2 mb-4">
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
