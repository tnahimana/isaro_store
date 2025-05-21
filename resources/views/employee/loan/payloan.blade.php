@extends('layouts.employee.app')

@section('title')
     Pay Loan
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Pat Laon
@endsection

@section('content')


    <div class="container-fluid col-lg-8 mt-5">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Add Loan Amount Paid</h3>
              </div>
              <div class="card-body">
			<form action="/payment" method="POST">
				@csrf
                  <div style="display: none">
                    <input type="text" name="id" value="{{ $id }}">
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('loan') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                          </div>
                          <input class="form-control text-dark" placeholder="Loan Amount..."
                          @error('loan') @enderror value="{{ old('loan') }}" name="loan" type="number">
                        </div>
                        @error('loan')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <div class="container d-flex justify-content-end">
                  <div class="row">
                    <button type="submit" class="btn btn-success">Pay</button>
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
