@extends('layouts.employee.app')

@section('title')
     Product Price Increase
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Product Price Increase
@endsection

@section('content')


    <div class="container-fluid col-lg-10 mt-5">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add Price Increase on <b style="color:blue">{{ $sales->drug_name }}</b></h3>
              </div>
              <div class="card-body">
			<form action="/increased" method="POST">
				@csrf
                  <div style="display: none">
                    <input type="text" name="id" value="{{ $sales->id }}">
                    <input type="text" name="drug" value="{{ $sales->drug_name }}">
                  </div>
                  @if($rule->rule_name == 'rule_of_one')
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('increase_box') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box increase Amount..."
                          @error('increase_box') @enderror value="{{ old('increase_box') }}" name="increase_box" type="number">
                        </div>
                        @error('increase_box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  @elseif($rule->rule_name == 'rule_of_two')
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('increase_box') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box increase Amount..."
                          @error('increase_box') @enderror value="{{ old('increase_box') }}" name="increase_box" type="number">
                        </div>
                        @error('increase_box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('increase_pack') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Pack increase Amount..."
                          @error('increase_pack') @enderror value="{{ old('increase_pack') }}" name="increase_pack" type="number">
                        </div>
                        @error('increase_pack')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  @elseif($rule->rule_name == 'rule_of_three')
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('increase_box') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box increase Amount..."
                          @error('increase_box') @enderror value="{{ old('increase_box') }}" name="increase_box" type="number">
                        </div>
                        @error('increase_box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('increase_pack') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Pack increase Amount..."
                          @error('increase_pack') @enderror value="{{ old('increase_pack') }}" name="increase_pack" type="number">
                        </div>
                        @error('increase_pack')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('increase_items') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Container increase Amount..."
                          @error('increase_items') @enderror value="{{ old('increase_items') }}" name="increase_items" type="number">
                        </div>
                        @error('increase_items')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  @endif
                  <div class="container d-flex justify-content-end">
                  <div class="row">
                    <button type="submit" class="btn btn-success">Confirm Price increase</button>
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
