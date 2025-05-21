@extends('layouts.app')

@section('title')
    Register Store
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    Add new Store
@endsection

@section('content')

    <div class="container-fluid col-lg-10">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add New Store</h3>
              </div>
              <div class="card-body">
                <form action="/stores" method="POST">
                  @csrf
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('name') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Store name"
                          @error('name') @enderror value="{{ old('name') }}" name="name" type="text">
                        </div>
                        @error('name')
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
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="province" 
                          @error('province') @enderror value="{{ old('province') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="" disabled selected>Select Province</option>
                            @foreach ($provinces as $province)
                              <option value="{{ $province->province }}">{{ $province->province }}</option>
                            @endforeach
                          </select>
                          </div>
                        @error('province')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="district" 
                          @error('district') @enderror value="{{ old('district') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="" disabled selected>Select district</option>
                            @foreach ($districts as $district)
								<option value="{{ $district->district }}">{{ $district->district }}</option>
							@endforeach
                          </select>
                          </div>
                        @error('district')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="sector" 
                          @error('sector') @enderror value="{{ old('sector') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="" disabled selected>Select sector</option>
                            @foreach ($sectors as $sector)
								<option value="{{ $sector->sector }}">{{ $sector->sector }}</option>
							@endforeach
                          </select>
                          </div>
                        @error('sector')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                  </div>
                  <!-- Input groups with icon -->
				  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="cell" 
                          @error('cell') @enderror value="{{ old('cell') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="" disabled selected>Select cell</option>
                            @foreach ($cells as $cell)
								<option value="{{ $cell->cell }}">{{ $cell->cell }}</option>
							@endforeach
                          </select>
                          </div>
                        @error('cell')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                     <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 85%; color:lightgray;">
                          <select style="color:lightgray;" name="village" 
                          @error('village') @enderror value="{{ old('village') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="" disabled selected>Select village</option>
                            @foreach ($villages as $village)
                              <option value="{{ $village->village }}">{{ $village->village }}</option>
                            @endforeach
                          </select>
                          </div>
                        @error('village')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						        </div>
                      </div>
                    {{-- <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('village') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Enter village"
                          @error('village') @enderror value="{{ old('village') }}" name="village" type="text">
                        </div>
                        @error('village')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div> --}}
                    {{-- </div> --}}
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('address') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-map-marked-alt"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Physical Address"
                          @error('address') @enderror value="{{ old('address') }}" name="address" type="text">
                        </div>
                        @error('address')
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
