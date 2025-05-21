@extends('layouts.manager.app')

@section('title')
     Employee
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    {{ $employee->firstname }} {{ $employee->lastname }}
@endsection

@section('content')

  <div class="container-fluid col-lg-10">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Update Employee Information</h3>
              </div>
              <div class="card-body">
			<form action="/employees/{{ $employee->id }}" method="POST">
				@csrf
				@method('PUT')
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('firstname') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $employee->firstname }}"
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
                        <div class="input-group input-group-merge" style="@error('lastname') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $employee->lastname }}"
                          @error('lastname') @enderror value="{{ old('lastname') }}" name="lastname" type="text">
                        </div>
                        @error('lastname')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('email') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $employee->email }}" 
                          @error('email') @enderror value="{{ old('email') }}" name="email" type="email">
                        </div>
                        @error('email')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="document_type" 
                          @error('document_type') @enderror value="{{ old('document_type') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ $employee->document_type }}" disabled selected>{{ $employee->document_type }}</option>
                            <option value="NID">NID</option>
                            <option value="Passport">Passport</option>
                          </select>
                          </div>
                        @error('document_type')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('document_number') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $employee->document_number }}"
                          @error('document_number') @enderror value="{{ old('document_number') }}" name="document_number" type="text" maxlength="16">
                        </div>
                        @error('document_number')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <!-- Input groups with icon -->
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('username') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-check"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $employee->username }}" 
                          @error('username') @enderror value="{{ old('username') }}" name="username" type="text">
                        </div>
                        @error('username')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('phone') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-globe-americas"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $employee->phone_number }}"
                          @error('phone') @enderror value="{{ old('phone') }}" name="phone" type="text" maxlength="10">
                          <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                          </div>
                        </div>
                        @error('phone')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('DOB') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                          </div>
                          <input class="form-control datepicker text-dark" type="text" 
                          @error('DOB') @enderror value="{{ old('DOB') }}" placeholder="{{ $employee->DOB }}" value="{{ $employee->DOB }}" name="DOB">
                        </div>
                        @error('DOB')
                          <div class="text-xs mt-1 text-danger">
                            {{ $message }}
                          </div>
                    	  @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 90%; color:lightgray;">
                          <select style="color:lightgray;" name="hospital" 
                          @error('hospital') @enderror value="{{ old('hospital') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ $employee->hospital->id }}" disabled selected>{{ $employee->hospital->name }}</option>
								<option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
                          </select>
                          </div>
                        @error('hospital')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						          </div>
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