@extends('layouts.manager.app')

@section('title')
    Add Stock
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    Manager
@endsection

@section('content')


  <div class="container-fluid col-lg-10">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add Stock</h3>
              </div>
              <div class="card-body">
			<form action="/stock" method="POST">
				@csrf
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('package_name') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-box"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Product name"
                          @error('package_name') @enderror value="{{ old('package_name') }}" name="package_name" type="text">
                        </div>
                        @error('package_name')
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
                        <div class="input-group input-group-merge" style="@error('package_quantity') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box Quantity"
                          @error('package_quantity') @enderror value="{{ old('package_quantity') }}" name="package_quantity" type="number">
                        </div>
                        @error('package_quantity')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('package_container') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box Container(Pack)"
                          @error('package_container') @enderror value="{{ old('package_container') }}"  name="package_container" type="number">
                        </div>
                        @error('package_container')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('pack_container') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Pack container"
                          @error('pack_container') @enderror value="{{ old('pack_container') }}" name="pack_container" type="number">
                        </div>
                        @error('pack_container')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                      <div class="col-md-3 mt-3 mb-4">
                          {{-- <a href="#" class="hide btn-primary text-white p-1 px-2 rounded-lg" style="height: 35px;
                           border:1px solid white; text-decoration:none;">Click to add Price</a> --}}
                           <a class="show btn-primary text-white p-1 px-2 rounded-lg" style="height: 35px;
                           border:1px solid white;">Fill in Prices in Rwf</a>
                      </div>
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
    <script>
        // $("div.show, a.show").hide();
        $(".hide").click(function(){
          $(".show").show();
          $(".hide").hide();
        });
    </script>

@endsection
