@extends('layouts.manager.app')

@section('title')
    Update Price
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    UPdate Price
@endsection

@section('content')

    <div class="container-fluid col-lg-12">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Update Product Price</strong></h3>
              </div>
              <div class="card-body">
            <form action="/updateprice" method="POST">
				    @csrf
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-tasks"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 84%; color:lightgray;">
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
                </div>

                  <div class="row">
                      <div class="col-md-3 show">
                        <div class="form-group">
                            <div class="input-group input-group-merge" style="@error('box_price') border:1px solid red; @enderror">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                            </div>
                            <input class="form-control text-dark" placeholder="Box Price"
                            @error('box_price') @enderror value="{{ old('box_price') }}" name="box_price" type="number">
                            </div>
                            @error('box_price')
                            <div class="text-xs mt-1 text-danger">
                            {{ $message }}
                            </div>
                            @enderror
                        </div>
                      </div>
                      <div class="col-md-3 show">
                            <div class="form-group">
                            <div class="input-group input-group-merge" style="@error('pack_price') border:1px solid red; @enderror">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                            </div>
                            <input class="form-control text-dark" placeholder="Pack Price"
                            @error('pack_price') @enderror value="{{ old('pack_price') }}" name="pack_price" type="number">
                            </div>
                            @error('pack_price')
                            <div class="text-xs mt-1 text-danger">
                            {{ $message }}
                            </div>
                            @enderror
                            </div>
                      </div>
                      <div class="col-md-3 show">
                          <div class="form-group">
                            <div class="input-group input-group-merge" style="@error('item_price') border:1px solid red; @enderror">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                            </div>
                            <input class="form-control text-dark" placeholder="Item Price"
                            @error('item_price') @enderror value="{{ old('item_price') }}" name="item_price" type="number">
                            </div>
                            @error('item_price')
                            <div class="text-xs mt-1 text-danger">
                            {{ $message }}
                            </div>
                            @enderror
                            </div>
                      </div>
                  </div>
					<div class="container d-flex justify-content-end">
                        <div class="form-group">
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
    @if (session('error'))
        <script>
            swal("Wrong Action!", "{{ session('error') }}", "warning");
        </script>
     @endif

    @if (session('success') != "")
        <script>
            swal("Well Done!", "{{ session('success') }}", "success");
        </script>
   @endif

@endsection
