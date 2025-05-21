@extends('layouts.employee.app')

@section('title')
    Customer Loan
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Customer Loan
@endsection

@section('content')
<div class="container">
    <div class="col-md-12">

    <div class="container-fluid col-lg-12">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Choose Customer to be Loaned<strong></h3>
              </div>
              <div class="card-body">
			<form action="{{ route('confirmloan') }}" method="POST">
				@csrf
                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-prescription-bottle"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="name" 
                          @error('name') @enderror value="{{ old('name') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ old('name') }}" disabled selected>Choose Customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->firstname ." ". $customer->middlename ." ". $customer->lastname }}</option> 
                                @endforeach
                          </select>
                          </div>
                        @error('name')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
					<div class="col-md-4 container d-flex justify-content-end">
					<div class="form-group">
						<button type="submit" class="btn btn-success">save</button>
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
    </div>
</div>
     @if (session('success') != "")
        <script>
        swal("Well Done!", "{{ session('success') }}", "success");
    </script>
   @endif
    <script>
        $('.delete-confirm').on('click', function (event) {
            event.preventDefault();
            const url = $(this).attr('href');
            swal({
                title: 'Are you sure?',
                text: 'This record and it\'s details will be permanantly deleted!',
                icon: 'warning',
                buttons: ["Cancel", "Yes!"],
            }).then(function(value) {
                if (value) {
                    window.location.href = url;
                }
            });
        });
    </script>

@endsection
