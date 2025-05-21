@extends('layouts.manager.app')

@section('title')
    Assign Doctors Role
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    Doctors Role
@endsection

@section('content')

    <div class="container-fluid col-lg-12">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Assign Role to Dr. <strong class="text-success">{{ $doctor->firstname }} {{ $doctor->lastname }}</strong></h3>
              </div>
              <div class="card-body">
			 <form action="{{ route('doctorassigned') }}" method="POST">
				@csrf
				 <div style="display: none;">
					<input type="text" name="id" value="{{ $doctor->id }}">
				 </div>
                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-tasks"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="role" 
                             @error('role') @enderror value="{{ old('role') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="{{ old('role') }}" disabled selected>Choose role</option>
                            @foreach ($roles as $role)
                              <option value="{{ $role->id }}">{{ $role->role_name }}</option> 
                            @endforeach
                          </select>
                          </div>
                        @error('role')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						        </div>
                  </div>
                </div>
					<div class="col-md-4 container d-flex justify-content-end">
					<div class="form-group">
						<button type="submit" class="btn btn-success">Assign Role</button>
					</div>
                  </div>
                </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
   @if (session('error'))
    <script>
        swal("Action Denied!", "{{ session('error') }}", "warning");
    </script>
   @endif


@endsection
