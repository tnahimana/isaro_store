@extends('layouts.manager.app')

@section('title')
    Product Prices
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    Product Prices
@endsection

@section('content')


    <div class="container-fluid col-lg-12">
      <div class="row">
        <div class="col-lg-12">
          <div class="mb-2">
            <a href="/updateprice" class="btn btn-primary"><i class="fas fa-edit"></i> Update Price</a>
          </div>
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">View Product Price</strong></h3>
              </div>
              <div class="card-body">
			<form action="{{ route('getPrice') }}" method="POST">
				@csrf
                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-prescription-bottle-alt"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="drug_name" 
                          @error('drug_name') @enderror value="{{ old('drug_name') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="{{ old('drug_name') }}" disabled selected>Choose Product</option>
                              @foreach ($instocks as $stock)
                                <option value="{{ $stock->package_name }}">{{ $stock->package_name }}</option> 
                              @endforeach
                          </select>
                          </div>
                        @error('drug_name')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
					<div class="col-md-4 container d-flex justify-content-end">
					<div class="form-group">
						<button type="submit" class="btn btn-success">Get Price</button>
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
