@extends('layouts.employee.app')

@section('title')
     Product Discount
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Product Discount
@endsection

@section('content')


    <div class="container-fluid col-lg-10 mt-5">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add Discount on <b style="color:blue">{{ $sales->drug_name }}</b></h3>
              </div>
              <div class="card-body">
			<form action="/discounted" method="POST">
				@csrf
                  <div style="display: none">
                    <input type="text" name="id" value="{{ $sales->id }}">
                    <input type="text" name="drug" value="{{ $sales->drug_name }}">
                  </div>
                  @if($rule->rule_name == 'rule_of_one')
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('discount_box') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box discount Amount..."
                          @error('discount_box') @enderror value="{{ old('discount_box') }}" name="discount_box" type="number">
                        </div>
                        @error('discount_box')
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
                        <div class="input-group input-group-merge" style="@error('discount_box') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box discount Amount..."
                          @error('discount_box') @enderror value="{{ old('discount_box') }}" name="discount_box" type="number">
                        </div>
                        @error('discount_box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('discount_pack') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Pack discount Amount..."
                          @error('discount_pack') @enderror value="{{ old('discount_pack') }}" name="discount_pack" type="number">
                        </div>
                        @error('discount_pack')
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
                        <div class="input-group input-group-merge" style="@error('discount_box') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Box discount Amount..."
                          @error('discount_box') @enderror value="{{ old('discount_box') }}" name="discount_box" type="number">
                        </div>
                        @error('discount_box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('discount_pack') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Pack discount Amount..."
                          @error('discount_pack') @enderror value="{{ old('discount_pack') }}" name="discount_pack" type="number">
                        </div>
                        @error('discount_pack')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('discount_items') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Container discount Amount..."
                          @error('discount_items') @enderror value="{{ old('discount_items') }}" name="discount_items" type="number">
                        </div>
                        @error('discount_items')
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
                    <button type="submit" class="btn btn-success">Confirm Discount</button>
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
